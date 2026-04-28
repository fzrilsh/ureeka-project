<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'UREEKA - Code the Future, Together' }}</title>
    <meta name="title" content="{{ $title ?? 'UREEKA' }}">
    <meta name="description"
        content="{{ $description ?? 'The premier software development community from the School of Computer Science at Bina Nusantara University.' }}">
    <meta name="keywords"
        content="{{ $keywords ?? 'UREEKA, Binus University, SOCS, Software Development, Programming, Web Development, Mahasiswa IT' }}">
    <meta name="author" content="UREEKA Software Development Team">

    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:title" content="{{ $title ?? 'UREEKA - Code the Future, Together' }}">
    <meta property="og:description"
        content="{{ $description ?? 'The premier software development community from the School of Computer Science at Bina Nusantara University.' }}">
    <meta property="og:image" content="{{ $ogImage ?? Vite::asset('resources/images/logo-round-yellow-purple.png') }}">

    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ request()->url() }}">
    <meta property="twitter:title" content="{{ $title ?? 'UREEKA - Code the Future, Together' }}">
    <meta property="twitter:description"
        content="{{ $description ?? 'The premier software development community from the School of Computer Science at Bina Nusantara University.' }}">
    <meta property="twitter:image" content="{{ $ogImage ?? Vite::asset('resources/images/logo-round-yellow-purple.png') }}">

    <link rel="canonical" href="{{ request()->url() }}">

    <link rel="icon" type="image/png" href="{{ Vite::asset('resources/images/logo-round-yellow-purple.png') }}">
    <link rel="apple-touch-icon" href="{{ Vite::asset('resources/images/logo-round-yellow-purple.png') }}">
    
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#150445">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{ $styles ?? '' }}
</head>

<body class="font-poppins bg-slate-50 text-slate-900 selection:bg-ureeka-orange selection:text-white">

    <x-sections.navbar />

    <main class="w-full">
        {{ $slot }}

    </main>
    
    <x-sections.footer />
    
    {{ $scripts ?? '' }}
</body>

</html>
