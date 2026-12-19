// assets/js/artikel-api.js: mengakses REST API artikel dengan Fetch
(function () {
    'use strict';

    const app = document.getElementById('artikel-app');
    if (!app) {
        return;
    }

    const apiUrl = app.dataset.api;
    const csrf = app.dataset.csrf;
    const daftar = document.getElementById('daftar-artikel');
    const form = document.getElementById('form-artikel');
    const pesan = document.getElementById('pesan-api');
    const tombolSimpan = document.getElementById('tombol-simpan');
    const tombolBatal = document.getElementById('tombol-batal');
    let idEdit = null; // null = mode tambah, angka = mode ubah (PUT)

    /* ---------- Fungsi bantu ---------- */

    // Membuat elemen dengan textContent (aman dari XSS, tidak memakai innerHTML)
    function el(tag, teks, kelas) {
        const node = document.createElement(tag);
        if (teks !== undefined && teks !== null) {
            node.textContent = teks;
        }
        if (kelas) {
            node.className = kelas;
        }
        return node;
    }

    function tampilPesan(teks, tipe) {
        pesan.textContent = teks;
        pesan.className = 'alert ' + (tipe || '');
        pesan.hidden = (teks === '');
    }

    // Opsi fetch untuk request yang mengubah data (membawa token CSRF)
    function opsiTulis(method, payload) {
        const opsi = {
            method: method,
            headers: { 'Accept': 'application/json', 'X-CSRF-Token': csrf }
        };
        if (payload !== undefined) {
            opsi.headers['Content-Type'] = 'application/json';
            opsi.body = JSON.stringify(payload);
        }
        return opsi;
    }

    // Memanggil API, memeriksa response.ok, lalu mengurai JSON
    async function panggilApi(url, opsi) {
        const response = await fetch(url, Object.assign({
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json' }
        }, opsi));

        let hasil = null;
        try {
            hasil = await response.json();
        } catch (e) {
            hasil = null; // respons bukan JSON
        }

        if (!response.ok || !hasil || !hasil.success) {
            let teks = (hasil && hasil.message) ? hasil.message : 'HTTP ' + response.status;
            if (hasil && Array.isArray(hasil.errors) && hasil.errors.length > 0) {
                teks += ' ' + hasil.errors.join(' ');
            }
            throw new Error(teks);
        }
        return hasil;
    }

    /* ---------- Menampilkan data (GET) ---------- */

    function buatItem(artikel) {
        const item = el('article', null, 'artikel');
        item.append(el('h3', artikel.judul));

        const meta = el('p', null, 'meta');
        meta.append(artikel.kategori + ' \u00b7 ' + (artikel.penulis || 'Tidak diketahui') + ' ');
        meta.append(el('span', artikel.status, 'badge' + (artikel.status === 'publish' ? ' ok' : '')));
        item.append(meta);

        item.append(el('p', artikel.isi, 'isi'));

        if (artikel.tag.length > 0) {
            const tags = el('p');
            artikel.tag.forEach(function (t) {
                tags.append(el('span', t, 'tag'), ' ');
            });
            item.append(tags);
        }

        if (artikel.dapat_dikelola) {
            const aksi = el('div', null, 'aksi');
            const ubah = el('button', 'Ubah', 'ubah');
            const hapus = el('button', 'Hapus', 'hapus');
            ubah.type = 'button';
            hapus.type = 'button';
            ubah.addEventListener('click', function () { mulaiEdit(artikel); });
            hapus.addEventListener('click', function () { hapusArtikel(artikel); });
            aksi.append(ubah, hapus);
            item.append(aksi);
        }
        return item;
    }

    async function loadArtikel() {
        daftar.textContent = 'Memuat data...'; // loading state
        try {
            const hasil = await panggilApi(apiUrl);
            daftar.replaceChildren();

            if (hasil.data.length === 0) {
                daftar.textContent = 'Belum ada artikel.'; // empty state
                return;
            }
            hasil.data.forEach(function (artikel) {
                daftar.appendChild(buatItem(artikel));
            });
        } catch (error) {
            daftar.textContent = 'Gagal memuat data: ' + error.message; // error state
            console.error(error);
        }
    }

    /* ---------- Form: tambah (POST) dan ubah (PUT) ---------- */

    function resetForm() {
        form.reset();
        idEdit = null;
        tombolSimpan.textContent = 'Simpan Artikel';
        tombolBatal.hidden = true;
    }

    function mulaiEdit(artikel) {
        idEdit = artikel.id;
        form.elements['judul'].value = artikel.judul;
        form.elements['kategori'].value = artikel.kategori;
        form.elements['status'].value = artikel.status;
        form.elements['isi'].value = artikel.isi;
        form.querySelectorAll('input[name="tag"]').forEach(function (c) {
            c.checked = artikel.tag.indexOf(c.value) !== -1;
        });
        tombolSimpan.textContent = 'Simpan Perubahan';
        tombolBatal.hidden = false;
        tampilPesan('Mengubah artikel #' + artikel.id, 'info');
        form.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        const payload = {
            judul: form.elements['judul'].value.trim(),
            kategori: form.elements['kategori'].value,
            status: form.elements['status'].value,
            tag: Array.from(form.querySelectorAll('input[name="tag"]:checked'))
                .map(function (c) { return c.value; }),
            isi: form.elements['isi'].value.trim()
        };

        const ubah = (idEdit !== null);
        const url = ubah ? apiUrl + '?id=' + encodeURIComponent(idEdit) : apiUrl;

        tampilPesan('Mengirim data...', 'info');
        tombolSimpan.disabled = true;

        try {
            const hasil = await panggilApi(url, opsiTulis(ubah ? 'PUT' : 'POST', payload));
            tampilPesan(hasil.message, 'success');
            resetForm();
            await loadArtikel(); // daftar diperbarui tanpa reload halaman
        } catch (error) {
            tampilPesan('Gagal: ' + error.message, 'error');
        } finally {
            tombolSimpan.disabled = false;
        }
    });

    tombolBatal.addEventListener('click', function () {
        resetForm();
        tampilPesan('', '');
    });

    /* ---------- Menghapus (DELETE) ---------- */

    async function hapusArtikel(artikel) {
        if (!window.confirm('Hapus artikel "' + artikel.judul + '"?')) {
            return;
        }
        tampilPesan('Menghapus data...', 'info');
        try {
            const hasil = await panggilApi(
                apiUrl + '?id=' + encodeURIComponent(artikel.id),
                opsiTulis('DELETE')
            );
            tampilPesan(hasil.message, 'success');
            if (idEdit === artikel.id) {
                resetForm();
            }
            await loadArtikel();
        } catch (error) {
            tampilPesan('Gagal: ' + error.message, 'error');
        }
    }

    // Tersedia global agar dapat dipanggil dari Console saat pengujian
    window.loadArtikel = loadArtikel;
    document.addEventListener('DOMContentLoaded', loadArtikel);
})();
