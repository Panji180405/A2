<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mobil</title>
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
            <h4 class="mb-0 fw-bold"><i class="fas fa-list me-2" style="color: #e94560;"></i>Daftar Armada Mobil</h4>
            <div>
                <a href="/dashboard" class="btn btn-outline-light btn-sm rounded-pill px-3 me-2">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
                <a href="/mobil/tambah" class="btn btn-danger btn-sm rounded-pill px-3" style="background-color: #e94560; border: none;">
                    <i class="fas fa-plus me-1"></i> Tambah Mobil
                </a>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0">
                    <thead>
                        <tr style="border-color: rgba(233, 69, 96, 0.3);">
                            <th>No</th>
                            <th>Nama Mobil</th>
                            <th>Merek</th>
                            <th>Plat Nomor</th>
                            <th>Harga Sewa</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mobils as $key => $row)
                        <tr style="border-color: rgba(233, 69, 96, 0.1); vertical-align: middle;">
                            <td>{{ $key + 1 }}</td>
                            <td class="fw-bold">{{ $row->nama_mobil }}</td>
                            <td>{{ $row->merek }}</td>
                            <td><span class="badge bg-dark text-light p-2">{{ $row->plat_nomor }}</span></td>
                            <td>Rp {{ number_format($row->harga_sewa, 0, ',', '.') }}</td>
                            <td>
                                @if($row->status == 'tersedia')
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-warning text-dark">Disewa</span>
                                @endif
                            </td>
                            <td>
                                <a href="/mobil/edit/{{ $row->id_mobil }}" class="btn btn-warning btn-sm rounded-pill px-3 me-1 text-dark fw-medium">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                                <a href="/mobil/hapus/{{ $row->id_mobil }}" class="btn btn-danger btn-sm rounded-pill px-3" onclick="return confirm('Yakin ingin menghapus armada ini?')" style="background-color: #e94560; border: none;">
                                    <i class="fas fa-trash me-1"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>