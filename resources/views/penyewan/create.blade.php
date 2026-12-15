<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Mobil - DriveEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; color: #ffffff;">

<div class="container" style="max-width: 550px;">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-white">
            <i class="fas fa-key me-2" style="color: #e94560;"></i>Buka Transaksi Sewa
        </h3>
        <p class="text-white-50 small">Pilih penyewa dan armada mobil yang tersedia</p>
    </div>

    <div class="card border-0 shadow-lg p-3 custom-card" 
         style="background-color: rgba(22, 33, 62, 0.8); backdrop-filter: blur(10px); border-radius: 20px; border: 1px solid rgba(233, 69, 96, 0.2) !important;">
        <div class="card-body">
            <form method="POST" action="{{ url('/penyewan/simpan') }}">
                @csrf

                <div class="mb-3">
                    <label class="text-white-50 small mb-2"><i class="fas fa-user me-2"></i>Nama Penyewa</label>
                    <select name="id_pelanggan" class="form-select text-white border-0 py-2.5 px-3 custom-input" required style="background-color: #1a1a2e; border-radius: 10px;">
                        <option value="" disabled selected>-- Pilih Pelanggan --</option>
                        @foreach($pelanggans as $p)
                            <option value="{{ $p->id_pelanggan }}">{{ $p->nama_pelanggan }} (NIK: {{ $p->nik }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="text-white-50 small mb-2"><i class="fas fa-car me-2"></i>Pilih Armada Mobil (Hanya yang Tersedia)</label>
                    <select name="id_mobil" class="form-select text-white border-0 py-2.5 px-3 custom-input" required style="background-color: #1a1a2e; border-radius: 10px;">
                        <option value="" disabled selected>-- Pilih Mobil --</option>
                        @foreach($mobils as $m)
                            <option value="{{ $m->id_mobil }}">{{ $m->nama_mobil }} - Rp {{ number_format($m->harga_sewa, 0, ',', '.') }}/hari</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="text-white-50 small mb-2"><i class="fas fa-calendar-alt me-2"></i>Tanggal Mulai Sewa</label>
                    <input type="date" name="tanggal_sewa" class="form-control text-white border-0 py-2.5 px-3 custom-input" required style="background-color: #1a1a2e; border-radius: 10px;">
                </div>

                <div class="mb-4">
                    <label class="text-white-50 small mb-2"><i class="fas fa-calendar-check me-2"></i>Tanggal Rencana Kembali</label>
                    <input type="date" name="tanggal_back" id="tgl_kembali" name="tanggal_kembali" class="form-control text-white border-0 py-2.5 px-3 custom-input" required style="background-color: #1a1a2e; border-radius: 10px;">
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="/penyewan" class="btn btn-outline-light rounded-pill px-4 btn-custom-back"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 btn-custom-submit shadow" style="background-color: #e94560; border: none;"><i class="fas fa-check me-1"></i> Konfirmasi Sewa</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .custom-input { color: #ffffff !important; transition: all 0.3s ease; }
    .custom-input:focus { background-color: #16213e !important; box-shadow: 0 0 0 0.25rem rgba(233, 69, 96, 0.25) !important; outline: 0; }
    select.custom-input option { background-color: #1a1a2e; color: #ffffff; }
    .btn-custom-submit:hover { background-color: #ff5270 !important; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(233, 69, 96, 0.4) !important; transition: all 0.3s ease; }
    .btn-custom-back:hover { transform: translateY(-2px); transition: all 0.3s ease; }
</style>
</body>
</html>