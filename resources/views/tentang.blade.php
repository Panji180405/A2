@extends('layouts.app')

@section('title', 'Tentang')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 fade-in">
                <div class="position-relative">
                    <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
                        <img src="https://via.placeholder.com/600x400/0f3460/fff?text=Rental+Mobil" class="img-fluid" alt="Rental Mobil">
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 fade-in">
                <h2 class="display-5 fw-bold mb-4">Tentang <span style="color: #e94560;">Kami</span></h2>
                <p class="lead" style="font-size: 1.1rem;">
                    Kami adalah perusahaan rental mobil terpercaya yang telah melayani ribuan pelanggan dengan kepuasan terbaik.
                </p>
                <p class="text-muted">
                    Berdiri sejak tahun 2015, Rental Mobil telah menjadi pilihan utama bagi masyarakat yang membutuhkan transportasi berkualitas dengan harga terjangkau. Kami memiliki armada yang selalu terawat dan modern.
                </p>
                
                <div class="row g-3 mt-4">
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="bg-danger bg-opacity-10 rounded-circle p-3 me-3" style="background: rgba(233, 69, 96, 0.1);">
                                <i class="fas fa-car text-danger" style="color: #e94560;"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">50+ Armada</h6>
                                <small class="text-muted">Mobil siap pakai</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="bg-danger bg-opacity-10 rounded-circle p-3 me-3" style="background: rgba(233, 69, 96, 0.1);">
                                <i class="fas fa-users text-danger" style="color: #e94560;"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">1000+</h6>
                                <small class="text-muted">Pelanggan puas</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="bg-danger bg-opacity-10 rounded-circle p-3 me-3" style="background: rgba(233, 69, 96, 0.1);">
                                <i class="fas fa-star text-danger" style="color: #e94560;"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">4.8/5</h6>
                                <small class="text-muted">Rating pelanggan</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="bg-danger bg-opacity-10 rounded-circle p-3 me-3" style="background: rgba(233, 69, 96, 0.1);">
                                <i class="fas fa-clock text-danger" style="color: #e94560;"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">24/7</h6>
                                <small class="text-muted">Layanan support</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Visi Misi -->
        <div class="row g-4 mt-5">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 p-4" style="border-radius: 15px;">
                    <h4 class="fw-bold mb-3"><i class="fas fa-eye me-2" style="color: #e94560;"></i>Visi</h4>
                    <p class="text-muted">Menjadi perusahaan rental mobil terbaik di Indonesia dengan pelayanan prima dan harga terjangkau.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 p-4" style="border-radius: 15px;">
                    <h4 class="fw-bold mb-3"><i class="fas fa-bullseye me-2" style="color: #e94560;"></i>Misi</h4>
                    <ul class="text-muted">
                        <li class="mb-2">Menyediakan armada mobil berkualitas</li>
                        <li class="mb-2">Memberikan pelayanan terbaik bagi pelanggan</li>
                        <li class="mb-2">Menawarkan harga yang kompetitif</li>
                        <li>Membangun kepercayaan pelanggan</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection