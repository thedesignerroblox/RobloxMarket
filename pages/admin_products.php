<?php
if(!isAdmin()) {
    redirect('index.php');
}

$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>

<div class="admin-container">
    <div class="admin-sidebar">
        <h3><i class="fa-solid fa-shield-halved" style="color: var(--primary);"></i> Admin Panel</h3>
        <ul class="admin-menu">
            <li><a href="index.php?page=admin"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
            <li><a href="index.php?page=admin_products" class="active"><i class="fa-solid fa-boxes-stacked"></i> Products</a></li>
            <li><a href="index.php?page=admin_orders"><i class="fa-solid fa-box-open"></i> Orders</a></li>
            <li><a href="index.php?page=admin_messages"><i class="fa-solid fa-comments"></i> Messages</a></li>
            <li><a href="index.php?page=admin_settings"><i class="fa-solid fa-cog"></i> Settings</a></li>
            <li><a href="index.php"><i class="fa-solid fa-arrow-left"></i> Back to Site</a></li>
        </ul>
    </div>
    
    <div class="admin-content">
        <div class="admin-header">
            <h2><i class="fa-solid fa-boxes-stacked" style="color: var(--primary);"></i> Products Management</h2>
            <button onclick="openProductModal()" style="padding: 12px 24px; background: var(--gradient); border: none; border-radius: 10px; color: #fff; font-weight: 600; cursor: pointer;">
                <i class="fa-solid fa-plus"></i> Add Product
            </button>
        </div>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Game</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Rarity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($product = $products->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $product['id']; ?></td>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td><?php echo htmlspecialchars($product['category']); ?></td>
                    <td><?php echo htmlspecialchars($product['game']); ?></td>
                    <td style="color: var(--primary); font-weight: 600;">$<?php echo number_format($product['price'], 2); ?></td>
                    <td><?php echo $product['stock']; ?></td>
                    <td><span class="product-badge badge-<?php echo strtolower($product['rarity']); ?>"><?php echo htmlspecialchars($product['rarity']); ?></span></td>
                    <td class="actions">
                        <button class="btn-admin-action btn-edit" onclick="openProductModal(<?php echo $product['id']; ?>)">
                            <i class="fa-solid fa-edit"></i>
                        </button>
                        <button class="btn-admin-action btn-delete" onclick="deleteProduct(<?php echo $product['id']; ?>)">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="form-modal" id="productModal">
    <div class="form-modal-content">
        <div class="form-modal-header">
            <h3><i class="fa-solid fa-box" style="color: var(--primary);"></i> Product Details</h3>
            <button onclick="closeProductModal()" class="form-modal-close">&times;</button>
        </div>
        <form id="productForm" enctype="multipart/form-data">
            <input type="hidden" id="product_id" name="id">
            <div class="form-group">
                <label>Product Image</label>
                <input type="file" id="product_image" name="image" accept="image/*" style="padding: 10px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; color: #fff;">
                <input type="hidden" id="product_image_url" name="image_url">
            </div>
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" id="product_name" name="name" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea id="product_description" name="description" rows="3"></textarea>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label>Price ($)</label>
                    <input type="number" id="product_price" name="price" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label>Stock</label>
                    <input type="number" id="product_stock" name="stock" min="0" value="1">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label>Category</label>
                    <select id="product_category" name="category">
                        <option value="Pets">Pets</option>
                        <option value="Brainrot">Brainrot</option>
                        <option value="Items">Items</option>
                        <option value="Gamepasses">Gamepasses</option>
                        <option value="Currency">Currency</option>
                        <option value="Accounts">Accounts</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Game</label>
                    <input type="text" id="product_game" name="game" placeholder="e.g., Adopt Me, Pet Simulator X">
                </div>
            </div>
            <div class="form-group">
                <label>Rarity</label>
                <select id="product_rarity" name="rarity">
                    <option value="Common">Common</option>
                    <option value="Rare">Rare</option>
                    <option value="Epic">Epic</option>
                    <option value="Legendary">Legendary</option>
                    <option value="Mythical">Mythical</option>
                </select>
            </div>
            <button type="button" onclick="saveProduct()" class="btn-auth" style="width: 100%;">
                <i class="fa-solid fa-save"></i> Save Product
            </button>
        </form>
    </div>
</div>
