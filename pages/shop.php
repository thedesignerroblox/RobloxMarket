<?php
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$game = $_GET['game'] ?? '';

$sql = "SELECT * FROM products WHERE 1=1";
if($search) $sql .= " AND (name LIKE '%$search%' OR description LIKE '%$search%')";
if($category) $sql .= " AND category = '$category'";
if($game) $sql .= " AND game = '$game'";
$sql .= " ORDER BY created_at DESC";

$products = $conn->query($sql);
$categories = $conn->query("SELECT DISTINCT category FROM products");
$games = $conn->query("SELECT DISTINCT game FROM products");
?>

<div style="margin-bottom: 30px;">
    <h2 style="color: #fff; margin-bottom: 20px; font-size: 28px;">
        <i class="fa-solid fa-store" style="color: var(--primary);"></i> Shop
    </h2>
    
    <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 20px;">
        <input type="text" id="searchInput" placeholder="Search products..." 
               value="<?php echo htmlspecialchars($search); ?>"
               style="flex: 1; min-width: 200px; padding: 14px 16px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; color: #fff;">
        
        <select onchange="window.location.href='index.php?page=shop&category='+this.value+'&search=<?php echo urlencode($search); ?>'"
                style="padding: 14px 16px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; color: #fff;">
            <option value="">All Categories</option>
            <?php while($cat = $categories->fetch_assoc()): ?>
            <option value="<?php echo htmlspecialchars($cat['category']); ?>" <?php echo $category == $cat['category'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($cat['category']); ?>
            </option>
            <?php endwhile; ?>
        </select>
        
        <select onchange="window.location.href='index.php?page=shop&game='+this.value+'&search=<?php echo urlencode($search); ?>'"
                style="padding: 14px 16px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; color: #fff;">
            <option value="">All Games</option>
            <?php while($g = $games->fetch_assoc()): ?>
            <option value="<?php echo htmlspecialchars($g['game']); ?>" <?php echo $game == $g['game'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($g['game']); ?>
            </option>
            <?php endwhile; ?>
        </select>
        
        <button onclick="searchProducts(document.getElementById('searchInput').value)"
                style="padding: 14px 24px; background: var(--gradient); border: none; border-radius: 10px; color: #fff; font-weight: 600; cursor: pointer;">
            <i class="fa-solid fa-search"></i> Search
        </button>
    </div>
</div>

<div class="categories">
    <a href="index.php?page=shop" class="category-btn <?php echo !$category ? 'active' : ''; ?>">All</a>
    <?php 
    $categories->data_seek(0);
    while($cat = $categories->fetch_assoc()): ?>
    <a href="index.php?page=shop&category=<?php echo urlencode($cat['category']); ?>" 
       class="category-btn <?php echo $category == $cat['category'] ? 'active' : ''; ?>">
        <?php echo htmlspecialchars($cat['category']); ?>
    </a>
    <?php endwhile; ?>
</div>

<?php if($products->num_rows == 0): ?>
<div style="text-align: center; padding: 60px; color: rgba(255,255,255,0.5);">
    <i class="fa-solid fa-box-open" style="font-size: 60px; margin-bottom: 20px;"></i>
    <p>No products found</p>
</div>
<?php else: ?>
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
<?php endif; ?>
