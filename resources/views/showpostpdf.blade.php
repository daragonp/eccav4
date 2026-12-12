@extends('layouts.main')

@section('title', $postpdf?->title ?? 'Publicación')
@section('og_type', 'article')
@section('meta_description', \Illuminate\Support\Str::limit(trim(strip_tags((string) ($postpdf?->abstract ?: 'Artículo y documento publicado en Emancipación Comunidad Cristiana Afro (E.C.C.A).'))), 160))
@if($postpdf?->image_url)
@section('og_image', $postpdf->image_url)
@endif

@if($postpdf)
@push('schema')
@php
  $newsGraph = [
    [
      '@type'            => 'Article',
      'headline'         => $postpdf->title,
      'description'      => \Illuminate\Support\Str::limit(trim(strip_tags((string) ($postpdf->abstract ?: $postpdf->title))), 240),
      'datePublished'    => optional($postpdf->created_at)->toIso8601String(),
      'dateModified'     => optional($postpdf->updated_at ?: $postpdf->created_at)->toIso8601String(),
      'image'            => [$postpdf->image_url ?: asset('images/logo/logo-og.png')],
      'mainEntityOfPage' => url('/showpost/' . $postpdf->slug),
      'author'           => ['@type' => 'Person', 'name' => $postpdf->autor ?: 'E.C.C.A'],
    ],
  ];
  if ($postpdf->audio_url) {
      $newsGraph[] = [
          '@type'          => 'AudioObject',
          'name'           => $postpdf->title,
          'contentUrl'     => $postpdf->audio_url,
          'encodingFormat' => 'audio/mpeg',
          'uploadDate'     => optional($postpdf->created_at)->toIso8601String(),
      ];
  }
@endphp
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => $newsGraph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!}</script>
@endpush
@endif
<style>
    audio, h2, h5{
      text-align: center;
      color: #4287f5;
      padding-top: 20px;
    }
    .center {
      display: block;
      margin-left: auto;
      margin-right: auto;
      padding-bottom: 10px;
    }
    a{
      text-decoration: none;
    }

    h4{
      text-align: center;
      color: #4287f5;
      padding-top: 20px;
    }
    .row {
      display: flex;
    }

    .column {
      flex: 50%;
    }
</style>
@section('content')
    <div class="container">
        <div class="row">
          <div class="col">
            <h2 class="m-t-0 m-b-12">{{$postpdf->title}}</h2>
          </div>
        </div>
    </div>
    <div class="container">
      <div class="row">
        <div class="column shadow">
          @if($postpdf->audio)
            <h4>Escuche el mensaje</h4>
            <audio controls class="center">
              <source src="../audio/readings/{{$postpdf->audio}}" type="audio/mpeg">
              Su navegador no soporta este elemento de audio. Pero puede leer el artículo.
            </audio>
          @endif
        </div>
        <div class="column shadow">
          <a href="{{url('history')}}" target=_blank><h4>Historial del mensaje de la semana</h4></a>
        </div>
      </div>
    </div>
    <div class="container">
      <div class="row">
        <div class="col">
        <iframe src ="{{asset('/laraview/#../documents/news/' .$postpdf->pdfdoc)}}" width="100%" height="600px" style="padding-top: 20px;">
        </iframe>
        </div>
      </div>
    </div>
@stop
