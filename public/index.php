<!-- This acts as your homepage and lists available items. It displays a login status header and wraps the "Add to Cart" button in a form that submits directly to your cart handler. -->

<?php
require_once '../config/database.php';
require_once '../app/Controllers/CartController.php';

$cartController = new CartController($conn);
if (isset($_GET['action']) && $_GET['action'] === 'add_to_cart') {
    $cartController->addToCart();
}

$productsResult = $conn->query("SELECT * FROM products");


if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user explicitly triggered logout OR if you want to enforce strict re-auth
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    // Completely wipe out the session array
    $_SESSION = array();
    
    // Destroy the session cookie on the browser side
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy session on server
    session_destroy();
    
    // Redirect cleanly to your actual login view page layout
    header("Location: ../app/Views/auth/login.php");
    exit;
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MatrixShop - Premium Tech & Gear</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased min-h-screen flex flex-col">

    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0 flex items-center">
                    <span class="text-2xl font-black tracking-tight text-indigo-600">MATRIX<span class="text-gray-900">SHOP</span></span>
                </div>
                <div class="flex items-center space-x-6 text-sm font-medium">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span class="text-gray-500">Welcome, <strong class="text-gray-900"><?= htmlspecialchars($_SESSION['user_name']); ?></strong></span>
                        <a href="cart.php" class="relative text-gray-600 hover:text-indigo-600 transition flex items-center gap-1">
                            <span>Cart</span>
                            <span class="bg-indigo-100 text-indigo-700 text-xs px-2 py-0.5 rounded-full font-bold">View</span>
                        </a>
                        <a href="index.php?action=logout" class="text-sm font-bold text-red-500 hover:text-red-600 transition">
    Logout
</a>
                    <?php else: ?>
                        <a href="../app/Views/auth/login.php" class="text-gray-600 hover:text-indigo-600 transition">Sign In</a>
                        <a href="../app/Views/auth/register.php" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg shadow-xs transition">Create Account</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 flex-grow w-full">
        <div class="text-center md:text-left mb-10">
            <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">Featured Products</h2>
            <p class="mt-3 text-lg text-gray-500">Explore curated, high-grade essentials optimized for production environments.</p>
        </div>

        <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
            <div class="mb-8 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm flex items-center shadow-xs">
                ✨ Success! Item seamlessly committed to your cart.
            </div>
        <?php endif; ?>

        <?php if ($productsResult && $productsResult->num_rows > 0): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php while($product = $productsResult->fetch_assoc()): ?>
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-xs hover:shadow-md transition-all duration-200 flex flex-col overflow-hidden group">
                        <div class="h-48 bg-gray-100 flex items-center justify-center border-b border-gray-100 group-hover:bg-indigo-50/30 transition-colors">
                            <span class="text-4xl text-gray-400 font-mono">< /></span>
                        </div>
                        
                        <div class="p-6 flex flex-col flex-grow">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-lg font-bold text-gray-900 group-hover:text-indigo-600 transition-colors">
                                    <?= htmlspecialchars($product['name']); ?>
                                </h3>
                                <span class="text-lg font-black text-gray-900">
                                    $<?= number_format($product['price'], 2); ?>
                                </span>
                            </div>
                            
                            <p class="text-gray-500 text-sm line-clamp-2 mb-6 flex-grow">
                                <?= htmlspecialchars($product['description']); ?>
                            </p>
                            
                            <form method="POST" action="index.php?action=add_to_cart" class="space-y-4">
                                <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                                
                                <div class="flex items-center gap-3">
                                    <label class="text-xs font-bold uppercase tracking-wider text-gray-400">Qty:</label>
                                    <input type="number" name="quantity" value="1" min="1" 
                                           class="w-16 bg-gray-50 border border-gray-300 rounded-lg px-2 py-1 text-center text-sm font-semibold focus:outline-hidden focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                                
                                <button type="submit" 
                                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 px-4 rounded-xl shadow-xs transition-colors focus:outline-hidden focus:ring-2 focus:ring-indigo-500 cursor-pointer">
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-20 border-2 border-dashed border-gray-200 rounded-3xl bg-white max-w-md mx-auto">
                <span class="text-5xl">📦</span>
                <h3 class="mt-4 text-lg font-bold text-gray-900">No products discovered</h3>
                <p class="mt-2 text-sm text-gray-500 max-w-xs mx-auto">Your catalog dataset is empty. Insert records into your database table to make them appear live.</p>
            </div>
        <?php endif; ?>
    </main>

    <footer class="bg-white border-t border-gray-200 py-6 text-center text-xs text-gray-400">
        &copy; 2026 MatrixShop Marketplace. Built modularly using clean PHP & Tailwind CSS architecture.
    </footer>
</body>
</html>