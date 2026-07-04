<!-- This handles user account creation and sends data to the AuthController. -->

<?php
// app/Views/auth/register.php

require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../app/Controllers/AuthController.php';

$auth = new AuthController($conn);
$error = $auth->handleRegister();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - MatrixShop</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-50 text-gray-800 font-sans antialiased min-h-screen flex flex-col justify-center items-center p-4">

    <div class="w-full max-w-md bg-white border border-gray-200 rounded-2xl shadow-md p-8">
        <div class="text-center mb-8">
            <span class="text-2xl font-black tracking-tight text-indigo-600">MATRIX<span
                    class="text-gray-900">SHOP</span></span>
            <h2 class="text-xl font-bold text-gray-900 mt-3">Get Started</h2>
            <p class="text-sm text-gray-500 mt-1">Create your marketplace identity profile to track orders and checkout.
            </p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="mb-6 p-3 bg-red-50 border border-red-200 text-red-800 rounded-xl text-xs font-medium">
                ⚠️ <?= htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="space-y-5">
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Full Name</label>
                <input type="text" name="name" required placeholder="John Doe"
                    class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Email Address</label>
                <input type="email" name="email" required placeholder="name@domain.com"
                    class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                    class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Account Type</label>
                <select name="role"
                    class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                    <option value="customer">Customer (Buy Products)</option>
                    <option value="seller">Seller (List Inventory Items)</option>
                    <option value="admin">Platform System Administrator</option>
                </select>
            </div>

            <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded-xl shadow-xs transition-colors focus:outline-hidden focus:ring-2 focus:ring-indigo-500 mt-2 cursor-pointer">
                Register
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-8">
            Already have an account? <a href="login.php" class="text-indigo-600 hover:underline font-medium">Login
                here</a>
        </p>
    </div>

</body>

</html>