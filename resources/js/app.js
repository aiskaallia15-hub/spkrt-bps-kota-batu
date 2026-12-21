import './bootstrap';
import { initKonversi } from './konversi';
import { initKomoditasForm } from './komoditas-form';
import { initLogin } from './login';

document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('konversi-app');
    if (el) initKonversi(el);

    const formKomoditas = document.getElementById('form-komoditas');
    if (formKomoditas) initKomoditasForm(formKomoditas);

    const formLogin = document.getElementById('form-login');
    if (formLogin) initLogin(formLogin);

    // Konfirmasi sebelum hapus
    const dialog = document.getElementById('dialog-konfirmasi');
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            dialog.querySelector('#dialog-judul').textContent = form.dataset.confirm;
            dialog.returnValue = '';
            dialog.onclose = () => dialog.returnValue === 'ya' && form.submit();
            dialog.showModal();
        });
    });
});
