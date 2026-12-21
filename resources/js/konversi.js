const fmt = (n) =>
    Number(n).toLocaleString('id-ID', { maximumFractionDigits: 3 });

const escapeHtml = (s) =>
    String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);

const normalize = (s) => s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();

export function initKonversi(root) {
    const data = JSON.parse(document.getElementById('komoditas-data').textContent);
    const form = root.querySelector('form');
    const hiddenKomoditas = form.querySelector('[name=komoditas_id]');
    const combo = root.querySelector('[data-combobox]');
    const search = combo.querySelector('input[type=search]');
    const list = combo.querySelector('[role=listbox]');
    const toggle = combo.querySelector('[data-toggle]');
    const volume = form.querySelector('[name=volume]');
    const satuan = form.querySelector('[name=satuan_lokal_id]');
    const satuanHint = root.querySelector('[data-satuan-hint]');
    const submit = form.querySelector('[type=submit]');
    const errorBox = root.querySelector('[data-error]');
    const output = root.querySelector('[data-output]');
    const preview = root.querySelector('[data-preview]');
    const zoomBtn = root.querySelector('[data-zoom]');
    const zoomHint = root.querySelector('[data-zoom-hint]');
    const chips = root.querySelector('[data-satuan-chips]');

    let selected = null;
    let filtered = data;
    let active = -1;

    // ---------- Combobox komoditas (dropdown + pencarian) ----------
    const renderList = () => {
        if (!filtered.length) {
            list.innerHTML = '<li class="px-4 py-6 text-center text-sm text-slate-500">Komoditas tidak ditemukan</li>';
            return;
        }
        list.innerHTML = filtered
            .map(
                (k, i) => `
            <li role="option" id="opt-${k.id}" data-index="${i}" aria-selected="${selected?.id === k.id}"
                class="flex cursor-pointer items-center gap-3 rounded-xl px-3 py-2 ${i === active ? 'bg-brand-50' : ''} ${selected?.id === k.id ? 'font-semibold text-brand-700' : 'text-slate-700'} hover:bg-brand-50">
                ${
                    k.foto
                        ? `<img src="${k.foto}" alt="" loading="lazy" class="size-9 shrink-0 rounded-lg border border-slate-100 bg-white object-contain">`
                        : '<span class="grid size-9 shrink-0 place-items-center rounded-lg bg-slate-100 text-xs text-slate-400">—</span>'
                }
                <span class="min-w-0 flex-1 truncate text-sm">${escapeHtml(k.nama)}</span>
                <span class="shrink-0 text-xs text-slate-400">${k.satuan.length} satuan</span>
            </li>`,
            )
            .join('');
        const act = list.querySelector(`[data-index="${active}"]`);
        if (act) {
            act.scrollIntoView({ block: 'nearest' });
            search.setAttribute('aria-activedescendant', act.id);
        }
    };

    const open = () => {
        list.classList.remove('hidden');
        search.setAttribute('aria-expanded', 'true');
        renderList();
    };
    const close = () => {
        list.classList.add('hidden');
        search.setAttribute('aria-expanded', 'false');
        active = -1;
        search.value = selected ? selected.nama : '';
    };

    const doFilter = () => {
        const q = normalize(search.value);
        filtered = q ? data.filter((k) => normalize(k.nama).includes(q)) : data;
        active = filtered.length ? 0 : -1;
        open();
    };

    const choose = (k) => {
        selected = k;
        hiddenKomoditas.value = k.id;
        filtered = data;
        close();
        fillSatuan();
        renderPreview();
        hideError();
        volume.focus();
        volume.select();
    };

    search.addEventListener('focus', () => {
        search.select();
        filtered = data;
        active = selected ? data.indexOf(selected) : -1;
        open();
    });
    search.addEventListener('input', doFilter);
    search.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (list.classList.contains('hidden')) return open();
            active = Math.min(active + 1, filtered.length - 1);
            renderList();
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            active = Math.max(active - 1, 0);
            renderList();
        } else if (e.key === 'Enter') {
            if (!list.classList.contains('hidden') && filtered[active]) {
                e.preventDefault();
                choose(filtered[active]);
            }
        } else if (e.key === 'Escape') {
            close();
        }
    });
    list.addEventListener('mousedown', (e) => {
        const li = e.target.closest('[data-index]');
        if (li) {
            e.preventDefault();
            choose(filtered[+li.dataset.index]);
        }
    });
    toggle.addEventListener('click', () => {
        if (list.classList.contains('hidden')) search.focus();
        else close();
    });
    document.addEventListener('click', (e) => {
        if (!combo.contains(e.target)) close();
    });

    // ---------- Satuan lokal ----------
    const fillSatuan = () => {
        satuan.innerHTML = '<option value="">— Pilih satuan lokal —</option>';
        if (!selected) {
            satuan.disabled = true;
            satuanHint.textContent = 'Pilih komoditas terlebih dahulu.';
            return;
        }
        selected.satuan.forEach((s) => {
            const o = new Option(s.nama, s.id);
            satuan.add(o);
        });
        satuan.disabled = false;
        if (selected.satuan.length === 1) satuan.selectedIndex = 1;
        updateHint();
        renderChips();
    };

    const currentSatuan = () => selected?.satuan.find((s) => String(s.id) === satuan.value);

    const updateHint = () => {
        const s = currentSatuan();
        satuanHint.textContent = s
            ? `1 ${s.nama} = ${fmt(s.berat)} ${s.satuan_standar}`
            : `${selected.satuan.length} pilihan satuan untuk ${selected.nama}.`;
    };
    const renderChips = () => {
        if (!selected || selected.satuan.length < 2) {
            chips.classList.add('hidden');
            chips.classList.remove('flex');
            return;
        }
        chips.classList.remove('hidden');
        chips.classList.add('flex');
        chips.innerHTML = selected.satuan
            .map((s) => {
                const on = String(s.id) === satuan.value;
                return `<button type="button" data-chip="${s.id}" class="rounded-full px-3.5 py-1.5 text-sm font-semibold ring-1 transition ${
                    on ? 'bg-brand-600 text-white ring-brand-600 shadow-sm' : 'bg-white text-slate-600 ring-slate-300 hover:ring-brand-400 hover:text-brand-700'
                }">${escapeHtml(s.nama)} <span class="font-normal opacity-70">· ${fmt(s.berat)} ${escapeHtml(s.satuan_standar)}</span></button>`;
            })
            .join('');
    };
    chips.addEventListener('click', (e) => {
        const b = e.target.closest('[data-chip]');
        if (!b) return;
        satuan.value = b.dataset.chip;
        satuan.dispatchEvent(new Event('change'));
    });

    satuan.addEventListener('change', () => {
        renderChips();
        updateHint();
        hideError();
    });

    // ---------- Volume stepper ----------
    root.querySelectorAll('[data-step]').forEach((btn) =>
        btn.addEventListener('click', () => {
            const v = parseFloat(volume.value) || 0;
            volume.value = Math.max(1, Math.round(v) + Number(btn.dataset.step));
        }),
    );

    // ---------- Output ----------
    const renderPreview = () => {
        const can = !!selected?.foto;
        zoomBtn.disabled = !can;
        zoomHint.classList.toggle('hidden', !can);
        zoomHint.classList.toggle('inline-flex', can);
        preview.innerHTML = selected?.foto
            ? `<img src="${selected.foto}" alt="${escapeHtml(selected.nama)}" class="animate-fade h-full w-full object-contain">`
            : `<div class="grid h-full place-items-center bg-slate-50 p-6 text-center">
                   <div>
                     <svg class="mx-auto size-12 text-brand-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.16-5.16a2.25 2.25 0 0 1 3.18 0l5.16 5.16m-1.5-1.5 1.41-1.41a2.25 2.25 0 0 1 3.18 0l2.91 2.91M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75A1.5 1.5 0 0 0 2.25 4.5v15A1.5 1.5 0 0 0 3.75 21Zm10.5-11.25h.008v.008h-.008V9.75Z"/></svg>
                     <p class="mt-2 text-sm font-medium text-brand-700/70">${selected ? 'Foto belum tersedia' : 'Pilih komoditas untuk melihat fotonya'}</p>
                   </div>
               </div>`;
    };

    const showError = (msg) => {
        errorBox.textContent = msg;
        errorBox.classList.remove('hidden');
    };
    const hideError = () => errorBox.classList.add('hidden');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        hideError();

        if (!selected) return showError('Silakan pilih komoditas.'), search.focus();
        if (!(parseFloat(volume.value) > 0)) return showError('Volume harus lebih dari 0.'), volume.focus();
        if (!satuan.value) return showError('Silakan pilih satuan lokal.'), satuan.focus();

        submit.disabled = true;
        submit.dataset.label ??= submit.innerHTML;
        submit.innerHTML = 'Menghitung…';

        try {
            const res = await window.axios.post(form.action, new FormData(form));
            const r = res.data;
            output.innerHTML = `
                <div class="animate-pop">
                    <p class="text-sm font-medium text-brand-100">Berat satuan standar</p>
                    <p class="mt-1 text-5xl font-extrabold tracking-tight sm:text-6xl"><span data-count>0</span>
                        <span class="text-2xl font-bold text-accent-300">${escapeHtml(r.satuan_standar)}</span></p>
                    ${r.hasil_kg ? `<p class="mt-1 text-sm text-brand-100">≈ ${escapeHtml(r.hasil_kg)}</p>` : ''}
                    <dl class="mt-5 grid grid-cols-2 gap-3 text-sm">
                        <div class="rounded-xl bg-white/10 p-3 ring-1 ring-white/15"><dt class="text-brand-100">Komoditas</dt><dd class="font-bold">${escapeHtml(r.komoditas)}</dd></div>
                        <div class="rounded-xl bg-white/10 p-3 ring-1 ring-white/15"><dt class="text-brand-100">Volume</dt><dd class="font-bold">${r.volume} ${escapeHtml(r.satuan_lokal)}</dd></div>
                    </dl>
                    <p class="mt-3 rounded-xl bg-white/10 px-4 py-2.5 text-sm ring-1 ring-white/15">
                        ${r.volume} × ${r.berat_satuan} ${escapeHtml(r.satuan_standar)} = <strong class="text-accent-300">${r.hasil} ${escapeHtml(r.satuan_standar)}</strong>
                    </p>
                </div>`;
            countUp(output.querySelector('[data-count]'), r.hasil);
            output.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } catch (err) {
            const errors = err.response?.data?.errors;
            if (errors) showError(Object.values(errors).flat()[0]);
            else if (err.response?.status === 429) showError('Terlalu banyak permintaan. Tunggu sebentar lalu coba lagi.');
            else showError('Terjadi kesalahan. Silakan coba lagi.');
        } finally {
            submit.disabled = false;
            submit.innerHTML = submit.dataset.label;
        }
    });

    // Animasi angka hasil (target dalam format id-ID, mis. "1.665" atau "232,5")
    function countUp(el, target) {
        const value = parseFloat(String(target).replace(/\./g, '').replace(',', '.'));
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !isFinite(value)) {
            el.textContent = target;
            return;
        }
        const t0 = performance.now();
        const dur = 700;
        const tick = (t) => {
            const p = Math.min(1, (t - t0) / dur);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = p < 1 ? fmt(Math.round(value * eased)) : target;
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }

    // ---------- Lightbox foto layar penuh ----------
    const lb = root.querySelector('[data-lightbox]');
    const lbImg = lb.querySelector('[data-lightbox-img]');
    const lbTitle = lb.querySelector('[data-lightbox-title]');
    const lbSpinner = lb.querySelector('[data-lightbox-spinner]');
    const lbClose = lb.querySelector('[data-lightbox-close]');

    const openLightbox = () => {
        if (!selected?.foto) return;
        lbTitle.textContent = selected.nama;
        lbImg.alt = selected.nama;
        lbImg.classList.add('opacity-0');
        lbSpinner.classList.remove('hidden');
        lbImg.onload = () => {
            lbImg.classList.remove('opacity-0');
            lbSpinner.classList.add('hidden');
        };
        lbImg.onerror = () => {
            if (lbImg.src !== selected.foto) lbImg.src = selected.foto; // cadangan: foto biasa
        };
        lbImg.src = selected.foto_full || selected.foto;
        lb.classList.remove('hidden');
        lb.classList.add('flex');
        document.body.style.overflow = 'hidden';
        lbClose.focus();
    };
    const closeLightbox = () => {
        lb.classList.add('hidden');
        lb.classList.remove('flex');
        document.body.style.overflow = '';
        zoomBtn.focus({ preventScroll: true });
    };
    zoomBtn.addEventListener('click', openLightbox);
    lbClose.addEventListener('click', closeLightbox);
    lb.querySelector('[data-lightbox-stage]').addEventListener('click', (e) => {
        if (e.target !== lbImg) closeLightbox();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !lb.classList.contains('hidden')) closeLightbox();
    });

    // ---------- Ticker contoh konversi di hero ----------
    const ticker = root.querySelector('[data-ticker]');
    const contoh = data.flatMap((k) => k.satuan.map((s) => `1 ${s.nama} ${k.nama} = ${fmt(s.berat)} ${s.satuan_standar}`));
    if (ticker && contoh.length && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        setInterval(() => {
            ticker.style.opacity = '0';
            setTimeout(() => {
                ticker.textContent = contoh[Math.floor(Math.random() * contoh.length)];
                ticker.style.opacity = '1';
            }, 300);
        }, 2800);
    }

    // Pulihkan pilihan bila halaman dimuat ulang dengan old input
    const initial = data.find((k) => String(k.id) === hiddenKomoditas.value);
    if (initial) {
        const oldSatuan = satuan.dataset.old;
        selected = initial;
        search.value = initial.nama;
        fillSatuan();
        if (oldSatuan) satuan.value = oldSatuan;
        updateHint();
    }
    renderPreview();
}
