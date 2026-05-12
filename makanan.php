<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Makanan - Cafe 67</title>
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
                <li><a href="makanan.php" class="active">Makanan</a></li>
                <li><a href="minuman.php">Minuman</a></li>
                <li><a href="kontak.php">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2 class="page-title">Menu Makanan</h2>
        <div class="menu-grid">
            
            <div class="menu-card">
                <div class="menu-img" style="background-image: url('https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=500')"></div>
                <div class="card-body">
                    <h3>1. Classic Smash Burger</h3>
                    <p>Daging sapi juicy dengan lapisan keju cheddar leleh.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 45.000</span>
                    <button class="add-btn" onclick="addToCart('Classic Smash Burger', 45000)">+</button>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img" style="background-image: url('https://images.unsplash.com/photo-1551183053-bf91a1d81141?w=500')"></div>
                <div class="card-body">
                    <h3>2. Truffle Mushroom Pasta</h3>
                    <p>Pasta al dente disajikan dengan saus krim jamur truffle.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 55.000</span>
                    <button class="add-btn" onclick="addToCart('Truffle Mushroom Pasta', 55000)">+</button>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img" style="background-image: url('https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=500')"></div>
                <div class="card-body">
                    <h3>3. Margherita Pizza</h3>
                    <p>Pizza klasik Italia dengan mozzarella lumer dan basil.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 65.000</span>
                    <button class="add-btn" onclick="addToCart('Margherita Pizza', 65000)">+</button>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img" style="background-image: url('https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?w=500')"></div>
                <div class="card-body">
                    <h3>4. Chicken Cordon Bleu</h3>
                    <p>Dada ayam renyah berisi keju lumer dan smoked beef.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 48.000</span>
                    <button class="add-btn" onclick="addToCart('Chicken Cordon Bleu', 48000)">+</button>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img" style="background-image: url('https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=500')"></div>
                <div class="card-body">
                    <h3>5. Nasi Goreng Spesial</h3>
                    <p>Nasi goreng rempah khas dengan topping ayam karamel.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 35.000</span>
                    <button class="add-btn" onclick="addToCart('Nasi Goreng Spesial', 35000)">+</button>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img" style="background-image: url('https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500')"></div>
                <div class="card-body">
                    <h3>6. Healthy Chicken Salad</h3>
                    <p>Campuran sayur segar dan dada ayam panggang.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 40.000</span>
                    <button class="add-btn" onclick="addToCart('Healthy Chicken Salad', 40000)">+</button>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img" style="background-image: url('https://images.unsplash.com/photo-1585032226651-759b368d7246?w=500')"></div>
                <div class="card-body">
                    <h3>7. Beef Teriyaki Bowl</h3>
                    <p>Irisan daging sapi lembut dengan saus teriyaki gurih.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 42.000</span>
                    <button class="add-btn" onclick="addToCart('Beef Teriyaki Bowl', 42000)">+</button>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img" style="background-image: url('https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=500')"></div>
                <div class="card-body">
                    <h3>8. Spaghetti Aglio Olio</h3>
                    <p>Spaghetti dengan taburan bawang putih panggang dan udang.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 50.000</span>
                    <button class="add-btn" onclick="addToCart('Spaghetti Aglio Olio', 50000)">+</button>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img" style="background-image: url('fish.jpg')"></div>
                <div class="card-body">
                    <h3>9. Fish and Chips</h3>
                    <p>Ikan dori berbalut tepung renyah dengan kentang goreng.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 45.000</span>
                    <button class="add-btn" onclick="addToCart('Fish and Chips', 45000)">+</button>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img" style="background-image: url('https://images.unsplash.com/photo-1496116218417-1a781b1c416c?w=500')"></div>
                <div class="card-body">
                    <h3>10. Dimsum Mentai</h3>
                    <p>Dimsum ayam udang kukus dengan saus mentai bakar.</p>
                </div>
                <div class="card-footer">
                    <span class="price">Rp 30.000</span>
                    <button class="add-btn" onclick="addToCart('Dimsum Mentai', 30000)">+</button>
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