@extends('layouts.app')

@section('title', 'Mobil')

@section('content')
<section class="py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="text-center mb-5 fade-in">
            <h2 class="display-5 fw-bold">Koleksi <span style="color: #e94560;">Mobil</span></h2>
            <p class="text-muted">Pilih mobil favorit Anda dari koleksi terbaik kami</p>
        </div>
        
        <!-- Filter -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-body">
                <form>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="fw-bold">Tipe Mobil</label>
                            <select class="form-select">
                                <option>Semua</option>
                                <option>SUV</option>
                                <option>Sedan</option>
                                <option>MPV</option>
                                <option>Hatchback</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold">Transmisi</label>
                            <select class="form-select">
                                <option>Semua</option>
                                <option>Manual</option>
                                <option>Matic</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold">Harga Maksimal</label>
                            <select class="form-select">
                                <option>Rp 500K</option>
                                <option>Rp 750K</option>
                                <option>Rp 1.000K</option>
                                <option>Rp 1.500K</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-danger w-100" style="background: #e94560; border: none; border-radius: 10px;">
                                <i class="fas fa-filter me-2"></i>Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Mobil List -->
        <div class="row g-4">
            @php
                $mobilList = [
                    ['Toyota Innova', 'SUV', 'Matic', '7 Kursi', 'Rp 650K', 'images/innova.jpg'],
                    ['Honda CR-V', 'SUV', 'Matic', '5 Kursi', 'Rp 750K', 'images/crv.jpg'],
                    ['Mitsubishi Xpander', 'MPV', 'Manual', '7 Kursi', 'Rp 550K', 'images/xpander.jpg'],
                    ['Suzuki Ertiga', 'MPV', 'Manual', '7 Kursi', 'Rp 500K', 'images/ertiga.jpg'],
                    ['Toyota Camry', 'Sedan', 'Matic', '5 Kursi', 'Rp 900K', 'images/camry.jpg'],
                    ['Honda Brio', 'Hatchback', 'Manual', '5 Kursi', 'Rp 350K', 'images/brio.jpg'],
                    ['Daihatsu Terios', 'SUV', 'Manual', '7 Kursi', 'Rp 600K', 'images/terios.jpg'],
                    ['Toyota Rush', 'SUV', 'Matic', '7 Kursi', 'Rp 680K', 'images/rush.jpg'],
                ];
            @endphp
            
            @foreach($mobilList as $mobil)
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm hover-card" style="border-radius: 15px; transition: all 0.3s;">
                    <img src="https://via.placeholder.com/300x200/0f3460/fff?text={{ $mobil[0] }}" class="card-img-top" style="border-radius: 15px 15px 0 0; height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="card-title fw-bold">{{ $mobil[0] }}</h5>
                            <span class="badge" style="background: #e94560;">{{ $mobil[1] }}</span>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted"><i class="fas fa-cog me-1"></i>{{ $mobil[2] }}</small>
                            <small class="text-muted ms-3"><i class="fas fa-users me-1"></i>{{ $mobil[3] }}</small>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="h5 fw-bold" style="color: #e94560;">{{ $mobil[4] }}</span>
                            <span class="text-muted">/ hari</span>
                        </div>
                        <a href="#" class="btn btn-danger w-100 mt-3" style="background: #e94560; border: none; border-radius: 10px;">
                            <i class="fas fa-shopping-cart me-2"></i>Sewa Sekarang
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <nav class="mt-5">
            <ul class="pagination justify-content-center">
                <li class="page-item disabled">
                    <a class="page-link" href="#">Previous</a>
                </li>
                <li class="page-item active"><a class="page-link" href="#" style="background: #e94560; border-color: #e94560;">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">Next</a>
                </li>
            </ul>
        </nav>
    </div>
</section>

<style>
    .hover-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
    }
    
    .page-link {
        color: #e94560;
    }
    
    .page-item.active .page-link {
        background: #e94560;
        border-color: #e94560;
    }
</style>
@endsection