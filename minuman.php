<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Minuman - Cafe 67</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <div id="loader"><div class="spinner"></div></div>

    <header>
        <nav>
            <div class="logo">Cafe 67</div>
            <ul>
                <li><a href="index.php">Beranda</a></li>
                <li><a href="makanan.php">Makanan</a></li>
                <li><a href="minuman.php" class="active">Minuman</a></li>
                <li><a href="kontak.php">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2 class="page-title">Menu Minuman</h2>
        <div class="menu-grid">
            
            <div class="menu-card">
                <div class="menu-img" style="background-image: url('https://images.unsplash.com/photo-1511920170033-f8396924c348?w=500')"></div>
                <div class="card-body">
                    <h3>1. Iced Artisan Americano</h3>
                    <p>Ekstraksi espresso murni yang didinginkan.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 25.000</span>
                    <button class="add-btn" onclick="addToCart('Iced Artisan Americano', 25000)">+</button>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img" style="background-image: url('matcha.jpg')"></div>
                <div class="card-body">
                    <h3>2. Signature Matcha Latte</h3>
                    <p>Perpaduan matcha premium dengan susu segar.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 35.000</span>
                    <button class="add-btn" onclick="addToCart('Signature Matcha Latte', 35000)">+</button>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img" style="background-image: url('lemon.jpg')"></div>
                <div class="card-body">
                    <h3>3. Sunset Lemon Tea</h3>
                    <p>Teh hitam dengan perasan lemon dan sentuhan madu.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 22.000</span>
                    <button class="add-btn" onclick="addToCart('Sunset Lemon Tea', 22000)">+</button>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img" style="background-image: url('caramel.jpg')"></div>
                <div class="card-body">
                    <h3>4. Caramel Macchiato</h3>
                    <p>Espresso lembut dengan vanilla dan saus karamel.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 38.000</span>
                    <button class="add-btn" onclick="addToCart('Caramel Macchiato', 38000)">+</button>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img" style="background-image: url('taro.jpg')"></div>
                <div class="card-body">
                    <h3>5. Taro Frappuccino</h3>
                    <p>Minuman blended rasa ubi ungu manis.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 32.000</span>
                    <button class="add-btn" onclick="addToCart('Taro Frappuccino', 32000)">+</button>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img" style="background-image: url('https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=500')"></div>
                <div class="card-body">
                    <h3>6. Red Velvet Latte</h3>
                    <p>Cokelat merah khas red velvet berpadu dengan susu.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 34.000</span>
                    <button class="add-btn" onclick="addToCart('Red Velvet Latte', 34000)">+</button>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img" style="background-image: url('https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=500')"></div>
                <div class="card-body">
                    <h3>7. Lychee Mojito</h3>
                    <p>Minuman soda segar dengan sirup leci dan daun mint.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 28.000</span>
                    <button class="add-btn" onclick="addToCart('Lychee Mojito', 28000)">+</button>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img" style="background-image: url('manggo.jpg')"></div>
                <div class="card-body">
                    <h3>8. Mango Splash</h3>
                    <p>Kombinasi manisnya puree mangga dengan yakult.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 26.000</span>
                    <button class="add-btn" onclick="addToCart('Mango Splash', 26000)">+</button>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img" style="background-image: url('https://images.unsplash.com/photo-1578314675249-a6910f80cc4e?w=500')"></div>
                <div class="card-body">
                    <h3>9. Classic Hazelnut Latte</h3>
                    <p>Kopi susu dengan aroma kacang hazelnut yang khas.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 33.000</span>
                    <button class="add-btn" onclick="addToCart('Classic Hazelnut Latte', 33000)">+</button>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img" style="background-image: url('https://images.unsplash.com/photo-1564890369478-c89ca6d9cde9?w=500')"></div>
                <div class="card-body">
                    <h3>10. Calming Chamomile Tea</h3>
                    <p>Seduhan bunga chamomile murni yang menenangkan.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 24.000</span>
                    <button class="add-btn" onclick="addToCart('Calming Chamomile Tea', 24000)">+</button>
                </div>
            </div>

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

    <footer><p>&copy; 2026 Cafe Murifa. All rights reserved.</p></footer>
    <script src="script.js"></script>
</body>
</html>