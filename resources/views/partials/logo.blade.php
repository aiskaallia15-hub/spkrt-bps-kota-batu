<a href="{{ route('konversi.index') }}" class="flex items-center gap-2.5">
    <span class="grid size-9 place-items-center rounded-xl bg-brand-600 text-white shadow-sm">
        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 18h14M7 18l2-9h6l2 9M12 9V5"/></svg>
    </span>
    <span class="leading-tight">
        <span @class(['block text-base font-bold tracking-tight', ($terang ?? false) ? 'text-white' : 'text-slate-900'])>SPKRT</span>
        <span @class(['block text-[11px] font-medium', ($terang ?? false) ? 'text-brand-100' : 'text-slate-500'])>Konversi Satuan Komoditas</span>
    </span>
</a>
