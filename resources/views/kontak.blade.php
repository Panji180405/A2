@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<section class="py-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <div class="container">
        <div class="text-center mb-5 fade-in">
            <h2 class="display-5 fw-bold">Hubungi <span style="color: #e94560;">Kami</span></h2>
            <p class="text-muted">Kami siap membantu Anda 24 jam sehari</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100 p-4" style="border-radius: 15px;">
                    <div class="text-center mb-4">
                        <div class="d-inline-block p-4 rounded-circle" style="background: rgba(233, 69, 96, 0.1);">
                            <i class="fas fa-map-marker-alt" style="font-size: 40px; color: #e94560;"></i>
                        </div>
                    </div>
                    <h5 class="text-center fw-bold">Alamat</h5>
                    <p class="text-center text-muted">Jl. Pasirluhur No.14, Padasuka, Kec. Cimenyan, Kabupaten Bandung, Jawa Barat 40911, Indonesia<br>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100 p-4" style="border-radius: 15px;">
                    <div class="text-center mb-4">
                        <div class="d-inline-block p-4 rounded-circle" style="background: rgba(233, 69, 96, 0.1);">
                            <i class="fas fa-phone" style="font-size: 40px; color: #e94560;"></i>
                        </div>
                    </div>
                    <h5 class="text-center fw-bold">Telepon</h5>
                    <p class="text-center text-muted">082115226937<br>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100 p-4" style="border-radius: 15px;">
                    <div class="text-center mb-4">
                        <div class="d-inline-block p-4 rounded-circle" style="background: rgba(233, 69, 96, 0.1);">
                            <i class="fas fa-envelope" style="font-size: 40px; color: #e94560;"></i>
                        </div>
                    </div>
                    <h5 class="text-center fw-bold">Email</h5>
                    <p class="text-center text-muted">panjinurholipahmuslim@gmail.com<br>
                </div>
            </div>
        </div>
        
        <!-- Form Kontak -->
        <div class="card border-0 shadow-lg mt-5" style="border-radius: 20px; overflow: hidden;">
            <div class="row g-0">
                <div class="col-lg-5" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);">
                    <div class="p-5 text-white h-100 d-flex flex-column justify-content-center">
                        <h3 class="fw-bold mb-4">Kirim Pesan</h3>
                        <p class="text-white-50">Isi form di samping untuk menghubungi kami. Tim kami akan merespon dalam waktu 24 jam.</p>
                        <div class="mt-4">
                            <div class="mb-3">
                                <i class="fas fa-clock me-2" style="color: #e94560;"></i>
                                <span>Senin - Jumat: 08:00 - 21:00</span>
                            </div>
                            <div>
                                <i class="fas fa-clock me-2" style="color: #e94560;"></i>
                                <span>Sabtu - Minggu: 09:00 - 17:00</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="p-5">
                        <form>
                            <div class="mb-3">
                                <label class="fw-bold">Nama Lengkap</label>
                                <input type="text" class="form-control" style="border-radius: 10px; padding: 12px;">
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold">Email</label>
                                <input type="email" class="form-control" style="border-radius: 10px; padding: 12px;">
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold">Subjek</label>
                                <input type="text" class="form-control" style="border-radius: 10px; padding: 12px;">
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold">Pesan</label>
                                <textarea class="form-control" rows="4" style="border-radius: 10px; padding: 12px;"></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger w-100 py-3" style="background: #e94560; border: none; border-radius: 10px; font-weight: 600;">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection