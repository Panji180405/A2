<footer class="footer-custom">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <h5><i class="fas fa-car me-2"></i>Rental Mobil</h5>
                <p class="text">Solusi terbaik untuk kebutuhan transportasi Anda. Kami menyediakan berbagai pilihan mobil berkualitas dengan harga terjangkau.</p>
                <div class="social-icons mt-3">
                    <a href="https://www.facebook.com/share/1BKoiunqVW/?mibextid=wwXIfr"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.instagram.com/panjinm_018?igsh=bGZ1ejdtenhmZXA3&utm_source=qr"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.youtube.com/@panskuy6289"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-6">
                <h5>Menu</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="mb-2"><a href="{{ route('mobil') }}">Mobil</a></li>
                    <li class="mb-2"><a href="{{ route('layanan') }}">Layanan</a></li>
                    <li class="mb-2"><a href="{{ route('tentang') }}">Tentang</a></li>
                    <li class="mb-2"><a href="{{ route('kontak') }}">Kontak</a></li>
                </ul>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <h5>Layanan</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#">Sewa Harian</a></li>
                    <li class="mb-2"><a href="#">Sewa Mingguan</a></li>
                    <li class="mb-2"><a href="#">Sewa Bulanan</a></li>
                    <li class="mb-2"><a href="#">Antar Jemput</a></li>
                    <li class="mb-2"><a href="#">Asuransi</a></li>
                </ul>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <h5>Kontak</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i>Jl. Pasirluhur No.14</li>
                    <li class="mb-2"><i class="fas fa-phone me-2"></i>082115226937</li>
                    <li class="mb-2"><i class="fas fa-envelope me-2"></i> panjinurholipahmuslim@gmail.com</li>
                    <li class="mb-2"><i class="fas fa-clock me-2"></i>08:00 - 21:00 WIB</li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom text-center">
            <p class="mb-0">&copy; 2026 Rental Mobil. All rights reserved.</p>
        </div>
    </div>
</footer>

<style>
.footer-custom {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
    color: rgba(255,255,255,0.8);
    padding: 60px 0 30px;
    margin-top: auto;
}

.footer-custom h5 {
    color: #e94560;
    font-weight: 600;
    margin-bottom: 20px;
    font-size: 1.1rem;
}

.footer-custom a {
    color: rgba(255,255,255,0.7);
    text-decoration: none;
    transition: all 0.3s ease;
}

.footer-custom a:hover {
    color: #e94560;
    transform: translateX(5px);
}

.footer-custom .social-icons a {
    display: inline-block;
    width: 40px;
    height: 40px;
    line-height: 40px;
    text-align: center;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    margin-right: 10px;
    transition: all 0.3s ease;
}

.footer-custom .social-icons a:hover {
    background: #e94560;
    color: white;
    transform: translateY(-5px);
}

.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.1);
    padding-top: 20px;
    margin-top: 40px;
}

@media (max-width: 768px) {
    .footer-custom {
        padding: 40px 0 20px;
    }
    
    .footer-custom .social-icons a {
        width: 35px;
        height: 35px;
        line-height: 35px;
        font-size: 14px;
    }
}
</style>