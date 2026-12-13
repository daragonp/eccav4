@extends('layouts.main')

@section('title', 'Historia · Mensaje de la semana')
@section('meta_description', 'Historial de mensajes de la semana, boletines y estudios bíblicos publicados en E.C.C.A.')

@section('page-hero')
  <div class="space-y-3">
    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/70">
      <i class="fa-solid fa-newspaper text-emerald-600 dark:text-emerald-400"></i>
      <span>Archivo Editorial</span>
    </div>
    <h1 class="page-title">Historial de mensajes</h1>
    <div class="hr-brand"></div>
    <p class="page-subtle text-base max-w-2xl">
      Consulta los documentos PDF y audios publicados en Mensaje de la Semana y Mirada Afro.
    </p>
  </div>
@endsection

@section('content')
  <section class="rounded-3xl bg-white dark:bg-gray-800/90 border border-slate-200/80 dark:border-gray-700/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm text-left">
        <thead class="bg-[#0E6826] text-white dark:bg-gray-900 text-xs uppercase tracking-wider">
          <tr>
            <th class="px-5 py-3.5 font-bold">Título</th>
            <th class="px-5 py-3.5 font-bold whitespace-nowrap">Fecha</th>
            <th class="px-5 py-3.5 font-bold text-center">Documento PDF</th>
            <th class="px-5 py-3.5 font-bold text-center">Audio</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 dark:divide-gray-700/80">
          @forelse($message as $msg)
            <tr class="hover:bg-slate-50 dark:hover:bg-gray-900/50 transition">
              <td class="px-5 py-3.5 font-semibold text-slate-900 dark:text-white">
                @if ($msg->slug)
                  <a href="{{ url('showpost/' . $msg->slug) }}" class="hover:text-emerald-700 dark:hover:text-emerald-400 hover:underline">
                    {{ $msg->title }}
                  </a>
                @else
                  {{ $msg->title }}
                @endif
              </td>
              <td class="px-5 py-3.5 text-slate-500 dark:text-slate-400 whitespace-nowrap">
                {{ optional($msg->created_at)->format('d/m/Y') ?? '—' }}
              </td>
              <td class="px-5 py-3.5 text-center">
                @if ($msg->pdf_url)
                  <a href="{{ $msg->pdf_url }}" target="_blank" rel="noopener noreferrer"
                     class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 dark:border-gray-600 px-3 py-1.5 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-gray-700 transition">
                    <i class="fa-regular fa-file-pdf text-rose-600 dark:text-rose-400"></i>
                    <span>Abrir PDF</span>
                  </a>
                @else
                  <span class="text-xs text-slate-400">No disponible</span>
                @endif
              </td>
              <td class="px-5 py-3.5 text-center">
                @if ($msg->audio_url)
                  <a href="{{ $msg->audio_url }}" target="_blank" rel="noopener noreferrer"
                     class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-100 dark:bg-emerald-950/70 text-emerald-800 dark:text-emerald-300 px-3 py-1.5 text-xs font-bold hover:brightness-95 transition">
                    <i class="fa-solid fa-headphones"></i>
                    <span>Escuchar</span>
                  </a>
                @else
                  <span class="text-xs text-slate-400">Sin audio</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="px-5 py-10 text-center text-slate-500 dark:text-slate-400">
                No hay mensajes publicados en el historial aún.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection
