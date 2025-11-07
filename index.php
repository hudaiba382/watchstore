<?php include 'php/db.php'; ?>
<?php
session_start();
include 'php/db.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Rest of your existing index.php code...
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Luxury Shopping Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
    :root {
        --primary-color: #6c5ce7;
        --secondary-color: #a29bfe;
        --accent-color: #fd79a8;
        --dark-color: #2d3436;
        --light-color: #f5f6fa;
        --success-color: #00b894;
    }
    
    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        font-family: 'Poppins', sans-serif;
        min-height: 100vh;
        padding-bottom: 80px;
    }
    
    .navbar {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        border-bottom: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    .navbar-brand {
        font-weight: 700;
        font-size: 1.8rem;
        background: linear-gradient(to right, var(--primary-color), var(--accent-color));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .product-card {
        perspective: 1000px;
        transition: all 0.3s ease;
    }
    
    .product-card .card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: white;
        transform-style: preserve-3d;
    }
    
    .product-card:hover .card {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }
    
    .product-card .card-img-top {
        padding: 20px;
        object-fit: contain;
        height: 220px;
        transition: all 0.5s ease;
        background: linear-gradient(to bottom right, #f8f9fa, #e9ecef);
    }
    
    .product-card:hover .card-img-top {
        transform: scale(1.1) rotate(1deg);
    }
    
    .price-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
        color: white;
        font-weight: 600;
        padding: 5px 15px;
        border-radius: 20px;
        box-shadow: 0 4px 15px rgba(108, 92, 231, 0.3);
    }
    
    .card-title {
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 10px;
    }
    
    .add-to-cart {
        background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
        border: none;
        border-radius: 8px;
        font-weight: 500;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .add-to-cart::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: all 0.5s ease;
    }
    
    .add-to-cart:hover::after {
        left: 100%;
    }
    
    .add-to-cart:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(108, 92, 231, 0.4);
    }
    
    #cartSidebar {
        position: fixed;
        top: 0;
        right: -400px;
        width: 380px;
        height: 100vh;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(15px);
        box-shadow: -5px 0 30px rgba(0, 0, 0, 0.1);
        transition: right 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        z-index: 1050;
        padding: 25px;
        border-left: 1px solid rgba(0, 0, 0, 0.05);
        display: none;
    }
    
    #cartSidebar.active {
        right: 0;
        display: block;
    }
    
    #cartItems {
        max-height: 55vh;
        overflow-y: auto;
        padding-right: 10px;
    }
    
    #cartItems::-webkit-scrollbar {
        width: 5px;
    }
    
    #cartItems::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    #cartItems::-webkit-scrollbar-thumb {
        background: var(--secondary-color);
        border-radius: 10px;
    }
    
    .cart-item {
        background: white;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 15px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        border: 1px solid rgba(0, 0, 0, 0.03);
    }
    
    .cart-item:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }
    
    .qty-btn {
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        border: none;
        background: var(--light-color);
        color: var(--dark-color);
        font-weight: bold;
        transition: all 0.2s ease;
    }
    
    .qty-btn:hover {
        background: var(--primary-color);
        color: white;
    }
    
    .qty-input {
        width: 50px;
        text-align: center;
        border: 1px solid #eee;
        border-radius: 8px;
        padding: 5px;
        font-weight: 500;
    }
    
    .remove-btn {
        background: #ff7675;
        color: white;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }
    
    .remove-btn:hover {
        background: #d63031;
        transform: rotate(90deg);
    }
    
    .summary-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        border: none;
    }
    
    #checkoutBtn {
        background: linear-gradient(to right, var(--success-color), #55efc4);
        border: none;
        border-radius: 10px;
        padding: 12px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0, 184, 148, 0.3);
    }
    
    #checkoutBtn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 184, 148, 0.4);
    }
    
    .empty-cart {
        text-align: center;
        padding: 30px;
        color: #636e72;
    }
    
    .empty-cart i {
        font-size: 50px;
        margin-bottom: 20px;
        color: #dfe6e9;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .product-card {
        animation: fadeInUp 0.6s ease forwards;
        opacity: 0;
    }
    
    .product-card:nth-child(1) { animation-delay: 0.1s; }
    .product-card:nth-child(2) { animation-delay: 0.2s; }
    .product-card:nth-child(3) { animation-delay: 0.3s; }
    .product-card:nth-child(4) { animation-delay: 0.4s; }
    .product-card:nth-child(5) { animation-delay: 0.5s; }
    
    @media (max-width: 768px) {
        #cartSidebar {
            width: 90%;
        }
        
        .product-card .card-img-top {
            height: 180px;
        }
    }
    
    #searchForm .form-control {
        border-radius: 20px;
        padding: 10px 20px;
        border: 1px solid rgba(0, 0, 0, 0.1);
    }
    
    #searchForm .btn {
        border-radius: 0 20px 20px 0;
        background: var(--primary-color);
        border-color: var(--primary-color);
    }
    
    .section-title {
        position: relative;
        display: inline-block;
        margin-bottom: 30px;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 50px;
        height: 4px;
        background: linear-gradient(to right, var(--primary-color), var(--accent-color));
        border-radius: 2px;
    }
    
    /* Navbar Cart Styles */
    .nav-cart {
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    
    .nav-cart:hover {
        transform: scale(1.1);
    }
    
    #navCartToggle {
        color: var(--dark-color);
        text-decoration: none;
        position: relative;
        background: none;
        border: none;
        padding: 0.5rem 1rem;
    }
    
    #navCartCount {
        font-size: 0.7rem;
        padding: 0.25rem 0.4rem;
        min-width: 20px;
        text-align: center;
    }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#">LUXE<span style="font-weight:300">SHOP</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Collections</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">About</a>
                </li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="signup.php">Sign Up</a>
                    </li>
                <?php endif; ?>
            </ul>
            <form class="d-flex me-3" id="searchForm">
                <div class="input-group">
                    <input type="text" id="searchInput" class="form-control" placeholder="Search luxury items...">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
            <!-- Navbar Cart Icon -->
            <div class="nav-cart position-relative ms-3">
                <button class="btn btn-link nav-link p-0" id="navCartToggle" aria-label="Shopping cart">
                    <i class="fas fa-shopping-bag fa-lg"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="navCartCount">0</span>
                </button>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid py-5 mb-5" style="background: linear-gradient(135deg, rgba(108, 92, 231, 0.1) 0%, rgba(253, 121, 168, 0.1) 100%); border-radius: 0 0 30px 30px;">
    <div class="container text-center py-5">
        <h1 class="display-4 fw-bold mb-4">Discover Luxury Collections</h1>
        <p class="lead text-muted mb-5">Exquisite products crafted for the discerning customer</p>
    </div>
</div>

<div class="container py-5">
    <h2 class="text-center section-title mb-5">Our Premium Collection</h2>
    <div class="row g-4" id="productsContainer">
        <?php
        $result = $mysqli->query("SELECT * FROM products");
        while ($row = $result->fetch_assoc()):
        ?>
            <div class="col-lg-3 col-md-4 col-6 product-card">
                <div class="card h-100 border-0">
                    <div class="price-badge">
                        $<?= number_format($row['price'], 2) ?>
                    </div>
                    <div class="card-img-container" style="overflow:hidden">
                        <img src="assets/<?= $row['image'] ?>" class="card-img-top p-4" alt="<?= htmlspecialchars($row['name']) ?>">
                    </div>
                    <div class="card-body d-flex flex-column pt-0">
                        <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
                        <div class="mt-auto pt-3">
                            <button class="btn btn-primary add-to-cart w-100 py-2" 
                                    data-id="<?= $row['id'] ?>" 
                                    data-name="<?= htmlspecialchars($row['name']) ?>" 
                                    data-price="<?= $row['price'] ?>">
                                <i class="fas fa-cart-plus me-2"></i>Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- Cart Sidebar (initially hidden) -->
<div id="cartSidebar">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Your Shopping Bag</h4>
        <button id="closeCartBtn" class="btn btn-sm btn-light rounded-circle">
            <i class="fas fa-times"></i>
        </button>
    </div>
    
    <ul id="cartItems" class="list-unstyled"></ul>
    
    <div class="summary-card mb-4">
        <h5 class="fw-bold mb-3">Order Summary</h5>
        <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Subtotal:</span>
            <span id="subtotalPrice">$0.00</span>
        </div>
        <div class="d-flex justify-content-between mb-3">
            <span class="text-muted">Shipping:</span>
            <span>FREE</span>
        </div>
        <hr>
        <div class="d-flex justify-content-between align-items-center">
            <strong>Total:</strong>
            <h5 class="mb-0" id="totalPrice">$0.00</h5>
        </div>
    </div>
    
    <form id="checkoutForm" method="POST" action="php/checkout.php">
        <input type="hidden" name="cartData" id="cartData">
        <button type="submit" class="btn w-100 text-white" id="checkoutBtn">
            <i class="fas fa-lock me-2"></i>Secure Checkout
        </button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Cart state
    let cart = [];
    
    // DOM elements
    const cartItemsEl = document.getElementById('cartItems');
    const cartCountEl = document.getElementById('navCartCount');
    const subtotalPriceEl = document.getElementById('subtotalPrice');
    const totalPriceEl = document.getElementById('totalPrice');
    const cartSidebar = document.getElementById('cartSidebar');
    const navCartToggle = document.getElementById('navCartToggle');
    const closeCartBtn = document.getElementById('closeCartBtn');
    const checkoutForm = document.getElementById('checkoutForm');
    const cartDataInput = document.getElementById('cartData');
    
    // Load cart from localStorage
    function loadCart() {
        const savedCart = localStorage.getItem('cart');
        if (savedCart) {
            cart = JSON.parse(savedCart);
            updateCart();
        }
    }
    
    // Save cart to localStorage
    function saveCart() {
        localStorage.setItem('cart', JSON.stringify(cart));
    }
    
    // Update cart UI
    function updateCart() {
        // Update cart items list
        cartItemsEl.innerHTML = '';
        
        if (cart.length === 0) {
            cartItemsEl.innerHTML = `
                <div class="empty-cart">
                    <i class="fas fa-shopping-bag"></i>
                    <p>Your cart is empty</p>
                </div>
            `;
        } else {
            cart.forEach(item => {
                const cartItemEl = document.createElement('li');
                cartItemEl.className = 'cart-item';
                cartItemEl.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>${item.name}</strong>
                        <span>$${(item.price * item.quantity).toFixed(2)}</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <button class="qty-btn minus" data-id="${item.id}">-</button>
                        <input type="number" class="qty-input" value="${item.quantity}" min="1" data-id="${item.id}">
                        <button class="qty-btn plus" data-id="${item.id}">+</button>
                        <button class="remove-btn ms-auto" data-id="${item.id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                `;
                cartItemsEl.appendChild(cartItemEl);
            });
        }
        
        // Update cart count
        const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
        cartCountEl.textContent = totalItems;
        
        // Update prices
        const subtotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);
        subtotalPriceEl.textContent = `$${subtotal.toFixed(2)}`;
        totalPriceEl.textContent = `$${subtotal.toFixed(2)}`;
        
        // Save cart
        saveCart();
    }
    
    // Add to cart
    function addToCart(id, name, price) {
        const existingItem = cart.find(item => item.id === id);
        
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({
                id,
                name,
                price,
                quantity: 1
            });
        }
        
        updateCart();
        
        // Show cart sidebar if it's hidden
        if (cartSidebar.style.display === 'none' || cartSidebar.style.display === '') {
            cartSidebar.style.display = 'block';
            setTimeout(() => {
                cartSidebar.classList.add('active');
            }, 10);
        }
        
        // Animation for the button
        const btn = document.querySelector(`.add-to-cart[data-id="${id}"]`);
        btn.innerHTML = '<i class="fas fa-check me-2"></i>Added!';
        btn.classList.add('btn-success');
        setTimeout(() => {
            btn.innerHTML = '<i class="fas fa-cart-plus me-2"></i>Add to Cart';
            btn.classList.remove('btn-success');
        }, 1500);
    }
    
    // Remove from cart
    function removeFromCart(id) {
        cart = cart.filter(item => item.id !== id);
        updateCart();
    }
    
    // Update quantity
    function updateQuantity(id, quantity) {
        const item = cart.find(item => item.id === id);
        if (item) {
            item.quantity = quantity;
            updateCart();
        }
    }
    
    // Event listeners
    document.addEventListener('click', function(e) {
        // Add to cart button
        if (e.target.classList.contains('add-to-cart')) {
            const btn = e.target;
            const id = btn.dataset.id;
            const name = btn.dataset.name;
            const price = parseFloat(btn.dataset.price);
            addToCart(id, name, price);
        }
        
        // Remove from cart button
        if (e.target.closest('.remove-btn')) {
            const btn = e.target.closest('.remove-btn');
            const id = btn.dataset.id;
            removeFromCart(id);
        }
        
        // Quantity minus button
        if (e.target.classList.contains('minus')) {
            const btn = e.target;
            const id = btn.dataset.id;
            const item = cart.find(item => item.id === id);
            if (item && item.quantity > 1) {
                updateQuantity(id, item.quantity - 1);
            }
        }
        
        // Quantity plus button
        if (e.target.classList.contains('plus')) {
            const btn = e.target;
            const id = btn.dataset.id;
            const item = cart.find(item => item.id === id);
            if (item) {
                updateQuantity(id, item.quantity + 1);
            }
        }
    });
    
    // Quantity input change
    cartItemsEl.addEventListener('change', function(e) {
        if (e.target.classList.contains('qty-input')) {
            const input = e.target;
            const id = input.dataset.id;
            const quantity = parseInt(input.value);
            
            if (quantity > 0) {
                updateQuantity(id, quantity);
            } else {
                input.value = 1;
            }
        }
    });
    
    // Toggle cart sidebar
    navCartToggle.addEventListener('click', function(e) {
        e.preventDefault();
        
        if (cartSidebar.style.display === 'none' || cartSidebar.style.display === '') {
            cartSidebar.style.display = 'block';
            setTimeout(() => {
                cartSidebar.classList.add('active');
            }, 10);
        } else {
            cartSidebar.classList.remove('active');
            setTimeout(() => {
                cartSidebar.style.display = 'none';
            }, 300);
        }
    });
    
    // Close cart sidebar
    closeCartBtn.addEventListener('click', function() {
        cartSidebar.classList.remove('active');
        setTimeout(() => {
            cartSidebar.style.display = 'none';
        }, 300);
    });
    
    // Handle checkout form submission
    checkoutForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Prepare cart data for submission
        const cartData = cart.map(item => ({
            id: item.id,
            name: item.name,
            price: item.price,
            quantity: item.quantity
        }));
        
        // Set the hidden input value
        cartDataInput.value = JSON.stringify(cartData);
        
        // Submit the form
        this.submit();
    });
    
    // Initialize cart
    loadCart();
});
</script>
</body>
</html>