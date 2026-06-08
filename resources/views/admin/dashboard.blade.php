<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | ODM.OFFICIAL</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="{{ asset('dashboard.css') }}">
</head>
<body class="dashboard-body">
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('landing') }}" class="logo">ODM.<span>OFFICIAL</span></a>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="#" class="active"><i class="fas fa-th-large"></i> Dashboard</a></li>
                    <li><a href="#"><i class="fas fa-box"></i> Produk</a></li>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: #a0a0a0; cursor: pointer; display: flex; align-items: center; gap: 15px; padding: 12px 20px; width: 100%; text-align: left;">
                        <i class="fas fa-sign-out-alt"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="top-bar">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Cari produk...">
                </div>
                <div class="user-profile">
                    <div class="avatar">
                        <img src="https://ui-avatars.com/api/?name=Admin+ODM&background=CBFF00&color=050505" alt="Admin">
                    </div>
                </div>
            </header>

            <section class="content-area">
                <div class="content-header">
                    <h1>Kelola <span>Produk</span></h1>
                    <button class="btn btn-primary" id="openModal">
                        <i class="fas fa-plus"></i> Tambah Produk
                    </button>
                </div>

                @if(session('success'))
                <div style="background: rgba(0, 255, 100, 0.1); color: #00ff64; padding: 15px; border-radius: 10px; margin-bottom: 20px; border: 1px solid rgba(0, 255, 100, 0.2);">
                    {{ session('success') }}
                </div>
                @endif

                <!-- Stats -->
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-box"></i></div>
                        <div class="stat-info">
                            <p>Total Produk</p>
                            <h3>{{ $products->count() }}</h3>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
                        <div class="stat-info">
                            <p>Estimasi Nilai</p>
                            <h3>Rp {{ number_format($products->sum(fn($p) => $p->price * $p->stock), 0, ',', '.') }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Product Table -->
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr>
                                <td>
                                    <div class="product-cell">
                                        <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('assets/product1.png') }}" alt="{{ $product->name }}">
                                        <span>{{ $product->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $product->category }}</td>
                                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td>{{ $product->stock }}</td>
                                <td>
                                    <div class="actions">
                                        <button class="btn-icon btn-edit" data-product="{{ json_encode($product) }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon btn-delete">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <!-- Modal Form -->
    <div class="modal" id="productModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Tambah Produk Baru</h2>
                <button class="close-modal">&times;</button>
            </div>
            <form id="productForm" action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div id="methodField"></div>
                <div class="form-group">
                    <label for="name">Nama Produk</label>
                    <input type="text" name="name" id="name" required placeholder="Contoh: Elevate Core Tee">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="category">Kategori</label>
                        <select name="category" id="category" required>
                            <option value="Streetwear">Streetwear</option>
                            <option value="Basics">Basics</option>
                            <option value="Accessories">Accessories</option>
                            <option value="Limited">Limited Edition</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="price">Harga (Rp)</label>
                        <input type="number" name="price" id="price" required placeholder="199000">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="stock">Stok</label>
                        <input type="number" name="stock" id="stock" required placeholder="50">
                    </div>
                    <div class="form-group">
                        <label for="image">Upload Gambar</label>
                        <input type="file" name="image" id="image" accept="image/*">
                    </div>
                </div>
                <div class="form-group">
                    <div id="imagePreview" class="image-preview">
                        <span>Preview Gambar</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline close-modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('productModal');
        const productForm = document.getElementById('productForm');
        const modalTitle = document.getElementById('modalTitle');
        const methodField = document.getElementById('methodField');
        const imagePreview = document.getElementById('imagePreview');

        document.getElementById('openModal').addEventListener('click', () => {
            productForm.reset();
            productForm.action = "{{ route('products.store') }}";
            methodField.innerHTML = '';
            modalTitle.innerText = 'Tambah Produk Baru';
            imagePreview.innerHTML = '<span>Preview Gambar</span>';
            modal.classList.add('active');
        });

        document.querySelectorAll('.close-modal').forEach(btn => {
            btn.addEventListener('click', () => modal.classList.remove('active'));
        });

        document.querySelectorAll('.btn-edit').forEach(btn => {
            btn.addEventListener('click', () => {
                const product = JSON.parse(btn.dataset.product);
                productForm.action = `/admin/products/${product.id}`;
                methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';
                modalTitle.innerText = 'Edit Produk';
                
                document.getElementById('name').value = product.name;
                document.getElementById('category').value = product.category;
                document.getElementById('price').value = product.price;
                document.getElementById('stock').value = product.stock;
                
                if (product.image) {
                    imagePreview.innerHTML = `<img src="/storage/${product.image}" alt="Preview">`;
                } else {
                    imagePreview.innerHTML = '<span>Preview Gambar</span>';
                }
                
                modal.classList.add('active');
            });
        });

        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    imagePreview.innerHTML = `<img src="${event.target.result}" alt="Preview">`;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
