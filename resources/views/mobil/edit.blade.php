<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mobil - DriveEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; color: #ffffff;">

<div class="container" style="max-width: 550px;">
    
    <div class="text-center mb-4">
        <h3 class="fw-bold text-white">
            <i class="fas fa-edit me-2" style="color: #ffb703;"></i>Edit Data Mobil
        </h3>
        <p class="text-white-50 small">Perbarui data spesifikasi atau status ketersediaan armada</p>
    </div>

    <div class="card border-0 shadow-lg p-3 custom-card" 
         style="background-color: rgba(22, 33, 62, 0.8); backdrop-filter: blur(10px); border-radius: 20px; border: 1px solid rgba(255, 183, 3, 0.2) !important;">
        
        <div class="card-body">
            <form method="POST" action="{{ url('/mobil/update/' . $mobil->id_mobil) }}">
                @csrf

                <div class="mb-3">
                    <label class="text-white-50 small mb-2"><i class="fas fa-car me-2"></i>Nama Mobil</label>
                    <input type="text" name="nama_mobil" class="form-control text-white border-0 py-2.5 px-3 custom-input" 
                           value="{{ $mobil->nama_mobil }}" required style="background-color: #1a1a2e; border-radius: 10px;">
                </div>

                <div class="mb-3">
                    <label class="text-white-50 small mb-2"><i class="fas fa-copyright me-2"></i>Merek / Pabrikan</label>
                    <input type="text" name="merek" class="form-control text-white border-0 py-2.5 px-3 custom-input" 
                           value="{{ $mobil->merek }}" required style="background-color: #1a1a2e; border-radius: 10px;">
                </div>

                <div class="mb-3">
                    <label class="text-white-50 small mb-2"><i class="fas fa-id-card me-2"></i>Plat Nomor</label>
                    <input type="text" name="plat_nomor" class="form-control text-white border-0 py-2.5 px-3 custom-input" 
                           value="{{ $mobil->plat_nomor }}" required style="background-color: #1a1a2e; border-radius: 10px;">
                </div>

                <div class="mb-3">
                    <label class="text-white-50 small mb-2"><i class="fas fa-money-bill-wave me-2"></i>Harga Sewa / Hari (Rp)</label>
                    <input type="number" name="harga_sewa" class="form-control text-white border-0 py-2.5 px-3 custom-input" 
                           value="{{ $mobil->harga_sewa }}" required style="background-color: #1a1a2e; border-radius: 10px;">
                </div>

                <div class="mb-4">
                    <label class="text-white-50 small mb-2"><i class="fas fa-info-circle me-2"></i>Status Ketersediaan</label>
                    <select name="status" class="form-select text-white border-0 py-2.5 px-3 custom-input" 
                            style="background-color: #1a1a2e; border-radius: 10px;">
                        <option value="tersedia" {{ $mobil->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="disewa" {{ $mobil->status == 'disewa' ? 'selected' : '' }}>Disewa</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="/mobil" class="btn btn-outline-light rounded-pill px-4 btn-custom-back">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-warning rounded-pill px-4 btn-custom-submit shadow text-dark fw-bold" 
                            style="border: none;">
                        <i class="fas fa-sync-alt me-1"></i> Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .custom-input { color: #ffffff !important; transition: all 0.3s ease; }
    .custom-input:focus { background-color: #16213e !important; box-shadow: 0 0 0 0.25rem rgba(255, 183, 3, 0.25) !important; outline: 0; }
    /* Memastikan opsi select box tidak ikutan transparan/putih saat diklik */
    select.custom-input option { background-color: #1a1a2e; color: #ffffff; }
    .btn-custom-submit { background-color: #ffb703; }
    .btn-custom-submit:hover { background-color: #ffc334 !important; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255, 183, 3, 0.4) !important; transition: all 0.3s ease; }
    .btn-custom-back:hover { transform: translateY(-2px); transition: all 0.3s ease; }
</style>

</body>
</html>