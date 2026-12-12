<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $emailTitle ?? 'Tez Brillante · E.C.C.A' }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#0f172a;">
  @php
    $logoFile = public_path('images/logo/logo.png');
    $logoSrc = (isset($message) && is_file($logoFile))
      ? $message->embed($logoFile)
      : asset('images/logo/logo.png');
  @endphp

  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f1f5f9;padding:32px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:580px;background-color:#ffffff;border-radius:20px;overflow:hidden;border:1px solid #e2e8f0;box-shadow:0 10px 25px rgba(15,23,42,0.06);">
          {{-- Barra superior de acento --}}
          <tr>
            <td style="height:5px;background:linear-gradient(90deg,#2a3d1f,#f59e0b,#8aa446);font-size:0;line-height:0;">&nbsp;</td>
          </tr>

          {{-- Cabecera con logo de la iglesia --}}
          <tr>
            <td style="background:linear-gradient(135deg,#1f3216 0%,#2a3d1f 65%,#14532d 100%);padding:26px 28px;text-align:center;">
              <img src="{{ $logoSrc }}" alt="Emancipación Comunidad Cristiana Afro" width="64" height="64" style="display:inline-block;height:64px;width:auto;border-radius:14px;background-color:rgba(255,255,255,0.1);padding:6px;margin-bottom:10px;">
              <div style="color:#ffffff;font-size:19px;font-weight:800;letter-spacing:-0.01em;line-height:1.25;">
                Emancipación Comunidad Cristiana Afro
              </div>
              <div style="color:#fde68a;font-size:12px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;margin-top:4px;">
                Tez Brillante &bull; E.C.C.A
              </div>
            </td>
          </tr>

          {{-- Contenido principal --}}
          <tr>
            <td style="padding:30px 28px 24px 28px;">
              @yield('email-body')
            </td>
          </tr>

          {{-- Pie institucional --}}
          <tr>
            <td style="background-color:#f8fafc;border-top:1px solid #e2e8f0;padding:18px 28px;text-align:center;color:#64748b;font-size:12px;line-height:1.6;">
              <div style="font-weight:700;color:#334155;">Emancipación Comunidad Cristiana Afro (E.C.C.A)</div>
              <div>Este correo fue enviado automáticamente desde <strong>cuentas@tezbrillante.org</strong> (solo envío).</div>
              <div style="margin-top:4px;">
                <a href="{{ url('/') }}" style="color:#2a3d1f;font-weight:600;text-decoration:none;">tezbrillante.org</a>
                &nbsp;&bull;&nbsp;
                <a href="{{ url('/biblia') }}" style="color:#2a3d1f;font-weight:600;text-decoration:none;">Biblia en línea</a>
              </div>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
