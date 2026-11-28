<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Akademia — Buku Induk Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  :root { --gold:#d4b483; --ink:#0b1020; --panel:#131a2e; --line:rgba(212,180,131,.25); --cream:#eee8dc; }
  body { background:radial-gradient(circle at top,#1a2240,var(--ink) 60%); color:var(--cream);
         font-family:'Jost',sans-serif; font-weight:300; min-height:100vh; }
  h1,h2,.nama { font-family:'Cormorant Garamond',serif; }
  .hero { text-align:center; padding:64px 0 36px; }
  .hero small { letter-spacing:.45em; text-transform:uppercase; color:var(--gold); font-size:.72rem; }
  .hero h1 { font-size:3.4rem; font-weight:600; margin:.4rem 0; }
  .hero h1 em { color:var(--gold); font-weight:500; }
  .garis { width:70px; height:1px; background:var(--gold); margin:18px auto; }
  .kartu { background:var(--panel); border:1px solid var(--line); border-radius:2px; padding:28px; }
  .tabel { margin:0; --bs-table-bg:transparent; --bs-table-color:var(--cream); }
  .tabel thead th { font-weight:500; letter-spacing:.18em; text-transform:uppercase; font-size:.7rem;
                    color:var(--gold); border-bottom:1px solid var(--line); padding:14px 10px; }
  .tabel td { border-bottom:1px solid rgba(255,255,255,.06); padding:16px 10px; vertical-align:middle; }
  .tabel tbody tr:hover td { background:rgba(212,180,131,.06); }
  .nama { font-size:1.3rem; font-weight:600; }
  .tag { border:1px solid var(--line); color:var(--gold); padding:3px 12px; font-size:.72rem; letter-spacing:.12em; text-transform:uppercase; }
  .ipk { font-family:'Cormorant Garamond',serif; font-size:1.4rem; color:var(--gold); }
  .btn-emas { background:var(--gold); color:#14110a; border:0; border-radius:0; letter-spacing:.15em; text-transform:uppercase; font-size:.75rem; font-weight:500; padding:11px 26px; }
  .btn-emas:hover { background:#e4c999; color:#14110a; }
  .btn-garis { background:transparent; border:1px solid var(--line); color:var(--cream); border-radius:0; font-size:.72rem; letter-spacing:.1em; text-transform:uppercase; padding:6px 14px; }
  .btn-garis:hover { border-color:var(--gold); color:var(--gold); }
  .btn-garis.hapus:hover { border-color:#c96e6e; color:#c96e6e; }
  .modal-content { background:var(--panel); border:1px solid var(--line); border-radius:2px; color:var(--cream); }
  .modal-header,.modal-footer { border-color:var(--line); }
  .form-label { font-size:.7rem; letter-spacing:.18em; text-transform:uppercase; color:var(--gold); }
  .form-control { background:transparent; border:0; border-bottom:1px solid var(--line); border-radius:0; color:var(--cream); padding-left:0; }
  .form-control:focus { background:transparent; color:var(--cream); box-shadow:none; border-color:var(--gold); }
  .form-control.is-invalid { border-color:#c96e6e; background-image:none; }
  .invalid-feedback { color:#e08a8a; }
  .btn-close { filter:invert(1); }
  .kosong { text-align:center; padding:48px 0 !important; color:#8a8fa3; font-family:'Cormorant Garamond',serif; font-size:1.4rem; }
  footer { text-align:center; color:#767b91; font-size:.75rem; letter-spacing:.2em; padding:40px 0; text-transform:uppercase; }
</style>
</head>
<body>
<div class="container" style="max-width:1000px">

  <div class="hero">
    <small>Universitas Pamulang · Sistem Informasi</small>
    <h1>Buku Induk <em>Mahasiswa</em></h1>
    <div class="garis"></div>
    <p class="text-secondary">Kelola data mahasiswa — tanpa memuat ulang halaman.</p>
  </div>

  <div class="kartu">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="m-0 fs-3">Daftar Mahasiswa <span id="jumlah" class="text-secondary fs-6"></span></h2>
      <button class="btn btn-emas" id="btnTambah">+ Tambah Mahasiswa</button>
    </div>
    <div class="table-responsive">
      <table class="table tabel">
        <thead><tr><th>#</th><th>Mahasiswa</th><th>Program Studi</th><th>Angkatan</th><th>IPK</th><th class="text-end">Aksi</th></tr></thead>
        <tbody id="isiTabel"></tbody>
      </table>
    </div>
  </div>

  <footer>Bryan Gerladio · Rekayasa Web · Universitas Pamulang</footer>
</div>

<div class="modal fade" id="modalForm" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title fs-4" id="judulModal">Tambah Mahasiswa</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="id">
        <div class="mb-3"><label class="form-label">NIM</label><input type="text" id="nim" class="form-control"><div class="invalid-feedback"></div></div>
        <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" id="nama" class="form-control"><div class="invalid-feedback"></div></div>
        <div class="mb-3"><label class="form-label">Program Studi</label><input type="text" id="prodi" class="form-control" placeholder="mis. Sistem Informasi"><div class="invalid-feedback"></div></div>
        <div class="row">
          <div class="col-6 mb-3"><label class="form-label">Angkatan</label><input type="number" id="angkatan" class="form-control" placeholder="2025"><div class="invalid-feedback"></div></div>
          <div class="col-6 mb-3"><label class="form-label">IPK</label><input type="number" step="0.01" id="ipk" class="form-control" placeholder="0.00 - 4.00"><div class="invalid-feedback"></div></div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-garis" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-emas" id="btnSimpan">Simpan</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
<script>
const API = '/api/mahasiswa';
const modal = new bootstrap.Modal('#modalForm');
const kolom = ['nim', 'nama', 'prodi', 'angkatan', 'ipk'];
const Toast = Swal.mixin({ toast:true, position:'top-end', timer:2200, showConfirmButton:false, background:'#131a2e', color:'#eee8dc' });
const popup = { background:'#131a2e', color:'#eee8dc', confirmButtonColor:'#d4b483' };

$.ajaxSetup({ headers: { 'Accept': 'application/json' } });

function esc(t) { return $('<div>').text(t).html(); }

function muatData() {
  $.ajax({
    url: API, type: 'GET', dataType: 'json',
    success: function (res) {
      let html = '';
      res.data.forEach(function (m, i) {
        html += `<tr>
          <td>${i + 1}</td>
          <td><div class="nama">${esc(m.nama)}</div><small class="text-secondary">${esc(m.nim)}</small></td>
          <td><span class="tag">${esc(m.prodi)}</span></td>
          <td>${m.angkatan}</td>
          <td class="ipk">${Number(m.ipk).toFixed(2)}</td>
          <td class="text-end">
            <button class="btn btn-garis btn-ubah" data-id="${m.id}">Ubah</button>
            <button class="btn btn-garis hapus btn-hapus" data-id="${m.id}">Hapus</button>
          </td></tr>`;
      });
      $('#isiTabel').html(html || '<tr><td colspan="6" class="kosong">Belum ada data mahasiswa</td></tr>');
      $('#jumlah').text('· ' + res.data.length + ' mahasiswa');
    },
    error: function () { Swal.fire({ ...popup, icon:'error', title:'Gagal memuat data' }); }
  });
}

function validasi() {
  let ok = true;
  $('.form-control').removeClass('is-invalid');
  kolom.forEach(function (k) {
    if ($('#' + k).val().trim() === '') {
      $('#' + k).addClass('is-invalid').next().text('Kolom ini wajib diisi');
      ok = false;
    }
  });
  const ipk = parseFloat($('#ipk').val());
  if ($('#ipk').val() !== '' && (ipk < 0 || ipk > 4)) {
    $('#ipk').addClass('is-invalid').next().text('IPK harus antara 0 sampai 4');
    ok = false;
  }
  return ok;
}

function bukaForm(judul) {
  $('#judulModal').text(judul);
  $('.form-control').removeClass('is-invalid');
  modal.show();
}

$('#btnTambah').click(function () {
  $('#id').val('');
  kolom.forEach(k => $('#' + k).val(''));
  bukaForm('Tambah Mahasiswa');
});


$(document).on('click', '.btn-ubah', function () {
  $.get(API + '/' + $(this).data('id'), function (res) {
    $('#id').val(res.data.id);
    kolom.forEach(k => $('#' + k).val(res.data[k]));
    bukaForm('Ubah Mahasiswa');
  });
});

$('#btnSimpan').click(function () {
  if (!validasi()) return;

  const id = $('#id').val();
  const data = {};
  kolom.forEach(k => data[k] = $('#' + k).val());

  $.ajax({
    url: id ? API + '/' + id : API,
    type: id ? 'PUT' : 'POST',
    data: JSON.stringify(data),
    contentType: 'application/json',
    dataType: 'json',
    success: function (res) {
      modal.hide();
      muatData();
      Toast.fire({ icon:'success', title: res.message });
    },
    error: function (xhr) {
      if (xhr.status === 422) {           
        const err = xhr.responseJSON.errors;
        for (let k in err) $('#' + k).addClass('is-invalid').next().text(err[k][0]);
      } else {
        Swal.fire({ ...popup, icon:'error', title:'Gagal', text:'Terjadi kesalahan pada server' });
      }
    }
  });
});

$(document).on('click', '.btn-hapus', function () {
  const id = $(this).data('id');
  Swal.fire({ ...popup, title:'Hapus data mahasiswa ini?', text:'Data tidak bisa dikembalikan.', icon:'warning',
              showCancelButton:true, confirmButtonText:'Ya, hapus', cancelButtonText:'Batal' })
  .then(function (r) {
    if (!r.isConfirmed) return;
    $.ajax({
      url: API + '/' + id, type: 'DELETE', dataType: 'json',
      success: function (res) { muatData(); Toast.fire({ icon:'success', title: res.message }); },
      error: function () { Swal.fire({ ...popup, icon:'error', title:'Gagal menghapus' }); }
    });
  });
});

muatData();
</script>
</body>
</html>
