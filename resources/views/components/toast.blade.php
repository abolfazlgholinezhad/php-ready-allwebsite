@php
    $initialToasts = collect(['success', 'error', 'warning', 'info'])
        ->filter(fn (string $type) => session()->has($type))
        ->map(fn (string $type) => [
            'id' => uniqid('toast_', true),
            'type' => $type,
            'message' => (string) session($type),
        ])
        ->values();
@endphp

<div
    x-data="{
        toasts: @js($initialToasts),
        add(detail) {
            const payload = Array.isArray(detail) ? detail[0] : detail;
            if (!payload || !payload.message) return;

            const id = Date.now() + Math.random();
            this.toasts.push({
                id,
                type: payload.type || 'info',
                message: payload.message,
            });

            setTimeout(() => this.remove(id), payload.duration || 4000);
        },
        remove(id) {
            this.toasts = this.toasts.filter((item) => item.id !== id);
        },
        init() {
            this.toasts.forEach((toast) => {
                setTimeout(() => this.remove(toast.id), 4000);
            });
        }
    }"
    x-on:toast.window="add($event.detail)"
    class="pointer-events-none fixed bottom-4 left-4 z-50 flex w-full max-w-sm flex-col gap-2.5 px-4 sm:px-0"
    aria-live="polite"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            class="pointer-events-auto flex items-start justify-between gap-3 rounded-xl border p-4 text-sm shadow-lg"
            :class="{
                'border-emerald-200 bg-emerald-50 text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-100': toast.type === 'success',
                'border-rose-200 bg-rose-50 text-rose-900 dark:border-rose-800 dark:bg-rose-950 dark:text-rose-100': toast.type === 'error',
                'border-amber-200 bg-amber-50 text-amber-900 dark:border-amber-800 dark:bg-amber-950 dark:text-amber-100': toast.type === 'warning',
                'border-slate-200 bg-white text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100': !['success', 'error', 'warning'].includes(toast.type),
            }"
        >
            <p class="leading-6" x-text="toast.message"></p>
            <button
                type="button"
                x-on:click="remove(toast.id)"
                class="shrink-0 opacity-60 transition hover:opacity-100"
                aria-label="بستن"
            >
                ✕
            </button>
        </div>
    </template>
</div>