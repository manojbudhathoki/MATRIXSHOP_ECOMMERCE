<!-- Sellers use this interface to quickly list new products into the store database. -->

<?php
require_once '../config/database.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Block access if not a seller
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'seller') {
    die("Access Denied. Seller authorization required.");
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);

    $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, image_url) VALUES (?, ?, ?, ?, '')");
    $stmt->bind_param("ssdi", $name, $desc, $price, $stock);
    if ($stmt->execute()) {
        $message = "Product listed successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Seller Management Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 p-8">
    <div class="max-w-xl mx-auto bg-white p-8 rounded-2xl border border-gray-200 shadow-xs">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-black text-gray-900">Seller Dashboard</h2>
            <a href="auth_handler.php?action=logout" class="text-sm text-red-500 font-bold">Logout</a>
        </div>
        
        <?php if($message): ?><div class="p-3 bg-emerald-50 text-emerald-800 text-sm rounded-xl mb-4"><?= $message; ?></div><?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Product Name</label>
                <input type="text" name="name" required class="w-full bg-gray-50 border border-gray-300 rounded-xl p-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Description</label>
                <textarea name="description" required class="w-full bg-gray-50 border border-gray-300 rounded-xl p-3 text-sm"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Price ($)</label>
                    <input type="number" step="0.01" name="price" required class="w-full bg-gray-50 border border-gray-300 rounded-xl p-3 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Stock Qty</label>
                    <input type="number" name="stock" required class="w-full bg-gray-50 border border-gray-300 rounded-xl p-3 text-sm">
                </div>
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl cursor-pointer">List Item</button>
        </form>
    </div>
</body>
</html>