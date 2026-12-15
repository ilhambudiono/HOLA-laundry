<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Auth;

Auth::wajibLogin();
$user = Auth::user();
$isAdmin = Auth::isAdmin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard <?= ucfirst($user['role']) ?> – HOLA Laundry</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;600;800&display=swap">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="dashboard.php">
    <svg width="34" height="34" viewBox="0 0 34 34" aria-hidden="true"><rect x="3" y="3" width="28" height="28" rx="7" fill="var(--biru)"/><circle cx="17" cy="19" r="8" fill="none" stroke="#fff" stroke-width="2.5"/><path d="M11.5 19c2-2.5 3.5 2.5 5.5 0s3.5 2.5 5.5 0" fill="none" stroke="#fff" stroke-width="2"/><circle cx="9" cy="9" r="1.6" fill="var(--kuning)"/><circle cx="13" cy="9" r="1.6" fill="#fff"/></svg>
    <span>HOLA <small><?= htmlspecialchars($user['nama_lengkap']) ?> (<?= strtoupper($user['role']) ?>)</small></span>
  </a>
  <nav id="nav">
    <a href="index.html" target="_blank">Lihat Web Pelanggan</a>
    <button id="themeBtn" type="button">Mode gelap</button>
    <a href="logout.php" style="color:var(--karat);font-weight:600">Logout</a>
  </nav>
</header>

<main class="container">
  <!-- Ringkasan Statistik -->
  <div class="stat-grid" id="statBox"></div>

  <!-- Navigasi Tab -->
  <div class="tabs">
    <button class="tab-btn active" data-tab="tab-pesanan">Transaksi &amp; Pesanan</button>
    <?php if ($isAdmin): ?>
      <button class="tab-btn" data-tab="tab-layanan">Kelola Layanan &amp; Harga</button>
      <button class="tab-btn" data-tab="tab-admin">Akun Staff &amp; Ulasan</button>
    <?php endif; ?>
  </div>

  <!-- TAB 1: TRANSAKSI & PESANAN (KASIR & ADMIN) -->
  <section id="tab-pesanan" class="tab-panel">
    <div class="card" style="margin-bottom:20px">
      <h2>Input Pesanan Baru</h2>
      <form id="formPesananBaru">
        <div class="grid3">
          <div>
            <label for="pNama">Nama Pelanggan</label>
            <input id="pNama" required placeholder="Contoh: Rina K.">
          </div>
          <div>
            <label for="pLayanan">Jenis Layanan</label>
            <select id="pLayanan" required></select>
          </div>
          <div>
            <label for="pBerat">Berat Cucian (kg)</label>
            <input id="pBerat" type="number" step="0.1" min="0.5" value="1" required>
          </div>
        </div>
        <div class="row" style="align-items:center;justify-content:space-between;margin-top:14px">
          <div>
            <label style="display:inline-flex;align-items:center;gap:8px;margin:0;font-weight:400">
              <input type="checkbox" id="pLunas" style="width:auto"> Sudah Bayar (Lunas)
            </label>
            <p class="hint" style="margin:4px 0 0">Estimasi Total: <strong id="estimasiTotal">Rp0</strong></p>
          </div>
          <button class="btn" type="submit">+ Buat Pesanan &amp; Resi</button>
        </div>
        <div id="msgPesanan"></div>
      </form>
    </div>

    <div class="card">
      <h2>Daftar Semua Pesanan</h2>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Resi (4 Digit)</th>
              <th>Pelanggan</th>
              <th>Layanan &amp; Berat</th>
              <th>Total</th>
              <th>Progres Cucian</th>
              <th>Pembayaran</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tabelPesanan"></tbody>
        </table>
      </div>
    </div>
  </section>

  <?php if ($isAdmin): ?>
  <!-- TAB 2: KELOLA LAYANAN (KHUSUS ADMIN) -->
  <section id="tab-layanan" class="tab-panel" style="display:none">
    <div class="card" style="margin-bottom:20px">
      <h2>Tambah Layanan Baru</h2>
      <form id="formLayanan">
        <div class="grid3">
          <div>
            <label for="lNama">Nama Layanan</label>
            <input id="lNama" required placeholder="Contoh: Cuci Bedcover">
          </div>
          <div>
            <label for="lHarga">Harga per Kg (Rp)</label>
            <input id="lHarga" type="number" min="1000" step="500" required placeholder="15000">
          </div>
          <div>
            <label for="lEstimasi">Estimasi Selesai</label>
            <input id="lEstimasi" required placeholder="Contoh: 2 Hari">
          </div>
        </div>
        <button class="btn" type="submit" style="margin-top:14px">+ Simpan Layanan</button>
        <div id="msgLayanan"></div>
      </form>
    </div>

    <div class="card">
      <h2>Daftar Tarif Layanan</h2>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Nama Layanan</th><th>Harga / Kg</th><th>Estimasi</th><th>Aksi</th></tr>
          </thead>
          <tbody id="tabelLayanan"></tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- TAB 3: KELOLA AKUN & ULASAN (KHUSUS ADMIN) -->
  <section id="tab-admin" class="tab-panel" style="display:none">
    <div class="card" style="margin-bottom:20px">
      <h2>Tambah Akun Staff (Kasir / Admin)</h2>
      <form id="formUser">
        <div class="grid3">
          <div>
            <label for="uNama">Nama Lengkap</label>
            <input id="uNama" required placeholder="Contoh: Budi Kasir">
          </div>
          <div>
            <label for="uUser">Username</label>
            <input id="uUser" required placeholder="budi">
          </div>
          <div>
            <label for="uPass">Password</label>
            <input id="uPass" type="password" minlength="4" required placeholder="Min. 4 karakter">
          </div>
        </div>
        <div class="row" style="align-items:center;justify-content:space-between;margin-top:12px">
          <div style="width:200px">
            <label for="uRole" style="margin-top:0">Hak Akses (Role)</label>
            <select id="uRole"><option value="kasir">Kasir</option><option value="admin">Admin</option></select>
          </div>
          <button class="btn" type="submit">+ Tambah Akun</button>
        </div>
        <div id="msgUser"></div>
      </form>

      <div class="table-wrap" style="margin-top:16px">
        <table>
          <thead><tr><th>Nama Lengkap</th><th>Username</th><th>Role</th><th>Aksi</th></tr></thead>
          <tbody id="tabelUser"></tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <h2>Moderasi Ulasan Pelanggan</h2>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Resi</th><th>Pelanggan</th><th>Rating</th><th>Kategori</th><th>Komentar</th><th>Aksi</th></tr></thead>
          <tbody id="tabelUlasan"></tbody>
        </table>
      </div>
    </div>
  </section>
  <?php endif; ?>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
$(function () {
  const IS_ADMIN = <?= $isAdmin ? 'true' : 'false' ?>;
  const rp = n => 'Rp' + Number(n).toLocaleString('id-ID');
  let listLayanan = [];

  // Tema Terang/Gelap
  function setTheme(t){$('html').attr('data-theme',t);$('#themeBtn').text(t==='dark'?'Mode terang':'Mode gelap');localStorage.setItem('hola-theme',t);}
  setTheme(localStorage.getItem('hola-theme')||'light');
  $('#themeBtn').on('click',()=>setTheme($('html').attr('data-theme')==='dark'?'light':'dark'));

  // Navigasi Tab
  $('.tab-btn').on('click', function () {
    $('.tab-btn').removeClass('active');
    $(this).addClass('active');
    $('.tab-panel').hide();
    $('#' + $(this).data('tab')).show();
  });

  // Hitung Estimasi Harga Otomatis
  function hitungEstimasi() {
    const id = Number($('#pLayanan').val());
    const berat = parseFloat($('#pBerat').val()) || 0;
    const item = listLayanan.find(x => x.id === id);
    const total = item ? Math.round(item.harga_per_kg * berat) : 0;
    $('#estimasiTotal').text(rp(total));
  }
  $('#pLayanan, #pBerat').on('change input', hitungEstimasi);

  // Muat Data Layanan
  function muatLayanan() {
    $.getJSON('api/kelola_layanan.php', function (data) {
      listLayanan = data;
      const $sel = $('#pLayanan').empty();
      const $tb = $('#tabelLayanan').empty();
      data.forEach(l => {
        $sel.append(`<option value="${l.id}">${l.nama_layanan} (${rp(l.harga_per_kg)}/kg)</option>`);
        if (IS_ADMIN) {
          $tb.append(`<tr>
            <td><strong>${l.nama_layanan}</strong></td>
            <td>${rp(l.harga_per_kg)}</td>
            <td>${l.estimasi}</td>
            <td>
              <button class="chip btn-edit-layanan" data-id="${l.id}" data-nama="${l.nama_layanan}" data-harga="${l.harga_per_kg}" data-est="${l.estimasi}">Edit</button>
              <button class="chip btn-del-layanan" data-id="${l.id}" style="color:var(--karat);border-color:var(--karat)">Hapus</button>
            </td>
          </tr>`);
        }
      });
      hitungEstimasi();
    });
  }

  // Muat Data Pesanan & Statistik
  function muatPesanan() {
    $.getJSON('api/kelola_pesanan.php', function (res) {
      const r = res.ringkasan;
      $('#statBox').html(`
        <div class="card stat-box"><span class="hint">Pendapatan (Lunas)</span><strong>${rp(r.pendapatan_lunas)}</strong></div>
        <div class="card stat-box"><span class="hint">Belum Lunas</span><strong style="color:var(--karat)">${rp(r.piutang_belum)}</strong></div>
        <div class="card stat-box"><span class="hint">Cucian Aktif</span><strong>${r.pesanan_aktif} / ${r.total_pesanan}</strong></div>
      `);

      const $tb = $('#tabelPesanan').empty();
      res.pesanan.forEach(p => {
        $tb.append(`<tr>
          <td><strong>${p.resi_4digit}</strong><br><span class="hint">${p.kode}</span></td>
          <td>${p.nama}</td>
          <td>${p.layanan}<br><span class="hint">${p.berat} kg</span></td>
          <td><strong>${rp(p.total)}</strong></td>
          <td>
            <select class="inline-select sel-step" data-id="${p.id}">
              <option value="0" ${p.step===0?'selected':''}>Sedang Diproses</option>
              <option value="1" ${p.step===1?'selected':''}>Siap Diambil</option>
              <option value="2" ${p.step===2?'selected':''}>Selesai</option>
            </select>
          </td>
          <td>
            <select class="inline-select sel-lunas" data-id="${p.id}">
              <option value="0" ${p.lunas===0?'selected':''}>Belum Lunas</option>
              <option value="1" ${p.lunas===1?'selected':''}>Lunas</option>
            </select>
          </td>
          <td>
            <button class="btn btn-simpan-pesanan" data-id="${p.id}" style="padding:6px 12px;font-size:.85rem">Simpan</button>
            ${IS_ADMIN ? `<button class="chip btn-hapus-pesanan" data-id="${p.id}" style="color:var(--karat);border-color:var(--karat)">Hapus</button>` : ''}
          </td>
        </tr>`);
      });
    });
  }

  // Simpan Pesanan Baru
  $('#formPesananBaru').on('submit', function (e) {
    e.preventDefault();
    const payload = {
      nama: $('#pNama').val(),
      layanan_id: $('#pLayanan').val(),
      berat: $('#pBerat').val(),
      lunas: $('#pLunas').is(':checked') ? 1 : 0
    };
    $.ajax({ url: 'api/kelola_pesanan.php', method: 'POST', contentType: 'application/json', data: JSON.stringify(payload) })
      .done(res => {
        $('#msgPesanan').html(`<div class="alert ok">Pesanan tersimpan! Nomor resi pelanggan: <strong>${res.data.resi_4digit}</strong> (${res.data.kode})</div>`);
        this.reset();
        hitungEstimasi();
        muatPesanan();
      })
      .fail(xhr => $('#msgPesanan').html(`<div class="alert err">${xhr.responseJSON?.error || 'Gagal menyimpan'}</div>`));
  });

  // Update Status Pesanan
  $(document).on('click', '.btn-simpan-pesanan', function () {
    const id = $(this).data('id');
    const $tr = $(this).closest('tr');
    const payload = { id: id, step: $tr.find('.sel-step').val(), lunas: $tr.find('.sel-lunas').val() };
    $.ajax({ url: 'api/kelola_pesanan.php', method: 'PUT', contentType: 'application/json', data: JSON.stringify(payload) })
      .done(() => { alert('Status pesanan berhasil diperbarui!'); muatPesanan(); });
  });

  // Hapus Pesanan (Admin)
  $(document).on('click', '.btn-hapus-pesanan', function () {
    if (!confirm('Yakin hapus data pesanan ini?')) return;
    $.ajax({ url: 'api/kelola_pesanan.php', method: 'DELETE', contentType: 'application/json', data: JSON.stringify({ id: $(this).data('id') }) })
      .done(() => muatPesanan());
  });

  // Fitur Khusus Admin (Layanan, User, Ulasan)
  function muatAdmin() {
    if (!IS_ADMIN) return;
    $.getJSON('api/kelola_admin.php', function (res) {
      const $tu = $('#tabelUser').empty();
      res.users.forEach(u => {
        $tu.append(`<tr>
          <td>${u.nama_lengkap}</td>
          <td><code>${u.username}</code></td>
          <td><span class="badge ${u.role==='admin'?'lunas':'belum'}">${u.role.toUpperCase()}</span></td>
          <td><button class="chip btn-del-user" data-id="${u.id}" style="color:var(--karat);border-color:var(--karat)">Hapus</button></td>
        </tr>`);
      });

      const $tul = $('#tabelUlasan').empty();
      res.ulasan.forEach(ul => {
        $tul.append(`<tr>
          <td><strong>${ul.resi}</strong></td>
          <td>${ul.nama}</td>
          <td style="color:var(--kuning)">${'★'.repeat(ul.rating)}</td>
          <td>${ul.kategori}</td>
          <td>${ul.komentar}</td>
          <td><button class="chip btn-del-ulasan" data-id="${ul.id}" style="color:var(--karat);border-color:var(--karat)">Hapus</button></td>
        </tr>`);
      });
    });
  }

  $('#formLayanan').on('submit', function (e) {
    e.preventDefault();
    const payload = { nama_layanan: $('#lNama').val(), harga_per_kg: $('#lHarga').val(), estimasi: $('#lEstimasi').val() };
    $.ajax({ url: 'api/kelola_layanan.php', method: 'POST', contentType: 'application/json', data: JSON.stringify(payload) })
      .done(() => { this.reset(); muatLayanan(); $('#msgLayanan').html('<div class="alert ok">Layanan ditambahkan.</div>'); });
  });

  $(document).on('click', '.btn-edit-layanan', function () {
    const id = $(this).data('id');
    const nama = prompt('Nama layanan:', $(this).data('nama'));
    if (!nama) return;
    const harga = prompt('Harga per kg (angka):', $(this).data('harga'));
    if (!harga) return;
    const estimasi = prompt('Estimasi waktu:', $(this).data('est'));
    if (!estimasi) return;
    $.ajax({ url: 'api/kelola_layanan.php', method: 'PUT', contentType: 'application/json', data: JSON.stringify({ id, nama_layanan: nama, harga_per_kg: harga, estimasi }) })
      .done(() => muatLayanan());
  });

  $(document).on('click', '.btn-del-layanan', function () {
    if (!confirm('Hapus layanan ini?')) return;
    $.ajax({ url: 'api/kelola_layanan.php', method: 'DELETE', contentType: 'application/json', data: JSON.stringify({ id: $(this).data('id') }) })
      .done(() => muatLayanan());
  });

  $('#formUser').on('submit', function (e) {
    e.preventDefault();
    const payload = { nama_lengkap: $('#uNama').val(), username: $('#uUser').val(), password: $('#uPass').val(), role: $('#uRole').val() };
    $.ajax({ url: 'api/kelola_admin.php', method: 'POST', contentType: 'application/json', data: JSON.stringify(payload) })
      .done(() => { this.reset(); muatAdmin(); $('#msgUser').html('<div class="alert ok">Akun staff berhasil dibuat.</div>'); })
      .fail(xhr => $('#msgUser').html(`<div class="alert err">${xhr.responseJSON?.error || 'Gagal'}</div>`));
  });

  $(document).on('click', '.btn-del-user', function () {
    if (!confirm('Hapus akun staff ini?')) return;
    $.ajax({ url: 'api/kelola_admin.php', method: 'DELETE', contentType: 'application/json', data: JSON.stringify({ tipe: 'user', id: $(this).data('id') }) })
      .done(() => muatAdmin())
      .fail(xhr => alert(xhr.responseJSON?.error || 'Gagal menghapus'));
  });

  $(document).on('click', '.btn-del-ulasan', function () {
    if (!confirm('Hapus ulasan ini?')) return;
    $.ajax({ url: 'api/kelola_admin.php', method: 'DELETE', contentType: 'application/json', data: JSON.stringify({ tipe: 'ulasan', id: $(this).data('id') }) })
      .done(() => muatAdmin());
  });

  muatLayanan();
  muatPesanan();
  muatAdmin();
});
</script>
</body>
</html>