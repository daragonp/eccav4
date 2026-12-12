<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserPasskey;
use Illuminate\Http\Request;
use RuntimeException;

/**
 * Servicio FIDO2 / WebAuthn nativo para Passkeys (ES256 P-256 y RS256)
 * compatible con PHP 8.4 + OpenSSL sin dependencias externas.
 */
class WebAuthnService
{
    // SubjectPublicKeyInfo DER prefix para EC prime256v1 (P-256) sin comprimir (65 bytes: 0x04 || X || Y)
    private const P256_SPKI_PREFIX = '3059301306072a8648ce3d020106082a8648ce3d03010703420004';

    public function buildRegistrationOptions(User $user, Request $request): array
    {
        $challenge = random_bytes(32);
        $challengeB64 = $this->base64UrlEncode($challenge);
        $rpId = $this->resolveRpId($request);

        session([
            'webauthn.register_challenge' => $challengeB64,
            'webauthn.register_rp_id'     => $rpId,
        ]);

        $exclude = $user->passkeys()->pluck('credential_id')->map(fn (string $cid) => [
            'type' => 'public-key',
            'id'   => $cid,
        ])->values()->all();

        return [
            'challenge' => $challengeB64,
            'rp' => [
                'name' => config('app.name', 'Tez Brillante · E.C.C.A'),
                'id'   => $rpId,
            ],
            'user' => [
                'id'          => $this->base64UrlEncode((string) $user->id),
                'name'        => $user->email,
                'displayName' => $user->name,
            ],
            'pubKeyCredParams' => [
                ['type' => 'public-key', 'alg' => -7],   // ES256 (Face ID, Touch ID, Windows Hello, Android)
                ['type' => 'public-key', 'alg' => -257], // RS256
            ],
            'timeout'            => 60000,
            'attestation'        => 'none',
            'excludeCredentials' => $exclude,
            'authenticatorSelection' => [
                'residentKey'      => 'preferred',
                'userVerification' => 'preferred',
            ],
        ];
    }

    public function registerCredential(User $user, array $payload, Request $request, string $label = 'Mi dispositivo'): UserPasskey
    {
        $expectedChallenge = (string) session()->pull('webauthn.register_challenge', '');
        $expectedRpId = (string) session()->pull('webauthn.register_rp_id', $this->resolveRpId($request));

        if ($expectedChallenge === '') {
            throw new RuntimeException('La sesión de registro de Passkey expiró. Inténtalo nuevamente.');
        }

        $clientDataRaw = $this->base64UrlDecode((string) ($payload['clientDataJSON'] ?? ''));
        $clientData = json_decode($clientDataRaw, true);

        if (! is_array($clientData) || ($clientData['type'] ?? '') !== 'webauthn.create') {
            throw new RuntimeException('Tipo de respuesta WebAuthn inválido.');
        }
        if (! hash_equals($expectedChallenge, (string) ($clientData['challenge'] ?? ''))) {
            throw new RuntimeException('Challenge de seguridad inválido.');
        }
        $this->assertValidOrigin((string) ($clientData['origin'] ?? ''), $request);

        $attestationRaw = $this->base64UrlDecode((string) ($payload['attestationObject'] ?? ''));
        $offset = 0;
        $attestation = $this->decodeCbor($attestationRaw, $offset);

        if (! is_array($attestation) || empty($attestation['authData'])) {
            throw new RuntimeException('Objeto attestationObject inválido.');
        }

        $parsed = $this->parseAuthenticatorDataForAttestation((string) $attestation['authData']);
        if (! hash_equals(hash('sha256', $expectedRpId, true), $parsed['rpIdHash'])) {
            throw new RuntimeException('RP ID no coincide con el dominio del sitio.');
        }
        if (($parsed['flags'] & 0x01) === 0) {
            throw new RuntimeException('El dispositivo no confirmó presencia del usuario.');
        }

        $credentialIdB64 = $this->base64UrlEncode($parsed['credentialId']);
        $credentialHash = hash('sha256', $credentialIdB64);

        if (UserPasskey::where('credential_id_hash', $credentialHash)->exists()) {
            throw new RuntimeException('Esta Passkey ya está registrada.');
        }

        [$pem, $alg] = $this->coseKeyToPem($parsed['coseKey']);

        return UserPasskey::create([
            'user_id'            => $user->id,
            'name'               => mb_substr(trim($label) !== '' ? trim($label) : 'Dispositivo Passkey', 0, 120),
            'credential_id_hash' => $credentialHash,
            'credential_id'      => $credentialIdB64,
            'public_key_pem'     => $pem,
            'alg'                => $alg,
            'sign_count'         => $parsed['signCount'],
            'transports'         => is_array($payload['transports'] ?? null) ? array_values($payload['transports']) : null,
        ]);
    }

    public function buildAuthenticationOptions(?string $email, Request $request): array
    {
        $challenge = random_bytes(32);
        $challengeB64 = $this->base64UrlEncode($challenge);
        $rpId = $this->resolveRpId($request);

        session([
            'webauthn.login_challenge' => $challengeB64,
            'webauthn.login_rp_id'     => $rpId,
        ]);

        $allowCredentials = [];
        if ($email !== null && trim($email) !== '') {
            $user = User::where('email', mb_strtolower(trim($email)))->first();
            if ($user) {
                $allowCredentials = $user->passkeys->map(function (UserPasskey $pk) {
                    $item = ['type' => 'public-key', 'id' => $pk->credential_id];
                    if (! empty($pk->transports)) {
                        $item['transports'] = $pk->transports;
                    }

                    return $item;
                })->values()->all();
            }
        }

        $options = [
            'challenge'        => $challengeB64,
            'timeout'          => 60000,
            'rpId'             => $rpId,
            'userVerification' => 'preferred',
        ];

        if ($allowCredentials !== []) {
            $options['allowCredentials'] = $allowCredentials;
        }

        return $options;
    }

    public function verifyAuthentication(array $payload, Request $request): User
    {
        $expectedChallenge = (string) session()->pull('webauthn.login_challenge', '');
        $expectedRpId = (string) session()->pull('webauthn.login_rp_id', $this->resolveRpId($request));

        if ($expectedChallenge === '') {
            throw new RuntimeException('La sesión Passkey expiró. Inténtalo de nuevo.');
        }

        $credentialIdB64 = (string) ($payload['id'] ?? '');
        if ($credentialIdB64 === '') {
            throw new RuntimeException('Credencial Passkey ausente.');
        }

        $passkey = UserPasskey::with('user')
            ->where('credential_id_hash', hash('sha256', $credentialIdB64))
            ->first();

        if (! $passkey || ! $passkey->user) {
            throw new RuntimeException('Passkey no reconocida en este sitio.');
        }

        $clientDataRaw = $this->base64UrlDecode((string) ($payload['clientDataJSON'] ?? ''));
        $clientData = json_decode($clientDataRaw, true);

        if (! is_array($clientData) || ($clientData['type'] ?? '') !== 'webauthn.get') {
            throw new RuntimeException('Tipo de aserción WebAuthn inválida.');
        }
        if (! hash_equals($expectedChallenge, (string) ($clientData['challenge'] ?? ''))) {
            throw new RuntimeException('Challenge de seguridad inválido.');
        }
        $this->assertValidOrigin((string) ($clientData['origin'] ?? ''), $request);

        $authDataRaw = $this->base64UrlDecode((string) ($payload['authenticatorData'] ?? ''));
        if (strlen($authDataRaw) < 37) {
            throw new RuntimeException('authenticatorData demasiado corto.');
        }

        $rpIdHash = substr($authDataRaw, 0, 32);
        $flags = ord($authDataRaw[32]);
        $signCount = unpack('N', substr($authDataRaw, 33, 4))[1];

        if (! hash_equals(hash('sha256', $expectedRpId, true), $rpIdHash)) {
            throw new RuntimeException('RP ID no coincide.');
        }
        if (($flags & 0x01) === 0) {
            throw new RuntimeException('Presencia de usuario no confirmada.');
        }

        $signatureRaw = $this->base64UrlDecode((string) ($payload['signature'] ?? ''));
        $signedPayload = $authDataRaw . hash('sha256', $clientDataRaw, true);

        $publicKey = openssl_pkey_get_public($passkey->public_key_pem);
        if (! $publicKey) {
            throw new RuntimeException('Llave pública almacenada inválida.');
        }

        $ok = openssl_verify($signedPayload, $signatureRaw, $publicKey, OPENSSL_ALGO_SHA256);
        if ($ok !== 1) {
            throw new RuntimeException('Firma criptográfica de Passkey inválida.');
        }

        // Protección anti-clonación si el autenticador incrementa signCount
        if ($signCount > 0 && $passkey->sign_count > 0 && $signCount <= $passkey->sign_count) {
            throw new RuntimeException('Contador de Passkey inconsistente.');
        }

        $passkey->forceFill([
            'sign_count'   => max($passkey->sign_count, $signCount),
            'last_used_at' => now(),
        ])->save();

        return $passkey->user;
    }

    public function parseAuthenticatorDataForAttestation(string $authData): array
    {
        if (strlen($authData) < 55) {
            throw new RuntimeException('authenticatorData inválido para registro.');
        }

        $rpIdHash = substr($authData, 0, 32);
        $flags = ord($authData[32]);
        $signCount = unpack('N', substr($authData, 33, 4))[1];

        if (($flags & 0x40) === 0) {
            throw new RuntimeException('Falta attestedCredentialData en registro WebAuthn.');
        }

        $credIdLen = unpack('n', substr($authData, 53, 2))[1];
        $credStart = 55;
        $credEnd = $credStart + $credIdLen;
        if (strlen($authData) <= $credEnd) {
            throw new RuntimeException('credentialId truncado.');
        }

        $credentialId = substr($authData, $credStart, $credIdLen);
        $coseRaw = substr($authData, $credEnd);
        $offset = 0;
        $coseKey = $this->decodeCbor($coseRaw, $offset);

        if (! is_array($coseKey)) {
            throw new RuntimeException('Llave pública COSE inválida.');
        }

        return [
            'rpIdHash'     => $rpIdHash,
            'flags'        => $flags,
            'signCount'    => $signCount,
            'credentialId' => $credentialId,
            'coseKey'      => $coseKey,
        ];
    }

    public function coseKeyToPem(array $cose): array
    {
        $kty = (int) ($cose[1] ?? 0);
        $alg = (int) ($cose[3] ?? 0);

        // EC2 P-256 (ES256, alg -7)
        if ($kty === 2 && (int) ($cose[-1] ?? 0) === 1) {
            $x = (string) ($cose[-2] ?? '');
            $y = (string) ($cose[-3] ?? '');
            if (strlen($x) !== 32 || strlen($y) !== 32) {
                throw new RuntimeException('Coordenadas EC P-256 inválidas.');
            }
            $der = hex2bin(self::P256_SPKI_PREFIX) . $x . $y;

            return [$this->derToPem($der, 'PUBLIC KEY'), $alg ?: -7];
        }

        // RSA (RS256, alg -257)
        if ($kty === 3) {
            $n = (string) ($cose[-1] ?? '');
            $e = (string) ($cose[-2] ?? '');
            if ($n === '' || $e === '') {
                throw new RuntimeException('Parámetros RSA COSE inválidos.');
            }
            $der = $this->buildRsaSpkiDer($n, $e);

            return [$this->derToPem($der, 'PUBLIC KEY'), $alg ?: -257];
        }

        throw new RuntimeException('Algoritmo de Passkey no soportado (usa ES256 o RS256).');
    }

    public function resolveRpId(Request $request): string
    {
        return $request->getHost();
    }

    private function assertValidOrigin(string $origin, Request $request): void
    {
        $expectedHost = $request->getHost();
        $parsedHost = parse_url($origin, PHP_URL_HOST);

        if (! $parsedHost || strcasecmp($parsedHost, $expectedHost) !== 0) {
            throw new RuntimeException('Origen WebAuthn no autorizado.');
        }
    }

    public function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    public function base64UrlDecode(string $data): string
    {
        $padded = strtr($data, '-_', '+/');
        $mod = strlen($padded) % 4;
        if ($mod > 0) {
            $padded .= str_repeat('=', 4 - $mod);
        }
        $decoded = base64_decode($padded, true);
        if ($decoded === false) {
            throw new RuntimeException('Base64URL inválido.');
        }

        return $decoded;
    }

    private function decodeCbor(string $data, int &$offset): mixed
    {
        if ($offset >= strlen($data)) {
            throw new RuntimeException('Fin inesperado leyendo CBOR.');
        }

        $initial = ord($data[$offset++]);
        $majorType = ($initial >> 5) & 0x07;
        $additional = $initial & 0x1F;

        $readLength = function (int $add) use ($data, &$offset): int {
            if ($add < 24) {
                return $add;
            }
            if ($add === 24) {
                return ord($data[$offset++]);
            }
            if ($add === 25) {
                $val = unpack('n', substr($data, $offset, 2))[1];
                $offset += 2;

                return $val;
            }
            if ($add === 26) {
                $val = unpack('N', substr($data, $offset, 4))[1];
                $offset += 4;

                return $val;
            }
            if ($add === 27) {
                $val = unpack('J', substr($data, $offset, 8))[1];
                $offset += 8;

                return $val;
            }
            throw new RuntimeException('Longitud CBOR no soportada.');
        };

        switch ($majorType) {
            case 0: // Unsigned int
                return $readLength($additional);
            case 1: // Negative int
                return -1 - $readLength($additional);
            case 2: // Byte string
            case 3: // Text string
                $len = $readLength($additional);
                $val = substr($data, $offset, $len);
                $offset += $len;

                return $val;
            case 4: // Array
                $len = $readLength($additional);
                $arr = [];
                for ($i = 0; $i < $len; $i++) {
                    $arr[] = $this->decodeCbor($data, $offset);
                }

                return $arr;
            case 5: // Map
                $len = $readLength($additional);
                $map = [];
                for ($i = 0; $i < $len; $i++) {
                    $k = $this->decodeCbor($data, $offset);
                    $v = $this->decodeCbor($data, $offset);
                    $map[$k] = $v;
                }

                return $map;
            case 7: // Simple / bool / null
                return match ($additional) {
                    20 => false,
                    21 => true,
                    22, 23 => null,
                    default => $additional,
                };
            default:
                throw new RuntimeException("Tipo CBOR no soportado: {$majorType}");
        }
    }

    private function buildRsaSpkiDer(string $n, string $e): string
    {
        $asnInt = function (string $bytes): string {
            if (ord($bytes[0]) >= 0x80) {
                $bytes = "\x00" . $bytes;
            }

            return "\x02" . $this->asnLen(strlen($bytes)) . $bytes;
        };
        $rsaKey = $asnInt($n) . $asnInt($e);
        $rsaSeq = "\x30" . $this->asnLen(strlen($rsaKey)) . $rsaKey;
        $bitString = "\x03" . $this->asnLen(strlen($rsaSeq) + 1) . "\x00" . $rsaSeq;
        $algId = hex2bin('300d06092a864886f70d0101010500');
        $spkiInner = $algId . $bitString;

        return "\x30" . $this->asnLen(strlen($spkiInner)) . $spkiInner;
    }

    private function asnLen(int $len): string
    {
        if ($len < 0x80) {
            return chr($len);
        }
        $bytes = ltrim(pack('N', $len), "\x00");

        return chr(0x80 | strlen($bytes)) . $bytes;
    }

    private function derToPem(string $der, string $type): string
    {
        return "-----BEGIN {$type}-----\n"
            . chunk_split(base64_encode($der), 64, "\n")
            . "-----END {$type}-----\n";
    }
}
