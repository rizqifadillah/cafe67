// =========================================================
// 1. Data Keranjang (Disimpan di Penyimpanan Browser/Local Storage)
// =========================================================
let cart = JSON.parse(localStorage.getItem('cafe67Cart')) || [];

// =========================================================
// 2. Animasi Loading di awal halaman
// =========================================================
window.addEventListener('load', () => {
    const loader = document.getElementById('loader');
    if (loader) {
        setTimeout(() => { 
            loader.style.opacity = '0'; 
            setTimeout(() => loader.style.display = 'none', 500); 
        }, 400);
    }
    // Tampilkan isi keranjang segera setelah halaman terbuka
    renderCart();
});

// =========================================================
// 3. Animasi Gambar Terbang (Fly to Cart)
// =========================================================
document.addEventListener('click', function(e) {
    // Mengecek apakah tombol yang diklik adalah tombol "+"
    if (e.target && e.target.classList.contains('add-btn')) {
        const card = e.target.closest('.menu-card');
        const imgDiv = card.querySelector('.menu-img');
        const cartIcon = document.querySelector('.cart-floating');

        if (!imgDiv || !cartIcon) return;

        // Ambil koordinat awal gambar dan keranjang
        const imgRect = imgDiv.getBoundingClientRect();
        const cartRect = cartIcon.getBoundingClientRect();

        // Buat elemen bayangan untuk terbang
        const flyingItem = document.createElement('div');
        flyingItem.classList.add('flying-item');
        flyingItem.style.backgroundImage = imgDiv.style.backgroundImage;
        
        flyingItem.style.top = imgRect.top + 'px';
        flyingItem.style.left = imgRect.left + 'px';
        flyingItem.style.width = imgRect.width + 'px';
        flyingItem.style.height = imgRect.height + 'px';

        document.body.appendChild(flyingItem);

        // Paksa browser membaca posisi awal
        flyingItem.getBoundingClientRect();

        // Titik akhir animasi (menuju keranjang)
        flyingItem.style.top = (cartRect.top + 15) + 'px';
        flyingItem.style.left = (cartRect.left + 15) + 'px';
        flyingItem.style.width = '20px';
        flyingItem.style.height = '20px';
        flyingItem.style.opacity = '0.3';
        flyingItem.style.borderRadius = '50%';

        // Hapus elemen bayangan setelah animasi selesai & getarkan keranjang
        setTimeout(() => {
            flyingItem.remove();
            cartIcon.classList.add('cart-shake');
            setTimeout(() => cartIcon.classList.remove('cart-shake'), 400);
        }, 600);
    }
});

// =========================================================
// 4. Logika Keranjang Belanja (Tambah, Simpan, Hapus)
// =========================================================

// Menambah barang ke keranjang
function addToCart(name, price) {
    const existing = cart.find(item => item.name === name);
    if (existing) {
        existing.qty++;
    } else {
        cart.push({ name, price, qty: 1 });
    }
    saveCart();
}

// Menyimpan pembaruan ke komputer
function saveCart() {
    localStorage.setItem('cafe67Cart', JSON.stringify(cart));
    renderCart();
}

// Menghapus barang dari keranjang
function removeFromCart(index) {
    cart.splice(index, 1);
    saveCart();
}

// Menampilkan / Mengupdate angka dan daftar pesanan di layar
function renderCart() {
    const cartItems = document.getElementById('cart-items');
    const cartCount = document.getElementById('cart-count');
    const cartTotal = document.getElementById('cart-total');
    
    // Cegah error jika elemen tidak ditemukan di halaman
    if (!cartItems) return;

    cartItems.innerHTML = '';
    let total = 0;
    let count = 0;

    cart.forEach((item, index) => {
        total += item.price * item.qty;
        count += item.qty;
        
        cartItems.innerHTML += `
            <div class="cart-item">
                <div>
                    <strong>${item.name}</strong><br>
                    <small>${item.qty} x Rp ${item.price.toLocaleString('id-ID')}</small>
                </div>
                <button onclick="removeFromCart(${index})" style="background:none; border:none; color:#ff4757; font-weight:bold; cursor:pointer;">Hapus</button>
            </div>
        `;
    });

    if (cartCount) cartCount.innerText = count;
    if (cartTotal) cartTotal.innerText = 'Rp ' + total.toLocaleString('id-ID');
}

// =========================================================
// 5. Sidebar & Pembayaran (Checkout)
// =========================================================

// Membuka dan menutup panel keranjang di sebelah kanan
function toggleCart() {
    const sidebar = document.getElementById('cart-sidebar');
    if (sidebar) sidebar.classList.toggle('open');
}

// Proses bayar
function checkout() {
    if (cart.length === 0) return alert('Keranjang masih kosong!');
    
    const methodElement = document.getElementById('payment-method');
    const method = methodElement ? methodElement.value : 'Cash';
    
    const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
    
    // Peringatan bahwa pesanan sukses
    alert(`Pesanan Berhasil!\nTotal Bayar: Rp ${total.toLocaleString('id-ID')}\nMetode: ${method}\n\nTerima kasih telah memesan di Cafe 67.`);
    
    // Kosongkan keranjang setelah bayar
    cart = [];
    saveCart();
    toggleCart(); // Tutup sidebar otomatis
}