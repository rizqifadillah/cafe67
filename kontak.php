<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami - Cafe 67</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        .contact-wrapper { padding: 100px 20px; max-width: 600px; margin: 0 auto; text-align: center; flex-grow: 1; }
        .contact-box { background: #fff; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-top: 30px; }
        .contact-btn { display: inline-block; margin-top: 15px; padding: 15px 30px; background-color: #2ed573; color: white; text-decoration: none; font-size: 1.2rem; font-weight: 600; border-radius: 30px; transition: 0.3s; box-shadow: 0 4px 15px rgba(46, 213, 115, 0.4); }
        .contact-btn:hover { background-color: #27ae60; transform: translateY(-3px); }
    </style>
</head>
<body style="display: flex; flex-direction: column; min-height: 100vh;">
    <div id="loader"><div class="spinner"></div></div>

    <header>
        <nav>
            <div class="logo">Cafe 67</div>
            <ul>
                <li><a href="index.php">Beranda</a></li>
                <li><a href="makanan.php">Makanan</a></li>
                <li><a href="minuman.php">Minuman</a></li>
                <li><a href="kontak.php" class="active">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <section class="contact-wrapper">
        <h2 class="page-title">Hubungi Kami</h2>
        <p style="color: #57606f; margin-top: 10px;">Punya pertanyaan atau ingin melakukan reservasi? Jangan ragu untuk menghubungi tim kami.</p>
        
        <div class="contact-box">
            <h3 style="color: #2f3542; margin-bottom: 15px;">Customer Service & Reservasi</h3>
            <p style="color: #747d8c; margin-bottom: 20px;">Nomor Telepon / WhatsApp:</p>
            <a href="https://wa.me/6287875944919" target="_blank" class="contact-btn">📞 0878-7594-4919</a>
        </div>
    </section>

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

    <footer style="margin-top: auto;"><p>&copy; 2026 Cafe 67. All rights reserved.</p></footer>
    <script src="script.js"></script>
</body>
</html>