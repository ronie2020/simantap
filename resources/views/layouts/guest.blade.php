<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIMANTAP') }} — SMPN 3 Lakbok</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            <div class="text-center mb-4">
                <a href="{{ route('public.index') }}" class="inline-flex flex-col items-center gap-1">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-700 text-white flex items-center justify-center shadow-lg text-2xl font-bold">
                        S
                    </div>
                    <span class="text-2xl font-bold tracking-tight text-slate-900">SIMANTAP</span>
                    <span class="text-xs font-medium text-slate-500 uppercase tracking-wider">SMPN 3 Lakbok</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-2 px-6 py-6 bg-white shadow-sm border border-slate-200 overflow-hidden sm:rounded-2xl">
                {{ $slot }}
            </div>

            <p class="mt-6 text-xs text-slate-500">
                <a href="{{ route('public.index') }}" class="hover:text-indigo-700 underline">← Kembali ke Beranda Publik</a>
            </p>
        </div>
    </body>
</html>
