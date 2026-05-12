<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Cafe 67</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <div id="loader"><div class="spinner"></div></div>

    <header>
        <nav>
            <div class="logo">Cafe 67</div>
            <ul>
                <li><a href="index.php" class="active">Beranda</a></li>
                <li><a href="makanan.php">Makanan</a></li>
                <li><a href="minuman.php">Minuman</a></li>
                <li><a href="kontak.php">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div>
            <h1>Rasa Estetik di Setiap Gigitan</h1>
            <p>Cafe premium dengan suasana yang tenang dan hidangan berkelas.</p>
        </div>
    </section>

    <div class="container">
        <h2 class="page-title">Tentang Kami</h2>
        <div class="about-box">
            <p><strong>Cafe 67</strong> adalah tempat di mana cita rasa bertemu dengan seni. Kami menyajikan kopi pilihan dan makanan dengan bahan-bahan terbaik untuk memastikan setiap kunjungan Anda berkesan.</p>
        </div>
    </div>

    <div class="cart-floating" onclick="toggleCart()">
        🛒 <span id="cart-count">0</span>
    </div>

    <div class="cart-sidebar" id="cart-sidebar">
        <div class="cart-header"><h3>Pesanan Anda</h3><button onclick="toggleCart()" style="border:none; background:none; font-size:20px; cursor:pointer;">✖</button></div>
        <div class="cart-body" id="cart-items"></div>
        <div class="cart-footer">
            <div class="total-box"><span>Total:</span><span id="cart-total">Rp 0</span></div>
            <div class="payment-box">
                <p>Metode Pembayaran:</p>
                <select id="payment-method">
                    <option value="Cash">Cash</option>
                    <option value="QRIS">QRIS</option>
                    <option value="Debit/Credit">Debit/Credit Card</option>
                </select>
            </div>
            <button class="checkout-btn" onclick="checkout()">Bayar Sekarang</button>
        </div>
    </div>

    <footer><p>&copy; 2026 Cafe 67. All rights reserved.</p></footer>
    <script src="script.js"></script>
</body>
</html>