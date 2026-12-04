@props([
    'title' => 'VenaPagar — Leña seca, Pellets certificados y Estufas en España',
    'description' => 'Compra leña seca, pellets certificados, briquetas y estufas con entrega programada con cita en toda España.',
    'canonical' => null,
    'ogType' => 'website',
    'ogImage' => null,
    'jsonLd' => null,
])

@php
    $resolvedCanonical = $canonical ?? url()->current();
    $isPs5Page = \App\Support\CurrentUniverse::isPs5();
    $ogDefault = $isPs5Page ? 'images/og-image-ps5.png' : 'images/og-image.png';
    $resolvedImage = $ogImage ?? (file_exists(public_path($ogDefault)) ? asset($ogDefault) : null);
@endphp

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $resolvedCanonical }}">
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
<meta name="theme-color" content="{{ $isPs5Page ? '#0A1424' : '#120C09' }}">

<meta property="og:locale" content="es_ES">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $resolvedCanonical }}">
<meta property="og:site_name" content="VenaPagar">
@if ($resolvedImage)
    <meta property="og:image" content="{{ $resolvedImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:image" content="{{ $resolvedImage }}">
@endif

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">

@if ($jsonLd)
    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif
