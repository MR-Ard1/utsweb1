/* ==========================================================
   auth.js - dipakai oleh login.php, register.php, dan dashboard.php
   Pola yang sama untuk login & daftar:
     baca form -> validasi dengan if -> fetch ke auth.php -> baca jawaban
   ========================================================== */

// Alamat endpoint, dihitung dari folder view/
const URL_AUTH = '../backend/auth.php';
const POLA_EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

/* ---------------- fungsi bantu ---------------- */

function tandaiError(input, pesan) {
  input.classList.add('is-invalid');
  const wadah = input.closest('.input-group') || input.parentElement;
  const kotak = wadah.querySelector('.invalid-feedback');
  if (kotak) kotak.textContent = pesan;
}

function bersihkanError(form) {
  form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
  const banner = document.getElementById('bannerError');
  banner.classList.remove('tampil');
  banner.textContent = '';
}

function tampilkanBanner(pesan) {
  const banner = document.getElementById('bannerError');
  banner.textContent = pesan;
  banner.classList.add('tampil');
}

// Ubah teks tombol saat menunggu server; simpan teks aslinya agar bisa dikembalikan
function setLoading(tombol, sedangMuat) {
  if (!tombol.dataset.teksAsli) tombol.dataset.teksAsli = tombol.textContent;
  tombol.disabled = sedangMuat;
  tombol.textContent = sedangMuat ? 'Memproses...' : tombol.dataset.teksAsli;
}

// Kirim data ke auth.php dan kembalikan jawaban dalam bentuk objek
async function kirimKeServer(aksi, data) {
  const respon = await fetch(URL_AUTH + '?aksi=' + aksi, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  });
  return await respon.json();
}

const PESAN_SERVER_MATI =
  'Tidak dapat terhubung ke server. Pastikan server PHP dan database sudah menyala.';

/* ---------------- validasi (percabangan if) ---------------- */

function validasiLogin(email, password, inputEmail, inputPassword) {
  let valid = true;

  if (email === '') {
    tandaiError(inputEmail, 'Email wajib diisi.');
    valid = false;
  } else if (!POLA_EMAIL.test(email)) {
    tandaiError(inputEmail, 'Format email belum benar, contoh: nama@piguraku.id');
    valid = false;
  }

  if (password === '') {
    tandaiError(inputPassword, 'Kata sandi wajib diisi.');
    valid = false;
  } else if (password.length < 6) {
    tandaiError(inputPassword, 'Kata sandi minimal 6 karakter.');
    valid = false;
  }

  return valid;
}

function validasiDaftar(f) {
  let valid = true;

  if (f.nama.value.trim() === '') {
    tandaiError(f.nama, 'Nama wajib diisi.');
    valid = false;
  } else if (f.nama.value.trim().length < 3) {
    tandaiError(f.nama, 'Nama minimal 3 karakter.');
    valid = false;
  }

  if (f.email.value.trim() === '') {
    tandaiError(f.email, 'Email wajib diisi.');
    valid = false;
  } else if (!POLA_EMAIL.test(f.email.value.trim())) {
    tandaiError(f.email, 'Format email belum benar, contoh: nama@piguraku.id');
    valid = false;
  }

  if (f.password.value === '') {
    tandaiError(f.password, 'Kata sandi wajib diisi.');
    valid = false;
  } else if (f.password.value.length < 6) {
    tandaiError(f.password, 'Kata sandi minimal 6 karakter.');
    valid = false;
  }

  if (f.konfirmasi.value === '') {
    tandaiError(f.konfirmasi, 'Ulangi kata sandi.');
    valid = false;
  } else if (f.konfirmasi.value !== f.password.value) {
    tandaiError(f.konfirmasi, 'Konfirmasi kata sandi tidak sama.');
    valid = false;
  }

  return valid;
}

/* ---------------- dijalankan setelah halaman siap ---------------- */

document.addEventListener('DOMContentLoaded', () => {

  // ----- tombol tampil/sembunyi kata sandi (login & daftar) -----
  document.querySelectorAll('.tombol-lihat').forEach(tombol => {
    tombol.addEventListener('click', () => {
      const input = document.getElementById(tombol.dataset.target);
      const tersembunyi = input.type === 'password';
      input.type = tersembunyi ? 'text' : 'password';
      tombol.querySelector('i').className = tersembunyi ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
  });

  // ----- halaman LOGIN -----
  const formLogin = document.getElementById('formLogin');
  if (formLogin) {
    const inputEmail    = document.getElementById('email');
    const inputPassword = document.getElementById('password');
    const tombolMasuk   = document.getElementById('tombolMasuk');

    formLogin.addEventListener('submit', async (e) => {
      e.preventDefault();
      bersihkanError(formLogin);

      const email    = inputEmail.value.trim();
      const password = inputPassword.value;

      if (!validasiLogin(email, password, inputEmail, inputPassword)) {
        return;                                   // gagal validasi: server tidak dihubungi
      }

      setLoading(tombolMasuk, true);
      try {
        const hasil = await kirimKeServer('login', { email, password });

        if (hasil.sukses) {
          window.location.href = (hasil.role === 'customer') ? 'index.php' : 'dashboard.php';
        } else {
          tampilkanBanner(hasil.pesan);
        }
      } catch (err) {
        tampilkanBanner(PESAN_SERVER_MATI);
      }
      setLoading(tombolMasuk, false);
    });
  }

  // ----- halaman REGISTRASI -----
  const formDaftar = document.getElementById('formDaftar');
  if (formDaftar) {
    const tombolDaftar = document.getElementById('tombolDaftar');

    formDaftar.addEventListener('submit', async (e) => {
      e.preventDefault();
      bersihkanError(formDaftar);

      const f = {
        nama:       document.getElementById('nama'),
        email:      document.getElementById('email'),
        password:   document.getElementById('password'),
        konfirmasi: document.getElementById('konfirmasi')
      };

      if (!validasiDaftar(f)) {
        return;
      }

      setLoading(tombolDaftar, true);
      try {
        const hasil = await kirimKeServer('daftar', {
          nama:       f.nama.value.trim(),
          email:      f.email.value.trim(),
          password:   f.password.value,
          konfirmasi: f.konfirmasi.value,
        });

        if (hasil.sukses) {
          window.location.href = 'login.php?daftar=berhasil';
        } else if (hasil.kolom && f[hasil.kolom]) {
          tandaiError(f[hasil.kolom], hasil.pesan);   // mis. "Email sudah terdaftar."
        } else {
          tampilkanBanner(hasil.pesan);
        }
      } catch (err) {
        tampilkanBanner(PESAN_SERVER_MATI);
      }
      setLoading(tombolDaftar, false);
    });
  }

  // ----- tombol KELUAR (navbar dashboard) -----
  const tombolKeluar = document.getElementById('tombolKeluar');
  if (tombolKeluar) {
    tombolKeluar.addEventListener('click', async (e) => {
      e.preventDefault();
      try {
        await kirimKeServer('keluar', {});
      } catch (err) { /* abaikan, tetap arahkan ke login */ }
      window.location.href = 'login.php';
    });
  }
});