<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php
            $metaTitle = trim($__env->yieldContent('title')) ?: ($title ?? config('app.name', 'Laravel'));
            $metaDescription = trim($__env->yieldContent('description')) ?: ($description ?? '');
            $metaCanonical = trim($__env->yieldContent('canonical')) ?: ($canonical ?? url()->current());
            $metaRobots = trim($__env->yieldContent('robots')) ?: ($robots ?? 'index, follow');
            $metaOgImage = trim($__env->yieldContent('og_image')) ?: ($ogImage ?? '');
        @endphp

        <title>{{ $metaTitle }}</title>
        @if ($metaDescription !== '')
            <meta name="description" content="{{ $metaDescription }}">
        @endif
        <meta name="robots" content="{{ $metaRobots }}">
        <link rel="canonical" href="{{ $metaCanonical }}">

        <meta property="og:locale" content="fa_IR">
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $metaTitle }}">
        @if ($metaDescription !== '')
            <meta property="og:description" content="{{ $metaDescription }}">
        @endif
        <meta property="og:url" content="{{ $metaCanonical }}">
        @if ($metaOgImage !== '')
            <meta property="og:image" content="{{ $metaOgImage }}">
        @endif
        @stack('meta')

        <script>
            (function () {
                const applyTheme = () => {
                    const saved = localStorage.getItem('theme');
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    const isDark = saved ? saved === 'dark' : prefersDark;
                    document.documentElement.classList.toggle('dark', isDark);
                };

                applyTheme();

                window.toggleTheme = () => {
                    const isDark = document.documentElement.classList.toggle('dark');
                    localStorage.setItem('theme', isDark ? 'dark' : 'light');
                };

                document.addEventListener('livewire:navigated', applyTheme);
            })();
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
        @stack('head')
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased transition-colors duration-200 dark:bg-slate-950 dark:text-slate-100">
        <main class="min-h-screen">
            {{ $slot ?? '' }}
            @yield('content')
        </main>

        <x-toast />

        @livewireScripts
        @stack('scripts')
    </body>
</html>