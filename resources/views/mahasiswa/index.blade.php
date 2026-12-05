<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- CSRF token untuk request AJAX --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Mahasiswa</h4>
        <div class="d-flex align-items-center gap-2">
            {{-- {{ }} otomatis di-escape Blade (anti XSS) --}}
            <span>{{ auth()->user()->name }} <span class="badge bg-secondary">{{ auth()->user()->role }}</span></span>
            <a href="{{ route('keamanan.demo') }}" class="btn btn-sm btn-outline-primary">Demo Keamanan</a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-sm btn-outline-danger">Logout</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-3">
                <input type="text" id="cari" class="form-control w-50" placeholder="Cari nama / NIM">
                {{-- Role: hanya admin yang melihat tombol tambah --}}
                @if(auth()->user()->role === 'admin')
                    <button id="btnTambah" class="btn btn-primary">+ Tambah</button>
                @endif
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr><th>NIM</th><th>Nama</th><th>Email</th><th>Jurusan</th>
                            @if(auth()->user()->role === 'admin')<th style="width:150px">Aksi</th>@endif
                        </tr>
                    </thead>
                    <tbody id="isiTabel"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal tambah/ubah (hanya dirender untuk admin) --}}
@if(auth()->user()->role === 'admin')
<div class="modal fade" id="modalForm" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="judulModal">Tambah Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="idMhs">
                <div class="mb-2"><label class="form-label">NIM</label>
                    <input type="text" id="nim" class="form-control"><div class="text-danger small" id="err-nim"></div></div>
                <div class="mb-2"><label class="form-label">Nama</label>
                    <input type="text" id="nama" class="form-control"><div class="text-danger small" id="err-nama"></div></div>
                <div class="mb-2"><label class="form-label">Email</label>
                    <input type="text" id="email" class="form-control"><div class="text-danger small" id="err-email"></div></div>
                <div class="mb-2"><label class="form-label">Jurusan</label>
                    <input type="text" id="jurusan" class="form-control"><div class="text-danger small" id="err-jurusan"></div></div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary" id="btnSimpan">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endif

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const isAdmin = @json(auth()->user()->role === 'admin');

    // CSRF: token dikirim otomatis di semua request AJAX
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    // XSS: ubah teks jadi aman sebelum dimasukkan ke HTML
    function esc(teks) {
        return $('<div>').text(teks).html();
    }

    function tampilData() {
        $.get('/mahasiswa/data', { cari: $('#cari').val() }, function (data) {
            let baris = '';
            data.forEach(function (m) {
                baris += '<tr>' +
                    '<td>' + esc(m.nim) + '</td>' +
                    '<td>' + esc(m.nama) + '</td>' +
                    '<td>' + esc(m.email) + '</td>' +
                    '<td>' + esc(m.jurusan) + '</td>';
                if (isAdmin) {
                    baris += '<td>' +
                        '<button class="btn btn-sm btn-warning me-1 btn-edit" data-id="' + m.id + '">Edit</button>' +
                        '<button class="btn btn-sm btn-danger btn-hapus" data-id="' + m.id + '">Hapus</button>' +
                        '</td>';
                }
                baris += '</tr>';
            });
            $('#isiTabel').html(baris || '<tr><td colspan="5" class="text-center text-muted">Belum ada data</td></tr>');
        });
    }

    // Tangani error AJAX (validasi 422, akses ditolak 403, token habis 419)
    function tanganiError(xhr) {
        if (xhr.status === 422) {
            const err = xhr.responseJSON.errors;
            $.each(err, function (kolom, pesan) { $('#err-' + kolom).text(pesan[0]); });
        } else if (xhr.status === 403) {
            Swal.fire('Ditolak', 'Anda tidak punya hak akses untuk aksi ini.', 'error');
        } else if (xhr.status === 419) {
            Swal.fire('Sesi habis', 'Halaman kedaluwarsa, silakan muat ulang.', 'warning');
        } else {
            Swal.fire('Error', 'Terjadi kesalahan pada server.', 'error');
        }
    }

    $(function () {
        tampilData();
        $('#cari').on('keyup', tampilData);

        if (!isAdmin) return;

        const modal = new bootstrap.Modal('#modalForm');

        $('#btnTambah').on('click', function () {
            $('#idMhs').val('');
            $('#judulModal').text('Tambah Mahasiswa');
            $('#modalForm input').not('#idMhs').val('');
            $('[id^=err-]').text('');
            modal.show();
        });

        $('#isiTabel').on('click', '.btn-edit', function () {
            const id = $(this).data('id');
            $.get('/mahasiswa/data', function (data) {
                const m = data.find(x => x.id == id);
                $('#idMhs').val(m.id);
                $('#nim').val(m.nim); $('#nama').val(m.nama);
                $('#email').val(m.email); $('#jurusan').val(m.jurusan);
                $('#judulModal').text('Ubah Mahasiswa');
                $('[id^=err-]').text('');
                modal.show();
            });
        });

        $('#btnSimpan').on('click', function () {
            const id = $('#idMhs').val();
            $('[id^=err-]').text('');
            $.ajax({
                url: id ? '/mahasiswa/' + id : '/mahasiswa',
                type: id ? 'PUT' : 'POST',
                data: {
                    nim: $('#nim').val(), nama: $('#nama').val(),
                    email: $('#email').val(), jurusan: $('#jurusan').val()
                },
                success: function (res) {
                    modal.hide();
                    Swal.fire('Berhasil', res.message, 'success');
                    tampilData();
                },
                error: tanganiError
            });
        });

        $('#isiTabel').on('click', '.btn-hapus', function () {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Hapus data?', text: 'Data tidak bisa dikembalikan.', icon: 'warning',
                showCancelButton: true, confirmButtonText: 'Ya, hapus', cancelButtonText: 'Batal'
            }).then(function (hasil) {
                if (!hasil.isConfirmed) return;
                $.ajax({
                    url: '/mahasiswa/' + id, type: 'DELETE',
                    success: function (res) { Swal.fire('Berhasil', res.message, 'success'); tampilData(); },
                    error: tanganiError
                });
            });
        });
    });
</script>
</body>
</html>
