/** Halaman login: tombol lihat/sembunyikan password. */
export function initLogin(form) {
    const input = form.querySelector('#password');
    const btn = form.querySelector('[data-lihat-password]');

    btn.addEventListener('click', () => {
        const tampil = input.type === 'password';
        input.type = tampil ? 'text' : 'password';
        btn.setAttribute('aria-pressed', String(tampil));
        btn.textContent = tampil ? 'Sembunyikan' : 'Lihat';
        input.focus();
    });
}
