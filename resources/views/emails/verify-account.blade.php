@extends('emails.layout', ['emailTitle' => 'Activa tu cuenta en Tez Brillante'])

@section('email-body')
  <h1 style="margin:0 0 12px 0;font-size:22px;font-weight:800;color:#0f172a;line-height:1.3;">
    ¡Bienvenido(a), {{ $user->name }}!
  </h1>

  <p style="margin:0 0 16px 0;font-size:15px;color:#334155;line-height:1.65;">
    @if($initiatedByAdmin)
      Un administrador generó un nuevo enlace de activación para tu cuenta en <strong>Tez Brillante (E.C.C.A)</strong>.
    @else
      Gracias por registrarte en <strong>Tez Brillante (E.C.C.A)</strong>. Para activar tu cuenta y comenzar a guardar tus versículos favoritos, colores de estudio y fechas en la Biblia en línea, confirma tu correo pulsando el botón:
    @endif
  </p>

  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:24px 0;">
    <tr>
      <td align="center">
        <a href="{{ $verifyUrl }}"
           style="display:inline-block;background-color:#2a3d1f;color:#ffffff;font-size:15px;font-weight:700;text-decoration:none;padding:14px 28px;border-radius:12px;box-shadow:0 4px 12px rgba(42,61,31,0.25);">
          Activar mi cuenta ahora
        </a>
      </td>
    </tr>
  </table>

  <div style="background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:14px 16px;margin-bottom:18px;">
    <div style="font-size:12px;font-weight:700;color:#475569;margin-bottom:4px;">Vigencia del enlace</div>
    <div style="font-size:13px;color:#64748b;line-height:1.5;">
      Este enlace de activación es personal y expira en <strong>{{ $ttlHours }} horas</strong>. Si vence, puedes solicitar uno nuevo al intentar registrarte o iniciar sesión.
    </div>
  </div>

  <p style="margin:0;font-size:12px;color:#64748b;line-height:1.6;word-break:break-all;">
    Si el botón no funciona, copia y pega este enlace en tu navegador:<br>
    <a href="{{ $verifyUrl }}" style="color:#2a3d1f;">{{ $verifyUrl }}</a>
  </p>
@endsection
