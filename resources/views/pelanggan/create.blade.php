<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggan - DriveEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; color: #ffffff;">

<div class="container" style="max-width: 550px;">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-white">
            <i class="fas fa-user-plus me-2" style="color: #e94560;"></i>Daftar Pelanggan Baru
        </h3>
        <p class="text-white-50 small">Masukkan data identitas lengkap pelanggan rental</p>
    </div>

    <div class="card border-0 shadow-lg p-3 custom-card" 
         style="background-color: rgba(22, 33, 62, 0.8); backdrop-filter: blur(10px); border-radius: 20px; border: 1px solid rgba(233, 69, 96, 0.2) !important;">
        <div class="card-body">
            <form method="POST" action="{{ url('/pelanggan/simpan') }}">
                @csrf
                <div class="mb-3">
                    <label class="text-white-50 small mb-2"><i class="fas fa-id-card me-2"></i>NIK (No. KTP)</label>
                    <input type="text" name="nik" class="form-control text-white border-0 py-2.5 px-3 custom-input" required style="background-color: #1a1a2e; border-radius: 10px;">
                </div>
                <div class="mb-3">
                    <label class="text-white-50 small mb-2"><i class="fas fa-user me-2"></i>Nama Lengkap</label>
                    <input type="text" name="nama_pelanggan" class="form-control text-white border-0 py-2.5 px-3 custom-input" required style="background-color: #1a1a2e; border-radius: 10px;">
                </div>
                <div class="mb-3">
                    <label class="text-white-50 small mb-2"><i class="fas fa-map-marker-alt me-2"></i>Alamat Tinggal</label>
                    <input type="text" name="alamat" class="form-control text-white border-0 py-2.5 px-3 custom-input" required style="background-color: #1a1a2e; border-radius: 10px;">
                </div>
                <div class="mb-4">
                    <label class="text-white-50 small mb-2"><i class="fas fa-phone me-2"></i>No. Telepon / WhatsApp</label>
                    <input type="text" name="no_telepon" class="form-control text-white border-0 py-2.5 px-3 custom-input" required style="background-color: #1a1a2e; border-radius: 10px;">
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="/pelanggan" class="btn btn-outline-light rounded-pill px-4 btn-custom-back"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 btn-custom-submit shadow" style="background-color: #e94560; border: none;"><i class="fas fa-save me-1"></i> Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .custom-input { color: #ffffff !important; transition: all 0.3s ease; }
    .custom-input:focus { background-color: #16213e !important; box-shadow: 0 0 0 0.25rem rgba(233, 69, 96, 0.25) !important; outline: 0; }
    .btn-custom-submit:hover { background-color: #ff5270 !important; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(233, 69, 96, 0.4) !important; transition: all 0.3s ease; }
    .btn-custom-back:hover { transform: translateY(-2px); transition: all 0.3s ease; }
</style>
</body>
</html>