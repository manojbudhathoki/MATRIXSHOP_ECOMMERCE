<!-- A boilerplate form submitting login requests back into your AuthController. -->

<?php
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../app/Controllers/AuthController.php';

$auth = new AuthController($conn);
$error = $auth->handleLogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - MatrixShop</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased min-h-screen flex flex-col justify-center items-center p-4">

    <div class="w-full max-w-md bg-white border border-gray-200 rounded-2xl shadow-md p-8">
        <div class="text-center mb-8">
            <span class="text-2xl font-black tracking-tight text-indigo-600">MATRIX<span class="text-gray-900">SHOP</span></span>
            <h2 class="text-xl font-bold text-gray-900 mt-3">Welcome back</h2>
            <p class="text-sm text-gray-500 mt-1">Please authorize your credentials to continue shop operations.</p>
        </div>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'auth_required'): ?>
            <div class="mb-6 p-3 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl text-xs font-medium">
                🔒 Authentication required before adding items to a dynamic cart session.
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="mb-6 p-3 bg-red-50 border border-red-200 text-red-800 rounded-xl text-xs font-medium">
                ⚠️ <?= htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="space-y-5">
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

            <button type="submit" 
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded-xl shadow-xs transition-colors focus:outline-hidden focus:ring-2 focus:ring-indigo-500 mt-2 cursor-pointer">
                Sign In
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-8">
            New to MatrixShop? <a href="register.php" class="text-indigo-600 hover:underline font-medium">Create an account</a>
        </p>
    </div>

</body>
</html>