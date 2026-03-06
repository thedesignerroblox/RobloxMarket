<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarketBlox - Premium Roblox Items Marketplace</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'config.php'; ?>
    
    <header class="main-header">
        <div class="header-container">
            <a href="index.php" class="logo">
                <i class="fa-solid fa-cube"></i>
                <span>MarketBlox</span>
            </a>
            
            <nav class="main-nav">
                <a href="index.php?page=shop"><i class="fa-solid fa-store"></i> Shop</a>
                <a href="index.php?page=cart"><i class="fa-solid fa-cart-shopping"></i> Cart 
                    <?php if(isset($_SESSION['cart_count'])): ?>
                        <span class="cart-badge"><?php echo $_SESSION['cart_count']; ?></span>
                    <?php endif; ?>
                </a>
                <?php if(isLoggedIn()): ?>
                    <a href="index.php?page=orders"><i class="fa-solid fa-box-open"></i> My Orders</a>
                    <a href="index.php?page=messages"><i class="fa-solid fa-comments"></i> Messages</a>
                    <a href="index.php?page=notifications"><i class="fa-solid fa-bell"></i> Notifications
                        <?php 
                        $notifCount = $conn->query("SELECT COUNT(*) as cnt FROM notifications WHERE user_id = " . $_SESSION['user_id'] . " AND created_at > COALESCE((SELECT created_at FROM notifications WHERE user_id = " . $_SESSION['user_id'] . " ORDER BY id DESC LIMIT 1), '2020-01-01')");
                        ?>
                    </a>
                    <?php if(isAdmin()): ?>
                        <a href="index.php?page=admin" class="admin-link"><i class="fa-solid fa-shield-halved"></i> Admin Panel</a>
                    <?php endif; ?>
                    <a href="index.php?page=logout" class="user-profile">
                        <i class="fa-solid fa-user"></i> <?php echo $_SESSION['username']; ?>
                    </a>
                <?php else: ?>
                    <a href="index.php?page=login"><i class="fa-solid fa-sign-in-alt"></i> Login</a>
                    <a href="index.php?page=register" class="btn-primary"><i class="fa-solid fa-user-plus"></i> Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <?php
        $page = $_GET['page'] ?? 'home';
        
        switch($page) {
            case 'shop':
                include 'pages/shop.php';
                break;
            case 'cart':
                include 'pages/cart.php';
                break;
            case 'checkout':
                include 'pages/checkout.php';
                break;
            case 'orders':
                include 'pages/orders.php';
                break;
            case 'order_detail':
                include 'pages/order_detail.php';
                break;
            case 'notifications':
                include 'pages/notifications.php';
                break;
            case 'login':
                include 'pages/login.php';
                break;
            case 'register':
                include 'pages/register.php';
                break;
            case 'logout':
                session_destroy();
                redirect('index.php');
                break;
            case 'admin':
                if(!isAdmin()) redirect('index.php');
                include 'pages/admin.php';
                break;
            case 'admin_products':
                if(!isAdmin()) redirect('index.php');
                include 'pages/admin_products.php';
                break;
            case 'admin_orders':
                if(!isAdmin()) redirect('index.php');
                include 'pages/admin_orders.php';
                break;
            case 'admin_messages':
                if(!isAdmin()) redirect('index.php');
                include 'pages/admin_messages.php';
                break;
            case 'admin_settings':
                if(!isAdmin()) redirect('index.php');
                include 'pages/admin_settings.php';
                break;
            case 'messages':
                if(!isLoggedIn()) redirect('index.php?page=login');
                include 'pages/messages.php';
                break;
            default:
                include 'pages/home.php';
        }
        ?>
    </main>

    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-section">
                <h3><i class="fa-solid fa-cube"></i> MarketBlox</h3>
                <p>Your trusted marketplace for premium Roblox items, pets, and game assets.</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <a href="index.php?page=shop">Shop</a>
                <a href="index.php?page=cart">Cart</a>
                <a href="index.php?page=orders">My Orders</a>
            </div>
            <div class="footer-section">
                <h4>Support</h4>
                <a href="#">Contact Us</a>
                <a href="#">FAQ</a>
                <a href="#">Terms of Service</a>
            </div>
            <div class="footer-section">
                <h4>Payment Methods</h4>
                <div class="payment-icons">
                    <i class="fa-brands fa-paypal"></i>
                    <i class="fa-brands fa-bitcoin"></i>
                    <i class="fa-brands fa-ethereum"></i>
                    <i class="fa-solid fa-university"></i>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 MarketBlox. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="main.js"></script>
    
    <!-- Product Detail Modal -->
    <div class="form-modal" id="productDetailModal" onclick="closeProductDetail()">
        <div class="form-modal-content" style="max-width: 700px;" onclick="event.stopPropagation()">
            <div class="form-modal-header">
                <h3><i class="fa-solid fa-cube" style="color: var(--primary);"></i> Product Details</h3>
                <button onclick="closeProductDetail()" class="form-modal-close">&times;</button>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
                <div id="detailProductImage" style="background: linear-gradient(135deg, #16213e 0%, #0f3460 100%); border-radius: 15px; min-height: 250px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                    <i class="fa-solid fa-cube" style="font-size: 80px; color: rgba(255,255,255,0.3);"></i>
                </div>
                <div>
                    <h2 id="detailProductName" style="color: #fff; margin-bottom: 15px; font-size: 24px;"></h2>
                    <div style="margin-bottom: 10px;">
                        <span id="detailProductGame" style="color: var(--primary); font-size: 14px;"></span>
                    </div>
                    <div style="margin-bottom: 15px;">
                        <span id="detailProductRarity" class="product-badge"></span>
                    </div>
                    <p id="detailProductDescription" style="color: rgba(255,255,255,0.7); font-size: 14px; margin-bottom: 20px; line-height: 1.6;"></p>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <div>
                            <span id="detailProductPrice" style="font-size: 28px; font-weight: 800; color: var(--primary);"></span>
                        </div>
                        <div id="detailProductStock" style="color: rgba(255,255,255,0.5); font-size: 14px;"></div>
                    </div>
                    <button id="detailAddToCart" onclick="addToCart()" style="width: 100%; padding: 15px; background: var(--gradient); border: none; border-radius: 10px; color: #fff; font-weight: 700; font-size: 16px; cursor: pointer;">
                        <i class="fa-solid fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
