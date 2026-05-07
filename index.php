<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAVENZA — Coffee & Pastry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --bg: #0c0a14;
            --bg2: #110e1c;
            --card: #181526;
            --card-hover: #1f1b32;
            --border: #2a2544;
            --text: #f0ecf9;
            --muted: #8b82a0;
            --accent: #a78bfa;
            --accent-light: #c4b5fd;
            --accent-dark: #7c3aed;
            --accent2: #e879f9;
            --accent2-light: #f0abfc;
            --accent-glow: rgba(167,139,250,0.12);
            --accent2-glow: rgba(232,121,249,0.10);
            --success: #6ee7b7;
            --danger: #fca5a5;
            --warning: #fcd34d;
            --info: #93c5fd;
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
        .font-display { font-family: 'Playfair Display', serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--muted); }

        .bg-orb {
            position: fixed; border-radius: 50%; filter: blur(130px);
            opacity: 0.25; pointer-events: none; z-index: 0;
            animation: orbFloat 22s ease-in-out infinite;
        }
        .bg-orb-1 { width:520px; height:520px; background: #4c1d95; top:-180px; left:-120px; }
        .bg-orb-2 { width:400px; height:400px; background: #6b21a8; bottom:-120px; right:-80px; animation-delay:-8s; }
        .bg-orb-3 { width:320px; height:320px; background: #701a75; top:45%; left:55%; animation-delay:-15s; }
        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(35px, -25px) scale(1.04); }
            66% { transform: translate(-25px, 18px) scale(0.96); }
        }

        
        #navbar {
            position: fixed; top:0; left:0; right:0; z-index:100;
            backdrop-filter: blur(22px) saturate(180%);
            -webkit-backdrop-filter: blur(22px) saturate(180%);
            background: rgba(12,10,20,0.78);
            border-bottom: 1px solid transparent;
            transition: all 0.4s ease;
        }
        #navbar.scrolled { border-bottom-color: var(--border); background: rgba(12,10,20,0.94); }

        .nav-link {
            position: relative; color: var(--muted); font-size: 0.85rem;
            font-weight: 500; letter-spacing: 0.06em; text-transform: uppercase;
            padding: 0.5rem 0; transition: color 0.3s; cursor: pointer;
        }
        .nav-link:hover, .nav-link.active { color: var(--text); }
        .nav-link.active::after {
            content: ''; position: absolute; bottom: -2px; left:0; right:0;
            height: 2px; border-radius: 1px;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn { from { transform: scaleX(0); } to { transform: scaleX(1); } }

        .hero-gradient {
            background:
                linear-gradient(160deg, rgba(167,139,250,0.07) 0%, transparent 40%),
                linear-gradient(200deg, rgba(232,121,249,0.06) 0%, transparent 45%);
        }
        .hero-title {
            font-size: clamp(2.8rem, 7.5vw, 6.5rem);
            font-weight: 800; line-height: 0.95; letter-spacing: -0.01em;
        }
        .text-gradient {
            background: linear-gradient(135deg, var(--accent2-light) 0%, var(--accent) 50%, var(--accent-dark) 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
        }
        .text-gradient-warm {
            background: linear-gradient(135deg, #fde68a 0%, #f59e0b 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            color: #0c0a14; font-weight: 600; padding: 0.75rem 2rem;
            border-radius: 0.75rem; border: none; cursor: pointer;
            font-size: 0.85rem; letter-spacing: 0.02em; transition: all 0.3s ease;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(167,139,250,0.25); }
        .btn-primary:active { transform: translateY(0); }
        .btn-primary:disabled { opacity:0.45; cursor:not-allowed; transform:none; box-shadow:none; }

        .btn-secondary {
            background: linear-gradient(135deg, var(--accent2), #a21caf);
            color: #fff; font-weight: 600; padding: 0.75rem 2rem;
            border-radius: 0.75rem; border: none; cursor: pointer;
            font-size: 0.85rem; transition: all 0.3s ease;
        }
        .btn-secondary:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(232,121,249,0.2); }

        .btn-outline {
            background: transparent; color: var(--text); font-weight: 500;
            padding: 0.75rem 2rem; border-radius: 0.75rem;
            border: 1px solid var(--border); cursor: pointer;
            font-size: 0.85rem; transition: all 0.3s ease;
        }
        .btn-outline:hover { border-color: var(--accent); color: var(--accent-light); }

        .btn-ghost {
            background: transparent; color: var(--muted); border: none;
            cursor: pointer; padding: 0.5rem; border-radius: 0.5rem; transition: all 0.2s;
        }
        .btn-ghost:hover { color: var(--text); background: rgba(255,255,255,0.05); }
        .btn-sm { padding: 0.4rem 1rem; font-size: 0.8rem; }

        .product-card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 1.1rem; overflow: hidden;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94); cursor: pointer;
        }
        .product-card:hover {
            transform: translateY(-8px);
            border-color: rgba(167,139,250,0.3);
            box-shadow: 0 20px 50px rgba(0,0,0,0.35), 0 0 40px var(--accent-glow);
        }
        .product-card .img-wrap {
            position: relative; aspect-ratio: 4/5; overflow: hidden; background: var(--bg2);
        }
        .product-card .img-wrap img {
            width:100%; height:100%; object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .product-card:hover .img-wrap img { transform: scale(1.07); }
        .product-card .card-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(to top, rgba(12,10,20,0.92) 0%, transparent 55%);
            opacity: 0; transition: opacity 0.4s;
            display: flex; align-items: flex-end; justify-content: center; padding: 1.5rem;
        }
        .product-card:hover .card-overlay { opacity: 1; }

        .category-badge {
            display: inline-block; padding: 0.2rem 0.65rem; border-radius: 999px;
            font-size: 0.68rem; font-weight: 600; letter-spacing: 0.04em;
            text-transform: uppercase;
            background: var(--accent-glow); color: var(--accent-light);
            border: 1px solid rgba(167,139,250,0.15);
        }
        .category-badge.pink {
            background: var(--accent2-glow); color: var(--accent2-light);
            border-color: rgba(232,121,249,0.15);
        }

        .filter-pill {
            padding: 0.5rem 1.25rem; border-radius: 999px;
            border: 1px solid var(--border); background: transparent;
            color: var(--muted); font-size: 0.8rem; font-weight: 500;
            cursor: pointer; transition: all 0.3s; white-space: nowrap;
        }
        .filter-pill:hover { border-color: var(--accent); color: var(--accent); }
        .filter-pill.active {
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            border-color: var(--accent); color: #fff;
        }

        #cart-overlay {
            position: fixed; inset:0; z-index:200;
            background: rgba(0,0,0,0.55); backdrop-filter: blur(4px);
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
            background: rgba(0,0,0,0.65); backdrop-filter: blur(8px);
            opacity: 0; pointer-events: none; transition: opacity 0.3s;
            display: flex; align-items: center; justify-content: center; padding: 1rem;
        }
        #modal-overlay.open { opacity:1; pointer-events:auto; }
        #modal-box {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 1.1rem; max-width: 600px; width: 100%;
            max-height: 90vh; overflow-y: auto;
            transform: scale(0.9) translateY(20px);
            transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        #modal-overlay.open #modal-box { transform: scale(1) translateY(0); }

        .form-input {
            width: 100%; padding: 0.75rem 1rem; background: var(--bg);
            border: 1px solid var(--border); border-radius: 0.6rem;
            color: var(--text); font-size: 0.85rem;
            font-family: 'DM Sans', sans-serif;
            transition: border-color 0.2s, box-shadow 0.2s; outline: none;
        }
        .form-input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-glow); }
        .form-input::placeholder { color: var(--muted); }
        .form-label {
            display: block; font-size: 0.78rem; font-weight: 600;
            color: var(--muted); margin-bottom: 0.4rem;
            text-transform: uppercase; letter-spacing: 0.06em;
        }
        select.form-input { appearance: none; cursor: pointer; }
        textarea.form-input { resize: vertical; min-height: 80px; }

        .data-table { width:100%; border-collapse: collapse; }
        .data-table th {
            text-align: left; padding: 0.75rem 1rem;
            font-size: 0.72rem; font-weight: 700; color: var(--muted);
            text-transform: uppercase; letter-spacing: 0.08em;
            border-bottom: 1px solid var(--border);
        }
        .data-table td {
            padding: 0.85rem 1rem; font-size: 0.84rem;
            border-bottom: 1px solid rgba(42,37,68,0.5); vertical-align: middle;
        }
        .data-table tr:hover td { background: rgba(167,139,250,0.03); }

        .status-badge {
            display: inline-flex; align-items: center; gap: 0.35rem;
            padding: 0.25rem 0.75rem; border-radius: 999px;
            font-size: 0.72rem; font-weight: 600;
        }
        .status-badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; }
        .status-menunggu { background: rgba(252,211,77,0.1); color: var(--warning); }
        .status-menunggu::before { background: var(--warning); }
        .status-diproses { background: rgba(147,197,253,0.1); color: var(--info); }
        .status-diproses::before { background: var(--info); }
        .status-dikirim { background: rgba(196,181,253,0.1); color: var(--accent-light); }
        .status-dikirim::before { background: var(--accent-light); }
        .status-selesai { background: rgba(110,231,183,0.1); color: var(--success); }
        .status-selesai::before { background: var(--success); }
        .status-dibatalkan { background: rgba(252,165,165,0.1); color: var(--danger); }
        .status-dibatalkan::before { background: var(--danger); }

        #toast-container {
            position: fixed; top: 5rem; right: 1.5rem; z-index: 500;
            display: flex; flex-direction: column; gap: 0.5rem;
        }
        .toast {
            padding: 0.8rem 1.2rem; border-radius: 0.85rem;
            font-size: 0.84rem; font-weight: 500;
            display: flex; align-items: center; gap: 0.6rem;
            min-width: 280px; max-width: 400px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.4);
            animation: toastIn 0.4s ease forwards; border: 1px solid;
        }
        .toast.success { background: rgba(6,78,59,0.92); border-color: rgba(110,231,183,0.25); color: #a7f3d0; }
        .toast.error { background: rgba(127,29,29,0.92); border-color: rgba(252,165,165,0.25); color: #fecaca; }
        .toast.info { background: rgba(30,27,75,0.92); border-color: rgba(167,139,250,0.25); color: #c4b5fd; }
        .toast.removing { animation: toastOut 0.3s ease forwards; }
        @keyframes toastIn { from { opacity:0; transform: translateX(40px); } to { opacity:1; transform: translateX(0); } }
        @keyframes toastOut { to { opacity:0; transform: translateX(40px) scale(0.95); } }

        .stat-card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 1.1rem; padding: 1.5rem; transition: all 0.3s;
        }
        .stat-card:hover { border-color: rgba(167,139,250,0.2); }

        .reveal {
            opacity: 0; transform: translateY(28px);
            transition: all 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .reveal.visible { opacity:1; transform: translateY(0); }
        @keyframes fadeUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }

        #app { transition: opacity 0.3s; }
        #app.fading { opacity: 0; }
        @keyframes badgePulse { 0% { transform: scale(1); } 50% { transform: scale(1.3); } 100% { transform: scale(1); } }
        .badge-pulse { animation: badgePulse 0.3s ease; }

        #mobile-menu {
            position: fixed; inset: 0; z-index: 150;
            background: rgba(12,10,20,0.97); backdrop-filter: blur(22px);
            display: flex; flex-direction: column; align-items: center;
            justify-content: center; gap: 2rem;
            opacity: 0; pointer-events: none; transition: opacity 0.3s;
        }
        #mobile-menu.open { opacity:1; pointer-events:auto; }
        #mobile-menu .nav-link { font-size: 1.2rem; letter-spacing: 0.1em; }

        .particle {
            position: fixed; border-radius: 50%; pointer-events: none;
            opacity: 0; z-index: 0; animation: particleFloat linear infinite;
        }
        @keyframes particleFloat {
            0% { opacity:0; transform: translateY(100vh) scale(0); }
            10% { opacity:0.5; } 90% { opacity:0.15; }
            100% { opacity:0; transform: translateY(-10vh) scale(1); }
        }

        .empty-state { text-align: center; padding: 4rem 2rem; }
        .empty-state i { font-size: 3rem; color: var(--border); margin-bottom: 1rem; }
        .confirm-actions { display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 1.5rem; }

        .steam { position: absolute; width: 3px; border-radius: 2px; background: rgba(196,181,253,0.25); animation: steamRise 2.5s ease-in-out infinite; }
        @keyframes steamRise {
            0% { opacity:0; transform: translateY(0) scaleX(1); }
            20% { opacity:0.5; }
            60% { opacity:0.2; transform: translateY(-40px) scaleX(1.5); }
            100% { opacity:0; transform: translateY(-70px) scaleX(0.8); }
        }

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
            <a class="font-display text-2xl font-bold tracking-wide cursor-pointer flex items-center gap-2" onclick="navigate('home')" style="color:var(--accent-light)">
                <i class="fa-solid fa-mug-hot text-lg" style="color:var(--accent2)"></i> LAVENZA
            </a>
            <div class="hidden md:flex items-center gap-8">
                <span class="nav-link" data-nav="home" onclick="navigate('home')">Beranda</span>
                <span class="nav-link" data-nav="shop" onclick="navigate('shop')">Menu</span>
                <span class="nav-link" data-nav="orders" onclick="navigate('orders')" id="nav-orders" style="display:none">Pesanan</span>
                <span class="nav-link" data-nav="admin" onclick="navigate('admin')" id="nav-admin" style="display:none">Dashboard</span>
            </div>
            <div class="flex items-center gap-3">
                <button class="btn-ghost relative" onclick="openCart()" aria-label="Keranjang">
                    <i class="fa-solid fa-bag-shopping text-lg"></i>
                    <span id="cart-badge" class="absolute -top-1 -right-1 w-5 h-5 rounded-full text-xs font-bold flex items-center justify-center" style="background:linear-gradient(135deg,var(--accent),var(--accent2)); color:#fff; display:none;">0</span>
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
        <span class="nav-link" onclick="navigate('shop'); toggleMobileMenu()">Menu</span>
        <span class="nav-link" onclick="navigate('orders'); toggleMobileMenu()" id="mobile-nav-orders" style="display:none">Pesanan</span>
        <span class="nav-link" onclick="navigate('admin'); toggleMobileMenu()" id="mobile-nav-admin" style="display:none">Dashboard</span>
        <div id="mobile-user-menu"></div>
    </div>

    <main id="app" class="relative z-10 pt-16"></main>

    <div id="cart-overlay" onclick="closeCart()"></div>
    <aside id="cart-sidebar">
        <div class="flex items-center justify-between p-6 border-b" style="border-color:var(--border)">
            <h3 class="font-display text-xl font-bold flex items-center gap-2"><i class="fa-solid fa-bag-shopping" style="color:var(--accent2)"></i> Keranjang</h3>
            <button class="btn-ghost" onclick="closeCart()"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>
        <div id="cart-items" class="flex-1 overflow-y-auto p-6"></div>
        <div id="cart-footer" class="p-6 border-t" style="border-color:var(--border); display:none;">
            <div class="flex justify-between mb-1 text-sm" style="color:var(--muted)"><span>Subtotal</span><span id="cart-subtotal"></span></div>
            <div class="flex justify-between mb-4 text-lg font-bold"><span>Total</span><span id="cart-total" style="color:var(--accent-light)"></span></div>
            <button class="btn-primary w-full" onclick="checkout()"><i class="fa-solid fa-check mr-2"></i>Checkout Sekarang</button>
        </div>
    </aside>

    <div id="modal-overlay" onclick="handleModalOverlayClick(event)">
        <div id="modal-box" onclick="event.stopPropagation()"></div>
    </div>

    <div id="toast-container"></div>

<script>
const API_URL = 'api.php';

const state = {
    user: JSON.parse(localStorage.getItem('lavenza_user')) || null,
    products: [],
    cart: JSON.parse(localStorage.getItem('lavenza_cart')) || [],
    orders: [],
    currentView: 'home',
    filters: { category: '', search: '' }
};

// ============================================
// HELPERS
// ============================================
function findProduct(id) { return state.products.find(p => String(p.id) === String(id)); }
function formatRupiah(n) { return 'Rp ' + Number(n || 0).toLocaleString('id-ID'); }
function getProductImage(p) { return p.foto || 'https://picsum.photos/seed/product-' + p.id + '/600/750'; }
function getCategories() { return [...new Set(state.products.map(p => p.kategori).filter(Boolean))]; }
function getFilteredProducts() {
    let l = [...state.products];
    if (state.filters.category) l = l.filter(p => p.kategori === state.filters.category);
    if (state.filters.search) {
        const q = state.filters.search.toLowerCase();
        l = l.filter(p => (p.nama_produk||'').toLowerCase().includes(q) || (p.deskripsi||'').toLowerCase().includes(q) || (p.kategori||'').toLowerCase().includes(q));
    }
    return l;
}

// ============================================
// API
// ============================================
async function apiCall(action, data = {}) {
    const f = new FormData(); f.append('action', action);
    Object.entries(data).forEach(([k,v]) => f.append(k,v));
    try { return await (await fetch(API_URL, { method:'POST', body:f })).json(); }
    catch(e) { console.error(e); return { success:false, message:'Gagal terhubung ke server' }; }
}

// ============================================
// AUTH
// ============================================
async function login(email, password) {
    const r = await apiCall('login', { email, password });
    if (r.success) { state.user = r.data; localStorage.setItem('lavenza_user', JSON.stringify(r.data)); updateNavUI(); navigate('home'); showToast('Selamat datang, ' + r.data.name, 'success'); }
    else showToast(r.message, 'error');
}
async function register(name, email, password) {
    const r = await apiCall('register', { name, email, password });
    if (r.success) { showToast('Registrasi berhasil! Silakan login.', 'success'); openLoginModal(); }
    else showToast(r.message, 'error');
}
function logout() { state.user = null; localStorage.removeItem('lavenza_user'); state.cart = []; saveCart(); updateCartBadge(); updateNavUI(); navigate('home'); showToast('Berhasil logout', 'info'); }

// ============================================
// PRODUK
// ============================================
async function fetchProducts() {
    const r = await apiCall('get_products');
    if (r.success) state.products = r.data;
    else state.products = [
        { id:1, nama_produk:'Caramel Macchiato', kategori:'Kopi', harga:38000, stok:50, foto:'https://picsum.photos/seed/caramel-macchiato/600/750', deskripsi:'Espresso dengan vanilla syrup dan steamed milk, topped dengan caramel drizzle. Manis, creamy, dan aroma karamel yang menggoda.' },
        { id:2, nama_produk:'Matcha Lavender Latte', kategori:'Non-Kopi', harga:42000, stok:35, foto:'https://picsum.photos/seed/matcha-lavender/600/750', deskripsi:'Premium matcha Jepang dengan susu segar dan essential oil lavender. Floral, calming, dan Instagram-worthy.' },
        { id:3, nama_produk:'Croissant Butter', kategori:'Pastry', harga:28000, stok:20, foto:'https://picsum.photos/seed/croissant-butter/600/750', deskripsi:'Croissant klasik French dengan 72 lapisan butter puff. Renyah di luar, lembut dan berlapis di dalam.' },
        { id:4, nama_produk:'Strawberry Shortcake', kategori:'Dessert', harga:52000, stok:15, foto:'https://picsum.photos/seed/strawberry-cake/600/750', deskripsi:'Triple layer sponge cake dengan whipped cream dan fresh strawberry. Light, fluffy, dan tidak terlalu manis.' },
        { id:5, nama_produk:'Iced Americano', kategori:'Kopi', harga:25000, stok:99, foto:'https://picsum.photos/seed/iced-americano/600/750', deskripsi:'Double shot espresso over ice. Bold, clean, dan no-nonsense buat yang butuh kafein murni.' },
        { id:6, nama_produk:'Taro Milk Tea', kategori:'Non-Kopi', harga:35000, stok:40, foto:'https://picsum.photos/seed/taro-milktea/600/750', deskripsi:'Fresh taro blended dengan premium milk dan boba mutiara. Creamy purple goodness yang addictive.' },
        { id:7, nama_produk:'Cinnamon Roll', kategori:'Pastry', harga:32000, stok:18, foto:'https://picsum.photos/seed/cinnamon-roll/600/750', deskripsi:'Warm cinnamon roll dengan cream cheese frosting. Soft, gooey, dan aroma kayu manis yang memanjakan.' },
        { id:8, nama_produk:'Tiramisu Cup', kategori:'Dessert', harga:45000, stok:12, foto:'https://picsum.photos/seed/tiramisu-cup/600/750', deskripsi:'Classic Italian tiramisu dalam cup, layered dengan mascarpone dan ladyfinger yang direndam espresso.' },
    ];
    return state.products;
}
async function saveProduct(data) {
    const r = await apiCall('save_product', data);
    if (r.success) { showToast(r.message, 'success'); await fetchProducts(); closeModal(); if (state.currentView === 'admin') updateAdminContent(); }
    else showToast(r.message || 'Gagal menyimpan produk', 'error');
}
async function deleteProduct(id) {
    const r = await apiCall('delete_product', { id });
    if (r.success) { showToast(r.message, 'success'); await fetchProducts(); if (state.currentView === 'admin') updateAdminContent(); }
}

// ============================================
// PESANAN
// ============================================
async function fetchOrders() {
    const d = state.user?.role === 'admin' ? {} : { user_id: state.user?.id };
    const r = await apiCall('get_orders', d);
    state.orders = r.success ? r.data : [];
    return state.orders;
}
async function createOrder() {
    if (!state.user) { showToast('Silakan login terlebih dahulu', 'error'); openLoginModal(); return false; }
    if (state.cart.length === 0) return false;
    for (const item of state.cart) {
        const r = await apiCall('create_order', { user_id: state.user.id, product_id: item.id, jumlah: item.qty, total_harga: Number(item.harga) * Number(item.qty) });
        if (!r.success) { showToast(r.message, 'error'); return false; }
    }
    state.cart = []; saveCart(); closeCart(); updateCartBadge(); showToast('Pesanan berhasil dibuat!', 'success');
    await fetchProducts(); navigate('orders'); return true;
}
async function updateOrderStatus(id, status) {
    const r = await apiCall('update_order_status', { id, status });
    if (r.success) { showToast('Status pesanan diupdate', 'success'); await fetchOrders(); updateOrdersContent(); }
    else { showToast(r.message || 'Gagal update status', 'error'); }
}
async function handleStatusChange(selectEl, orderId) {
    var ns = selectEl.value;
    var row = selectEl.closest('tr'); var badge = row.querySelector('.status-badge');
    if (badge) { badge.className = 'status-badge status-' + ns; badge.textContent = ns.charAt(0).toUpperCase() + ns.slice(1); }
    var r = await apiCall('update_order_status', { id: orderId, status: ns });
    if (r.success) { showToast('Status pesanan diupdate', 'success'); await fetchOrders(); updateOrdersContent(); }
    else { showToast(r.message || 'Gagal update status', 'error'); await fetchOrders(); updateOrdersContent(); }
}

// ============================================
// KERANJANG
// ============================================
function addToCart(pid, qty) {
    qty = qty || 1;
    if (!state.user) { showToast('Silakan login terlebih dahulu', 'error'); openLoginModal(); return; }
    const p = findProduct(pid);
    if (!p) { showToast('Produk tidak ditemukan', 'error'); return; }
    if (Number(p.stok) < qty) { showToast('Stok tidak mencukupi', 'error'); return; }
    const ex = state.cart.find(i => String(i.id) === String(pid));
    if (ex) { if (Number(p.stok) < ex.qty + qty) { showToast('Stok tidak mencukupi', 'error'); return; } ex.qty += qty; }
    else state.cart.push({ id:p.id, nama_produk:p.nama_produk, kategori:p.kategori, harga:Number(p.harga), stok:Number(p.stok), foto:p.foto, deskripsi:p.deskripsi, qty });
    saveCart(); updateCartBadge(); showToast(p.nama_produk + ' ditambahkan ke keranjang', 'success');
}
function removeFromCart(i) { state.cart.splice(i,1); saveCart(); updateCartBadge(); renderCartSidebar(); }
function updateCartQty(i, q) { if (q<1) { removeFromCart(i); return; } state.cart[i].qty = q; saveCart(); updateCartBadge(); renderCartSidebar(); }
function getCartTotal() { return state.cart.reduce((s,i) => s + (Number(i.harga)*Number(i.qty)), 0); }
function getCartCount() { return state.cart.reduce((s,i) => s + Number(i.qty), 0); }
function saveCart() { localStorage.setItem('lavenza_cart', JSON.stringify(state.cart)); }

// ============================================
// NAVIGASI
// ============================================
function navigate(view) {
    const app = document.getElementById('app');
    app.classList.add('fading');
    setTimeout(() => {
        state.currentView = view; updateNavUI(); window.scrollTo({ top:0, behavior:'instant' });
        switch(view) { case 'home': renderHome(); break; case 'shop': renderShop(); break; case 'orders': renderOrders(); break; case 'admin': renderAdmin(); break; case 'detail': renderProductDetail(); break; default: renderHome(); }
        app.classList.remove('fading'); setTimeout(initRevealObserver, 50);
    }, 250);
}
function updateNavUI() {
    document.querySelectorAll('.nav-link[data-nav]').forEach(el => el.classList.toggle('active', el.dataset.nav === state.currentView));
    const il = !!state.user, ia = state.user?.role === 'admin';
    document.getElementById('nav-orders').style.display = il ? '' : 'none';
    document.getElementById('nav-admin').style.display = ia ? '' : 'none';
    document.getElementById('mobile-nav-orders').style.display = il ? '' : 'none';
    document.getElementById('mobile-nav-admin').style.display = ia ? '' : 'none';
    const uh = il ? '<div class="flex items-center gap-2"><div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold" style="background:linear-gradient(135deg,var(--accent-glow),var(--accent2-glow)); color:var(--accent-light)">' + (state.user.name||'U').charAt(0).toUpperCase() + '</div><span class="text-sm hidden lg:inline" style="color:var(--muted)">' + state.user.name + '</span><button class="btn-ghost" onclick="logout()" title="Logout"><i class="fa-solid fa-right-from-bracket text-sm"></i></button></div>' : '<button class="btn-outline btn-sm" onclick="openLoginModal()">Masuk</button>';
    document.getElementById('user-menu').innerHTML = uh;
    document.getElementById('mobile-user-menu').innerHTML = il ? '<button class="btn-outline" onclick="logout(); toggleMobileMenu()" style="margin-top:1rem">Logout</button>' : '<button class="btn-primary" onclick="openLoginModal(); toggleMobileMenu()" style="margin-top:1rem">Masuk</button>';
}
function updateCartBadge() {
    const b = document.getElementById('cart-badge'), c = getCartCount();
    b.textContent = c; b.style.display = c > 0 ? 'flex' : 'none';
    b.classList.remove('badge-pulse'); void b.offsetWidth; b.classList.add('badge-pulse');
}

// ============================================
// TOAST, MODAL, CART SIDEBAR
// ============================================
function showToast(msg, type) {
    const ic = { success:'fa-check-circle', error:'fa-circle-exclamation', info:'fa-circle-info' };
    const t = document.createElement('div'); t.className = 'toast ' + type;
    t.innerHTML = '<i class="fa-solid ' + (ic[type]||ic.info) + '"></i><span>' + msg + '</span>';
    document.getElementById('toast-container').appendChild(t);
    setTimeout(() => { t.classList.add('removing'); setTimeout(() => t.remove(), 300); }, 3500);
}
function openModal(h) { document.getElementById('modal-box').innerHTML = h; document.getElementById('modal-overlay').classList.add('open'); document.body.style.overflow = 'hidden'; }
function closeModal() { document.getElementById('modal-overlay').classList.remove('open'); document.body.style.overflow = ''; }
function handleModalOverlayClick(e) { if (e.target === document.getElementById('modal-overlay')) closeModal(); }
function openCart() { renderCartSidebar(); document.getElementById('cart-overlay').classList.add('open'); document.getElementById('cart-sidebar').classList.add('open'); document.body.style.overflow = 'hidden'; }
function closeCart() { document.getElementById('cart-overlay').classList.remove('open'); document.getElementById('cart-sidebar').classList.remove('open'); document.body.style.overflow = ''; }
function renderCartSidebar() {
    const c = document.getElementById('cart-items'), f = document.getElementById('cart-footer');
    if (!state.cart.length) { c.innerHTML = '<div class="empty-state"><i class="fa-solid fa-mug-hot"></i><p style="color:var(--muted)">Keranjang masih kosong</p><button class="btn-outline btn-sm" style="margin-top:1rem" onclick="closeCart(); navigate(\'shop\')">Lihat Menu</button></div>'; f.style.display='none'; return; }
    c.innerHTML = state.cart.map((item,idx) => {
        var h = Number(item.harga)||0, sub = h*Number(item.qty);
        return '<div class="flex gap-4 mb-4 pb-4" style="border-bottom:1px solid var(--border)"><img src="'+getProductImage(item)+'" alt="" class="w-20 h-24 object-cover rounded-lg flex-shrink-0" onerror="this.src=\'https://picsum.photos/seed/fallback-'+item.id+'/200/240\'"><div class="flex-1 min-w-0"><p class="font-medium text-sm truncate">'+(item.nama_produk||'Produk')+'</p><p class="text-sm mt-1" style="color:var(--accent)">'+formatRupiah(h)+'</p><p class="text-xs mt-0.5" style="color:var(--muted)">Subtotal: '+formatRupiah(sub)+'</p><div class="flex items-center gap-2 mt-2"><button class="btn-ghost" style="width:28px;height:28px;display:flex;align-items:center;justify-content:center" onclick="updateCartQty('+idx+','+(Number(item.qty)-1)+')"><i class="fa-solid fa-minus text-xs"></i></button><span class="text-sm w-6 text-center">'+item.qty+'</span><button class="btn-ghost" style="width:28px;height:28px;display:flex;align-items:center;justify-content:center" onclick="updateCartQty('+idx+','+(Number(item.qty)+1)+')"><i class="fa-solid fa-plus text-xs"></i></button></div></div><button class="btn-ghost self-start" onclick="removeFromCart('+idx+')" style="color:var(--danger)"><i class="fa-solid fa-trash-can text-xs"></i></button></div>';
    }).join('');
    f.style.display='block'; document.getElementById('cart-subtotal').textContent=formatRupiah(getCartTotal()); document.getElementById('cart-total').textContent=formatRupiah(getCartTotal());
}
function checkout() {
    if (!state.user) { showToast('Silakan login terlebih dahulu','error'); closeCart(); openLoginModal(); return; }
    openConfirmModal('Konfirmasi Pesanan','Total: '+formatRupiah(getCartTotal())+' ('+getCartCount()+' item). Lanjutkan checkout?', async () => { await createOrder(); });
}

// ============================================
// AUTH MODALS
// ============================================
function openLoginModal() {
    openModal('<div class="p-8"><div class="flex justify-between items-center mb-6"><h2 class="font-display text-2xl font-bold">Masuk</h2><button class="btn-ghost" onclick="closeModal()"><i class="fa-solid fa-xmark"></i></button></div><form onsubmit="handleLogin(event)"><div class="mb-4"><label class="form-label">Email</label><input type="email" class="form-input" id="login-email" placeholder="nama@email.com" required></div><div class="mb-6"><label class="form-label">Password</label><input type="password" class="form-input" id="login-password" placeholder="Masukkan password" required></div><button type="submit" class="btn-primary w-full" id="login-btn">Masuk</button></form><p class="text-center text-sm mt-4" style="color:var(--muted)">Belum punya akun? <span class="cursor-pointer" style="color:var(--accent)" onclick="openRegisterModal()">Daftar sekarang</span></p><div class="mt-4 p-3 rounded-lg text-xs" style="background:var(--bg); border:1px solid var(--border); color:var(--muted)"><p class="font-medium mb-1" style="color:var(--text)">Demo Login:</p><p>Admin: admin@luxora.com / admin123</p><p>Pembeli: budi@email.com / budi123</p></div></div>');
}
function openRegisterModal() {
    openModal('<div class="p-8"><div class="flex justify-between items-center mb-6"><h2 class="font-display text-2xl font-bold">Daftar</h2><button class="btn-ghost" onclick="closeModal()"><i class="fa-solid fa-xmark"></i></button></div><form onsubmit="handleRegister(event)"><div class="mb-4"><label class="form-label">Nama Lengkap</label><input type="text" class="form-input" id="reg-name" placeholder="Nama Anda" required></div><div class="mb-4"><label class="form-label">Email</label><input type="email" class="form-input" id="reg-email" placeholder="nama@email.com" required></div><div class="mb-6"><label class="form-label">Password</label><input type="password" class="form-input" id="reg-password" placeholder="Minimal 6 karakter" required minlength="6"></div><button type="submit" class="btn-primary w-full" id="reg-btn">Daftar</button></form><p class="text-center text-sm mt-4" style="color:var(--muted)">Sudah punya akun? <span class="cursor-pointer" style="color:var(--accent)" onclick="openLoginModal()">Masuk</span></p></div>');
}
async function handleLogin(e) { e.preventDefault(); var b=document.getElementById('login-btn'); b.disabled=true; b.textContent='Memproses...'; await login(document.getElementById('login-email').value, document.getElementById('login-password').value); b.disabled=false; b.textContent='Masuk'; if(state.user) closeModal(); }
async function handleRegister(e) { e.preventDefault(); var b=document.getElementById('reg-btn'); b.disabled=true; b.textContent='Memproses...'; await register(document.getElementById('reg-name').value, document.getElementById('reg-email').value, document.getElementById('reg-password').value); b.disabled=false; b.textContent='Daftar'; }
function openConfirmModal(title, msg, fn) {
    openModal('<div class="p-8"><h3 class="font-display text-xl font-bold mb-2">'+title+'</h3><p class="text-sm" style="color:var(--muted)">'+msg+'</p><div class="confirm-actions"><button class="btn-outline btn-sm" onclick="closeModal()">Batal</button><button class="btn-primary btn-sm" id="confirm-btn">Ya, Lanjutkan</button></div></div>');
    document.getElementById('confirm-btn').onclick = async () => { document.getElementById('confirm-btn').disabled=true; await fn(); closeModal(); };
}

// ============================================
// PRODUCT CARD
// ============================================
function renderProductCard(product, delay) {
    delay = delay || 0;
    var hn = Number(product.harga)||0, sn = Number(product.stok)||0, av = sn > 0;
    return '<div class="product-card reveal" style="transition-delay:'+delay+'s" onclick="state.selectedProductId=\''+product.id+'\'; navigate(\'detail\')"><div class="img-wrap"><img src="'+getProductImage(product)+'" alt="'+(product.nama_produk||'')+'" loading="lazy" onerror="this.src=\'https://picsum.photos/seed/fallback-'+product.id+'/600/750\'"><div class="card-overlay"><button class="btn-primary btn-sm w-full" onclick="event.stopPropagation(); addToCart(\''+product.id+'\')" '+( !av?'disabled style="opacity:0.5"':'')+'><i class="fa-solid fa-bag-shopping mr-2"></i>'+( !av?'Habis':'Tambah ke Keranjang')+'</button></div>'+(!av?'<div class="absolute top-3 left-3 px-2 py-1 rounded-lg text-xs font-bold" style="background:rgba(252,165,165,0.9); color:#1a0a0a">HABIS</div>':'')+'</div><div class="p-4"><span class="category-badge '+(product.kategori==='Dessert'?'pink':'')+' mb-2">'+(product.kategori||'Umum')+'</span><h3 class="font-medium text-sm mt-2 truncate">'+(product.nama_produk||'')+'</h3><p class="text-base font-bold mt-1" style="color:var(--accent-light)">'+formatRupiah(hn)+'</p></div></div>';
}

// ============================================
// RENDER: HOME
// ============================================
function renderHome() {
    var feat = state.products.slice(0, 4), cats = getCategories();

    // === GAMBAR HERO — GANTI URL DI BAWAH INI ===
    var heroImage = 'https://i.pinimg.com/736x/7a/b1/87/7ab1878fc835679370d82088d0e5f732.jpg';

    // === ICON & WARNA OTOMATIS ===
    var catIcons = {
        'dessert': { icon:'fa-cake-candles', gradient:'linear-gradient(135deg, #831843, #500724)' },
        'drink':   { icon:'fa-mug-hot',      gradient:'linear-gradient(135deg, #78350f, #451a03)' },
        'food':    { icon:'fa-utensils',     gradient:'linear-gradient(135deg, #713f12, #422006)' },
    };
    var catMap = {
        'dessert':'dessert', 'cake':'dessert', 'kue':'dessert',
        'drink':'drink', 'kopi':'drink', 'coffee':'drink', 'non-kopi':'drink',
        'minuman':'drink', 'tea':'drink', 'teh':'drink', 'jus':'drink', 'latte':'drink',
        'food':'food', 'makanan':'food', 'pastry':'food', 'snack':'food',
        'roti':'food', 'nasi':'food', 'mie':'food',
    };

    var catH = '';
    if (cats.length) {
        cats.forEach(function(c, i) {
            var cnt = state.products.filter(function(p) { return p.kategori === c; }).length;
            var key = c.toLowerCase();
            var mapped = catMap[key] || 'food';
            var style = catIcons[mapped] || { icon:'fa-tag', gradient:'linear-gradient(135deg, #4c1d95, #3b0764)' };
            catH += '<div class="group relative overflow-hidden rounded-2xl cursor-pointer aspect-[4/3]" style="background:' + style.gradient + '; border:1px solid var(--border)" onclick="state.filters.category=\'' + c.replace(/'/g, "\\'") + '\'; navigate(\'shop\')">' +
                '<div class="absolute inset-0 flex flex-col items-center justify-center gap-3 transition-transform duration-500 group-hover:scale-110">' +
                    '<i class="fa-solid ' + style.icon + ' text-4xl md:text-5xl" style="color:rgba(255,255,255,0.2)"></i>' +
                    '<p class="font-display text-xl font-bold text-center" style="color:rgba(255,255,255,0.15)">' + c + '</p>' +
                '</div>' +
                '<div class="absolute inset-0" style="background:linear-gradient(to top, rgba(12,10,20,0.92) 0%, rgba(12,10,20,0.4) 50%, transparent 100%)"></div>' +
                '<div class="absolute bottom-5 left-5 right-5">' +
                    '<div class="flex items-center gap-3 mb-1">' +
                        '<i class="fa-solid ' + style.icon + ' text-lg" style="color:var(--accent-light)"></i>' +
                        '<p class="font-display text-lg font-bold">' + c + '</p>' +
                    '</div>' +
                    '<p class="text-xs" style="color:var(--muted)">' + cnt + ' menu</p>' +
                '</div>' +
            '</div>';
        });
    } else {
        catH = '<p class="col-span-full text-center" style="color:var(--muted)">Belum ada kategori</p>';
    }

    var featH = feat.length ? feat.map(function(p, i) { return renderProductCard(p, i * 0.1); }).join('') : '<div class="col-span-4 text-center py-20" style="color:var(--muted)"><i class="fa-solid fa-spinner fa-spin text-2xl mb-4 block"></i>Memuat menu...</div>';

    document.getElementById('app').innerHTML =
        // ===== SECTION HERO — MULAI =====
        '<section class="hero-gradient min-h-[92vh] flex items-center relative overflow-hidden"><div class="max-w-7xl mx-auto px-6 py-20 grid md:grid-cols-2 gap-12 items-center">' +

            // --- KOLOM KIRI (teks) ---
            '<div class="reveal"><div class="flex items-center gap-2 mb-6"><span class="category-badge pink">Kafe Premium</span></div><h1 class="hero-title font-display mb-6">Setiap Tegukan <span class="text-gradient">Cerita</span> yang Indah</h1><p class="text-lg leading-relaxed mb-8 max-w-lg" style="color:var(--muted)">Nikmati perpaduan sempurna antara kopi artisan, pastry lembut, dan suasana yang membuat setiap kunjungan terasa spesial.</p><div class="flex flex-wrap gap-4"><button class="btn-primary" onclick="navigate(\'shop\')">Lihat Menu <i class="fa-solid fa-arrow-right ml-2"></i></button><button class="btn-secondary" onclick="navigate(\'shop\')"><i class="fa-solid fa-mug-hot mr-2"></i>Pesan Sekarang</button></div><div class="flex gap-10 mt-12"><div><p class="font-display text-3xl font-bold" style="color:var(--accent-light)">50+</p><p class="text-xs mt-1" style="color:var(--muted)">Menu Pilihan</p></div><div><p class="font-display text-3xl font-bold text-gradient-warm">4.9</p><p class="text-xs mt-1" style="color:var(--muted)">Rating Google</p></div><div><p class="font-display text-3xl font-bold" style="color:var(--accent2-light)">8K+</p><p class="text-xs mt-1" style="color:var(--muted)">Pelanggan Setia</p></div></div></div>' +

            // --- KOLOM KANAN (gambar) ---
            // ▼▼▼ SIMPAN KODE GAMBAR DI SINI ▼▼▼
            '<div class="reveal relative hidden md:block" style="transition-delay:0.2s"><div class="relative"><div class="absolute -inset-4 rounded-2xl opacity-25" style="background:linear-gradient(135deg,var(--accent-dark),var(--accent2)); filter:blur(50px)"></div><img src="' + heroImage + '" alt="LAVENZA" class="relative rounded-2xl w-full aspect-[4/5] object-cover" style="border:1px solid var(--border)" onerror="this.src=\'https://picsum.photos/seed/fallback-hero/600/750\'"><div class="absolute top-12 right-12 flex flex-col gap-3"><div class="steam" style="height:30px; left:10px; animation-delay:0s"></div><div class="steam" style="height:25px; left:20px; animation-delay:0.5s"></div><div class="steam" style="height:35px; left:5px; animation-delay:1s"></div></div><div class="absolute bottom-6 left-6 right-6 p-5 rounded-xl" style="background:rgba(12,10,20,0.75); backdrop-filter:blur(16px); border:1px solid var(--border)"><div class="flex items-center gap-3"><div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background:linear-gradient(135deg,var(--accent-glow),var(--accent2-glow))"><i class="fa-solid fa-star" style="color:var(--accent2)"></i></div><div><p class="text-sm font-medium">Coffee & Pastry House</p><p class="text-xs" style="color:var(--muted)">Artisan brewed since 2020</p></div></div></div></div></div>'
            // ▲▲▲ SAMPAI SINI ▲▲▲

        + '</div></section>' +
        // ===== SECTION HERO — SELESAI =====

        '<section class="py-20 px-6"><div class="max-w-7xl mx-auto"><div class="text-center mb-12 reveal"><p class="text-sm font-medium tracking-widest uppercase mb-3" style="color:var(--accent2)">Kategori Menu</p><h2 class="font-display text-3xl md:text-4xl font-bold">Jelajahi Selera Kamu</h2></div><div class="grid grid-cols-2 md:grid-cols-4 gap-4 reveal" style="transition-delay:0.15s">' + catH + '</div></div></section>' +
        '<section class="py-20 px-6" style="background:var(--bg2)"><div class="max-w-7xl mx-auto"><div class="flex justify-between items-end mb-12 reveal"><div><p class="text-sm font-medium tracking-widest uppercase mb-3" style="color:var(--accent)">Favorit Kami</p><h2 class="font-display text-3xl md:text-4xl font-bold">Menu Unggulan</h2></div><button class="btn-outline btn-sm hidden md:flex" onclick="navigate(\'shop\')">Lihat Semua <i class="fa-solid fa-arrow-right ml-2"></i></button></div><div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">' + featH + '</div><div class="text-center mt-8 md:hidden reveal"><button class="btn-outline btn-sm" onclick="navigate(\'shop\')">Lihat Semua <i class="fa-solid fa-arrow-right ml-2"></i></button></div></div></section>' +
        '<section class="py-20 px-6"><div class="max-w-7xl mx-auto"><div class="reveal"><div class="relative overflow-hidden rounded-2xl p-12 md:p-20 text-center" style="background:linear-gradient(135deg, #1a0a2e 0%, #0c0a14 50%, #0a1428 100%); border:1px solid var(--border)"><div class="absolute top-0 right-0 w-96 h-96 rounded-full" style="background:var(--accent-dark); filter:blur(150px); opacity:0.12"></div><div class="absolute bottom-0 left-0 w-72 h-72 rounded-full" style="background:var(--accent2); filter:blur(130px); opacity:0.08"></div><p class="text-sm font-medium tracking-widest uppercase mb-4" style="color:var(--accent2)">Promo Spesial</p><h2 class="font-display text-3xl md:text-5xl font-bold mb-4">Diskon <span class="text-gradient-warm">30%</span> Menu Baru</h2><p class="text-sm mb-8 max-w-md mx-auto" style="color:var(--muted)">Coba koleksi menu terbaru kami dengan harga spesial. Berlaku untuk member terdaftar saja.</p>' + (state.user ? '<button class="btn-primary" onclick="navigate(\'shop\')">Pesan Sekarang</button>' : '<button class="btn-primary" onclick="openRegisterModal()">Daftar Sekarang</button>') + '</div></div></div></section>' +
        '<footer class="py-12 px-6" style="border-top:1px solid var(--border)"><div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6"><div class="flex items-center gap-6"><span class="font-display text-xl font-bold flex items-center gap-2" style="color:var(--accent-light)"><i class="fa-solid fa-mug-hot" style="color:var(--accent2)"></i> LAVENZA</span><span class="text-sm" style="color:var(--muted)">Coffee & Pastry House</span></div><div class="flex gap-4"><a href="#" class="btn-ghost" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a><a href="#" class="btn-ghost" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a><a href="#" class="btn-ghost" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a></div><p class="text-xs" style="color:var(--muted)">&copy; 2025 LAVENZA. Crafted with love.</p></div></footer>';
}

// ============================================
// RENDER: SHOP
// ============================================
function renderShop() {
    var cats = getCategories();
    var fH = '<button class="filter-pill active" data-category="" onclick="applyFilter(\'\')">Semua</button>';
    cats.forEach(function(c){ fH += '<button class="filter-pill" data-category="'+c+'" onclick="applyFilter(\''+c.replace(/'/g,"\\'")+'\')">'+c+'</button>'; });
    document.getElementById('app').innerHTML = '<section class="py-12 px-6"><div class="max-w-7xl mx-auto"><div class="mb-10 reveal"><p class="text-sm font-medium tracking-widest uppercase mb-3" style="color:var(--accent2)">Menu Kami</p><h1 class="font-display text-4xl md:text-5xl font-bold">Semua Menu</h1></div><div class="mb-8 reveal" style="transition-delay:0.1s"><div class="flex flex-col md:flex-row gap-4 mb-6"><div class="relative flex-1"><i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-sm" style="color:var(--muted)"></i><input type="text" class="form-input pl-11" id="shop-search" placeholder="Cari menu..." value="'+(state.filters.search||'')+'" oninput="applySearch(this)"></div></div><div class="flex flex-wrap gap-2" id="shop-filters">'+fH+'</div></div><div class="flex justify-between items-center mb-6 reveal" style="transition-delay:0.15s"><p class="text-sm" style="color:var(--muted)" id="shop-count">0 menu ditemukan</p></div><div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6" id="shop-grid"></div></div></section>';
    updateShopContent(); initRevealObserver();
}
function updateShopContent() {
    var fl = getFilteredProducts(), g = document.getElementById('shop-grid'), c = document.getElementById('shop-count');
    if(!g||!c) return;
    c.textContent = fl.length + ' menu ditemukan';
    document.querySelectorAll('#shop-filters .filter-pill').forEach(function(el){ el.classList.toggle('active', (el.getAttribute('data-category')||'') === (state.filters.category||'')); });
    if(fl.length) { g.innerHTML = fl.map(function(p,i){ var hn=Number(p.harga)||0,sn=Number(p.stok)||0,av=sn>0; return '<div class="product-card" style="animation:fadeUp 0.3s ease '+(i*0.03)+'s both" onclick="state.selectedProductId=\''+p.id+'\'; navigate(\'detail\')"><div class="img-wrap"><img src="'+getProductImage(p)+'" alt="'+(p.nama_produk||'')+'" loading="lazy" onerror="this.src=\'https://picsum.photos/seed/fallback-'+p.id+'/600/750\'"><div class="card-overlay"><button class="btn-primary btn-sm w-full" onclick="event.stopPropagation(); addToCart(\''+p.id+'\')" '+(!av?'disabled style="opacity:0.5"':'')+'><i class="fa-solid fa-bag-shopping mr-2"></i>'+( !av?'Habis':'Tambah')+'</button></div>'+(!av?'<div class="absolute top-3 left-3 px-2 py-1 rounded-lg text-xs font-bold" style="background:rgba(252,165,165,0.9); color:#1a0a0a">HABIS</div>':'')+'</div><div class="p-4"><span class="category-badge '+(p.kategori==='Dessert'?'pink':'')+' mb-2">'+(p.kategori||'Umum')+'</span><h3 class="font-medium text-sm mt-2 truncate">'+(p.nama_produk||'')+'</h3><p class="text-base font-bold mt-1" style="color:var(--accent-light)">'+formatRupiah(hn)+'</p></div></div>'; }).join(''); }
    else g.innerHTML = '<div class="col-span-full empty-state"><i class="fa-solid fa-mug-hot"></i><p style="color:var(--muted)">Tidak ada menu ditemukan</p></div>';
}
function applySearch(el) { var cp=el.selectionStart; state.filters.search=el.value; updateShopContent(); var r=document.getElementById('shop-search'); if(r){r.focus();r.selectionStart=r.selectionEnd=cp;} }
function applyFilter(cat) { state.filters.category=cat; updateShopContent(); }

// ============================================
// RENDER: PRODUCT DETAIL
// ============================================
function renderProductDetail() {
    var p = findProduct(state.selectedProductId);
    if(!p){ showToast('Produk tidak ditemukan','error'); navigate('shop'); return; }
    var hn=Number(p.harga)||0, sn=Number(p.stok)||0, av=sn>0;
    var rel = state.products.filter(function(r){return String(r.id)!==String(p.id)&&r.kategori===p.kategori;}).slice(0,4);
    if(rel.length<4){var ei=rel.map(function(r){return String(r.id);}); ei.push(String(p.id)); rel=rel.concat(state.products.filter(function(r){return ei.indexOf(String(r.id))===-1;}).slice(0,4-rel.length));}
    var relH=rel.length?rel.map(function(r,i){return renderProductCard(r,i*0.08);}).join(''):'';
    var stH = sn>10?'<span style="color:var(--success)"><i class="fa-solid fa-circle-check mr-1"></i>Tersedia ('+sn+')</span>':sn>0?'<span style="color:var(--warning)"><i class="fa-solid fa-triangle-exclamation mr-1"></i>Sisa '+sn+'</span>':'<span style="color:var(--danger)"><i class="fa-solid fa-circle-xmark mr-1"></i>Habis</span>';
    document.getElementById('app').innerHTML = '<section class="py-8 px-6"><div class="max-w-7xl mx-auto"><button class="btn-ghost mb-6 text-sm flex items-center gap-2" onclick="navigate(\'shop\')" style="color:var(--muted)"><i class="fa-solid fa-arrow-left"></i> Kembali ke Menu</button><div class="grid md:grid-cols-2 gap-8 md:gap-12 mb-20"><div class="reveal"><div class="relative rounded-2xl overflow-hidden" style="border:1px solid var(--border)"><img src="'+getProductImage(p)+'" alt="'+(p.nama_produk||'')+'" class="w-full aspect-[4/5] object-cover" onerror="this.src=\'https://picsum.photos/seed/fallback-'+p.id+'/600/750\'">'+(!av?'<div class="absolute top-4 left-4 px-3 py-1.5 rounded-lg text-sm font-bold" style="background:rgba(252,165,165,0.95); color:#1a0a0a">STOK HABIS</div>':'')+'</div></div><div class="reveal" style="transition-delay:0.15s"><span class="category-badge '+(p.kategori==='Dessert'?'pink':'')+' mb-4 inline-block">'+(p.kategori||'Umum')+'</span><h1 class="font-display text-3xl md:text-4xl font-bold mb-4 leading-tight">'+(p.nama_produk||'')+'</h1><p class="text-3xl font-bold mb-6" style="color:var(--accent-light)">'+formatRupiah(hn)+'</p><div class="h-px mb-6" style="background:var(--border)"></div><div class="flex items-center gap-2 mb-6 text-sm"><span style="color:var(--muted)">Ketersediaan:</span>'+stH+'</div><div class="mb-8"><h3 class="text-sm font-semibold uppercase tracking-wider mb-3" style="color:var(--muted)">Deskripsi</h3><p class="text-sm leading-relaxed" style="color:#a098b8">'+(p.deskripsi||'Tidak ada deskripsi.')+'</p></div><div class="flex flex-col sm:flex-row gap-4"><div class="flex items-center border rounded-lg" style="border-color:var(--border)"><button class="btn-ghost" style="padding:0.75rem 1rem" onclick="var q=document.getElementById(\'detail-qty\');q.value=Math.max(1,parseInt(q.value)-1)"><i class="fa-solid fa-minus text-xs"></i></button><input type="number" value="1" min="1" max="'+sn+'" id="detail-qty" class="w-14 text-center bg-transparent border-none outline-none text-sm font-medium" style="color:var(--text)"><button class="btn-ghost" style="padding:0.75rem 1rem" onclick="var q=document.getElementById(\'detail-qty\');q.value=Math.min('+sn+',parseInt(q.value)+1)"><i class="fa-solid fa-plus text-xs"></i></button></div><button class="btn-primary flex-1 flex items-center justify-center gap-2" onclick="addToCart(\''+p.id+'\',parseInt(document.getElementById(\'detail-qty\').value))" '+(!av?'disabled':'')+'><i class="fa-solid fa-bag-shopping"></i> '+(!av?'Stok Habis':'Tambah ke Keranjang')+'</button></div><div class="mt-8 grid grid-cols-3 gap-3"><div class="text-center p-3 rounded-xl" style="background:var(--bg); border:1px solid var(--border)"><i class="fa-solid fa-leaf text-sm mb-2 block" style="color:var(--success)"></i><p class="text-xs" style="color:var(--muted)">Bahan Premium</p></div><div class="text-center p-3 rounded-xl" style="background:var(--bg); border:1px solid var(--border)"><i class="fa-solid fa-hand-sparkles text-sm mb-2 block" style="color:var(--accent2)"></i><p class="text-xs" style="color:var(--muted)">Dibuat Fresh</p></div><div class="text-center p-3 rounded-xl" style="background:var(--bg); border:1px solid var(--border)"><i class="fa-solid fa-heart text-sm mb-2 block" style="color:var(--danger)"></i><p class="text-xs" style="color:var(--muted)">Dibuat Cinta</p></div></div></div></div>'+(rel.length?'<div><div class="mb-8 reveal"><p class="text-sm font-medium tracking-widest uppercase mb-3" style="color:var(--accent2)">Coba Juga</p><h2 class="font-display text-2xl md:text-3xl font-bold">Menu Serupa</h2></div><div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">'+relH+'</div></div>':'')+'</div></section>';
    initRevealObserver();
}

// ============================================
// RENDER: ORDERS
// ============================================
async function renderOrders() {
    if(!state.user){ showToast('Silakan login terlebih dahulu','error'); openLoginModal(); return; }
    var ia = state.user.role==='admin';
    document.getElementById('app').innerHTML = '<section class="py-12 px-6"><div class="max-w-7xl mx-auto"><div class="mb-10 reveal"><p class="text-sm font-medium tracking-widest uppercase mb-3" style="color:var(--accent2)">'+(ia?'Manajemen':'Riwayat')+'</p><h1 class="font-display text-4xl md:text-5xl font-bold">'+(ia?'Semua Pesanan':'Pesanan Saya')+'</h1></div><div class="rounded-xl overflow-hidden border reveal" style="border-color:var(--border); background:var(--card); transition-delay:0.1s" id="orders-wrapper"><div class="empty-state"><i class="fa-solid fa-spinner fa-spin"></i><p style="color:var(--muted)">Memuat pesanan...</p></div></div></div></section>';
    await fetchOrders(); updateOrdersContent(ia); initRevealObserver();
}
function updateOrdersContent(ia) {
    if(typeof ia==='undefined') ia = state.user&&state.user.role==='admin';
    var w=document.getElementById('orders-wrapper'); if(!w) return;
    var ss=['menunggu','diproses','dikirim','selesai','dibatalkan'];
    if(!state.orders.length){ w.innerHTML='<div class="empty-state"><i class="fa-solid fa-receipt"></i><p class="text-lg font-medium mb-2">Belum ada pesanan</p><p class="text-sm mb-6" style="color:var(--muted)">Mulai pesan untuk membuat pesanan pertama</p><button class="btn-primary" onclick="navigate(\'shop\')">Lihat Menu</button></div>'; return; }
    var th='<tr>'+(ia?'<th>Pelanggan</th>':'')+'<th>Menu</th><th>Jumlah</th><th>Total</th><th>Status</th>'+(ia?'<th>Aksi</th>':'')+'</tr>';
    var tb=''; state.orders.forEach(function(o){ var sel=''; if(ia) { sel='<select class="form-input" style="padding:0.35rem 0.6rem;font-size:0.8rem;width:auto;min-width:120px" onchange="handleStatusChange(this,\''+o.id+'\')">'; ss.forEach(function(s){sel+='<option value="'+s+'"'+((o.status||'menunggu')===s?' selected':'')+'>'+s.charAt(0).toUpperCase()+s.slice(1)+'</option>';}); sel+='</select>'; } tb+='<tr>'+(ia?'<td class="font-medium">'+(o.user_name||'-')+'</td>':'')+'<td>'+(o.product_name||'-')+'</td><td>'+(o.jumlah||0)+'</td><td class="font-medium" style="color:var(--accent-light)">'+formatRupiah(o.total_harga)+'</td><td><span class="status-badge status-'+(o.status||'menunggu')+'">'+(o.status||'menunggu')+'</span></td>'+(ia?'<td>'+sel+'</td>':'')+'</tr>'; });
    w.innerHTML='<div class="overflow-x-auto"><table class="data-table"><thead>'+th+'</thead><tbody>'+tb+'</tbody></table></div>';
}

// ============================================
// RENDER: ADMIN
// ============================================
function renderAdmin() {
    if(!state.user||state.user.role!=='admin'){ showToast('Akses ditolak','error'); navigate('home'); return; }
    document.getElementById('app').innerHTML = '<section class="py-12 px-6"><div class="max-w-7xl mx-auto"><div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-10 reveal"><div><p class="text-sm font-medium tracking-widest uppercase mb-3" style="color:var(--accent2)">Dashboard Admin</p><h1 class="font-display text-4xl md:text-5xl font-bold">Kelola Kafe</h1></div><button class="btn-primary" onclick="openProductForm()"><i class="fa-solid fa-plus mr-2"></i>Tambah Menu</button></div><div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10" id="admin-stats"></div><div class="rounded-xl overflow-hidden border mb-10 reveal" style="border-color:var(--border); background:var(--card); transition-delay:0.25s"><div class="p-5 flex items-center justify-between" style="border-bottom:1px solid var(--border)"><h3 class="font-display text-lg font-bold">Daftar Menu</h3><button class="btn-outline btn-sm" onclick="openProductForm()"><i class="fa-solid fa-plus mr-1"></i>Tambah</button></div><div id="admin-products-table"></div></div><div class="rounded-xl overflow-hidden border reveal" style="border-color:var(--border); background:var(--card); transition-delay:0.3s"><div class="p-5" style="border-bottom:1px solid var(--border)"><div class="flex justify-between items-center"><h3 class="font-display text-lg font-bold">Pesanan Terbaru</h3><button class="btn-ghost text-sm" onclick="navigate(\'orders\')" style="color:var(--accent)">Lihat Semua <i class="fa-solid fa-arrow-right ml-1"></i></button></div></div><div id="admin-orders-table"></div></div></div></section>';
    updateAdminContent(); initRevealObserver();
}
function updateAdminContent() {
    var tp=state.products.length, to=state.orders.length, tr=state.orders.filter(function(o){return (o.status||'menunggu')!=='dibatalkan';}).reduce(function(s,o){return s+Number(o.total_harga||0);},0), po=state.orders.filter(function(o){return (o.status||'menunggu')==='menunggu';}).length;
    var se=document.getElementById('admin-stats');
    if(se) se.innerHTML='<div class="stat-card"><div class="flex items-center gap-3 mb-3"><div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background:var(--accent-glow)"><i class="fa-solid fa-mug-hot" style="color:var(--accent)"></i></div></div><p class="font-display text-2xl font-bold">'+tp+'</p><p class="text-xs mt-1" style="color:var(--muted)">Total Menu</p></div><div class="stat-card"><div class="flex items-center gap-3 mb-3"><div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background:rgba(147,197,253,0.1)"><i class="fa-solid fa-receipt" style="color:var(--info)"></i></div></div><p class="font-display text-2xl font-bold">'+to+'</p><p class="text-xs mt-1" style="color:var(--muted)">Total Pesanan</p></div><div class="stat-card"><div class="flex items-center gap-3 mb-3"><div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background:rgba(110,231,183,0.1)"><i class="fa-solid fa-wallet" style="color:var(--success)"></i></div></div><p class="font-display text-2xl font-bold">'+formatRupiah(tr)+'</p><p class="text-xs mt-1" style="color:var(--muted)">Pendapatan</p></div><div class="stat-card"><div class="flex items-center gap-3 mb-3"><div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background:rgba(252,211,77,0.1)"><i class="fa-solid fa-clock" style="color:var(--warning)"></i></div></div><p class="font-display text-2xl font-bold">'+po+'</p><p class="text-xs mt-1" style="color:var(--muted)">Menunggu</p></div>';
    var pe=document.getElementById('admin-products-table');
    if(pe){ if(!state.products.length){pe.innerHTML='<div class="empty-state"><i class="fa-solid fa-mug-hot"></i><p style="color:var(--muted)">Belum ada menu</p></div>';}else{var pr='';state.products.forEach(function(p){var sn=Number(p.stok)||0,sc=sn>5?'var(--success)':sn>0?'var(--warning)':'var(--danger)';pr+='<tr><td><div class="flex items-center gap-3"><img src="'+getProductImage(p)+'" alt="" class="w-10 h-12 object-cover rounded-lg" onerror="this.src=\'https://picsum.photos/seed/fallback-'+p.id+'/80/96\'"><span class="font-medium truncate max-w-[200px]">'+(p.nama_produk||'')+'</span></div></td><td><span class="category-badge">'+(p.kategori||'-')+'</span></td><td class="font-medium" style="color:var(--accent-light)">'+formatRupiah(p.harga)+'</td><td><span style="color:'+sc+'">'+sn+'</span></td><td><div class="flex gap-2"><button class="btn-ghost" onclick="openProductForm(\''+p.id+'\')" title="Edit"><i class="fa-solid fa-pen-to-square text-sm" style="color:var(--info)"></i></button><button class="btn-ghost" onclick="confirmDeleteProduct(\''+p.id+'\',\''+(p.nama_produk||'').replace(/'/g,"\\'")+'\')" title="Hapus"><i class="fa-solid fa-trash-can text-sm" style="color:var(--danger)"></i></button></div></td></tr>';});pe.innerHTML='<div class="overflow-x-auto"><table class="data-table"><thead><tr><th>Menu</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>'+pr+'</tbody></table></div>';}}
    var oe=document.getElementById('admin-orders-table');
    if(oe){if(!state.orders.length){oe.innerHTML='<div class="empty-state"><i class="fa-solid fa-receipt"></i><p style="color:var(--muted)">Belum ada pesanan</p></div>';}else{var ss=['menunggu','diproses','dikirim','selesai','dibatalkan'],or='';state.orders.slice(0,5).forEach(function(o){var op='';ss.forEach(function(s){op+='<option value="'+s+'"'+((o.status||'menunggu')===s?' selected':'')+'>'+s.charAt(0).toUpperCase()+s.slice(1)+'</option>';});or+='<tr><td class="font-medium">'+(o.user_name||'-')+'</td><td>'+(o.product_name||'-')+'</td><td style="color:var(--accent-light)">'+formatRupiah(o.total_harga)+'</td><td><span class="status-badge status-'+(o.status||'menunggu')+'">'+(o.status||'menunggu')+'</span></td><td><select class="form-input" style="padding:0.3rem 0.5rem;font-size:0.75rem;width:auto;min-width:110px" onchange="handleStatusChange(this,\''+o.id+'\')">'+op+'</select></td></tr>';});oe.innerHTML='<div class="overflow-x-auto"><table class="data-table"><thead><tr><th>Pelanggan</th><th>Menu</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>'+or+'</tbody></table></div>';}}
}
function confirmDeleteProduct(id,name){ openConfirmModal('Hapus Menu','Hapus "'+name+'"? Tindakan ini tidak dapat dibatalkan.',async function(){await deleteProduct(id);}); }
function openProductForm(pid){
    var p=pid?findProduct(pid):null, ie=!!p;
    openModal('<div class="p-8"><div class="flex justify-between items-center mb-6"><h2 class="font-display text-2xl font-bold">'+(ie?'Edit Menu':'Tambah Menu')+'</h2><button class="btn-ghost" onclick="closeModal()"><i class="fa-solid fa-xmark"></i></button></div><form onsubmit="handleSaveProduct(event,'+(p?"'"+p.id+"'":'null')+')"><input type="hidden" id="pf-id" value="'+(p?p.id:'')+'"><div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4"><div class="md:col-span-2"><label class="form-label">Nama Menu</label><input type="text" class="form-input" id="pf-nama" value="'+(p?p.nama_produk:'')+'" required></div><div><label class="form-label">Kategori</label><input type="text" class="form-input" id="pf-kategori" value="'+(p?p.kategori:'')+'" placeholder="Contoh: Kopi" required></div><div><label class="form-label">Harga (Rp)</label><input type="number" class="form-input" id="pf-harga" value="'+(p?p.harga:'')+'" required></div><div><label class="form-label">Stok</label><input type="number" class="form-input" id="pf-stok" value="'+(p?p.stok:'')+'" required></div><div><label class="form-label">URL Foto</label><input type="url" class="form-input" id="pf-foto" value="'+(p?(p.foto||''):'')+'" placeholder="https://..."></div><div class="md:col-span-2"><label class="form-label">Deskripsi</label><textarea class="form-input" id="pf-deskripsi" rows="3">'+(p?(p.deskripsi||''):'')+'</textarea></div></div><div class="flex gap-3 justify-end"><button type="button" class="btn-outline btn-sm" onclick="closeModal()">Batal</button><button type="submit" class="btn-primary btn-sm" id="pf-submit">'+(ie?'Simpan':'Tambah')+'</button></div></form></div>');
}
async function handleSaveProduct(e,eid){ e.preventDefault(); var b=document.getElementById('pf-submit'); b.disabled=true; b.textContent='Menyimpan...'; await saveProduct({id:eid||'',nama_produk:document.getElementById('pf-nama').value,kategori:document.getElementById('pf-kategori').value,harga:document.getElementById('pf-harga').value,stok:document.getElementById('pf-stok').value,foto:document.getElementById('pf-foto').value,deskripsi:document.getElementById('pf-deskripsi').value}); b.disabled=false; b.textContent=eid?'Simpan':'Tambah'; }

// ============================================
// MOBILE, SCROLL, PARTICLES
// ============================================
var mmo=false;
function toggleMobileMenu(){ mmo=!mmo; document.getElementById('mobile-menu').classList.toggle('open',mmo); document.getElementById('hamburger-icon').className=mmo?'fa-solid fa-xmark text-lg':'fa-solid fa-bars text-lg'; document.body.style.overflow=mmo?'hidden':''; }
function initNavbarScroll(){ window.addEventListener('scroll',function(){ document.getElementById('navbar').classList.toggle('scrolled',window.scrollY>20); }); }
function initRevealObserver(){ var o=new IntersectionObserver(function(e){e.forEach(function(en){if(en.isIntersecting){en.target.classList.add('visible');o.unobserve(en.target);}});},{threshold:0.1,rootMargin:'0px 0px -40px 0px'}); document.querySelectorAll('.reveal:not(.visible)').forEach(function(el){o.observe(el);}); }
function initParticles(){ if(window.matchMedia('(prefers-reduced-motion: reduce)').matches)return; var c=document.getElementById('particles'); for(var i=0;i<25;i++){var p=document.createElement('div');p.className='particle';p.style.left=Math.random()*100+'%';p.style.animationDuration=(18+Math.random()*22)+'s';p.style.animationDelay=-(Math.random()*30)+'s';var s=(1.5+Math.random()*2.5)+'px';p.style.width=s;p.style.height=s;p.style.background=Math.random()>0.5?'var(--accent)':'var(--accent2)';c.appendChild(p);} }
document.addEventListener('keydown',function(e){ if(e.key==='Escape'){if(document.getElementById('modal-overlay').classList.contains('open'))closeModal();else if(document.getElementById('cart-sidebar').classList.contains('open'))closeCart();else if(mmo)toggleMobileMenu();} });

// ============================================
// INIT
// ============================================
async function init(){ initNavbarScroll(); initParticles(); updateCartBadge(); updateNavUI(); await fetchProducts(); navigate('home'); }
init();
</script>
</body>
</html>
