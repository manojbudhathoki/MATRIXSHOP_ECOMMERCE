<!-- Admins get a global view showing all users and total product metrics, with the ability to delete any item instantly. -->

<?php
// public/admin_dashboard.php
require_once '../config/database.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Strict Access Guard: Only allow users with the 'admin' role
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die("Access Denied. Administrative privileges required.");
}

// Handle product removal override action
if (isset($_GET['delete_product_id'])) {
    $p_id = intval($_GET['delete_product_id']);
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $p_id);
    $stmt->execute();
    header("Location: admin_dashboard.php?status=deleted");
    exit;
}

// Fetch all registered profile records
$usersResult = $conn->query("SELECT id, name, email, role FROM users ORDER BY id DESC");

// Fetch total stock metrics from inventory data
$productsResult = $conn->query("SELECT id, name, price, stock FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Administration Control Engine</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased min-h-screen flex flex-col md:flex-row">

    <aside class="w-full md:w-64 bg-slate-900 text-white flex flex-col p-6 space-y-6 shrink-0">
        <div class="border-b border-slate-800 pb-4">
            <span class="text-xl font-black tracking-wider text-indigo-400">MATRIX<span class="text-white">CORE</span></span>
            <p class="text-xs text-slate-400 mt-1 font-mono">System Role Privilege Mode</p>
        </div>
        
        <nav class="space-y-1 flex-grow text-sm font-medium">
            <span class="block bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 px-4 py-3 rounded-xl">
                ⚙️ Master Dashboard
            </span>
            <a href="index.php" class="block text-slate-300 hover:bg-slate-800 px-4 py-3 rounded-xl transition-colors">
                🌐 View Public Storefront
            </a>
        </nav>

        <div class="border-t border-slate-800 pt-4 text-xs space-y-3">
            <p class="text-slate-400">Authorized as: <strong class="text-white"><?= htmlspecialchars($_SESSION['user_name']); ?></strong></p>
            <a href="auth_handler.php?action=logout" class="block text-center bg-red-600/20 hover:bg-red-600/30 text-red-400 font-bold py-2.5 px-4 border border-red-500/20 rounded-xl transition-colors">
                System Sign-out
            </a>
        </div>
    </aside>

    <main class="flex-1 p-6 md:p-10 space-y-10 overflow-y-auto">
        <div>
            <h2 class="text-3xl font-extrabold tracking-tight text-gray-900">Platform Analytics</h2>
            <p class="text-sm text-gray-500 mt-1">Global view across client records and inventory states.</p>
        </div>

        <?php if (isset($_GET['status']) && $_GET['status'] === 'deleted'): ?>
            <div class="p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl text-sm shadow-xs font-medium">
                🛡️ System Notice: Listing entry item successfully purged from active catalog tables.
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8 items-start">
            
            <div class="xl:col-span-2 bg-white border border-gray-200 rounded-2xl p-6 shadow-xs overflow-hidden">
                <h3 class="text-lg font-bold mb-4 text-gray-900">Registered Accounts</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-gray-400 font-bold uppercase text-xs">
                                <th class="p-4">UID</th>
                                <th class="p-4">User</th>
                                <th class="p-4">Email Address</th>
                                <th class="p-4">Privilege Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php if ($usersResult && $usersResult->num_rows > 0): ?>
                                <?php while($u = $usersResult->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="p-4 font-mono text-gray-400">#<?= $u['id']; ?></td>
                                    <td class="p-4 font-bold text-gray-900"><?= htmlspecialchars($u['name']); ?></td>
                                    <td class="p-4 text-gray-500 font-mono"><?= htmlspecialchars($u['email']); ?></td>
                                    <td class="p-4">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold tracking-wide <?= $u['role'] === 'admin' ? 'bg-red-50 text-red-700 border border-red-100' : ($u['role'] === 'seller' ? 'bg-amber-50 text-amber-700 border border-amber-100' : 'bg-blue-50 text-blue-700 border border-blue-100') ?>">
                                            <?= strtoupper($u['role']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="p-4 text-center text-gray-400">No account entries registered.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-xs">
                <h3 class="text-lg font-bold mb-4 text-gray-900">Active Catalog Management</h3>
                <div class="divide-y divide-gray-100 max-h-[500px] overflow-y-auto pr-1">
                    <?php if ($productsResult && $productsResult->num_rows > 0): ?>
                        <?php while($p = $productsResult->fetch_assoc()): ?>
                        <div class="py-4 flex justify-between items-center text-sm gap-4">
                            <div>
                                <h4 class="font-bold text-gray-900 line-clamp-1"><?= htmlspecialchars($p['name']); ?></h4>
                                <p class="text-xs text-gray-400 mt-0.5">Price: $<?= number_format($p['price'], 2); ?> | Stock: <span class="font-semibold text-gray-600"><?= $p['stock']; ?></span></p>
                            </div>
                            <a href="admin_dashboard.php?delete_product_id=<?= $p['id']; ?>" 
                               onclick="return confirm('Are you sure you want to completely remove this item from the platform database?')"
                               class="shrink-0 bg-red-50 hover:bg-red-100 text-red-600 px-3 py-1.5 rounded-xl text-xs font-bold transition-colors border border-red-100">
                                Purge
                            </a>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-center py-6 text-gray-400 text-sm">No inventory listings found.</p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>

</body>
</html>