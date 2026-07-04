<!-- This page retrieves items linked specifically to the logged-in user's database footprint. We invoke the AuthMiddleware check here as well to make sure unauthorized guests cannot read or force access onto this script. -->

<?php
// public/cart.php
require_once '../config/database.php';
require_once '../app/Controllers/CartController.php';
require_once '../app/Middleware/AuthMiddleware.php';

AuthMiddleware::enforceAuthentication();

$cartController = new CartController($conn);

// Direct input action router
if (isset($_GET['action'])) {
    if ($_GET['action'] === 'remove') {
        $cartController->removeFromCart();
    } elseif ($_GET['action'] === 'checkout') {
        $cartController->checkout();
    }
}

$user_id = $_SESSION['user_id'];
$cartQuery = "SELECT cart.id as cart_id, products.name, products.price, cart.quantity 
              FROM cart 
              JOIN products ON cart.product_id = products.id 
              WHERE cart.user_id = ?";
              
$stmt = $conn->prepare($cartQuery);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cartItems = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Shopping Cart - MatrixShop</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-200 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <span class="text-2xl font-black tracking-tight text-indigo-600">MATRIX<span class="text-gray-900">SHOP</span></span>
                <a href="index.php" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 transition">← Continue Shopping</a>
            </div>
        </div>
    </nav>

    <!-- Context Content Wrapper -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 flex-grow w-full">
        <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 mb-8">Shopping Cart</h2>

        <!-- Alert Notification Handling -->
        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] === 'removed'): ?>
                <div class="mb-6 p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl text-sm">
                    Item successfully removed from your cart.
                </div>
            <?php elseif ($_GET['status'] === 'checkout_complete'): ?>
                <div class="mb-6 p-6 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-center shadow-xs">
                    <span class="text-3xl">🎉</span>
                    <h3 class="text-lg font-bold mt-2">Order Confirmed!</h3>
                    <p class="text-sm text-emerald-700 mt-1">Thank you for your purchase. Your order has been successfully logged.</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($cartItems && $cartItems->num_rows > 0): ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                
                <!-- Cart Items Table Left Side -->
                <div class="lg:col-span-2 bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-xs">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs font-bold uppercase tracking-wider text-gray-400">
                                <th class="p-6">Product</th>
                                <th class="p-6">Price</th>
                                <th class="p-6 text-center">Quantity</th>
                                <th class="p-6">Subtotal</th>
                                <th class="p-6 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-sm">
                            <?php 
                            $totalOrderAmount = 0;
                            while($item = $cartItems->fetch_assoc()): 
                                $subtotal = $item['price'] * $item['quantity'];
                                $totalOrderAmount += $subtotal;
                            ?>
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="p-6 font-semibold text-gray-900"><?= htmlspecialchars($item['name']); ?></td>
                                <td class="p-6 text-gray-500">$<?= number_format($item['price'], 2); ?></td>
                                <td class="p-6 text-center text-gray-900 font-medium"><?= $item['quantity']; ?></td>
                                <td class="p-6 font-bold text-gray-900">$<?= number_format($subtotal, 2); ?></td>
                                <td class="p-6 text-center">
                                    <!-- Remove Link Route Target -->
                                    <a href="cart.php?action=remove&remove_id=<?= $item['cart_id']; ?>" 
                                       class="text-red-500 hover:text-red-700 text-xs font-bold bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors">
                                        Remove
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Checkout Card Right Side Summary panel -->
                <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-xs space-y-6">
                    <h3 class="text-lg font-bold text-gray-900">Order Summary</h3>
                    
                    <div class="space-y-3 border-b border-gray-100 pb-4 text-sm">
                        <div class="flex justify-between text-gray-500">
                            <span>Subtotal</span>
                            <span>$<?= number_format($totalOrderAmount, 2); ?></span>
                        </div>
                        <div class="flex justify-between text-gray-500">
                            <span>Shipping</span>
                            <span class="text-emerald-600 font-medium">FREE</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="font-bold text-gray-900">Total Amount:</span>
                        <span class="text-2xl font-black text-indigo-600">$<?= number_format($totalOrderAmount, 2); ?></span>
                    </div>

                    <!-- Checkout Form Router Executer Button -->
                    <a href="cart.php?action=checkout" 
                       class="block text-center w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded-xl shadow-xs transition-colors cursor-pointer">
                        Proceed to Checkout
                    </a>
                </div>

            </div>
        <?php else: ?>
            <!-- Only run when user session is empty or cleared out -->
            <?php if (!isset($_GET['status']) || $_GET['status'] !== 'checkout_complete'): ?>
                <div class="text-center py-16 border-2 border-dashed border-gray-200 rounded-3xl bg-white max-w-md mx-auto">
                    <span class="text-4xl">🛒</span>
                    <h3 class="mt-4 text-lg font-bold text-gray-900">Your cart is empty</h3>
                    <p class="mt-2 text-sm text-gray-500 max-w-xs mx-auto">Go back to the homepage catalog to add premium gear records to your active session.</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <footer class="bg-white border-t border-gray-200 py-6 text-center text-xs text-gray-400 mt-auto">
        &copy; 2026 MatrixShop Marketplace. Clean data pipelines initialized.
    </footer>
</body>
</html>