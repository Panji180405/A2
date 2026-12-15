@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section id="home" class="hero-section min-vh-100 d-flex align-items-center position-relative overflow-hidden" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);">
    <!-- Animated Cars Background -->
    <div class="position-absolute w-100 h-100" style="top: 0; left: 0; overflow: hidden; z-index: 1;">
        <div class="car-animation" style="position: absolute; bottom: 20%; animation: moveCar 15s linear infinite;">
            <i class="fas fa-car-side" style="font-size: 80px; color: rgba(233, 69, 96, 0.2);"></i>
        </div>
        <div class="car-animation" style="position: absolute; bottom: 40%; animation: moveCar 20s linear infinite reverse;">
            <i class="fas fa-truck" style="font-size: 60px; color: rgba(233, 69, 96, 0.15);"></i>
        </div>
    </div>
    
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center">
            <div class="col-lg-6 text-white fade-in">
                <h1 class="display-1 fw-bold mb-4">
                    Sewa Mobil <br>
                    <span style="color: #e94560;">Mudah & Cepat</span>
                </h1>
                <p class="lead text-white-50 mb-4" style="font-size: 1.2rem;">
                    Dapatkan mobil impian Anda dengan harga terbaik. Proses cepat, aman, dan terpercaya.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('mobil') }}" class="btn btn-danger btn-lg px-5 py-3 rounded-pill shadow-lg" style="background: #e94560; border: none; transition: all 0.3s;">
                        <i class="fas fa-search me-2"></i>Cari Mobil
                    </a>
                    <a href="{{ route('kontak') }}" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill">
                        <i class="fas fa-phone me-2"></i>Hubungi Kami
                    </a>
                </div>
                
                <!-- Statistik -->
                <div class="row mt-5 g-4">
                    <div class="col-4">
                        <div class="text-center">
                            <h2 class="fw-bold" style="color: #e94560;">500+</h2>
                            <p class="text-white-50">Mobil Tersedia</p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="text-center">
                            <h2 class="fw-bold" style="color: #e94560;">1000+</h2>
                            <p class="text-white-50">Pelanggan Puas</p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="text-center">
                            <h2 class="fw-bold" style="color: #e94560;">99%</h2>
                            <p class="text-white-50">Kepuasan</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 fade-in">
                <div class="card bg-dark bg-opacity-25 border-0 shadow-lg p-4" style="backdrop-filter: blur(10px); border-radius: 20px;">
                    <h4 class="text-white text-center mb-4">Cek Ketersediaan Mobil</h4>
                    <form>
                        <div class="mb-3">
                            <label class="text-white-50">Lokasi</label>
                            <select class="form-select bg-dark text-white border-0">
                                <option>Jakarta</option>
                                <option>Bandung</option>
                                <option>Surabaya</option>
                                <option>Yogyakarta</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="text-white-50">Tanggal Mulai</label>
                                <input type="date" class="form-control bg-dark text-white border-0">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="text-white-50">Tanggal Selesai</label>
                                <input type="date" class="form-control bg-dark text-white border-0">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 py-3" style="background: #e94560; border: none;">
                            <i class="fas fa-search me-2"></i>Cek Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Cars -->
<section id="mobil" class="py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Mobil <span style="color: #e94560;">Populer</span></h2>
            <p class="text-muted">Pilihan mobil terbaik dengan harga terjangkau</p>
        </div>
        
        <div class="row g-4">
            <!-- Car 1 -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm hover-card" style="border-radius: 15px; transition: all 0.3s;">
                    <img src="https://via.placeholder.com/300x200/0f3460/fff?text=Toyota+Innova" class="card-img-top" style="border-radius: 15px 15px 0 0; height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Toyota Innova</h5>
                        <p class="text-muted"><i class="fas fa-users me-2"></i>7 Kursi</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 fw-bold" style="color: #e94560;">Rp 650K</span>
                            <span class="text-muted">/ hari</span>
                        </div>
                        <a href="#" class="btn btn-danger w-100 mt-3" style="background: #e94560; border: none; border-radius: 10px;">
                            <i class="fas fa-shopping-cart me-2"></i>Sewa Sekarang
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Car 2 -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm hover-card" style="border-radius: 15px; transition: all 0.3s;">
                    <img src="https://via.placeholder.com/300x200/0f3460/fff?text=Honda+CR-V" class="card-img-top" style="border-radius: 15px 15px 0 0; height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Honda CR-V</h5>
                        <p class="text-muted"><i class="fas fa-users me-2"></i>5 Kursi</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 fw-bold" style="color: #e94560;">Rp 750K</span>
                            <span class="text-muted">/ hari</span>
                        </div>
                        <a href="#" class="btn btn-danger w-100 mt-3" style="background: #e94560; border: none; border-radius: 10px;">
                            <i class="fas fa-shopping-cart me-2"></i>Sewa Sekarang
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Car 3 -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm hover-card" style="border-radius: 15px; transition: all 0.3s;">
                    <img src="https://via.placeholder.com/300x200/0f3460/fff?text=Mitsubishi+Xpander" class="card-img-top" style="border-radius: 15px 15px 0 0; height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Mitsubishi Xpander</h5>
                        <p class="text-muted"><i class="fas fa-users me-2"></i>7 Kursi</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 fw-bold" style="color: #e94560;">Rp 550K</span>
                            <span class="text-muted">/ hari</span>
                        </div>
                        <a href="#" class="btn btn-danger w-100 mt-3" style="background: #e94560; border: none; border-radius: 10px;">
                            <i class="fas fa-shopping-cart me-2"></i>Sewa Sekarang
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Car 4 -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm hover-card" style="border-radius: 15px; transition: all 0.3s;">
                    <img src="https://via.placeholder.com/300x200/0f3460/fff?text=Suzuki+Ertiga" class="card-img-top" style="border-radius: 15px 15px 0 0; height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Suzuki Ertiga</h5>
                        <p class="text-muted"><i class="fas fa-users me-2"></i>7 Kursi</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 fw-bold" style="color: #e94560;">Rp 500K</span>
                            <span class="text-muted">/ hari</span>
                        </div>
                        <a href="#" class="btn btn-danger w-100 mt-3" style="background: #e94560; border: none; border-radius: 10px;">
                            <i class="fas fa-shopping-cart me-2"></i>Sewa Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="{{ route('mobil') }}" class="btn btn-outline-danger btn-lg px-5" style="border-color: #e94560; color: #e94560; border-radius: 10px;">
                Lihat Semua Mobil <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="layanan" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Keunggulan <span style="color: #e94560;">Kami</span></h2>
            <p class="text-muted">Kenapa harus memilih kami?</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-3 text-center">
                <div class="p-4 feature-card" style="border-radius: 15px; transition: all 0.3s;">
                    <i class="fas fa-shield-alt" style="font-size: 50px; color: #e94560;"></i>
                    <h5 class="mt-3 fw-bold">Terpercaya</h5>
                    <p class="text-muted">Pelayanan terbaik dan terpercaya</p>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="p-4 feature-card" style="border-radius: 15px; transition: all 0.3s;">
                    <i class="fas fa-clock" style="font-size: 50px; color: #e94560;"></i>
                    <h5 class="mt-3 fw-bold">Cepat</h5>
                    <p class="text-muted">Proses cepat dan mudah</p>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="p-4 feature-card" style="border-radius: 15px; transition: all 0.3s;">
                    <i class="fas fa-hand-holding-usd" style="font-size: 50px; color: #e94560;"></i>
                    <h5 class="mt-3 fw-bold">Harga Terjangkau</h5>
                    <p class="text-muted">Harga terbaik di pasaran</p>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="p-4 feature-card" style="border-radius: 15px; transition: all 0.3s;">
                    <i class="fas fa-headset" style="font-size: 50px; color: #e94560;"></i>
                    <h5 class="mt-3 fw-bold">Dukungan 24/7</h5>
                    <p class="text-muted">Layanan customer service 24 jam</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .hover-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
        background: white;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    @keyframes moveCar {
        0% {
            transform: translateX(-100px);
        }
        100% {
            transform: translateX(calc(100vw + 100px));
        }
    }
    
    .car-animation {
        white-space: nowrap;
    }
</style>
@endsection