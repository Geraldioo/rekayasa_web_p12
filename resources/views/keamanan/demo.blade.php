<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Demo Keamanan Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 800px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Demo Keamanan Laravel</h4>
        <div>
            <span class="me-2">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-sm btn-outline-danger">Logout</button>
            </form>
        </div>
    </div>

    {{-- 1. SQL INJECTION --}}
    <div class="card mb-4">
        <div class="card-header">1. Pencegahan SQL Injection</div>
        <div class="card-body">
            <p class="small text-muted">Coba ketik: <code>' OR '1'='1</code> - input dianggap teks biasa, bukan perintah SQL.</p>
            <form method="GET" class="d-flex gap-2 mb-3">
                <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama mahasiswa">
                <button class="btn btn-primary">Cari</button>
            </form>

            @if($cari)
                <p class="mb-1"><b>Eloquent:</b> <code>{{ $sqlEloquent }}</code></p>
                <p class="mb-1"><b>Query Builder:</b> <code>{{ $sqlBuilder }}</code></p>
                <p class="mb-1"><b>Parameter Binding:</b> <code>{{ $sqlBinding }}</code></p>
                <p class="mb-1"><b>Nilai binding:</b> <code>{{ json_encode($bindings) }}</code></p>
                <p class="mb-0"><b>Jumlah hasil:</b> {{ $hasil->count() }}</p>
            @endif
        </div>
    </div>

    {{-- 2, 3, 4. VALIDASI, XSS, CSRF --}}
    <div class="card mb-4">
        <div class="card-header">2-4. Validasi Input, XSS, dan CSRF</div>
        <div class="card-body">
            <p class="small text-muted">Coba ketik: <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code></p>
            <form action="{{ route('keamanan.komentar') }}" method="POST" class="mb-3">
                @csrf
                <textarea name="komentar" rows="3"
                          class="form-control @error('komentar') is-invalid @enderror">{{ old('komentar') }}</textarea>
                @error('komentar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <button class="btn btn-primary mt-2">Kirim</button>
            </form>

            @if(session('asli'))
                <p class="mb-1"><b>Input asli:</b> <code>{{ session('asli') }}</code></p>
                <p class="mb-1"><b>Hasil Blade (di-escape):</b> {{ session('asli') }}</p>
                <p class="mb-0"><b>Hasil strip_tags():</b> {{ session('bersih') }}</p>
            @endif
        </div>
    </div>
</div>
</body>
</html>
