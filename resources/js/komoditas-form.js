const MAKS_FOTO = 5 * 1024 * 1024;
const TIPE_FOTO = ['image/jpeg', 'image/png', 'image/webp'];

const fmt = (n) => Number(n).toLocaleString('id-ID', { maximumFractionDigits: 3 });

/** Form tambah/ubah komoditas: baris satuan, unggah foto, dan pratinjau langsung. */
export function initKomoditasForm(form) {
    const $ = (s) => form.querySelector(s);
    const daftar = $('#daftar-satuan');
    const template = document.getElementById('template-satuan');
    const nama = $('#nama');
    const aktif = $('[data-aktif]');
    const inputFoto = $('#foto');
    const dropzone = $('[data-dropzone]');
    const errorFoto = $('[data-foto-error]');
    const batalFoto = $('[data-foto-batal]');
    const hapusFoto = $('[name=hapus_foto]');
    const gambar = $('[data-pratinjau-foto]');
    const kosong = $('[data-pratinjau-kosong]');
    const fotoLama = gambar.dataset.lama;
    let urlBaru = null;
    let nomor = Date.now();

    // ---------- Pratinjau ----------
    const perbarui = () => {
        $('[data-pratinjau-nama]').textContent = nama.value.trim() || 'Nama komoditas';

        const chips = [...daftar.children].flatMap((row) => {
            const [n, b, s] = ['nama', 'berat', 'satuan_standar'].map((k) => row.querySelector(`[name$="[${k}]"]`).value.trim());
            if (!n || !(Number(b) > 0)) return [];
            const el = document.createElement('span');
            el.className = 'rounded-lg bg-white/15 px-2.5 py-1.5 text-xs font-semibold ring-1 ring-white/20';
            el.textContent = `1 ${n} = ${fmt(b)} ${s}`;
            return [el];
        });
        if (!chips.length) {
            const el = document.createElement('span');
            el.className = 'text-xs text-brand-100';
            el.textContent = 'Satuan dan berat akan muncul di sini.';
            chips.push(el);
        }
        $('[data-pratinjau-satuan]').replaceChildren(...chips);

        const status = $('[data-pratinjau-status]');
        status.textContent = aktif.checked ? 'Tampil' : 'Disembunyikan';
        status.classList.toggle('bg-emerald-600', aktif.checked);
        status.classList.toggle('bg-slate-600', !aktif.checked);

        const src = urlBaru || (hapusFoto?.checked ? '' : fotoLama);
        if (src) gambar.src = src;
        gambar.classList.toggle('hidden', !src);
        kosong.classList.toggle('hidden', Boolean(src));

        daftar.querySelectorAll('.hapus-satuan').forEach((b) => (b.disabled = daftar.children.length === 1));
    };

    // ---------- Satuan lokal ----------
    $('#tambah-satuan').addEventListener('click', () => {
        daftar.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__i__', nomor++));
        daftar.lastElementChild.classList.add('animate-pop');
        daftar.lastElementChild.querySelector('input:not([type=hidden])').focus();
        perbarui();
    });
    daftar.addEventListener('click', (e) => {
        if (!e.target.closest('.hapus-satuan') || daftar.children.length === 1) return;
        e.target.closest('.satuan-row').remove();
        perbarui();
    });

    // ---------- Foto ----------
    const pilihFoto = () => {
        const file = inputFoto.files[0];
        if (urlBaru) URL.revokeObjectURL(urlBaru);
        urlBaru = null;

        let pesan = '';
        if (file && !TIPE_FOTO.includes(file.type)) pesan = 'Format foto harus JPG, PNG, atau WebP.';
        else if (file && file.size > MAKS_FOTO) pesan = 'Ukuran foto maksimal 5 MB.';

        if (pesan) inputFoto.value = '';
        else if (file) urlBaru = URL.createObjectURL(file);

        errorFoto.textContent = pesan;
        errorFoto.classList.toggle('hidden', !pesan);
        $('[data-foto-nama]').textContent = urlBaru ? file.name : 'Klik untuk pilih foto';
        batalFoto.classList.toggle('hidden', !urlBaru);
        perbarui();
    };
    inputFoto.addEventListener('change', pilihFoto);
    batalFoto.addEventListener('click', () => {
        inputFoto.value = '';
        pilihFoto();
    });

    const sorot = (aktifkan) => dropzone.classList.toggle('dropzone-aktif', aktifkan);
    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        sorot(true);
    });
    dropzone.addEventListener('dragleave', () => sorot(false));
    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        sorot(false);
        if (!e.dataTransfer.files.length) return;
        const satu = new DataTransfer();
        satu.items.add(e.dataTransfer.files[0]);
        inputFoto.files = satu.files;
        pilihFoto();
    });

    form.addEventListener('input', perbarui);
    form.addEventListener('change', perbarui);
    perbarui();
}
