<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Otomatisasi Deployment Sistem Manajemen Inventaris Alat</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Silkscreen:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-blue: #3566c7;
            --grid-line: rgba(255, 255, 255, 0.14);
            --paper: #fdfbf4;
            --paper-grid: rgba(53, 102, 199, 0.08);
            --ink: #1d356e;
            --muted: #52648c;
            --yellow: #ffd447;
            --pink: #f472b6;
            --sky: #dbeafe;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', sans-serif; }
        body {
            background-color: var(--bg-blue);
            background-image:
                linear-gradient(to right, var(--grid-line) 1px, transparent 1px),
                linear-gradient(to bottom, var(--grid-line) 1px, transparent 1px);
            background-size: 28px 28px;
            color: var(--ink);
            padding: 32px 16px 48px;
        }
        .container { max-width: 1120px; margin: 0 auto; }
        .header, .card {
            position: relative;
            background-color: var(--paper);
            background-image:
                linear-gradient(to right, var(--paper-grid) 1px, transparent 1px),
                linear-gradient(to bottom, var(--paper-grid) 1px, transparent 1px);
            background-size: 20px 20px;
            border: 2.5px solid var(--ink);
            border-radius: 16px;
            box-shadow: 6px 6px 0 var(--ink);
            padding: 24px;
            margin-bottom: 22px;
        }
        .header::before {
            content: "FIVIA SYAFA • LAB & RT/RW";
            position: absolute;
            top: -13px;
            right: 20px;
            background: var(--pink);
            color: #fff;
            font-size: 0.72rem;
            font-weight: 800;
            padding: 4px 12px;
            border-radius: 8px;
            border: 2px solid var(--ink);
            box-shadow: 2px 2px 0 var(--ink);
        }
        .header h1 {
            font-family: 'Silkscreen', sans-serif;
            font-size: 1.35rem;
            color: var(--bg-blue);
            margin-bottom: 6px;
        }
        .header p { color: var(--muted); font-weight: 600; font-size: 0.92rem; }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }
        .stat-card {
            background: var(--paper);
            border: 2.5px solid var(--ink);
            border-radius: 14px;
            box-shadow: 5px 5px 0 var(--ink);
            padding: 18px;
        }
        .stat-card span {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            background: var(--yellow);
            padding: 2px 8px;
            border-radius: 6px;
            border: 1.5px solid var(--ink);
            margin-bottom: 8px;
        }
        .stat-card strong {
            display: block;
            font-family: 'Silkscreen', sans-serif;
            font-size: 1.65rem;
        }
        .two-col {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 20px;
        }
        h2 {
            display: inline-block;
            background: var(--yellow);
            font-size: 1rem;
            font-weight: 800;
            padding: 5px 12px;
            border-radius: 8px;
            border: 2px solid var(--ink);
            box-shadow: 3px 3px 0 var(--ink);
            margin-bottom: 16px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
        }
        .form-group { display: flex; flex-direction: column; margin-bottom: 10px; }
        label { font-size: 0.82rem; font-weight: 700; margin-bottom: 4px; }
        input, select {
            padding: 9px 11px;
            border: 2px solid var(--ink);
            border-radius: 9px;
            background: #fff;
            font-size: 0.9rem;
        }
        .btn {
            display: inline-block;
            padding: 9px 16px;
            border: 2px solid var(--ink);
            border-radius: 9px;
            font-weight: 800;
            font-size: 0.85rem;
            cursor: pointer;
            background: var(--bg-blue);
            color: #fff;
            box-shadow: 3px 3px 0 var(--ink);
            margin-top: 6px;
        }
        .btn-sm { padding: 5px 10px; font-size: 0.78rem; background: #bbf7d0; color: #14532d; }
        .alert {
            padding: 12px 16px;
            border: 2px solid var(--ink);
            border-radius: 10px;
            box-shadow: 4px 4px 0 var(--ink);
            margin-bottom: 18px;
            font-weight: 700;
        }
        .alert-success { background: #bbf7d0; color: #14532d; }
        .alert-error { background: #fecdd3; color: #881337; }
        .table-wrap { overflow-x: auto; background: #fff; border: 2px solid var(--ink); border-radius: 12px; }
        table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
        th, td { padding: 11px 12px; border-bottom: 1.5px solid #cbd5e1; text-align: left; }
        th { background: var(--sky); font-weight: 800; border-bottom: 2px solid var(--ink); }
        .badge {
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 800;
            border: 1.5px solid var(--ink);
        }
        .badge-pinjam { background: var(--yellow); color: #78350f; }
        .badge-kembali { background: #bbf7d0; color: #14532d; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Otomatisasi Deployment Sistem Manajemen Inventaris Alat</h1>
        <p>Pencatatan peminjaman & pengembalian inventaris Laboratorium Sekolah dan Fasilitas RT/RW</p>
    </div>

    <div class="stats">
        <div class="stat-card">
            <span>Jenis Alat Terdaftar</span>
            <strong>{{ $totalJenisAlat }}</strong>
        </div>
        <div class="stat-card">
            <span>Stok Alat Tersedia</span>
            <strong>{{ $totalStokTersedia }}</strong>
        </div>
        <div class="stat-card">
            <span>Unit Sedang Dipinjam</span>
            <strong>{{ $sedangDipinjam }}</strong>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error') || $errors->any())
        <div class="alert alert-error">
            {{ session('error') ?? $errors->first() }}
        </div>
    @endif

    <div class="two-col">
        <div class="card">
            <h2>1. Tambah Data Alat</h2>
            <form method="POST" action="{{ route('alat.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label>Kode Alat</label>
                        <input type="text" name="kode_alat" placeholder="LAB-01 / RT-01" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Alat / Fasilitas</label>
                        <input type="text" name="nama_alat" placeholder="Oscilloscope / Tenda" required>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Konteks</label>
                        <select name="konteks">
                            <option value="Lab Sekolah">Lab Sekolah</option>
                            <option value="RT/RW">RT/RW</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Lokasi Simpan</label>
                        <input type="text" name="lokasi" placeholder="Lab SIJA / Sekretariat RW" required>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Jumlah Stok Awal</label>
                        <input type="number" name="stok_total" min="1" value="5" required>
                    </div>
                    <div class="form-group">
                        <label>Kondisi</label>
                        <select name="kondisi">
                            <option value="Baik">Baik</option>
                            <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn">Simpan Alat</button>
            </form>
        </div>

        <div class="card">
            <h2>2. Catat Peminjaman</h2>
            <form method="POST" action="{{ route('peminjaman.store') }}">
                @csrf
                <div class="form-group">
                    <label>Pilih Alat</label>
                    <select name="alat_id" required>
                        @foreach($alats as $alat)
                            <option value="{{ $alat->id }}">
                                {{ $alat->kode_alat }} - {{ $alat->nama_alat }} (Tersedia: {{ $alat->stok_tersedia }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Peminjam</label>
                        <input type="text" name="nama_peminjam" placeholder="Nama siswa / warga" required>
                    </div>
                    <div class="form-group">
                        <label>Kelas / Unit / RT-RW</label>
                        <input type="text" name="unit_atau_rt" placeholder="XII SIJA C / RT 02" required>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Jumlah Pinjam</label>
                        <input type="number" name="jumlah_pinjam" min="1" value="1" required>
                    </div>
                    <div class="form-group">
                        <label>Tgl Pinjam</label>
                        <input type="date" name="tanggal_pinjam" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Rencana Kembali</label>
                        <input type="date" name="tanggal_kembali_rencana" value="{{ date('Y-m-d', strtotime('+3 days')) }}" required>
                    </div>
                </div>
                <button type="submit" class="btn">Catat Peminjaman</button>
            </form>
        </div>
    </div>

    <div class="card">
        <h2>Daftar Inventaris Alat</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Alat</th>
                        <th>Konteks</th>
                        <th>Lokasi</th>
                        <th>Tersedia / Total</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($alats as $alat)
                    <tr>
                        <td><strong>{{ $alat->kode_alat }}</strong></td>
                        <td>{{ $alat->nama_alat }}</td>
                        <td>{{ $alat->konteks }}</td>
                        <td>{{ $alat->lokasi }}</td>
                        <td><strong>{{ $alat->stok_tersedia }}</strong> / {{ $alat->stok_total }}</td>
                        <td>{{ $alat->kondisi }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;">Belum ada data alat.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>Riwayat Peminjaman & Pengembalian</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Unit / RT-RW</th>
                        <th>Alat</th>
                        <th>Jumlah</th>
                        <th>Tgl Pinjam</th>
                        <th>Rencana Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($peminjamans as $pinjam)
                    <tr>
                        <td><strong>{{ $pinjam->nama_peminjam }}</strong></td>
                        <td>{{ $pinjam->unit_atau_rt }}</td>
                        <td>{{ $pinjam->alat->nama_alat ?? '-' }}</td>
                        <td>{{ $pinjam->jumlah_pinjam }}</td>
                        <td>{{ $pinjam->tanggal_pinjam }}</td>
                        <td>{{ $pinjam->tanggal_kembali_rencana }}</td>
                        <td>
                            @if($pinjam->status === 'Dipinjam')
                                <span class="badge badge-pinjam">Dipinjam</span>
                            @else
                                <span class="badge badge-kembali">Dikembalikan ({{ $pinjam->tanggal_dikembalikan }})</span>
                            @endif
                        </td>
                        <td>
                            @if($pinjam->status === 'Dipinjam')
                                <form method="POST" action="{{ route('peminjaman.kembalikan', $pinjam->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm">Kembalikan</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align:center;">Belum ada transaksi peminjaman.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>