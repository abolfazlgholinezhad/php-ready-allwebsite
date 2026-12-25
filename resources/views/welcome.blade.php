@extends('layouts.app')

@section('description', 'کیت پایه فارسی Laravel 13 با Livewire 4، Tailwind CSS v4، فونت وزیرمتن، تاریخ شمسی و REST API.')

@section('content')
    <div class="flex min-h-screen items-center justify-center p-6">
        <div class="w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-8 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                        آماده توسعه
                    </span>
                    <span class="text-xs text-slate-500 dark:text-slate-400">
                        {{ now()->toJalali('l j F Y', true) }}
                    </span>
                </div>
                <x-theme-toggle />
            </div>

            <h1 class="mb-2 text-2xl font-bold">
                {{ config('app.name') }}
            </h1>
            <p class="mb-6 text-sm leading-7 text-slate-600 dark:text-slate-300">
                کیت پایه فارسی با Laravel 13، Livewire 4، Tailwind CSS v4، فونت آفلاین وزیرمتن، پشتیبانی تاریخ شمسی و مستندات خودکار REST API فعال است.
            </p>

            <div class="flex flex-wrap gap-3">
                <a
                    href="{{ url('/docs/api') }}"
                    class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200"
                >
                    مستندات تعاملی API
                </a>
                <a
                    href="{{ url('/docs/api.json') }}"
                    class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    خروجی OpenAPI JSON
                </a>
                <button
                    type="button"
                    onclick="window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'success', message: 'سیستم اعلان‌های Toast با موفقیت فعال است!' } }))"
                    class="rounded-xl border border-emerald-300 px-4 py-2.5 text-sm font-medium text-emerald-700 transition hover:bg-emerald-50 dark:border-emerald-800 dark:text-emerald-300 dark:hover:bg-emerald-950"
                >
                    تست اعلان Toast
                </button>
            </div>
        </div>
    </div>
@endsection