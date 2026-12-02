@props(['tone' => 'success', 'duration' => 5000])

@php
$tones = [
    'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-500/25 dark:bg-emerald-500/10 dark:text-emerald-300',
    'error'   => 'border-red-200 bg-red-50 text-red-800 dark:border-red-500/25 dark:bg-red-500/10 dark:text-red-300',
];
$icons = [
    'success' => '<svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
    'error'   => '<svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>',
];
@endphp

<div role="{{ $tone === 'error' ? 'alert' : 'status' }}"
     {{ $attributes->merge(['class' => 'toast-in pointer-events-auto flex max-h-[40dvh] w-full items-start gap-2.5 rounded-xl border p-3 text-sm shadow-lg '.$tones[$tone]]) }}>
    <span class="shrink-0">{!! $icons[$tone] !!}</span>
    <span class="max-h-[32dvh] min-w-0 flex-1 overflow-y-auto">{{ $slot }}</span>
    <button type="button" data-toast-close aria-label="Dismiss notification"
            class="shrink-0 rounded p-1 hover:bg-black/5 dark:hover:bg-white/10">
        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
    </button>
</div>

<script>
    (() => {
        const toast = document.currentScript.previousElementSibling;
        if (!toast) return;

        const hide = () => {
            if (toast.dataset.toastClosing) return;
            toast.dataset.toastClosing = 'true';
            toast.classList.remove('toast-in');
            toast.classList.add('toast-out');
            setTimeout(() => toast.remove(), 200);
        };
        const timer = setTimeout(hide, {{ (int) $duration }});

        toast.querySelector('[data-toast-close]')?.addEventListener('click', () => {
            clearTimeout(timer);
            hide();
        });
    })();
</script>
