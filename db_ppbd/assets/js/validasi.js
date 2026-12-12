let modalKonfirmasiInstance = null;

document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('modalKonfirmasi');
    if (modalEl) {
        modalKonfirmasiInstance = new bootstrap.Modal(modalEl);
    }

    // Jika halaman dimuat ulang dengan nilai lama (misal setelah error server), perbarui indikator
    const namaInput = document.getElementById('nama_lengkap');
    const nisnInput = document.getElementById('nisn');
    const jurusanSelect = document.getElementById('jurusan');

    if (namaInput && namaInput.value.trim() !== '') {
        responInputNama(namaInput.value);
    }
    if (nisnInput && nisnInput.value.trim() !== '') {
        responKeyupNisn(nisnInput);
    }
    if (jurusanSelect && jurusanSelect.value !== '') {
        responChangeJurusan(jurusanSelect.value);
    }
});

/**
 * EVENT 1: oninput
 * Memberikan umpan balik langsung saat pengguna mengetikkan Nama Lengkap
 */
function responInputNama(nilai) {
    const feedback = document.getElementById('feedbackNama');
    const inputEl = document.getElementById('nama_lengkap');
    const namaBersih = nilai.trim();

    if (namaBersih.length === 0) {
        feedback.innerHTML = '<span class="text-danger">Nama lengkap wajib diisi.</span>';
        inputEl.classList.remove('is-valid');
        inputEl.classList.add('is-invalid');
    } else if (namaBersih.length < 3) {
        feedback.innerHTML = '<span class="text-warning">Nama terlalu pendek (' + namaBersih.length + ' karakter).</span>';
        inputEl.classList.remove('is-valid', 'is-invalid');
    } else {
        feedback.innerHTML = '<span class="text-success">&#10003; Format nama valid (' + namaBersih.length + ' karakter).</span>';
        inputEl.classList.remove('is-invalid');
        inputEl.classList.add('is-valid');
    }
}

/**
 * EVENT 2: onkeyup
 * Memfilter karakter non-angka dan menghitung digit NISN secara langsung saat tombol keyboard dilepas
 */
function responKeyupNisn(inputEl) {
    const nilaiAwal = inputEl.value;
    const hanyaAngka = nilaiAwal.replace(/[^0-9]/g, '');
    const feedback = document.getElementById('feedbackNisn');

    let peringatanKarakter = '';
    if (nilaiAwal !== hanyaAngka) {
        inputEl.value = hanyaAngka;
        peringatanKarakter = ' <span class="text-danger">(Karakter non-angka otomatis dihapus!)</span>';
    }

    const panjang = inputEl.value.length;
    if (panjang === 10) {
        feedback.innerHTML = '<span class="text-success fw-semibold">&#10003; NISN lengkap: 10 / 10 digit.</span>' + peringatanKarakter;
        inputEl.classList.remove('is-invalid');
        inputEl.classList.add('is-valid');
    } else {
        feedback.innerHTML = '<span class="text-primary">Jumlah digit: <strong>' + panjang + ' / 10 digit</strong> (harus tepat 10 digit).</span>' + peringatanKarakter;
        inputEl.classList.remove('is-valid');
    }
}

/**
 * EVENT 2b: onkeyup pada Nomor HP
 * Memastikan hanya angka yang masuk saat tombol keyboard dilepas
 */
function responKeyupHp(inputEl) {
    const nilaiAwal = inputEl.value;
    const hanyaAngka = nilaiAwal.replace(/[^0-9]/g, '');
    const feedback = document.getElementById('feedbackHp');

    if (nilaiAwal !== hanyaAngka) {
        inputEl.value = hanyaAngka;
        feedback.innerHTML = '<span class="text-danger">Nomor HP hanya boleh berisi angka!</span>';
        return;
    }

    const panjang = inputEl.value.length;
    if (panjang >= 10 && panjang <= 15) {
        feedback.innerHTML = '<span class="text-success">&#10003; Format Nomor HP sesuai (' + panjang + ' digit).</span>';
        inputEl.classList.remove('is-invalid');
        inputEl.classList.add('is-valid');
    } else {
        feedback.innerHTML = 'Masukkan 10–15 digit angka nomor aktif (' + panjang + ' digit).';
        inputEl.classList.remove('is-valid');
    }
}

/**
 * EVENT 3: onchange
 * Mendeteksi perubahan pilihan dropdown jurusan (RPL / TKJ) dan menampilkan deskripsi dinamis
 */
function responChangeJurusan(jurusan) {
    const box = document.getElementById('infoJurusanBox');
    const judul = document.getElementById('judulInfoJurusan');
    const deskripsi = document.getElementById('deskripsiInfoJurusan');

    if (jurusan === 'RPL') {
        box.classList.remove('d-none');
        judul.textContent = 'Jurusan Terpilih: Rekayasa Perangkat Lunak (RPL)';
        deskripsi.textContent = 'Fokus kompetensi pada pemrograman web, aplikasi mobile, perancangan database MySQL, dan pengembangan perangkat lunak.';
    } else if (jurusan === 'TKJ') {
        box.classList.remove('d-none');
        judul.textContent = 'Jurusan Terpilih: Teknik Komputer dan Jaringan (TKJ)';
        deskripsi.textContent = 'Fokus kompetensi pada konfigurasi jaringan komputer, administrasi server, fiber optik, dan keamanan infrastruktur IT.';
    } else {
        box.classList.add('d-none');
    }
}

/**
 * EVENT 4: onsubmit
 * Validasi kelengkapan & format 9 field sebelum menampilkan Bootstrap Modal Konfirmasi
 */
function validasiDanTampilkanModal(event) {
    event.preventDefault();

    const nama         = document.getElementById('nama_lengkap').value.trim();
    const nisn         = document.getElementById('nisn').value.trim();
    const tempatLahir  = document.getElementById('tempat_lahir').value.trim();
    const tanggalLahir = document.getElementById('tanggal_lahir').value.trim();
    const jkEl         = document.querySelector('input[name="jenis_kelamin"]:checked');
    const asalSekolah  = document.getElementById('asal_sekolah').value.trim();
    const noHp         = document.getElementById('no_hp').value.trim();
    const jurusan      = document.getElementById('jurusan').value.trim();
    const alamat       = document.getElementById('alamat').value.trim();

    const daftarError = [];

    if (nama === '') {
        daftarError.push('Nama lengkap tidak boleh kosong.');
    }
    if (!/^\d{10}$/.test(nisn)) {
        daftarError.push('NISN wajib terdiri dari tepat 10 digit angka.');
    }
    if (tempatLahir === '') {
        daftarError.push('Tempat lahir tidak boleh kosong.');
    }
    if (tanggalLahir === '') {
        daftarError.push('Tanggal lahir wajib dipilih.');
    }
    if (!jkEl) {
        daftarError.push('Jenis kelamin wajib dipilih (Laki-laki atau Perempuan).');
    }
    if (asalSekolah === '') {
        daftarError.push('Asal sekolah tidak boleh kosong.');
    }
    if (!/^\d{10,15}$/.test(noHp)) {
        daftarError.push('Nomor HP wajib diisi dan hanya berisi 10–15 digit angka.');
    }
    if (jurusan !== 'RPL' && jurusan !== 'TKJ') {
        daftarError.push('Pilihan jurusan wajib dipilih (RPL atau TKJ).');
    }
    if (alamat === '') {
        daftarError.push('Alamat lengkap tidak boleh kosong.');
    }

    const alertBox = document.getElementById('alertValidasi');
    const listErrorEl = document.getElementById('daftarPesanError');

    // Cabang Flowchart: Apakah Data Valid? -> TIDAK -> Tampilkan Alert Error
    if (daftarError.length > 0) {
        listErrorEl.innerHTML = '';
        daftarError.forEach(function (pesan) {
            const li = document.createElement('li');
            li.textContent = pesan;
            listErrorEl.appendChild(li);
        });
        alertBox.classList.remove('d-none');
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return false;
    }

    // Cabang Flowchart: Apakah Data Valid? -> YA -> Tampilkan Ringkasan Data (Bootstrap Modal)
    alertBox.classList.add('d-none');

    document.getElementById('konf_nama').textContent    = nama;
    document.getElementById('konf_nisn').textContent    = nisn;
    document.getElementById('konf_ttl').textContent     = tempatLahir + ', ' + tanggalLahir;
    document.getElementById('konf_jk').textContent      = jkEl.value;
    document.getElementById('konf_sekolah').textContent = asalSekolah;
    document.getElementById('konf_hp').textContent      = noHp;
    document.getElementById('konf_jurusan').textContent = jurusan === 'RPL'
        ? 'RPL (Rekayasa Perangkat Lunak)'
        : 'TKJ (Teknik Komputer dan Jaringan)';
    document.getElementById('konf_alamat').textContent  = alamat;

    if (modalKonfirmasiInstance) {
        modalKonfirmasiInstance.show();
    }
    return false;
}

/**
 * EVENT 5: onclick (Cabang Modal: TIDAK / Perbaiki)
 * Menutup modal dan mengarahkan fokus kembali ke formulir
 */
function perbaikiData() {
    document.getElementById('nama_lengkap').focus();
}

/**
 * EVENT 5: onclick (Cabang Modal: YA / Setuju Kirim)
 * Mengirimkan formulir secara resmi ke proses_daftar.php
 */
function setujuDanKirim() {
    const btnKirim = document.getElementById('btnKirimFinal');
    btnKirim.disabled = true;
    btnKirim.textContent = 'Menyimpan Data...';

    // Submit form langsung ke server PHP
    document.getElementById('formPendaftaran').submit();
}

/**
 * EVENT 5: onclick pada tombol Reset Formulir
 */
function resetUmpanBalik() {
    document.getElementById('alertValidasi').classList.add('d-none');
    document.getElementById('infoJurusanBox').classList.add('d-none');
    document.getElementById('feedbackNama').innerHTML = 'Ketik nama lengkap calon siswa (minimal 3 karakter).';
    document.getElementById('feedbackNisn').innerHTML = 'Jumlah digit: <strong>0 / 10 digit</strong> (hanya angka).';
    document.getElementById('feedbackHp').innerHTML = 'Masukkan 10–15 digit angka nomor aktif.';

    document.querySelectorAll('.form-control, .form-select').forEach(function (el) {
        el.classList.remove('is-valid', 'is-invalid');
    });
}