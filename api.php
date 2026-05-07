<?php
header('Content-Type: application/json');
include 'koneksi.php';

 $action = isset($_POST['action']) ? $_POST['action'] : '';

// Helper untuk response JSON
function sendResponse($success, $data = [], $message = '') {
    echo json_encode(['success' => $success, 'data' => $data, 'message' => $message]);
    exit;
}

// --- AUTH ---
if ($action == 'login') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $query = "SELECT * FROM users WHERE email = ? AND password = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'ss', $email, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        sendResponse(true, $user, 'Login berhasil');
    } else {
        sendResponse(false, [], 'Email atau password salah');
    }
}

if ($action == 'register') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Cek email duplikat
    $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($check, 's', $email);
    mysqli_stmt_execute($check);
    $resCheck = mysqli_stmt_get_result($check);

    if (mysqli_num_rows($resCheck) > 0) {
        sendResponse(false, [], 'Email sudah terdaftar');
    }

    $query = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'pembeli')";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $password);

    if (mysqli_stmt_execute($stmt)) {
        sendResponse(true, [], 'Registrasi berhasil');
    } else {
        sendResponse(false, [], 'Gagal registrasi');
    }
}

// --- PRODUK ---
if ($action == 'get_products') {
    $result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
    $products = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    sendResponse(true, $products);
}

if ($action == 'save_product') {
    $id     = $_POST['id'] ?? '';
    $nama   = $_POST['nama_produk'] ?? '';
    $kategori = $_POST['kategori'] ?? '';
    $harga  = $_POST['harga'] ?? 0;
    $stok   = $_POST['stok'] ?? 0;
    $foto   = $_POST['foto'] ?? '';
    $deskripsi = $_POST['deskripsi'] ?? '';

    if ($id) {
        $sql = "UPDATE products SET nama_produk=?, kategori=?, harga=?, stok=?, foto=?, deskripsi=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'ssiissi', $nama, $kategori, $harga, $stok, $foto, $deskripsi, $id);
    } else {
        $sql = "INSERT INTO products (nama_produk, kategori, harga, stok, foto, deskripsi) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'ssiiss', $nama, $kategori, $harga, $stok, $foto, $deskripsi);
    }

    if (mysqli_stmt_execute($stmt)) {
        sendResponse(true, [], 'Produk berhasil disimpan');
    } else {
        sendResponse(false, [], 'Gagal menyimpan produk');
    }
}

if ($action == 'delete_product') {
    $id = $_POST['id'] ?? '';

    $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);

    if (mysqli_stmt_execute($stmt)) {
        sendResponse(true, [], 'Produk dihapus');
    } else {
        sendResponse(false, [], 'Gagal menghapus produk');
    }
}

// --- PESANAN (ORDERS) ---
if ($action == 'create_order') {
    $user_id    = $_POST['user_id'] ?? 0;
    $product_id = $_POST['product_id'] ?? 0;
    $jumlah     = $_POST['jumlah'] ?? 0;
    $total_harga = $_POST['total_harga'] ?? 0;

    // Cek Stok Dulu
    $stmtStok = mysqli_prepare($conn, "SELECT stok FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmtStok, 'i', $product_id);
    mysqli_stmt_execute($stmtStok);
    $resProd = mysqli_stmt_get_result($stmtStok);
    $prod = mysqli_fetch_assoc($resProd);

    if (!$prod || $prod['stok'] < $jumlah) {
        sendResponse(false, [], 'Stok tidak mencukupi');
    }

    // Masukkan Pesanan
    $sql = "INSERT INTO orders (user_id, product_id, jumlah, total_harga) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'iiii', $user_id, $product_id, $jumlah, $total_harga);

    if (mysqli_stmt_execute($stmt)) {
        // Kurangi Stok
        $stmtUpd = mysqli_prepare($conn, "UPDATE products SET stok = stok - ? WHERE id = ?");
        mysqli_stmt_bind_param($stmtUpd, 'ii', $jumlah, $product_id);
        mysqli_stmt_execute($stmtUpd);
        sendResponse(true, [], 'Pesanan berhasil');
    } else {
        sendResponse(false, [], 'Gagal memesan');
    }
}

if ($action == 'get_orders') {
    $userId = $_POST['user_id'] ?? '';

    if ($userId) {
        $query = "SELECT o.*, u.name as user_name, p.nama_produk as product_name 
                  FROM orders o 
                  JOIN users u ON o.user_id = u.id 
                  JOIN products p ON o.product_id = p.id 
                  WHERE o.user_id = ?
                  ORDER BY o.id DESC";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 'i', $userId);
    } else {
        $query = "SELECT o.*, u.name as user_name, p.nama_produk as product_name 
                  FROM orders o 
                  JOIN users u ON o.user_id = u.id 
                  JOIN products p ON o.product_id = p.id 
                  ORDER BY o.id DESC";
        $stmt = mysqli_prepare($conn, $query);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $orders = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }
    sendResponse(true, $orders);
}

if ($action == 'update_order_status') {
    $id     = $_POST['id'] ?? 0;
    $status = $_POST['status'] ?? '';

    // Validasi status yang diizinkan
    $allowed = ['menunggu', 'diproses', 'dikirim', 'selesai', 'dibatalkan'];
    if (!in_array($status, $allowed)) {
        sendResponse(false, [], 'Status tidak valid');
    }

    $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'si', $status, $id);

    if (mysqli_stmt_execute($stmt)) {
        sendResponse(true, [], 'Status diupdate');
    } else {
        sendResponse(false, [], 'Gagal update status');
    }
}
?>