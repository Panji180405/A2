<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penyewaan - DriveEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background-color: #1a1a2e; color: #ffffff;">

<nav class="navbar navbar-expand-lg navbar-dark mb-4" style="background-color: #16213e; border-bottom: 2px solid #e94560;">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/dashboard">
            <i class="fas fa-car me-2" style="color: #e94560;"></i>DriveEase Admin
        </a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link text-white" href="/dashboard"><i class="fas fa-home me-1"></i> Dashboard</a>
            <a class="nav-link text-danger fw-bold" href="/logout"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="card border-0 shadow-lg text-white" style="background-color: #16213e; border-radius: 15px;">
        <div class="card-header border-0 d-flex justify-content-between align-items-center p-4" style="background-color: rgba(233, 69, 96, 0.1);">
            <h4 class="mb-0 fw-bold"><i class="fas fa-file-invoice-dollar me-2" style="color: #e94560;"></i>Log Transaksi Rental</h4>
            <div>
                <a href="/dashboard" class="btn btn-outline-light btn-sm rounded-pill px-3 me-2">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
                <a href="/penyewan/tambah" class="btn btn-danger btn-sm rounded-pill px-3" style="background-color: #e94560; border: none;">
                    <i class="fas fa-plus me-1"></i> Booking Mobil
                </a>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0">
                    <thead>
                        <tr style="border-color: rgba(233, 69, 96, 0.3);">
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Armada Mobil</th>
                            <th>Tgl Sewa</th>
                            <th>Tgl Kembali</th>
                            <th>Total Tagihan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penyewans as $key => $row)
                        <tr style="border-color: rgba(233, 69, 96, 0.1); vertical-align: middle;">
                            <td>{{ $key + 1 }}</td>
                            <td class="fw-bold text-info"><i class="fas fa-user me-2 small"></i>{{ $row->pelanggan->nama_pelanggan ?? 'Dihapus' }}</td>
                            <td>{{ $row->mobil->nama_mobil ?? 'Dihapus' }} <small class="text-white-50">({{ $row->mobil->plat_nomor ?? '-' }})</small></td>
                            <td>{{ $row->tanggal_sewa }}</td>
                            <td>{{ $row->tanggal_kembali }}</td>
                            <td class="text-warning fw-bold">Rp {{ number_format($row->total_harga, 0, ',', '.') }}</td>
                            <td>
                                @if($row->status_transaksi == 'proses')
                                    <span class="badge bg-warning text-dark px-2.5 py-1.5"><i class="fas fa-spinner fa-spin me-1"></i> Berjalan</span>
                                @else
                                    <span class="badge bg-success px-2.5 py-1.5"><i class="fas fa-check-circle me-1"></i> Selesai</span>
                                @endif
                            </td>
                            <td>
                                @if($row->status_transaksi == 'proses')
                                <a href="/penyewan/selesai/{{ $row->id_penyewan }}" class="btn btn-success btn-sm rounded-pill px-3 me-1 fw-medium" onclick="return confirm('Konfirmasi mobil telah dikembalikan?')">
                                    <i class="fas fa-undo me-1"></i> Kembalikan
                                </a>
                                @endif
                                <a href="/penyewan/hapus/{{ $row->id_penyewan }}" class="btn btn-danger btn-sm rounded-pill px-3" onclick="return confirm('Hapus history transaksi ini?')" style="background-color: #e94560; border: none;">
                                    <i class="fas fa-trash me-1"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-white-50 py-4">Belum ada riwayat transaksi sewa.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>