<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUXORA — Premium Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @keyframes fadeUp {
         from { opacity: 0; transform: translateY(16px); }
         to { opacity: 1; transform: translateY(0); }
}
        :root {
            --bg: #09090b;
            --bg2: #131316;
            --card: #1a1a1f;
            --card-hover: #222228;
            --border: #2a2a32;
            --text: #f4f4f5;
            --muted: #71717a;
            --accent: #c8956c;
            --accent-light: #e8c9a0;
            --accent-dark: #a67650;
            --accent-glow: rgba(200,149,108,0.12);
            --success: #34d399;
            --danger: #f87171;
            --warning: #fbbf24;
            --info: #60a5fa;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }
        .font-display { font-family: 'Cormorant Garamond', serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--muted); }

        .bg-orb {
            position: fixed; border-radius: 50%; filter: blur(120px);
            opacity: 0.3; pointer-events: none; z-index: 0;
            animation: orbFloat 20s ease-in-out infinite;
        }
        .bg-orb-1 { width:500px; height:500px; background: var(--accent-dark); top:-150px; left:-100px; }
        .bg-orb-2 { width:400px; height:400px; background: #4a2c1a; bottom:-100px; right:-100px; animation-delay:-7s; }
        .bg-orb-3 { width:300px; height:300px; background: #1a2c3a; top:50%; left:50%; animation-delay:-14s; }
        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(40px, -30px) scale(1.05); }
            66% { transform: translate(-30px, 20px) scale(0.95); }
        }

        #navbar {
            position: fixed; top:0; left:0; right:0; z-index:100;
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            background: rgba(9,9,11,0.8);
            border-bottom: 1px solid transparent;
            transition: all 0.4s ease;
        }
        #navbar.scrolled { border-bottom-color: var(--border); background: rgba(9,9,11,0.95); }

        .nav-link {
            position: relative; color: var(--muted); font-size: 0.875rem;
            font-weight: 500; letter-spacing: 0.05em; text-transform: uppercase;
            padding: 0.5rem 0; transition: color 0.3s; cursor: pointer;
        }
        .nav-link:hover, .nav-link.active { color: var(--text); }
        .nav-link.active::after {
            content: ''; position: absolute; bottom: -2px; left:0; right:0;
            height: 1px; background: var(--accent); animation: slideIn 0.3s ease;
        }
        @keyframes slideIn { from { transform: scaleX(0); } to { transform: scaleX(1); } }

        .hero-gradient {
            background: linear-gradient(135deg, rgba(200,149,108,0.08) 0%, transparent 50%),
                        linear-gradient(225deg, rgba(74,44,26,0.1) 0%, transparent 50%);
        }
        .hero-title {
            font-size: clamp(3rem, 8vw, 7rem);
            font-weight: 700; line-height: 0.95; letter-spacing: -0.02em;
        }
        .text-gradient {
            background: linear-gradient(135deg, var(--accent-light) 0%, var(--accent) 50%, var(--accent-dark) 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            color: #0a0a0a; font-weight: 600; padding: 0.75rem 2rem;
            border-radius: 0.5rem; border: none; cursor: pointer;
            font-size: 0.875rem; letter-spacing: 0.03em; transition: all 0.3s ease;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 30px var(--accent-glow); }
        .btn-primary:active { transform: translateY(0); }
        .btn-primary:disabled { opacity:0.5; cursor:not-allowed; transform:none; box-shadow:none; }

        .btn-outline {
            background: transparent; color: var(--text); font-weight: 500;
            padding: 0.75rem 2rem; border-radius: 0.5rem;
            border: 1px solid var(--border); cursor: pointer;
            font-size: 0.875rem; transition: all 0.3s ease;
        }
        .btn-outline:hover { border-color: var(--accent); color: var(--accent); }

        .btn-ghost {
            background: transparent; color: var(--muted); border: none;
            cursor: pointer; padding: 0.5rem; border-radius: 0.375rem; transition: all 0.2s;
        }
        .btn-ghost:hover { color: var(--text); background: rgba(255,255,255,0.05); }

        .btn-danger {
            background: rgba(248,113,113,0.1); color: var(--danger);
            border: 1px solid rgba(248,113,113,0.2);
            padding: 0.5rem 1rem; border-radius: 0.375rem;
            cursor: pointer; font-size: 0.8rem; transition: all 0.2s;
        }
        .btn-danger:hover { background: rgba(248,113,113,0.2); }

        .btn-sm { padding: 0.4rem 1rem; font-size: 0.8rem; }

        .product-card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 1rem; overflow: hidden;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94); cursor: pointer;
        }
        .product-card:hover {
            transform: translateY(-8px);
            border-color: rgba(200,149,108,0.3);
            box-shadow: 0 20px 60px rgba(0,0,0,0.4), 0 0 40px var(--accent-glow);
        }
        .product-card .img-wrap {
            position: relative; aspect-ratio: 4/5; overflow: hidden; background: var(--bg2);
        }
        .product-card .img-wrap img {
            width:100%; height:100%; object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .product-card:hover .img-wrap img { transform: scale(1.08); }
        .product-card .card-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(to top, rgba(9,9,11,0.9) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.4s;
            display: flex; align-items: flex-end; justify-content: center; padding: 1.5rem;
        }
        .product-card:hover .card-overlay { opacity: 1; }

        .category-badge {
            display: inline-block; padding: 0.2rem 0.6rem; border-radius: 999px;
            font-size: 0.7rem; font-weight: 500; letter-spacing: 0.05em;
            text-transform: uppercase; background: var(--accent-glow);
            color: var(--accent); border: 1px solid rgba(200,149,108,0.15);
        }

        .filter-pill {
            padding: 0.5rem 1.25rem; border-radius: 999px;
            border: 1px solid var(--border); background: transparent;
            color: var(--muted); font-size: 0.8rem; font-weight: 500;
            cursor: pointer; transition: all 0.3s; white-space: nowrap;
        }
        .filter-pill:hover { border-color: var(--accent); color: var(--accent); }
        .filter-pill.active { background: var(--accent); border-color: var(--accent); color: #0a0a0a; }

        #cart-overlay {
            position: fixed; inset:0; z-index:200;
            background: rgba(0,0,0,0.6); backdrop-filter: blur(4px);
            opacity: 0; pointer-events: none; transition: opacity 0.3s;
        }
        #cart-overlay.open { opacity:1; pointer-events:auto; }
        #cart-sidebar {
            position: fixed; top:0; right:0; bottom:0; z-index:201;
            width: min(440px, 90vw); background: var(--bg2);
            border-left: 1px solid var(--border);
            transform: translateX(100%);
            transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            display: flex; flex-direction: column;
        }
        #cart-sidebar.open { transform: translateX(0); }

        #modal-overlay {
            position: fixed; inset:0; z-index:300;
            background: rgba(0,0,0,0.7); backdrop-filter: blur(8px);
            opacity: 0; pointer-events: none; transition: opacity 0.3s;
            display: flex; align-items: center; justify-content: center; padding: 1rem;
        }
        #modal-overlay.open { opacity:1; pointer-events:auto; }
        #modal-box {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 1rem; max-width: 600px; width: 100%;
            max-height: 90vh; overflow-y: auto;
            transform: scale(0.9) translateY(20px);
            transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        #modal-overlay.open #modal-box { transform: scale(1) translateY(0); }

        .form-input {
            width: 100%; padding: 0.75rem 1rem; background: var(--bg);
            border: 1px solid var(--border); border-radius: 0.5rem;
            color: var(--text); font-size: 0.875rem;
            font-family: 'DM Sans', sans-serif;
            transition: border-color 0.2s, box-shadow 0.2s; outline: none;
        }
        .form-input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-glow); }
        .form-input::placeholder { color: var(--muted); }
        .form-label {
            display: block; font-size: 0.8rem; font-weight: 500;
            color: var(--muted); margin-bottom: 0.4rem;
            text-transform: uppercase; letter-spacing: 0.05em;
        }
        select.form-input { appearance: none; cursor: pointer; }
        textarea.form-input { resize: vertical; min-height: 80px; }

        .data-table { width:100%; border-collapse: collapse; }
        .data-table th {
            text-align: left; padding: 0.75rem 1rem;
            font-size: 0.75rem; font-weight: 600; color: var(--muted);
            text-transform: uppercase; letter-spacing: 0.08em;
            border-bottom: 1px solid var(--border);
        }
        .data-table td {
            padding: 0.85rem 1rem; font-size: 0.85rem;
            border-bottom: 1px solid rgba(42,42,50,0.5); vertical-align: middle;
        }
        .data-table tr:hover td { background: rgba(255,255,255,0.02); }

        .status-badge {
            display: inline-flex; align-items: center; gap: 0.35rem;
            padding: 0.25rem 0.75rem; border-radius: 999px;
            font-size: 0.75rem; font-weight: 500;
        }
        .status-badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; }
        .status-menunggu { background: rgba(251,191,36,0.1); color: var(--warning); }
        .status-menunggu::before { background: var(--warning); }
        .status-diproses { background: rgba(96,165,250,0.1); color: var(--info); }
        .status-diproses::before { background: var(--info); }
        .status-dikirim { background: rgba(167,139,250,0.1); color: #a78bfa; }
        .status-dikirim::before { background: #a78bfa; }
        .status-selesai { background: rgba(52,211,153,0.1); color: var(--success); }
        .status-selesai::before { background: var(--success); }
        .status-dibatalkan { background: rgba(248,113,113,0.1); color: var(--danger); }
        .status-dibatalkan::before { background: var(--danger); }

        #toast-container {
            position: fixed; top: 5rem; right: 1.5rem; z-index: 500;
            display: flex; flex-direction: column; gap: 0.5rem;
        }
        .toast {
            padding: 0.85rem 1.25rem; border-radius: 0.75rem;
            font-size: 0.85rem; font-weight: 500;
            display: flex; align-items: center; gap: 0.6rem;
            min-width: 280px; max-width: 400px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.4);
            animation: toastIn 0.4s ease forwards; border: 1px solid;
        }
        .toast.success { background: rgba(6,78,59,0.9); border-color: rgba(52,211,153,0.3); color: #a7f3d0; }
        .toast.error { background: rgba(127,29,29,0.9); border-color: rgba(248,113,113,0.3); color: #fecaca; }
        .toast.info { background: rgba(30,58,138,0.9); border-color: rgba(96,165,250,0.3); color: #bfdbfe; }
        .toast.removing { animation: toastOut 0.3s ease forwards; }
        @keyframes toastIn { from { opacity:0; transform: translateX(40px); } to { opacity:1; transform: translateX(0); } }
        @keyframes toastOut { to { opacity:0; transform: translateX(40px) scale(0.95); } }

        .stat-card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 1rem; padding: 1.5rem; transition: all 0.3s;
        }
        .stat-card:hover { border-color: rgba(200,149,108,0.2); }

        .reveal {
            opacity: 0; transform: translateY(30px);
            transition: all 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .reveal.visible { opacity:1; transform: translateY(0); }

        #app { transition: opacity 0.3s; }
        #app.fading { opacity: 0; }

        @keyframes badgePulse { 0% { transform: scale(1); } 50% { transform: scale(1.3); } 100% { transform: scale(1); } }
        .badge-pulse { animation: badgePulse 0.3s ease; }

        #mobile-menu {
            position: fixed; inset: 0; z-index: 150;
            background: rgba(9,9,11,0.98); backdrop-filter: blur(20px);
            display: flex; flex-direction: column; align-items: center;
            justify-content: center; gap: 2rem;
            opacity: 0; pointer-events: none; transition: opacity 0.3s;
        }
        #mobile-menu.open { opacity:1; pointer-events:auto; }
        #mobile-menu .nav-link { font-size: 1.25rem; letter-spacing: 0.1em; }

        .shimmer {
            background: linear-gradient(90deg, var(--card) 25%, var(--card-hover) 50%, var(--card) 75%);
            background-size: 200% 100%; animation: shimmer 1.5s infinite; border-radius: 0.5rem;
        }
        @keyframes shimmer { to { background-position: -200% 0; } }

        .particle {
            position: fixed; width: 2px; height: 2px; background: var(--accent);
            border-radius: 50%; pointer-events: none; opacity: 0; z-index: 0;
            animation: particleFloat linear infinite;
        }
        @keyframes particleFloat {
            0% { opacity:0; transform: translateY(100vh) scale(0); }
            10% { opacity:0.6; } 90% { opacity:0.2; }
            100% { opacity:0; transform: translateY(-10vh) scale(1); }
        }

        .empty-state { text-align: center; padding: 4rem 2rem; }
        .empty-state i { font-size: 3rem; color: var(--border); margin-bottom: 1rem; }
        .confirm-actions { display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 1.5rem; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: 0.01ms !important; transition-duration: 0.01ms !important; }
        }
    </style>
</head>
<body>

    <div class="bg-orb bg-orb-1"></div>
    <div class="bg-orb bg-orb-2"></div>
    <div class="bg-orb bg-orb-3"></div>
    <div id="particles"></div>

    <nav id="navbar">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between h-16">
            <a class="font-display text-2xl font-bold tracking-wide cursor-pointer" onclick="navigate('home')" style="color:var(--accent-light)">LUXORA</a>
            <div class="hidden md:flex items-center gap-8">
                <span class="nav-link" data-nav="home" onclick="navigate('home')">Beranda</span>
                <span class="nav-link" data-nav="shop" onclick="navigate('shop')">Koleksi</span>
                <span class="nav-link" data-nav="orders" onclick="navigate('orders')" id="nav-orders" style="display:none">Pesanan</span>
                <span class="nav-link" data-nav="admin" onclick="navigate('admin')" id="nav-admin" style="display:none">Dashboard</span>
            </div>
            <div class="flex items-center gap-3">
                <button class="btn-ghost relative" onclick="openCart()" aria-label="Keranjang">
                    <i class="fa-solid fa-bag-shopping text-lg"></i>
                    <span id="cart-badge" class="absolute -top-1 -right-1 w-5 h-5 rounded-full text-xs font-bold flex items-center justify-center" style="background:var(--accent); color:#0a0a0a; display:none;">0</span>
                </button>
                <div id="user-menu" class="hidden md:block"></div>
                <button class="btn-ghost md:hidden" onclick="toggleMobileMenu()" aria-label="Menu">
                    <i class="fa-solid fa-bars text-lg" id="hamburger-icon"></i>
                </button>
            </div>
        </div>
    </nav>

    <div id="mobile-menu">
        <span class="nav-link" onclick="navigate('home'); toggleMobileMenu()">Beranda</span>
        <span class="nav-link" onclick="navigate('shop'); toggleMobileMenu()">Koleksi</span>
        <span class="nav-link" onclick="navigate('orders'); toggleMobileMenu()" id="mobile-nav-orders" style="display:none">Pesanan</span>
        <span class="nav-link" onclick="navigate('admin'); toggleMobileMenu()" id="mobile-nav-admin" style="display:none">Dashboard</span>
        <div id="mobile-user-menu"></div>
    </div>

    <main id="app" class="relative z-10 pt-16"></main>

    <div id="cart-overlay" onclick="closeCart()"></div>
    <aside id="cart-sidebar">
        <div class="flex items-center justify-between p-6 border-b" style="border-color:var(--border)">
            <h3 class="font-display text-xl font-bold">Keranjang</h3>
            <button class="btn-ghost" onclick="closeCart()"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>
        <div id="cart-items" class="flex-1 overflow-y-auto p-6"></div>
        <div id="cart-footer" class="p-6 border-t" style="border-color:var(--border); display:none;">
            <div class="flex justify-between mb-1 text-sm" style="color:var(--muted)"><span>Subtotal</span><span id="cart-subtotal"></span></div>
            <div class="flex justify-between mb-4 text-lg font-bold"><span>Total</span><span id="cart-total" style="color:var(--accent-light)"></span></div>
            <button class="btn-primary w-full" onclick="checkout()">Checkout Sekarang</button>
        </div>
    </aside>

    <div id="modal-overlay" onclick="handleModalOverlayClick(event)">
        <div id="modal-box" onclick="event.stopPropagation()"></div>
    </div>

    <div id="toast-container"></div>

<script>
// ============================================
// KONFIGURASI — Sesuaikan path file API Anda
// ============================================
const API_URL = 'api.php';

// ============================================
// STATE APLIKASI
// ============================================
const state = {
    user: JSON.parse(localStorage.getItem('luxora_user')) || null,
    products: [],
    cart: JSON.parse(localStorage.getItem('luxora_cart')) || [],
    orders: [],
    currentView: 'home',
    filters: { category: '', search: '' }
};

// ============================================
// HELPER: Cari produk dengan aman (string == number)
// Ini menyelesaikan bug utama: PHP kembalikan ID sebagai string "1",
// tapi JavaScript kadang bandingkan dengan number 1
// ============================================
function findProduct(id) {
    return state.products.find(p => String(p.id) === String(id));
}

function formatRupiah(num) {
    return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
}

function getProductImage(product) {
    return product.foto || 'https://picsum.photos/seed/product-' + product.id + '/600/750';
}

function getCategories() {
    return [...new Set(state.products.map(p => p.kategori).filter(Boolean))];
}

function getFilteredProducts() {
    let list = [...state.products];
    if (state.filters.category) list = list.filter(p => p.kategori === state.filters.category);
    if (state.filters.search) {
        const q = state.filters.search.toLowerCase();
        list = list.filter(p =>
            (p.nama_produk || '').toLowerCase().includes(q) ||
            (p.deskripsi || '').toLowerCase().includes(q) ||
            (p.kategori || '').toLowerCase().includes(q)
        );
    }
    return list;
}

// ============================================
// API LAYER
// ============================================
async function apiCall(action, data = {}) {
    const formData = new FormData();
    formData.append('action', action);
    Object.entries(data).forEach(([k, v]) => formData.append(k, v));
    try {
        const res = await fetch(API_URL, { method: 'POST', body: formData });
        return await res.json();
    } catch (e) {
        console.error('API Error:', e);
        return { success: false, message: 'Gagal terhubung ke server' };
    }
}

// ============================================
// AUTH
// ============================================
async function login(email, password) {
    const res = await apiCall('login', { email, password });
    if (res.success) {
        state.user = res.data;
        localStorage.setItem('luxora_user', JSON.stringify(res.data));
        updateNavUI();
        navigate('home');
        showToast('Selamat datang, ' + res.data.name, 'success');
    } else {
        showToast(res.message, 'error');
    }
    return res;
}

async function register(name, email, password) {
    const res = await apiCall('register', { name, email, password });
    if (res.success) {
        showToast('Registrasi berhasil! Silakan login.', 'success');
        openLoginModal();
    } else {
        showToast(res.message, 'error');
    }
    return res;
}

function logout() {
    state.user = null;
    localStorage.removeItem('luxora_user');
    // Bersihkan keranjang saat logout
    state.cart = [];
    saveCart();
    updateCartBadge();
    updateNavUI();
    navigate('home');
    showToast('Berhasil logout', 'info');
}

// ============================================
// PRODUK
// ============================================
async function fetchProducts() {
    const res = await apiCall('get_products');
    if (res.success) {
        state.products = res.data;
    } else {
        // Fallback demo jika server mati
        state.products = [
            { id:1, nama_produk:'Silk Evening Gown', kategori:'Fashion', harga:2850000, stok:12, foto:'https://picsum.photos/seed/silk-gown/600/750', deskripsi:'Gaun malam premium dari sutra murni.' },
            { id:2, nama_produk:'Leather Crossbody Bag', kategori:'Aksesoris', harga:1250000, stok:25, foto:'https://picsum.photos/seed/leather-bag/600/750', deskripsi:'Tas selempang kulit asli finishing matte.' },
            { id:3, nama_produk:'Ceramic Desk Lamp', kategori:'Dekorasi', harga:890000, stok:8, foto:'https://picsum.photos/seed/desk-lamp/600/750', deskripsi:'Lampu meja keramik buatan tangan.' },
            { id:4, nama_produk:'Cashmere Winter Scarf', kategori:'Fashion', harga:680000, stok:30, foto:'https://picsum.photos/seed/cashmere/600/750', deskripsi:'Syal kasmir lembut motif klasik.' },
            { id:5, nama_produk:'Artisan Coffee Set', kategori:'Dekorasi', harga:450000, stok:15, foto:'https://picsum.photos/seed/coffee-set/600/750', deskripsi:'Set kopi keramik handmade.' },
            { id:6, nama_produk:'Gold Pendant Necklace', kategori:'Aksesoris', harga:1750000, stok:5, foto:'https://picsum.photos/seed/gold-pendant/600/750', deskripsi:'Kalung liontin emas 18 karat.' },
        ];
    }
    return state.products;
}

async function saveProduct(data) {
    const res = await apiCall('save_product', data);
    if (res.success) {
        showToast(res.message, 'success');
        await fetchProducts();
        closeModal();
        // FIX: update konten saja, jangan renderAdmin() yang hancurkan halaman
        if (state.currentView === 'admin') updateAdminContent();
    } else {
        showToast(res.message || 'Gagal menyimpan produk', 'error');
    }
    return res;
}

async function deleteProduct(id) {
    const res = await apiCall('delete_product', { id });
    if (res.success) {
        showToast(res.message, 'success');
        await fetchProducts();
        // FIX: update konten saja
        if (state.currentView === 'admin') updateAdminContent();
    }
}

// ============================================
// PESANAN
// ============================================
async function fetchOrders() {
    const data = state.user?.role === 'admin' ? {} : { user_id: state.user?.id };
    const res = await apiCall('get_orders', data);
    if (res.success) state.orders = res.data;
    else state.orders = [];
    return state.orders;
}

async function createOrder() {
    if (!state.user) {
        showToast('Silakan login terlebih dahulu', 'error');
        openLoginModal();
        return false;
    }
    if (state.cart.length === 0) return false;

    for (const item of state.cart) {
        const res = await apiCall('create_order', {
            user_id: state.user.id,
            product_id: item.id,
            jumlah: item.qty,
            total_harga: Number(item.harga) * Number(item.qty)
        });
        if (!res.success) {
            showToast(res.message, 'error');
            return false;
        }
    }

    // Pesanan berhasil — kosongkan keranjang
    state.cart = [];
    saveCart();
    closeCart();
    updateCartBadge();
    showToast('Pesanan berhasil dibuat!', 'success');

    // Refresh stok produk & buka halaman pesanan
    await fetchProducts();
    navigate('orders');
    return true;
}

async function updateOrderStatus(id, status) {
    var res = await apiCall('update_order_status', { id: id, status: status });
    if (res.success) {
        showToast('Status pesanan diupdate', 'success');
        await fetchOrders();
        updateOrdersContent();
    } else {
        showToast(res.message || 'Gagal update status', 'error');
    }
}

// ============================================
// KERANJANG — WAJIB LOGIN DULU
// ============================================
function addToCart(productId, qty = 1) {
    // FIX #1: Cek login sebelum izinkan tambah ke keranjang
    if (!state.user) {
        showToast('Silakan login terlebih dahulu', 'error');
        openLoginModal();
        return;
    }

    // FIX #2: Pakai findProduct() yang sudah aman (String comparison)
    const product = findProduct(productId);
    if (!product) {
        showToast('Produk tidak ditemukan', 'error');
        return;
    }

    if (Number(product.stok) < qty) {
        showToast('Stok tidak mencukupi', 'error');
        return;
    }

    // Cek apakah sudah ada di keranjang
    const existing = state.cart.find(i => String(i.id) === String(productId));
    if (existing) {
        if (Number(product.stok) < existing.qty + qty) {
            showToast('Stok tidak mencukupi', 'error');
            return;
        }
        existing.qty += qty;
    } else {
        // Simpan data lengkap produk ke keranjang
        state.cart.push({
            id: product.id,
            nama_produk: product.nama_produk,
            kategori: product.kategori,
            harga: Number(product.harga),
            stok: Number(product.stok),
            foto: product.foto,
            deskripsi: product.deskripsi,
            qty: qty
        });
    }

    saveCart();
    updateCartBadge();
    showToast(product.nama_produk + ' ditambahkan ke keranjang', 'success');
}

function removeFromCart(index) {
    state.cart.splice(index, 1);
    saveCart();
    updateCartBadge();
    renderCartSidebar();
}

function updateCartQty(index, newQty) {
    if (newQty < 1) { removeFromCart(index); return; }
    state.cart[index].qty = newQty;
    saveCart();
    updateCartBadge();
    renderCartSidebar();
}

// FIX #3: Pastikan harga selalu di-Number() supaya tidak NaN
function getCartTotal() {
    return state.cart.reduce((sum, item) => sum + (Number(item.harga) * Number(item.qty)), 0);
}

function getCartCount() {
    return state.cart.reduce((sum, item) => sum + Number(item.qty), 0);
}

function saveCart() {
    localStorage.setItem('luxora_cart', JSON.stringify(state.cart));
}

// ============================================
// NAVIGASI & UI
// ============================================
function navigate(view) {
    const app = document.getElementById('app');
    app.classList.add('fading');
    setTimeout(() => {
        state.currentView = view;
        updateNavUI();
        window.scrollTo({ top: 0, behavior: 'instant' });
        switch(view) {
            case 'home': renderHome(); break;
            case 'shop': renderShop(); break;
            case 'orders': renderOrders(); break;
            case 'admin': renderAdmin(); break;
            case 'detail': renderProductDetail(); break;   // <-- TAMBAHKAN INI
            default: renderHome();
        }
        app.classList.remove('fading');
        setTimeout(initRevealObserver, 50);
    }, 250);
}

function updateNavUI() {
    document.querySelectorAll('.nav-link[data-nav]').forEach(el => {
        el.classList.toggle('active', el.dataset.nav === state.currentView);
    });
    const isLogged = !!state.user;
    const isAdmin = state.user?.role === 'admin';
    document.getElementById('nav-orders').style.display = isLogged ? '' : 'none';
    document.getElementById('nav-admin').style.display = isAdmin ? '' : 'none';
    document.getElementById('mobile-nav-orders').style.display = isLogged ? '' : 'none';
    document.getElementById('mobile-nav-admin').style.display = isAdmin ? '' : 'none';

    const userHTML = isLogged ? `
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold" style="background:var(--accent-glow); color:var(--accent)">
                ${(state.user.name || 'U').charAt(0).toUpperCase()}
            </div>
            <span class="text-sm hidden lg:inline" style="color:var(--muted)">${state.user.name}</span>
            <button class="btn-ghost" onclick="logout()" title="Logout"><i class="fa-solid fa-right-from-bracket text-sm"></i></button>
        </div>
    ` : `<button class="btn-outline btn-sm" onclick="openLoginModal()">Masuk</button>`;
    document.getElementById('user-menu').innerHTML = userHTML;
    document.getElementById('mobile-user-menu').innerHTML = isLogged ?
        `<button class="btn-outline" onclick="logout(); toggleMobileMenu()" style="margin-top:1rem">Logout</button>` :
        `<button class="btn-primary" onclick="openLoginModal(); toggleMobileMenu()" style="margin-top:1rem">Masuk</button>`;
}

function updateCartBadge() {
    const badge = document.getElementById('cart-badge');
    const count = getCartCount();
    badge.textContent = count;
    badge.style.display = count > 0 ? 'flex' : 'none';
    badge.classList.remove('badge-pulse');
    void badge.offsetWidth;
    badge.classList.add('badge-pulse');
}

// ============================================
// TOAST
// ============================================
function showToast(message, type = 'info') {
    const container = document.getElementById('toast-container');
    const icons = { success:'fa-check-circle', error:'fa-circle-exclamation', info:'fa-circle-info' };
    const toast = document.createElement('div');
    toast.className = 'toast ' + type;
    toast.innerHTML = '<i class="fa-solid ' + (icons[type]||icons.info) + '"></i><span>' + message + '</span>';
    container.appendChild(toast);
    setTimeout(() => {
        toast.classList.add('removing');
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}

// ============================================
// MODAL
// ============================================
function openModal(html) {
    document.getElementById('modal-box').innerHTML = html;
    document.getElementById('modal-overlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeModal() {
    document.getElementById('modal-overlay').classList.remove('open');
    document.body.style.overflow = '';
}
function handleModalOverlayClick(e) {
    if (e.target === document.getElementById('modal-overlay')) closeModal();
}

// ============================================
// CART SIDEBAR
// ============================================
function openCart() {
    renderCartSidebar();
    document.getElementById('cart-overlay').classList.add('open');
    document.getElementById('cart-sidebar').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeCart() {
    document.getElementById('cart-overlay').classList.remove('open');
    document.getElementById('cart-sidebar').classList.remove('open');
    document.body.style.overflow = '';
}

function renderCartSidebar() {
    const container = document.getElementById('cart-items');
    const footer = document.getElementById('cart-footer');

    if (state.cart.length === 0) {
        container.innerHTML = '<div class="empty-state"><i class="fa-solid fa-bag-shopping"></i><p style="color:var(--muted)">Keranjang masih kosong</p><button class="btn-outline btn-sm" style="margin-top:1rem" onclick="closeCart(); navigate(\'shop\')">Mulai Belanja</button></div>';
        footer.style.display = 'none';
        return;
    }

    container.innerHTML = state.cart.map((item, idx) => {
        const hargaNum = Number(item.harga) || 0;
        const subtotalItem = hargaNum * Number(item.qty);
        return '<div class="flex gap-4 mb-4 pb-4" style="border-bottom: 1px solid var(--border)">' +
            '<img src="' + getProductImage(item) + '" alt="' + (item.nama_produk||'') + '" class="w-20 h-24 object-cover rounded-lg flex-shrink-0" onerror="this.src=\'https://picsum.photos/seed/fallback-' + item.id + '/200/240\'">' +
            '<div class="flex-1 min-w-0">' +
                '<p class="font-medium text-sm truncate">' + (item.nama_produk || 'Produk') + '</p>' +
                '<p class="text-sm mt-1" style="color:var(--accent)">' + formatRupiah(hargaNum) + '</p>' +
                '<p class="text-xs mt-0.5" style="color:var(--muted)">Subtotal: ' + formatRupiah(subtotalItem) + '</p>' +
                '<div class="flex items-center gap-2 mt-2">' +
                    '<button class="btn-ghost" style="width:28px;height:28px;display:flex;align-items:center;justify-content:center;font-size:0.8rem" onclick="updateCartQty(' + idx + ', ' + (Number(item.qty) - 1) + ')"><i class="fa-solid fa-minus"></i></button>' +
                    '<span class="text-sm w-6 text-center">' + item.qty + '</span>' +
                    '<button class="btn-ghost" style="width:28px;height:28px;display:flex;align-items:center;justify-content:center;font-size:0.8rem" onclick="updateCartQty(' + idx + ', ' + (Number(item.qty) + 1) + ')"><i class="fa-solid fa-plus"></i></button>' +
                '</div>' +
            '</div>' +
            '<button class="btn-ghost self-start" onclick="removeFromCart(' + idx + ')" style="color:var(--danger)"><i class="fa-solid fa-trash-can text-xs"></i></button>' +
        '</div>';
    }).join('');

    footer.style.display = 'block';
    document.getElementById('cart-subtotal').textContent = formatRupiah(getCartTotal());
    document.getElementById('cart-total').textContent = formatRupiah(getCartTotal());
}

function checkout() {
    if (!state.user) {
        showToast('Silakan login terlebih dahulu', 'error');
        closeCart();
        openLoginModal();
        return;
    }
    openConfirmModal('Konfirmasi Pesanan', 'Apakah Anda yakin ingin melanjutkan checkout? Pesanan: ' + getCartCount() + ' item dengan total ' + formatRupiah(getCartTotal()), async () => {
        await createOrder();
    });
}

// ============================================
// AUTH MODALS
// ============================================
function openLoginModal() {
    openModal(
        '<div class="p-8">' +
            '<div class="flex justify-between items-center mb-6">' +
                '<h2 class="font-display text-2xl font-bold">Masuk</h2>' +
                '<button class="btn-ghost" onclick="closeModal()"><i class="fa-solid fa-xmark"></i></button>' +
            '</div>' +
            '<form onsubmit="handleLogin(event)">' +
                '<div class="mb-4"><label class="form-label">Email</label><input type="email" class="form-input" id="login-email" placeholder="nama@email.com" required></div>' +
                '<div class="mb-6"><label class="form-label">Password</label><input type="password" class="form-input" id="login-password" placeholder="Masukkan password" required></div>' +
                '<button type="submit" class="btn-primary w-full" id="login-btn">Masuk</button>' +
            '</form>' +
            '<p class="text-center text-sm mt-4" style="color:var(--muted)">Belum punya akun? <span class="cursor-pointer" style="color:var(--accent)" onclick="openRegisterModal()">Daftar sekarang</span></p>' +
            '<div class="mt-4 p-3 rounded-lg text-xs" style="background:var(--bg); border:1px solid var(--border); color:var(--muted)">' +
                '<p class="font-medium mb-1" style="color:var(--text)">Demo Login:</p>' +
                '<p>Admin: admin@luxora.com / admin123</p>' +
                '<p>Pembeli: budi@email.com / budi123</p>' +
            '</div>' +
        '</div>'
    );
}

function openRegisterModal() {
    openModal(
        '<div class="p-8">' +
            '<div class="flex justify-between items-center mb-6">' +
                '<h2 class="font-display text-2xl font-bold">Daftar</h2>' +
                '<button class="btn-ghost" onclick="closeModal()"><i class="fa-solid fa-xmark"></i></button>' +
            '</div>' +
            '<form onsubmit="handleRegister(event)">' +
                '<div class="mb-4"><label class="form-label">Nama Lengkap</label><input type="text" class="form-input" id="reg-name" placeholder="Nama Anda" required></div>' +
                '<div class="mb-4"><label class="form-label">Email</label><input type="email" class="form-input" id="reg-email" placeholder="nama@email.com" required></div>' +
                '<div class="mb-6"><label class="form-label">Password</label><input type="password" class="form-input" id="reg-password" placeholder="Minimal 6 karakter" required minlength="6"></div>' +
                '<button type="submit" class="btn-primary w-full" id="reg-btn">Daftar</button>' +
            '</form>' +
            '<p class="text-center text-sm mt-4" style="color:var(--muted)">Sudah punya akun? <span class="cursor-pointer" style="color:var(--accent)" onclick="openLoginModal()">Masuk</span></p>' +
        '</div>'
    );
}

async function handleLogin(e) {
    e.preventDefault();
    const btn = document.getElementById('login-btn');
    btn.disabled = true; btn.textContent = 'Memproses...';
    await login(document.getElementById('login-email').value, document.getElementById('login-password').value);
    btn.disabled = false; btn.textContent = 'Masuk';
    if (state.user) closeModal();
}

async function handleRegister(e) {
    e.preventDefault();
    const btn = document.getElementById('reg-btn');
    btn.disabled = true; btn.textContent = 'Memproses...';
    await register(document.getElementById('reg-name').value, document.getElementById('reg-email').value, document.getElementById('reg-password').value);
    btn.disabled = false; btn.textContent = 'Daftar';
}

function openConfirmModal(title, message, onConfirm) {
    openModal(
        '<div class="p-8">' +
            '<h3 class="font-display text-xl font-bold mb-2">' + title + '</h3>' +
            '<p class="text-sm" style="color:var(--muted)">' + message + '</p>' +
            '<div class="confirm-actions">' +
                '<button class="btn-outline btn-sm" onclick="closeModal()">Batal</button>' +
                '<button class="btn-primary btn-sm" id="confirm-btn">Ya, Lanjutkan</button>' +
            '</div>' +
        '</div>'
    );
    document.getElementById('confirm-btn').onclick = async () => {
        document.getElementById('confirm-btn').disabled = true;
        await onConfirm();
        closeModal();
    };
}

// ============================================
// PRODUCT DETAIL MODAL openProductDetail
// ============================================
// ============================================
// RENDER: PRODUCT DETAIL (HALAMAN PENUH)
// ============================================
function renderProductDetail() {
    var product = findProduct(state.selectedProductId);
    if (!product) {
        showToast('Produk tidak ditemukan', 'error');
        navigate('shop');
        return;
    }

    var hargaNum = Number(product.harga) || 0;
    var stokNum = Number(product.stok) || 0;
    var isAvailable = stokNum > 0;
    var catEscaped = (product.kategori || 'Umum').replace(/'/g, "\\'");

    // Cari produk terkait (kategori sama, ID berbeda)
    var related = state.products.filter(function(p) {
        return String(p.id) !== String(product.id) && p.kategori === product.kategori;
    }).slice(0, 4);

    // Kalau kurang dari 4, isi dari produk lain
    if (related.length < 4) {
        var existingIds = related.map(function(r) { return String(r.id); });
        existingIds.push(String(product.id));
        var others = state.products.filter(function(p) {
            return existingIds.indexOf(String(p.id)) === -1;
        }).slice(0, 4 - related.length);
        related = related.concat(others);
    }

    // Render related cards
    var relatedHTML = '';
    if (related.length > 0) {
        related.forEach(function(r, i) { relatedHTML += renderProductCard(r, i * 0.08); });
    }

    // Status stok visual
    var stokHTML = '';
    if (stokNum > 10) {
        stokHTML = '<span style="color:var(--success)"><i class="fa-solid fa-circle-check mr-1"></i>Tersedia (' + stokNum + ' stok)</span>';
    } else if (stokNum > 0) {
        stokHTML = '<span style="color:var(--warning)"><i class="fa-solid fa-triangle-exclamation mr-1"></i>Sisa ' + stokNum + ' stok</span>';
    } else {
        stokHTML = '<span style="color:var(--danger)"><i class="fa-solid fa-circle-xmark mr-1"></i>Stok habis</span>';
    }

    document.getElementById('app').innerHTML =
        '<section class="py-8 px-6">' +
            '<div class="max-w-7xl mx-auto">' +

                // Tombol kembali
                '<button class="btn-ghost mb-6 text-sm flex items-center gap-2" onclick="navigate(\'shop\')" style="color:var(--muted)">' +
                    '<i class="fa-solid fa-arrow-left"></i> Kembali ke Koleksi' +
                '</button>' +

                // Konten utama
                '<div class="grid md:grid-cols-2 gap-8 md:gap-12 mb-20">' +

                    // Gambar besar
                    '<div class="reveal">' +
                        '<div class="relative rounded-2xl overflow-hidden" style="border:1px solid var(--border)">' +
                            '<img src="' + getProductImage(product) + '" alt="' + (product.nama_produk || '') + '" class="w-full aspect-[4/5] object-cover" onerror="this.src=\'https://picsum.photos/seed/fallback-' + product.id + '/600/750\'">' +
                            (!isAvailable ? '<div class="absolute top-4 left-4 px-3 py-1.5 rounded-lg text-sm font-bold" style="background:rgba(248,113,113,0.95); color:#fff">STOK HABIS</div>' : '') +
                        '</div>' +
                    '</div>' +

                    // Info produk
                    '<div class="reveal" style="transition-delay:0.15s">' +
                        '<span class="category-badge mb-4 inline-block">' + (product.kategori || 'Umum') + '</span>' +
                        '<h1 class="font-display text-3xl md:text-4xl font-bold mb-4 leading-tight">' + (product.nama_produk || '') + '</h1>' +
                        '<p class="text-3xl font-bold mb-6" style="color:var(--accent-light)">' + formatRupiah(hargaNum) + '</p>' +

                        // Divider
                        '<div class="h-px mb-6" style="background:var(--border)"></div>' +

                        // Stok
                        '<div class="flex items-center gap-2 mb-6 text-sm">' +
                            '<span style="color:var(--muted)">Ketersediaan:</span> ' + stokHTML +
                        '</div>' +

                        // Deskripsi
                        '<div class="mb-8">' +
                            '<h3 class="text-sm font-semibold uppercase tracking-wider mb-3" style="color:var(--muted)">Deskripsi Produk</h3>' +
                            '<p class="text-sm leading-relaxed" style="color:#a1a1aa">' + (product.deskripsi || 'Tidak ada deskripsi tersedia untuk produk ini.') + '</p>' +
                        '</div>' +

                        // Jumlah + Tambah ke keranjang
                        '<div class="flex flex-col sm:flex-row gap-4">' +
                            '<div class="flex items-center border rounded-lg" style="border-color:var(--border)">' +
                                '<button class="btn-ghost" style="padding:0.75rem 1rem" onclick="var q=document.getElementById(\'detail-qty\'); q.value=Math.max(1,parseInt(q.value)-1)"><i class="fa-solid fa-minus text-xs"></i></button>' +
                                '<input type="number" value="1" min="1" max="' + stokNum + '" id="detail-qty" class="w-14 text-center bg-transparent border-none outline-none text-sm font-medium" style="color:var(--text)">' +
                                '<button class="btn-ghost" style="padding:0.75rem 1rem" onclick="var q=document.getElementById(\'detail-qty\'); q.value=Math.min(' + stokNum + ',parseInt(q.value)+1)"><i class="fa-solid fa-plus text-xs"></i></button>' +
                            '</div>' +
                            '<button class="btn-primary flex-1 flex items-center justify-center gap-2" onclick="addToCart(\'' + product.id + '\', parseInt(document.getElementById(\'detail-qty\').value))" ' + (!isAvailable ? 'disabled' : '') + '>' +
                                '<i class="fa-solid fa-bag-shopping"></i> ' + (!isAvailable ? 'Stok Habis' : 'Tambah ke Keranjang') +
                            '</button>' +
                        '</div>' +

                        // Info tambahan
                        '<div class="mt-8 grid grid-cols-3 gap-3">' +
                            '<div class="text-center p-3 rounded-lg" style="background:var(--bg); border:1px solid var(--border)">' +
                                '<i class="fa-solid fa-truck-fast text-sm mb-2 block" style="color:var(--accent)"></i>' +
                                '<p class="text-xs" style="color:var(--muted)">Gratis Ongkir</p>' +
                            '</div>' +
                            '<div class="text-center p-3 rounded-lg" style="background:var(--bg); border:1px solid var(--border)">' +
                                '<i class="fa-solid fa-shield-halved text-sm mb-2 block" style="color:var(--accent)"></i>' +
                                '<p class="text-xs" style="color:var(--muted)">Garansi Resmi</p>' +
                            '</div>' +
                            '<div class="text-center p-3 rounded-lg" style="background:var(--bg); border:1px solid var(--border)">' +
                                '<i class="fa-solid fa-rotate-left text-sm mb-2 block" style="color:var(--accent)"></i>' +
                                '<p class="text-xs" style="color:var(--muted)">30 Hari Retur</p>' +
                            '</div>' +
                        '</div>' +
                    '</div>' +
                '</div>' +

                // Produk terkait
                (related.length > 0 ?
                    '<div>' +
                        '<div class="mb-8 reveal">' +
                            '<p class="text-sm font-medium tracking-widest uppercase mb-3" style="color:var(--accent)">Rekomendasi</p>' +
                            '<h2 class="font-display text-2xl md:text-3xl font-bold">Produk Serupa</h2>' +
                        '</div>' +
                        '<div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6" id="detail-related">' + relatedHTML + '</div>' +
                    '</div>'
                : '') +

            '</div>' +
        '</section>';

    initRevealObserver();
}

// ============================================
// ADMIN PRODUCT FORM MODAL
// ============================================
function openProductForm(productId) {
    const product = productId ? findProduct(productId) : null;
    const isEdit = !!product;

    openModal(
        '<div class="p-8">' +
            '<div class="flex justify-between items-center mb-6">' +
                '<h2 class="font-display text-2xl font-bold">' + (isEdit ? 'Edit Produk' : 'Tambah Produk') + '</h2>' +
                '<button class="btn-ghost" onclick="closeModal()"><i class="fa-solid fa-xmark"></i></button>' +
            '</div>' +
            '<form onsubmit="handleSaveProduct(event, ' + (product ? "'" + product.id + "'" : 'null') + ')">' +
                '<input type="hidden" id="pf-id" value="' + (product ? product.id : '') + '">' +
                '<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">' +
                    '<div class="md:col-span-2"><label class="form-label">Nama Produk</label><input type="text" class="form-input" id="pf-nama" value="' + (product ? product.nama_produk : '') + '" required></div>' +
                    '<div><label class="form-label">Kategori</label><input type="text" class="form-input" id="pf-kategori" value="' + (product ? product.kategori : '') + '" placeholder="Contoh: Fashion" required></div>' +
                    '<div><label class="form-label">Harga (Rp)</label><input type="number" class="form-input" id="pf-harga" value="' + (product ? product.harga : '') + '" required></div>' +
                    '<div><label class="form-label">Stok</label><input type="number" class="form-input" id="pf-stok" value="' + (product ? product.stok : '') + '" required></div>' +
                    '<div><label class="form-label">URL Foto</label><input type="url" class="form-input" id="pf-foto" value="' + (product ? (product.foto || '') : '') + '" placeholder="https://..."></div>' +
                    '<div class="md:col-span-2"><label class="form-label">Deskripsi</label><textarea class="form-input" id="pf-deskripsi" rows="3">' + (product ? (product.deskripsi || '') : '') + '</textarea></div>' +
                '</div>' +
                '<div class="flex gap-3 justify-end">' +
                    '<button type="button" class="btn-outline btn-sm" onclick="closeModal()">Batal</button>' +
                    '<button type="submit" class="btn-primary btn-sm" id="pf-submit">' + (isEdit ? 'Simpan Perubahan' : 'Tambah Produk') + '</button>' +
                '</div>' +
            '</form>' +
        '</div>'
    );
}

async function handleSaveProduct(e, editId) {
    e.preventDefault();
    const btn = document.getElementById('pf-submit');
    btn.disabled = true; btn.textContent = 'Menyimpan...';
    await saveProduct({
        id: editId || '',
        nama_produk: document.getElementById('pf-nama').value,
        kategori: document.getElementById('pf-kategori').value,
        harga: document.getElementById('pf-harga').value,
        stok: document.getElementById('pf-stok').value,
        foto: document.getElementById('pf-foto').value,
        deskripsi: document.getElementById('pf-deskripsi').value
    });
    btn.disabled = false; btn.textContent = editId ? 'Simpan Perubahan' : 'Tambah Produk';
}

// ============================================
// RENDER: PRODUCT CARD (reusable)
// ID dikirim sebagai STRING dalam onclick supaya aman
// ============================================
function renderProductCard(product, delay) {
    delay = delay || 0;
    var hargaNum = Number(product.harga) || 0;
    var stokNum = Number(product.stok) || 0;
    var isAvailable = stokNum > 0;

    return '<div class="product-card reveal" style="transition-delay:' + delay + 's" onclick="state.selectedProductId=\'' + product.id + '\'; navigate(\'detail\')">' +
        '<div class="img-wrap">' +
            '<img src="' + getProductImage(product) + '" alt="' + (product.nama_produk || '') + '" loading="lazy" onerror="this.src=\'https://picsum.photos/seed/fallback-' + product.id + '/600/750\'">' +
            '<div class="card-overlay">' +
                '<button class="btn-primary btn-sm w-full" onclick="event.stopPropagation(); addToCart(\'' + product.id + '\')" ' + (!isAvailable ? 'disabled style="opacity:0.5"' : '') + '>' +
                    '<i class="fa-solid fa-bag-shopping mr-2"></i>' + (!isAvailable ? 'Habis' : 'Tambah ke Keranjang') +
                '</button>' +
            '</div>' +
            (!isAvailable ? '<div class="absolute top-3 left-3 px-2 py-1 rounded text-xs font-bold" style="background:rgba(248,113,113,0.9); color:#fff">HABIS</div>' : '') +
        '</div>' +
        '<div class="p-4">' +
            '<span class="category-badge mb-2">' + (product.kategori || 'Umum') + '</span>' +
            '<h3 class="font-medium text-sm mt-2 truncate">' + (product.nama_produk || '') + '</h3>' +
            '<p class="text-base font-bold mt-1" style="color:var(--accent-light)">' + formatRupiah(hargaNum) + '</p>' +
        '</div>' +
    '</div>';
}

// ============================================
// RENDER: HOME
// ============================================
function renderHome() {
    var featured = state.products.slice(0, 4);
    var categories = getCategories();

    var catHTML = '';
    if (categories.length > 0) {
        categories.forEach(function(cat, i) {
            var count = state.products.filter(function(p) { return p.kategori === cat; }).length;
            catHTML += '<div class="group relative overflow-hidden rounded-xl cursor-pointer aspect-[4/3]" onclick="state.filters.category=\'' + cat.replace(/'/g, "\\'") + '\'; navigate(\'shop\')">' +
                '<img src="https://picsum.photos/seed/cat-' + cat + '-' + i + '/400/300" alt="' + cat + '" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">' +
                '<div class="absolute inset-0" style="background: linear-gradient(to top, rgba(9,9,11,0.85), rgba(9,9,11,0.2))"></div>' +
                '<div class="absolute bottom-4 left-4"><p class="font-display text-lg font-bold">' + cat + '</p><p class="text-xs" style="color:var(--muted)">' + count + ' produk</p></div>' +
            '</div>';
        });
    } else {
        catHTML = '<p class="col-span-full text-center" style="color:var(--muted)">Belum ada kategori</p>';
    }

    var featHTML = '';
    if (featured.length > 0) {
        featured.forEach(function(p, i) { featHTML += renderProductCard(p, i * 0.1); });
    } else {
        featHTML = '<div class="col-span-4 text-center py-20" style="color:var(--muted)"><i class="fa-solid fa-spinner fa-spin text-2xl mb-4 block"></i>Memuat produk...</div>';
    }

    document.getElementById('app').innerHTML =
        '<section class="hero-gradient min-h-[90vh] flex items-center relative overflow-hidden">' +
            '<div class="max-w-7xl mx-auto px-6 py-20 grid md:grid-cols-2 gap-12 items-center">' +
                '<div class="reveal">' +
                    '<p class="text-sm font-medium tracking-widest uppercase mb-4" style="color:var(--accent)">Koleksi Terbaru 2025</p>' +
                    '<h1 class="hero-title font-display mb-6">Temukan <span class="text-gradient">Elegansi</span> dalam Setiap Detail</h1>' +
                    '<p class="text-lg leading-relaxed mb-8 max-w-lg" style="color:var(--muted)">Kurasi produk premium pilihan untuk mereka yang menghargai kualitas, gaya, dan keindahan tanpa kompromi.</p>' +
                    '<div class="flex flex-wrap gap-4">' +
                        '<button class="btn-primary" onclick="navigate(\'shop\')">Jelajahi Koleksi <i class="fa-solid fa-arrow-right ml-2"></i></button>' +
                        '<button class="btn-outline" onclick="navigate(\'shop\')">Lihat Katalog</button>' +
                    '</div>' +
                    '<div class="flex gap-10 mt-12">' +
                        '<div><p class="font-display text-3xl font-bold" style="color:var(--accent-light)">500+</p><p class="text-xs mt-1" style="color:var(--muted)">Produk Premium</p></div>' +
                        '<div><p class="font-display text-3xl font-bold" style="color:var(--accent-light)">12K+</p><p class="text-xs mt-1" style="color:var(--muted)">Pelanggan Puas</p></div>' +
                        '<div><p class="font-display text-3xl font-bold" style="color:var(--accent-light)">4.9</p><p class="text-xs mt-1" style="color:var(--muted)">Rating Rata-rata</p></div>' +
                    '</div>' +
                '</div>' +
                '<div class="reveal relative hidden md:block" style="transition-delay:0.2s">' +
                    '<div class="relative">' +
                        '<div class="absolute -inset-4 rounded-2xl opacity-30" style="background: linear-gradient(135deg, var(--accent-dark), transparent); filter:blur(40px)"></div>' +
                        '<img src="https://picsum.photos/seed/hero-luxora/600/750" alt="Hero" class="relative rounded-2xl w-full aspect-[4/5] object-cover" style="border:1px solid var(--border)">' +
                        '<div class="absolute bottom-6 left-6 right-6 p-4 rounded-xl" style="background:rgba(9,9,11,0.85); backdrop-filter:blur(10px); border:1px solid var(--border)">' +
                            '<p class="text-sm font-medium">Bestseller Minggu Ini</p><p class="font-display text-lg font-bold" style="color:var(--accent-light)">Silk Evening Collection</p>' +
                        '</div>' +
                    '</div>' +
                '</div>' +
            '</div>' +
            '<div class="absolute bottom-0 left-0 right-0 h-px" style="background: linear-gradient(to right, transparent, var(--border), transparent)"></div>' +
        '</section>' +

        '<section class="py-20 px-6"><div class="max-w-7xl mx-auto">' +
            '<div class="text-center mb-12 reveal"><p class="text-sm font-medium tracking-widest uppercase mb-3" style="color:var(--accent)">Kategori</p><h2 class="font-display text-3xl md:text-4xl font-bold">Jelajahi Berdasarkan Kategori</h2></div>' +
            '<div class="grid grid-cols-2 md:grid-cols-4 gap-4 reveal" style="transition-delay:0.15s">' + catHTML + '</div>' +
        '</div></section>' +

        '<section class="py-20 px-6" style="background:var(--bg2)"><div class="max-w-7xl mx-auto">' +
            '<div class="flex justify-between items-end mb-12 reveal">' +
                '<div><p class="text-sm font-medium tracking-widest uppercase mb-3" style="color:var(--accent)">Pilihan Terbaik</p><h2 class="font-display text-3xl md:text-4xl font-bold">Produk Unggulan</h2></div>' +
                '<button class="btn-outline btn-sm hidden md:flex" onclick="navigate(\'shop\')">Lihat Semua <i class="fa-solid fa-arrow-right ml-2"></i></button>' +
            '</div>' +
            '<div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">' + featHTML + '</div>' +
            '<div class="text-center mt-8 md:hidden reveal"><button class="btn-outline btn-sm" onclick="navigate(\'shop\')">Lihat Semua <i class="fa-solid fa-arrow-right ml-2"></i></button></div>' +
        '</div></section>' +

        '<section class="py-20 px-6"><div class="max-w-7xl mx-auto"><div class="reveal">' +
            '<div class="relative overflow-hidden rounded-2xl p-12 md:p-20 text-center" style="background: linear-gradient(135deg, #1a1008 0%, #0d0d0f 50%, #0a1018 100%); border: 1px solid var(--border);">' +
                '<div class="absolute top-0 right-0 w-96 h-96 rounded-full" style="background: var(--accent-dark); filter: blur(150px); opacity: 0.15"></div>' +
                '<p class="text-sm font-medium tracking-widest uppercase mb-4" style="color:var(--accent)">Penawaran Eksklusif</p>' +
                '<h2 class="font-display text-3xl md:text-5xl font-bold mb-4">Diskon Hingga <span class="text-gradient">40%</span></h2>' +
                '<p class="text-sm mb-8 max-w-md mx-auto" style="color:var(--muted)">Dapatkan produk premium favorit Anda dengan harga spesial. Berlaku untuk member terdaftar.</p>' +
                (state.user ? '<button class="btn-primary" onclick="navigate(\'shop\')">Belanja Sekarang</button>' : '<button class="btn-primary" onclick="openRegisterModal()">Daftar Sekarang</button>') +
            '</div>' +
        '</div></div></section>' +

        '<footer class="py-12 px-6" style="border-top: 1px solid var(--border)"><div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">' +
            '<div class="flex items-center gap-6"><span class="font-display text-xl font-bold" style="color:var(--accent-light)">LUXORA</span><span class="text-sm" style="color:var(--muted)">Premium Store Experience</span></div>' +
            '<div class="flex gap-4"><a href="#" class="btn-ghost" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a><a href="#" class="btn-ghost" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a><a href="#" class="btn-ghost" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a></div>' +
            '<p class="text-xs" style="color:var(--muted)">&copy; 2025 LUXORA. All rights reserved.</p>' +
        '</div></footer>';
}

// ============================================
// RENDER: SHOP
// ============================================
// ============================================
// RENDER: SHOP (DIPERBAIKI)
// ============================================
function renderShop() {
    var categories = getCategories();

    // Filter pills — pakai data-category attribute untuk update mudah
    var filterHTML = '<button class="filter-pill active" data-category="" onclick="applyFilter(\'\')">Semua</button>';
    categories.forEach(function(c) {
        filterHTML += '<button class="filter-pill" data-category="' + c + '" onclick="applyFilter(\'' + c.replace(/'/g, "\\'") + '\')">' + c + '</button>';
    });

    // Render layout sekali saja — search & filter TIDAK pernah di-replace
    document.getElementById('app').innerHTML =
        '<section class="py-12 px-6"><div class="max-w-7xl mx-auto">' +
            '<div class="mb-10 reveal"><p class="text-sm font-medium tracking-widest uppercase mb-3" style="color:var(--accent)">Koleksi Kami</p><h1 class="font-display text-4xl md:text-5xl font-bold">Semua Produk</h1></div>' +
            '<div class="mb-8 reveal" style="transition-delay:0.1s">' +
                '<div class="flex flex-col md:flex-row gap-4 mb-6">' +
                    '<div class="relative flex-1"><i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-sm" style="color:var(--muted)"></i><input type="text" class="form-input pl-11" id="shop-search" placeholder="Cari produk..." value="' + (state.filters.search || '') + '" oninput="applySearch(this)"></div>' +
                '</div>' +
                '<div class="flex flex-wrap gap-2" id="shop-filters">' + filterHTML + '</div>' +
            '</div>' +
            '<div class="flex justify-between items-center mb-6 reveal" style="transition-delay:0.15s"><p class="text-sm" style="color:var(--muted)" id="shop-count">0 produk ditemukan</p></div>' +
            '<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6" id="shop-grid"></div>' +
        '</div></section>';

    // Isi grid untuk pertama kali
    updateShopContent();
    initRevealObserver();
}

// Hanya update grid & filter state — TIDAK menyentuh input search
function updateShopContent() {
    var filtered = getFilteredProducts();
    var gridEl = document.getElementById('shop-grid');
    var countEl = document.getElementById('shop-count');

    if (!gridEl || !countEl) return;

    // Update angka hasil
    countEl.textContent = filtered.length + ' produk ditemukan';

    // Update pill active state
    document.querySelectorAll('#shop-filters .filter-pill').forEach(function(el) {
        var cat = el.getAttribute('data-category') || '';
        el.classList.toggle('active', cat === (state.filters.category || ''));
    });

    // Update grid — TANPA class reveal (supaya langsung terlihat, tidak perlu observer)
    if (filtered.length > 0) {
        gridEl.innerHTML = filtered.map(function(p, i) {
            var hargaNum = Number(p.harga) || 0;
            var stokNum = Number(p.stok) || 0;
            var isAvailable = stokNum > 0;

            return '<div class="product-card" style="animation: fadeUp 0.3s ease ' + (i * 0.03) + 's both" onclick="openProductDetail(\'' + p.id + '\')">' +
                '<div class="img-wrap">' +
                    '<img src="' + getProductImage(p) + '" alt="' + (p.nama_produk || '') + '" loading="lazy" onerror="this.src=\'https://picsum.photos/seed/fallback-' + p.id + '/600/750\'">' +
                    '<div class="card-overlay">' +
                        '<button class="btn-primary btn-sm w-full" onclick="event.stopPropagation(); addToCart(\'' + p.id + '\')" ' + (!isAvailable ? 'disabled style="opacity:0.5"' : '') + '>' +
                            '<i class="fa-solid fa-bag-shopping mr-2"></i>' + (!isAvailable ? 'Habis' : 'Tambah ke Keranjang') +
                        '</button>' +
                    '</div>' +
                    (!isAvailable ? '<div class="absolute top-3 left-3 px-2 py-1 rounded text-xs font-bold" style="background:rgba(248,113,113,0.9); color:#fff">HABIS</div>' : '') +
                '</div>' +
                '<div class="p-4">' +
                    '<span class="category-badge mb-2">' + (p.kategori || 'Umum') + '</span>' +
                    '<h3 class="font-medium text-sm mt-2 truncate">' + (p.nama_produk || '') + '</h3>' +
                    '<p class="text-base font-bold mt-1" style="color:var(--accent-light)">' + formatRupiah(hargaNum) + '</p>' +
                '</div>' +
            '</div>';
        }).join('');
    } else {
        gridEl.innerHTML = '<div class="col-span-full empty-state"><i class="fa-solid fa-box-open"></i><p style="color:var(--muted)">Tidak ada produk ditemukan</p></div>';
    }
}

// Dipanggil saat mengetik di search — fokus & kursor dijaga
function applySearch(inputEl) {
    var cursorPos = inputEl.selectionStart;
    state.filters.search = inputEl.value;
    updateShopContent();
    // Kembalikan fokus dan posisi kursor ke input
    var restored = document.getElementById('shop-search');
    if (restored) {
        restored.focus();
        restored.selectionStart = restored.selectionEnd = cursorPos;
    }
}

// Dipanggil saat klik filter pill
function applyFilter(category) {
    state.filters.category = category;
    updateShopContent();
}

// ============================================
// RENDER: ORDERS
// ============================================
async function renderOrders() {
    if (!state.user) {
        showToast('Silakan login terlebih dahulu', 'error');
        openLoginModal();
        return;
    }

    var isAdmin = state.user.role === 'admin';

    // Render layout sekali saja — tabel nanti diisi terpisah
    document.getElementById('app').innerHTML =
        '<section class="py-12 px-6"><div class="max-w-7xl mx-auto">' +
            '<div class="mb-10 reveal"><p class="text-sm font-medium tracking-widest uppercase mb-3" style="color:var(--accent)">' + (isAdmin ? 'Manajemen' : 'Riwayat') + '</p><h1 class="font-display text-4xl md:text-5xl font-bold">' + (isAdmin ? 'Semua Pesanan' : 'Pesanan Saya') + '</h1></div>' +
            '<div class="rounded-xl overflow-hidden border reveal" style="border-color:var(--border); background:var(--card); transition-delay:0.1s" id="orders-wrapper">' +
                '<div class="empty-state"><i class="fa-solid fa-spinner fa-spin"></i><p style="color:var(--muted)">Memuat pesanan...</p></div>' +
            '</div>' +
        '</div></section>';

    // Fetch data lalu isi tabel
    await fetchOrders();
    updateOrdersContent(isAdmin);
    initRevealObserver();
}

// Hanya update isi tabel — TIDAK menyentuh layout
function updateOrdersContent(isAdmin) {
    if (typeof isAdmin === 'undefined') {
        isAdmin = state.user && state.user.role === 'admin';
    }

    var wrapper = document.getElementById('orders-wrapper');
    if (!wrapper) return;

    var statuses = ['menunggu', 'diproses', 'dikirim', 'selesai', 'dibatalkan'];

    if (state.orders.length === 0) {
        wrapper.innerHTML = '<div class="empty-state"><i class="fa-solid fa-receipt"></i><p class="text-lg font-medium mb-2">Belum ada pesanan</p><p class="text-sm mb-6" style="color:var(--muted)">Mulai belanja untuk membuat pesanan pertama Anda</p><button class="btn-primary" onclick="navigate(\'shop\')">Mulai Belanja</button></div>';
        return;
    }

    // Build header
    var thead = '<tr>' +
        (isAdmin ? '<th>Pelanggan</th>' : '') +
        '<th>Produk</th><th>Jumlah</th><th>Total</th><th>Status</th>' +
        (isAdmin ? '<th>Aksi</th>' : '') +
    '</tr>';

    // Build rows
    var tbody = '';
    state.orders.forEach(function(o) {
        var statusClass = 'status-' + (o.status || 'menunggu');

        // Select options (hanya untuk admin)
        var selectHTML = '';
        if (isAdmin) {
            selectHTML = '<select class="form-input" style="padding:0.35rem 0.6rem; font-size:0.8rem; width:auto; min-width:120px" onchange="handleStatusChange(this, \'' + o.id + '\')">';
            statuses.forEach(function(s) {
                selectHTML += '<option value="' + s + '"' + ((o.status || 'menunggu') === s ? ' selected' : '') + '>' + s.charAt(0).toUpperCase() + s.slice(1) + '</option>';
            });
            selectHTML += '</select>';
        }

        tbody += '<tr>' +
            (isAdmin ? '<td class="font-medium">' + (o.user_name || '-') + '</td>' : '') +
            '<td>' + (o.product_name || '-') + '</td>' +
            '<td>' + (o.jumlah || 0) + '</td>' +
            '<td class="font-medium" style="color:var(--accent-light)">' + formatRupiah(o.total_harga) + '</td>' +
            '<td><span class="status-badge ' + statusClass + '">' + (o.status || 'menunggu') + '</span></td>' +
            (isAdmin ? '<td>' + selectHTML + '</td>' : '') +
        '</tr>';
    });

    wrapper.innerHTML = '<div class="overflow-x-auto"><table class="data-table"><thead>' + thead + '</thead><tbody>' + tbody + '</tbody></table></div>';
}

// Dipanggil saat admin ubah status — update data lalu refresh TABEL saja
async function handleStatusChange(selectEl, orderId) {
    var newStatus = selectEl.value;
    var oldStatus = selectEl.getAttribute('data-old') || '';

    // Optimistic update: langsung ubah tampilan status badge
    var row = selectEl.closest('tr');
    var badge = row.querySelector('.status-badge');
    if (badge) {
        badge.className = 'status-badge status-' + newStatus;
        badge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
    }

    // Kirim ke server
    var res = await apiCall('update_order_status', { id: orderId, status: newStatus });
    if (res.success) {
        showToast('Status pesanan diupdate', 'success');
        // Refresh data dari server (tapi hanya update tabel, bukan seluruh halaman)
        await fetchOrders();
        updateOrdersContent();
    } else {
        showToast(res.message || 'Gagal update status', 'error');
        // Rollback tampilan jika gagal
        await fetchOrders();
        updateOrdersContent();
    }
}

// ============================================
// RENDER: ADMIN
// ============================================
function renderAdmin() {
    if (!state.user || state.user.role !== 'admin') {
        showToast('Akses ditolak', 'error');
        navigate('home');
        return;
    }

    // Render layout sekali saja — konten diisi terpisah
    document.getElementById('app').innerHTML =
        '<section class="py-12 px-6"><div class="max-w-7xl mx-auto">' +
            '<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-10 reveal">' +
                '<div><p class="text-sm font-medium tracking-widest uppercase mb-3" style="color:var(--accent)">Dashboard Admin</p><h1 class="font-display text-4xl md:text-5xl font-bold">Kelola Toko</h1></div>' +
                '<button class="btn-primary" onclick="openProductForm()"><i class="fa-solid fa-plus mr-2"></i>Tambah Produk</button>' +
            '</div>' +
            '<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10" id="admin-stats"></div>' +
            '<div class="rounded-xl overflow-hidden border mb-10 reveal" style="border-color:var(--border); background:var(--card); transition-delay:0.25s">' +
                '<div class="p-5 flex items-center justify-between" style="border-bottom:1px solid var(--border)"><h3 class="font-display text-lg font-bold">Daftar Produk</h3><button class="btn-outline btn-sm" onclick="openProductForm()"><i class="fa-solid fa-plus mr-1"></i>Tambah</button></div>' +
                '<div id="admin-products-table"></div>' +
            '</div>' +
            '<div class="rounded-xl overflow-hidden border reveal" style="border-color:var(--border); background:var(--card); transition-delay:0.3s">' +
                '<div class="p-5" style="border-bottom:1px solid var(--border)"><div class="flex justify-between items-center"><h3 class="font-display text-lg font-bold">Pesanan Terbaru</h3><button class="btn-ghost text-sm" onclick="navigate(\'orders\')" style="color:var(--accent)">Lihat Semua <i class="fa-solid fa-arrow-right ml-1"></i></button></div></div>' +
                '<div id="admin-orders-table"></div>' +
            '</div>' +
        '</div></section>';

    updateAdminContent();
    initRevealObserver();
}

// Hanya update isi stat cards, tabel produk, dan tabel pesanan
function updateAdminContent() {
    var totalProducts = state.products.length;
    var totalOrders = state.orders.length;
    var totalRevenue = state.orders.filter(function(o) { return (o.status || 'menunggu') !== 'dibatalkan'; }).reduce(function(s, o) { return s + Number(o.total_harga || 0); }, 0);
    var pendingOrders = state.orders.filter(function(o) { return (o.status || 'menunggu') === 'menunggu'; }).length;

    // --- Stat Cards ---
    var statsEl = document.getElementById('admin-stats');
    if (statsEl) {
        statsEl.innerHTML =
            '<div class="stat-card"><div class="flex items-center gap-3 mb-3"><div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background:var(--accent-glow)"><i class="fa-solid fa-box" style="color:var(--accent)"></i></div></div><p class="font-display text-2xl font-bold">' + totalProducts + '</p><p class="text-xs mt-1" style="color:var(--muted)">Total Produk</p></div>' +
            '<div class="stat-card"><div class="flex items-center gap-3 mb-3"><div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background:rgba(96,165,250,0.1)"><i class="fa-solid fa-receipt" style="color:var(--info)"></i></div></div><p class="font-display text-2xl font-bold">' + totalOrders + '</p><p class="text-xs mt-1" style="color:var(--muted)">Total Pesanan</p></div>' +
            '<div class="stat-card"><div class="flex items-center gap-3 mb-3"><div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background:rgba(52,211,153,0.1)"><i class="fa-solid fa-wallet" style="color:var(--success)"></i></div></div><p class="font-display text-2xl font-bold">' + formatRupiah(totalRevenue) + '</p><p class="text-xs mt-1" style="color:var(--muted)">Total Pendapatan</p></div>' +
            '<div class="stat-card"><div class="flex items-center gap-3 mb-3"><div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background:rgba(251,191,36,0.1)"><i class="fa-solid fa-clock" style="color:var(--warning)"></i></div></div><p class="font-display text-2xl font-bold">' + pendingOrders + '</p><p class="text-xs mt-1" style="color:var(--muted)">Menunggu Proses</p></div>';
    }

    // --- Tabel Produk ---
    var prodEl = document.getElementById('admin-products-table');
    if (prodEl) {
        if (state.products.length === 0) {
            prodEl.innerHTML = '<div class="empty-state"><i class="fa-solid fa-box-open"></i><p style="color:var(--muted)">Belum ada produk</p></div>';
        } else {
            var prodRows = '';
            state.products.forEach(function(p) {
                var stokNum = Number(p.stok) || 0;
                var stokColor = stokNum > 5 ? 'var(--success)' : (stokNum > 0 ? 'var(--warning)' : 'var(--danger)');
                prodRows += '<tr>' +
                    '<td><div class="flex items-center gap-3"><img src="' + getProductImage(p) + '" alt="" class="w-10 h-12 object-cover rounded" onerror="this.src=\'https://picsum.photos/seed/fallback-' + p.id + '/80/96\'"><span class="font-medium truncate max-w-[200px]">' + (p.nama_produk || '') + '</span></div></td>' +
                    '<td><span class="category-badge">' + (p.kategori || '-') + '</span></td>' +
                    '<td class="font-medium" style="color:var(--accent-light)">' + formatRupiah(p.harga) + '</td>' +
                    '<td><span style="color:' + stokColor + '">' + stokNum + '</span></td>' +
                    '<td><div class="flex gap-2"><button class="btn-ghost" onclick="openProductForm(\'' + p.id + '\')" title="Edit"><i class="fa-solid fa-pen-to-square text-sm" style="color:var(--info)"></i></button><button class="btn-ghost" onclick="confirmDeleteProduct(\'' + p.id + '\', \'' + (p.nama_produk || '').replace(/'/g, "\\'") + '\')" title="Hapus"><i class="fa-solid fa-trash-can text-sm" style="color:var(--danger)"></i></button></div></td>' +
                '</tr>';
            });
            prodEl.innerHTML = '<div class="overflow-x-auto"><table class="data-table"><thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>' + prodRows + '</tbody></table></div>';
        }
    }

    // --- Tabel Pesanan Terbaru ---
    var ordersEl = document.getElementById('admin-orders-table');
    if (ordersEl) {
        if (state.orders.length === 0) {
            ordersEl.innerHTML = '<div class="empty-state"><i class="fa-solid fa-receipt"></i><p style="color:var(--muted)">Belum ada pesanan</p></div>';
        } else {
            var statuses = ['menunggu', 'diproses', 'dikirim', 'selesai', 'dibatalkan'];
            var orderRows = '';
            state.orders.slice(0, 5).forEach(function(o) {
                var optionsHTML = '';
                statuses.forEach(function(s) {
                    optionsHTML += '<option value="' + s + '"' + ((o.status || 'menunggu') === s ? ' selected' : '') + '>' + s.charAt(0).toUpperCase() + s.slice(1) + '</option>';
                });
                orderRows += '<tr>' +
                    '<td class="font-medium">' + (o.user_name || '-') + '</td>' +
                    '<td>' + (o.product_name || '-') + '</td>' +
                    '<td style="color:var(--accent-light)">' + formatRupiah(o.total_harga) + '</td>' +
                    '<td><span class="status-badge status-' + (o.status || 'menunggu') + '">' + (o.status || 'menunggu') + '</span></td>' +
                    '<td><select class="form-input" style="padding:0.3rem 0.5rem; font-size:0.75rem; width:auto; min-width:110px" onchange="handleStatusChange(this, \'' + o.id + '\')">' + optionsHTML + '</select></td>' +
                '</tr>';
            });
            ordersEl.innerHTML = '<div class="overflow-x-auto"><table class="data-table"><thead><tr><th>Pelanggan</th><th>Produk</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>' + orderRows + '</tbody></table></div>';
        }
    }
}

function confirmDeleteProduct(id, name) {
    openConfirmModal('Hapus Produk', 'Apakah Anda yakin ingin menghapus "' + name + '"? Tindakan ini tidak dapat dibatalkan.', async function() {
        await deleteProduct(id);
    });
}

// ============================================
// MOBILE MENU
// ============================================
var mobileMenuOpen = false;
function toggleMobileMenu() {
    mobileMenuOpen = !mobileMenuOpen;
    document.getElementById('mobile-menu').classList.toggle('open', mobileMenuOpen);
    document.getElementById('hamburger-icon').className = mobileMenuOpen ? 'fa-solid fa-xmark text-lg' : 'fa-solid fa-bars text-lg';
    document.body.style.overflow = mobileMenuOpen ? 'hidden' : '';
}

// ============================================
// SCROLL & REVEAL
// ============================================
function initNavbarScroll() {
    window.addEventListener('scroll', function() {
        document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 20);
    });
}

function initRevealObserver() {
    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
    document.querySelectorAll('.reveal:not(.visible)').forEach(function(el) { observer.observe(el); });
}

function initParticles() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var container = document.getElementById('particles');
    for (var i = 0; i < 20; i++) {
        var p = document.createElement('div');
        p.className = 'particle';
        p.style.left = Math.random() * 100 + '%';
        p.style.animationDuration = (15 + Math.random() * 25) + 's';
        p.style.animationDelay = -(Math.random() * 30) + 's';
        var size = (1 + Math.random() * 2) + 'px';
        p.style.width = size; p.style.height = size;
        container.appendChild(p);
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        if (document.getElementById('modal-overlay').classList.contains('open')) closeModal();
        else if (document.getElementById('cart-sidebar').classList.contains('open')) closeCart();
        else if (mobileMenuOpen) toggleMobileMenu();
    }
});

// ============================================
// INIT
// ============================================
async function init() {
    initNavbarScroll();
    initParticles();
    updateCartBadge();
    updateNavUI();
    await fetchProducts();
    navigate('home');
}

init();
</script>
</body>
</html>