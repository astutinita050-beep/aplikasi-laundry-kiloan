<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Cucian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width: 600px;">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4 text-center">
            <h4 class="fw-bold mb-3">🧺 Cek Status Cucian Anda</h4>
            <p class="text-muted">Masukkan Kode Invoice yang tertera pada nota Anda.</p>
            <form action="{{ route('laundry.tracking') }}" method="GET" class="d-flex gap-2 mb-4">
                <input type="text" name="invoice" class="form-control" placeholder="Contoh: LND-20261124-XXXX" value="{{ request('invoice') }}" required>
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>

            @if(request('invoice'))
                @if($order)
                    <div class="alert alert-info text-start">
                        <h5 class="fw-bold mb-2">Invoice: {{ $order->kode_invoice }}</h5>
                        <p class="mb-1"><strong>Nama:</strong> {{ $order->nama_pelanggan }}</p>
                        <p class="mb-1"><strong>Layanan:</strong> {{ $order->service->nama_layanan }} ({{ $order->berat_atau_jumlah }} {{ $order->service->satuan }})</p>
                        <p class="mb-1"><strong>Total Biaya:</strong> Rp {{ number_format($order->total_harga, 0, ',', '.') }} ({{ $order->status_bayar }})</p>
                        <p class="mb-1"><strong>Estimasi Selesai:</strong> {{ $order->estimasi_selesai->format('d M Y, H:i') }}</p>
                        <hr>
                        <div class="text-center">
                            <span class="text-muted">Status Saat Ini:</span><br>
                            <span class="badge bg-primary fs-5 mt-1">{{ $order->status_cucian }}</span>
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning">Kode invoice tidak ditemukan. Periksa kembali nota Anda.</div>
                @endif
            @endif

            <a href="{{ route('laundry.index') }}" class="text-decoration-none small">← Kembali ke Halaman Kasir</a>
        </div>
    </div>
</div>
</body>
</html>