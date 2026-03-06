<?php
include '../config.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if(!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

function uploadImage($file) {
    if($file['error'] === UPLOAD_ERR_OK) {
        $tmpName = $file['tmp_name'];
        $name = basename($file['name']);
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if(in_array($ext, $allowed)) {
            $newName = 'product_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            $uploadDir = '../uploads/';
            
            if(move_uploaded_file($tmpName, $uploadDir . $newName)) {
                return 'uploads/' . $newName;
            }
        }
    }
    return null;
}

switch($action) {
    case 'save':
        $id = $_POST['id'] ?? '';
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? 0;
        $category = $_POST['category'] ?? '';
        $game = $_POST['game'] ?? '';
        $rarity = $_POST['rarity'] ?? 'Common';
        $stock = $_POST['stock'] ?? 1;
        
        $imageUrl = $_POST['image_url'] ?? '';
        
        if(isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadedImage = uploadImage($_FILES['image']);
            if($uploadedImage) {
                $imageUrl = $uploadedImage;
            }
        }
        
        if($id) {
            $conn->query("UPDATE products SET 
                name = '$name', 
                description = '$description', 
                price = $price, 
                category = '$category',
                game = '$game',
                rarity = '$rarity',
                stock = $stock" . ($imageUrl ? ", image = '$imageUrl'" : "") . "
                WHERE id = $id");
            echo json_encode(['success' => true, 'message' => 'Product updated successfully']);
        } else {
            $conn->query("INSERT INTO products (name, description, price, category, game, rarity, stock, image) 
                          VALUES ('$name', '$description', $price, '$category', '$game', '$rarity', $stock, " . ($imageUrl ? "'$imageUrl'" : "NULL") . ")");
            echo json_encode(['success' => true, 'message' => 'Product added successfully']);
        }
        break;
        
    case 'get':
        $id = $_GET['id'] ?? 0;
        $product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
        echo json_encode($product);
        break;
        
    case 'delete':
        $id = $_GET['id'] ?? 0;
        $conn->query("DELETE FROM products WHERE id = $id");
        echo json_encode(['success' => true, 'message' => 'Product deleted successfully']);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
