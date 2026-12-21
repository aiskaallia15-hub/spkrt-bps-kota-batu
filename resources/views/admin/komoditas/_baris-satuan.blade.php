{{-- Satu baris satuan lokal. $i = indeks baris, $s = nilai awal --}}
<div class="satuan-row rounded-2xl border border-slate-200 bg-slate-50/70 p-3 transition focus-within:border-brand-300 focus-within:bg-brand-50/50 sm:p-4">
    <input type="hidden" name="satuan[{{ $i }}][id]" value="{{ $s['id'] ?? '' }}">
    <div class="flex items-end gap-2 sm:gap-3">
        <div class="grid min-w-0 flex-1 grid-cols-2 gap-3 sm:grid-cols-[1fr_8rem_7rem]">
            <label class="col-span-2 block sm:col-span-1">
                <span class="mb-1 block text-xs font-semibold text-slate-600">Nama satuan</span>
                <input name="satuan[{{ $i }}][nama]" value="{{ $s['nama'] ?? '' }}" class="input" placeholder="mis. ikat, ekor besar" maxlength="100" required>
            </label>
            <label class="block">
                <span class="mb-1 block text-xs font-semibold text-slate-600">Berat</span>
                <input name="satuan[{{ $i }}][berat]" value="{{ $s['berat'] ?? '' }}" type="number" step="any" min="0" inputmode="decimal" class="input" placeholder="0" required>
            </label>
            <label class="block">
                <span class="mb-1 block text-xs font-semibold text-slate-600">Standar</span>
                <select name="satuan[{{ $i }}][satuan_standar]" class="input">
                    @foreach (['gram', 'ml'] as $opt)
                        <option @selected(($s['satuan_standar'] ?? 'gram') === $opt)>{{ $opt }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <button type="button" class="hapus-satuan grid size-11 shrink-0 place-items-center rounded-xl text-slate-400 transition hover:bg-red-50 hover:text-red-600 disabled:pointer-events-none disabled:opacity-30" aria-label="Hapus satuan">
            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5M14 11v5"/></svg>
        </button>
    </div>
    @foreach (['nama', 'berat', 'satuan_standar'] as $kolom)
        @error("satuan.$i.$kolom")<p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>@enderror
    @endforeach
</div>
