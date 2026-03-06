<?php
$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 8");
$categories = $conn->query("SELECT DISTINCT category FROM products");
?>

<section class="hero">
    <h1>Welcome to <span>MarketBlox</span></h1>
    <p>Your premium marketplace for Roblox items, pets, and game assets. Buy and sell with confidence!</p>
    <div class="hero-buttons">
        <a href="index.php?page=shop" class="btn-hero btn-hero-primary">
            <i class="fa-solid fa-store"></i> Browse Shop
        </a>
        <?php if(!isLoggedIn()): ?>
        <a href="index.php?page=register" class="btn-hero btn-hero-secondary">
            <i class="fa-solid fa-user-plus"></i> Create Account
        </a>
        <?php endif; ?>
    </div>
</section>

<section class="categories">
    <a href="index.php?page=shop" class="category-btn <?php echo !isset($_GET['category']) ? 'active' : ''; ?>">All Items</a>
    <?php while($cat = $categories->fetch_assoc()): ?>
    <a href="index.php?page=shop&category=<?php echo urlencode($cat['category']); ?>" 
       class="category-btn <?php echo (isset($_GET['category']) && $_GET['category'] == $cat['category']) ? 'active' : ''; ?>">
        <?php echo htmlspecialchars($cat['category']); ?>
    </a>
    <?php endwhile; ?>
</section>

<h2 style="color: #fff; margin-bottom: 30px; font-size: 28px;">
    <i class="fa-solid fa-fire" style="color: var(--primary);"></i> Latest Items
</h2>

<div class="products-grid">
    <?php while($product = $products->fetch_assoc()): ?>
    <div class="product-card" onclick="openProductDetail(<?php echo $product['id']; ?>)" style="cursor: pointer;">
        <div class="product-image">
            <?php if($product['image']): ?>
            <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
            <?php else: ?>
            <i class="fa-solid fa-cube"></i>
            <?php endif; ?>
            <?php 
            $badgeClass = 'badge-common';
            $rarity = strtolower($product['rarity']);
            if(strpos($rarity, 'legendary') !== false) $badgeClass = 'badge-legendary';
            elseif(strpos($rarity, 'mythical') !== false) $badgeClass = 'badge-mythical';
            elseif(strpos($rarity, 'epic') !== false) $badgeClass = 'badge-epic';
            elseif(strpos($rarity, 'rare') !== false) $badgeClass = 'badge-rare';
            ?>
            <span class="product-badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($product['rarity']); ?></span>
        </div>
        <div class="product-info">
            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
            <div class="product-game">
                <i class="fa-solid fa-gamepad"></i> <?php echo htmlspecialchars($product['game']); ?>
            </div>
            <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
            <div class="product-footer">
                <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
                <button class="btn-add-cart" onclick="event.stopPropagation(); addToCart(<?php echo $product['id']; ?>)">
                    <i class="fa-solid fa-cart-plus"></i> Add to Cart
                </button>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<div style="text-align: center; margin-top: 50px;">
    <a href="index.php?page=shop" class="btn-hero btn-hero-primary">
        <i class="fa-solid fa-arrow-right"></i> View All Products
    </a>
</div>
