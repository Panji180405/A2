<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Rental Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background-color: #1a1a2e; color: #ffffff;">

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #16213e; border-bottom: 2px solid #e94560;">
    <div class="container">
        <span class="navbar-brand fw-bold fs-4">
            <i class="fas fa-car me-2" style="color: #e94560;"></i>Drive<span style="color: #e94560;">Ease</span> Admin
        </span>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white-50 d-none d-sm-inline">
                <i class="fas fa-user-circle me-1"></i> {{ session('nama') }}
            </span>
            <a href="/logout" class="btn btn-danger rounded-pill px-4" style="background-color: #e94560; border: none;">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">
                Selamat Datang, <span style="color: #e94560;">{{ session('nama') }}</span> Panel
            </h2>
            <p class="text-white-50">Kelola operasional dan armada rental mobil Anda dengan mudah dari sini.</p>
            <hr style="border-color: rgba(233, 69, 96, 0.3);">
        </div>
    </div>

    <div class="row g-4">
        
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-lg text-white card-hover" style="background-color: #16213e; border-radius: 15px;">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="card-title fw-bold text-white-50">Data Mobil</h5>
                            <p class="card-text small text-white-50">Tambah, edit spesifikasi, harga, dan status ketersediaan armada mobil.</p>
                        </div>
                        <div class="p-3 bg-danger bg-opacity-10 rounded-3">
                            <i class="fas fa-car-side fs-3" style="color: #e94560;"></i>
                        </div>
                    </div>
                    <a href="/mobil" class="btn btn-danger w-100 py-2 mt-2 rounded-pill fw-semibold btn-neon-red">
                        <i class="fas fa-tasks me-2"></i>Kelola Mobil
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-lg text-white card-hover" style="background-color: #16213e; border-radius: 15px;">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="card-title fw-bold text-white-50">Data Pelanggan</h5>
                            <p class="card-text small text-white-50">Melihat daftar akun pelanggan terdaftar beserta identitas pemesan.</p>
                        </div>
                        <div class="p-3 bg-danger bg-opacity-10 rounded-3">
                            <i class="fas fa-users fs-3" style="color: #e94560;"></i>
                        </div>
                    </div>
                    <a href="/pelanggan" class="btn btn-danger w-100 py-2 mt-2 rounded-pill fw-semibold btn-neon-red">
                        <i class="fas fa-users-cog me-2"></i>Kelola Pelanggan
                    </a>
                </div>
            </div>
        </div>
<div class="col-md-4">
    <div class="card h-100 border-0 shadow-lg text-white card-hover" style="background-color: #16213e; border-radius: 15px;">
        <div class="card-body p-4 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="card-title fw-bold text-white-50">Data Penyewaan</h5>
                    <p class="card-text small text-white-50">Konfirmasi booking, verifikasi pembayaran, dan pantau pengembalian mobil.</p>
                </div>
                <div class="p-3 bg-danger bg-opacity-10 rounded-3">
                    <i class="fas fa-file-invoice-dollar fs-3" style="color: #e94560;"></i>
                </div>
            </div>
            <a href="/penyewan" class="btn btn-danger w-100 py-2 mt-2 rounded-pill fw-semibold btn-neon-red">
                <i class="fas fa-receipt me-2"></i>Kelola Penyewaan
            </a>
        </div>
    </div>
</div>

    </div>
</div>

<style>
    /* Efek Angkat Card Saat Hover */
    .card-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(233, 69, 96, 0.25) !important;
    }
    /* Efek Transisi Glow Pada Button */
    .btn-neon-red {
        background-color: #e94560 !important;
        border: none !important;
        transition: all 0.3s ease-in-out;
    }
    .btn-neon-red:hover {
        background-color: #ff5270 !important;
        box-shadow: 0 0 15px rgba(233, 69, 96, 0.5) !important;
    }
</style>

</body>
</html>