@extends('emails.layout', ['emailTitle' => 'Código de verificación 2FA'])

@section('email-body')
  <h1 style="margin:0 0 10px 0;font-size:21px;font-weight:800;color:#0f172a;line-height:1.3;">
    Confirma tu inicio de sesión
  </h1>

  <p style="margin:0 0 18px 0;font-size:15px;color:#334155;line-height:1.6;">
    Hola <strong>{{ $user->name }}</strong>, recibimos una solicitud para ingresar a tu cuenta. Usa este código fácil de recordar o pulsa el botón directo para entrar sin escribirlo:
  </p>

  {{-- Tarjeta con código agrupado XXX - XXX --}}
  <div style="background:linear-gradient(135deg,#f0fdf4 0%,#fefce8 100%);border:2px solid #8aa446;border-radius:16px;padding:22px 16px;text-align:center;margin:20px 0;">
    <div style="font-size:11px;font-weight:800;letter-spacing:0.14em;text-transform:uppercase;color:#2a3d1f;margin-bottom:8px;">
      Tu código de verificación (2FA)
    </div>
    <div style="font-family:'SFMono-Regular',Consolas,'Liberation Mono',Menlo,monospace;font-size:36px;font-weight:900;letter-spacing:0.12em;color:#1f3216;line-height:1.2;">
      {{ $formattedCode }}
    </div>
    <div style="font-size:12px;color:#475569;margin-top:8px;">
      Válido por <strong>{{ $ttlMinutes }} minutos</strong> &bull; Un solo uso
    </div>
  </div>

  {{-- Enlace directo de 1 clic --}}
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:22px 0;">
    <tr>
      <td align="center">
        <a href="{{ $magicUrl }}"
           style="display:inline-block;background-color:#2a3d1f;color:#ffffff;font-size:15px;font-weight:700;text-decoration:none;padding:14px 28px;border-radius:12px;box-shadow:0 4px 12px rgba(42,61,31,0.25);">
          Ingresar en 1 clic sin escribir el código
        </a>
      </td>
    </tr>
  </table>

  <div style="background-color:#fffbeb;border:1px solid #fde68a;border-radius:12px;padding:12px 14px;font-size:12px;color:#78350f;line-height:1.55;">
    <strong>¿No intentaste iniciar sesión?</strong><br>
    Ignora este correo y te recomendamos cambiar tu contraseña. Nadie puede completar el acceso sin este código o enlace.
  </div>
@endsection
