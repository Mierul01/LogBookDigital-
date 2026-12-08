{{-- Error pages: UKM crest, a short reason, and a way back. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="app-bg h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" type="image/png" href="{{ asset('images/ukm-crest.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="app-bg flex min-h-full items-center justify-center px-4 py-10 font-sans text-zinc-900 antialiased">
    <main class="card w-full max-w-md px-8 py-8 text-center">
        <img src="{{ asset('images/ukm-crest.png') }}" alt="Universiti Kebangsaan Malaysia crest" width="64" height="64" class="mx-auto h-16 w-16 object-contain">
        <p class="mt-4 text-sm font-semibold text-brand-600">{{ $code }}</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight">{{ $title }}</h1>
        <p class="mt-2 text-sm text-zinc-600">{{ $message }}</p>
        <a href="{{ url('/dashboard') }}" class="btn btn-primary mt-6">Back to the dashboard</a>
        <p class="mt-6 text-xs text-zinc-500">Digital LogBook+ · Universiti Kebangsaan Malaysia</p>
    </main>
</body>
</html>
