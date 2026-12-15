@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
<section class="py-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <div class="container">
        <div class="text-center mb-5 fade-in">
            <h2 class="display-5 fw-bold">Layanan <span style="color: #e94560;">Kami</span></h2>
            <p class="text-muted">Berbagai layanan terbaik untuk kebutuhan transportasi Anda</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4" style="border-radius: 15px; transition: all 0.3s;">
                    <div class="text-center mb-3">
                        <div class="d-inline-block p-4 rounded-circle" style="background: rgba(233, 69, 96, 0.1);">
                            <i class="fas fa-calendar-day" style="font-size: 50px; color: #e94560;"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold">Sewa Harian</h5>
                    <p class="text-muted">Sewa mobil harian dengan harga terjangkau. Cocok untuk perjalanan singkat atau kebutuhan harian.</p>
                    <ul class="list-unstyled text-start">
                        <li class="mb-2"><i class="fas fa-check-circle" style="color: #e94560;"></i> Bebas kilometer</li>
                        <li class="mb-2"><i class="fas fa-check-circle" style="color: #e94560;"></i> Asuransi dasar</li>
                        <li class="mb-2"><i class="fas fa-check-circle" style="color: #e94560;"></i> Pengantaran mobil</li>
                    </ul>
                    <a href="#" class="btn btn-outline-danger mt-3" style="border-color: #e94560; color: #e94560; border-radius: 10px;">
                        Mulai Sewa
                    </a>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4" style="border-radius: 15px; transition: all 0.3s; border: 2px solid #e94560;">
                    <div class="text-center mb-3">
                        <div class="d-inline-block p-4 rounded-circle" style="background: rgba(233, 69, 96, 0.1);">
                            <i class="fas fa-calendar-week" style="font-size: 50px; color: #e94560;"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold">Sewa Mingguan</h5>
                    <p class="text-muted">Sewa mingguan dengan harga lebih hemat. Ideal untuk perjalanan bisnis atau liburan.</p>
                    <ul class="list-unstyled text-start">
                        <li class="mb-2"><i class="fas fa-check-circle" style="color: #e94560;"></i> Diskon 15%</li>
                        <li class="mb-2"><i class="fas fa-check-circle" style="color: #e94560;"></i> Asuransi premium</li>
                        <li class="mb-2"><i class="fas fa-check-circle" style="color: #e94560;"></i> Gratis bahan bakar</li>
                    </ul>
                    <a href="#" class="btn btn-danger mt-3" style="background: #e94560; border: none; border-radius: 10px;">
                        Mulai Sewa
                    </a>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4" style="border-radius: 15px; transition: all 0.3s;">
                    <div class="text-center mb-3">
                        <div class="d-inline-block p-4 rounded-circle" style="background: rgba(233, 69, 96, 0.1);">
                            <i class="fas fa-calendar-month" style="font-size: 50px; color: #e94560;"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold">Sewa Bulanan</h5>
                    <p class="text-muted">Solusi transportasi jangka panjang dengan harga paling ekonomis.</p>
                    <ul class="list-unstyled text-start">
                        <li class="mb-2"><i class="fas fa-check-circle" style="color: #e94560;"></i> Diskon 30%</li>
                        <li class="mb-2"><i class="fas fa-check-circle" style="color: #e94560;"></i> Asuransi komprehensif</li>
                        <li class="mb-2"><i class="fas fa-check-circle" style="color: #e94560;"></i> Gratis perawatan</li>
                    </ul>
                    <a href="#" class="btn btn-outline-danger mt-3" style="border-color: #e94560; color: #e94560; border-radius: 10px;">
                        Mulai Sewa
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Additional Services -->
        <div class="row g-4 mt-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
                    <div class="d-flex align-items-center">
                        <div class="me-4">
                            <i class="fas fa-user-shield" style="font-size: 40px; color: #e94560;"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Asuransi</h5>
                            <p class="text-muted mb-0">Perlindungan maksimal selama perjalanan Anda</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
                    <div class="d-flex align-items-center">
                        <div class="me-4">
                            <i class="fas fa-road" style="font-size: 40px; color: #e94560;"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Antar Jemput</h5>
                            <p class="text-muted mb-0">Gratis antar jemput untuk area tertentu</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection