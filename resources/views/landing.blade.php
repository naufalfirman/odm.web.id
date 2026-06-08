<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ODM. OFFICIAL | Streetwear Culture</title>
    <meta name="description" content="Koleksi kaos OFFICIAL eksklusif dengan desain modern dan premium.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <nav id="navbar">
        <div class="container">
            <a href="#" class="logo">ODM.<span>OFFICIAL</span></a>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#koleksi">Koleksi</a></li>
                <li><a href="#tentang">Tentang Kami</a></li>
                <li><a href="{{ route('login') }}" class="cta-nav">Admin</a></li>
            </ul>
            <div class="menu-toggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>

    <header id="home" class="hero">
        <div class="container">
            <div class="hero-content">
                <span class="badge">Limited Edition 2024</span>
                <h1>ELEVATE YOUR <span>STREET STYLE</span></h1>
                <p>Temukan koleksi kaos OFFICIAL premium dengan desain unik yang mendefinisikan jati dirimu. Kualitas tanpa kompromi untuk gaya hidup urban.</p>
                <div class="hero-btns">
                    <a href="#koleksi" class="btn btn-primary">Lihat Koleksi</a>
                    <a href="https://instagram.com/odm.official_" target="_blank" class="btn btn-outline">Instagram</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="{{ asset('assets/hero.png') }}" alt="ODM. OFFICIAL Hero T-Shirt">
            </div>
        </div>
    </header>

    <section id="koleksi" class="products">
        <div class="container">
            <div class="section-header">
                <h2>Koleksi <span>Terbaru</span></h2>
                <p>Desain eksklusif yang hanya tersedia dalam jumlah terbatas.</p>
            </div>
            <div class="product-grid">
                @foreach($products as $product)
                <div class="product-card">
                    <div class="product-img">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('assets/product1.png') }}" alt="{{ $product->name }}">
                        <div class="product-overlay">
                            <a href="https://wa.me/6288215016454?text=Halo%20ODM.OFFICIAL,%20saya%20ingin%20memesan%20{{ urlencode($product->name) }}" target="_blank" class="btn btn-cart">Pesan via WA</a>
                        </div>
                    </div>
                    <div class="product-info">
                        <h3>{{ $product->name }}</h3>
                        <p class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <p style="color: #a0a0a0; font-size: 0.8rem; margin-top: 5px;">Stok: {{ $product->stock }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="tentang" class="about">
        <div class="container">
            <div class="about-grid">
                <div class="about-text">
                    <h2>Mengapa <span>ODM. OFFICIAL?</span></h2>
                    <div class="feature">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <h4>Bahan Premium</h4>
                            <p>Menggunakan katun combed 24s/30s kualitas ekspor yang nyaman dipakai seharian.</p>
                        </div>
                    </div>
                    <div class="feature">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <h4>Sablon High Definition</h4>
                            <p>Teknik sablon modern yang tahan lama dan tidak mudah retak.</p>
                        </div>
                    </div>
                    <div class="feature">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <h4>Desain Eksklusif</h4>
                            <p>Setiap artwork dikerjakan oleh desainer profesional dengan visi streetwear masa depan.</p>
                        </div>
                    </div>
                </div>
                <div class="about-stats">
                    <div class="stat-card">
                        <h3>10k+</h3>
                        <p>Produk Terjual</p>
                    </div>
                    <div class="stat-card">
                        <h3>500+</h3>
                        <p>Review Bintang 5</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <a href="#" class="logo">ODM.<span>OFFICIAL</span></a>
                    <p>Authentic Streetwear Culture since 2024.</p>
                </div>
                <div class="footer-links">
                    <h4>Navigasi</h4>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#koleksi">Koleksi</a></li>
                        <li><a href="#tentang">Tentang Kami</a></li>
                    </ul>
                </div>
                <div class="footer-social">
                    <h4>Social Media</h4>
                    <div class="social-icons">
                        <a href="https://instagram.com/odm.official_" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 ODM. OFFICIAL. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('script.js') }}"></script>
</body>
</html>
