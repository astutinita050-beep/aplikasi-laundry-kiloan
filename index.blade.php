<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Laundry Kiloan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">🧺 Laundry Bersih • Rapi • Wangi</a>
        <a href="{{ route('laundry.tracking') }}" class="btn btn-outline-light btn-sm">Halaman Cek Cucian Pelanggan</a>
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Ringkasan Statistik -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Pendapatan Lunas Hari Ini</h6>
                    <h3 class="fw-bold text-success">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Cucian Sedang Diproses</h6>
                    <h3 class="fw-bold text-primary">{{ $cucianProses }} Order</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Form Input Order Baru -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">Input Order Baru</div>
                <div class="card-body">
                    <form action="{{ route('laundry.store') }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">Nama Pelanggan</label>
                            <input type="text" name="nama_pelanggan" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">No. WhatsApp / HP</label>
                            <input type="text" name="no_hp" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Kategori Pelanggan</label>
                            <select name="kategori_pelanggan" class="form-select">
                                <option value="Mahasiswa/Kos">Mahasiswa / Anak Kos</option>
                                <option value="Karyawan">Karyawan / Pekerja</option>
                                <option value="Keluarga">Keluarga</option>
                                <option value="Umum">Umum</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Jenis Layanan</label>
                            <select name="service_id" class="form-select" required>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}">
                                        {{ $service->nama_layanan }} (Rp {{ number_format($service->harga, 0, ',', '.') }}/{{ $service->satuan }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Berat (Kg) / Jumlah (Pcs)</label>
                            <input type="number" step="0.1" name="berat_atau_jumlah" class="form-control" placeholder="Contoh: 3.5" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status Pembayaran</label>
                            <select name="status_bayar" class="form-select">
                                <option value="Belum Lunas">Belum Lunas (Bayar Nanti)</option>
                                <option value="Lunas">Lunas Sekarang</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Simpan Transaksi</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Daftar Transaksi Laundry -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">Daftar Antrean & Transaksi Laundry</div>
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Invoice</th>
                                <th>Pelanggan</th>
                                <th>Layanan & Berat</th>
                                <th>Total</th>
                                <th>Estimasi Selesai</th>
                                <th>Status & Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $order->kode_invoice }}</span></td>
                                <td>
                                    <strong>{{ $order->nama_pelanggan }}</strong><br>
                                    <small class="text-muted">{{ $order->kategori_pelanggan }} • {{ $order->no_hp }}</small>
                                </td>
                                <td>
                                    {{ $order->service->nama_layanan }}<br>
                                    <small class="fw-bold">{{ $order->berat_atau_jumlah }} {{ $order->service->satuan }}</small>
                                </td>
                                <td>
                                    Rp {{ number_format($order->total_harga, 0, ',', '.') }}<br>
                                    <span class="badge {{ $order->status_bayar == 'Lunas' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $order->status_bayar }}
                                    </span>
                                </td>
                                <td>{{ $order->estimasi_selesai->format('d M Y, H:i') }}</td>
                                <td>
                                    <form action="{{ route('laundry.update', $order->id) }}" method="POST" class="d-flex flex-column gap-1">
                                        @csrf
                                        @method('PUT')
                                        <select name="status_cucian" class="form-select form-select-sm">
                                            @foreach(['Diterima', 'Dicuci', 'Disetrika', 'Siap Diambil', 'Selesai'] as $status)
                                                <option value="{{ $status }}" {{ $order->status_cucian == $status ? 'selected' : '' }}>
                                                    {{ $status }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <select name="status_bayar" class="form-select form-select-sm">
                                            <option value="Belum Lunas" {{ $order->status_bayar == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                            <option value="Lunas" {{ $order->status_bayar == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>