<!-- Admins get a global view showing all users and total product metrics, with the ability to delete any item instantly. -->

<?php
// public/admin_dashboard.php
require_once '../config/database.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Security Barrier: Enforce administrative authorization layer
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die("Access Denied. Administrative privileges required.");
}

$status_msg = "";

// ==========================================
// FORM ACTION ROUTER ENGINE (CRUD OPERATIONS)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    
    // ACTION 1: Insert or Update User Accounts (CRUD: Create/Update)
    if ($_POST['action'] === 'save_user') {
        $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $role = $_POST['role'];

        if ($user_id > 0) {
            // Update structural path
            if (!empty($_POST['password'])) {
                $hashed_password = password_hash($_POST['password'], PASSWORD_BCRYPT);
                $stmt = $conn->prepare("UPDATE users SET name=?, email=?, password=?, role=? WHERE id=?");
                $stmt->bind_param("ssssi", $name, $email, $hashed_password, $role, $user_id);
            } else {
                $stmt = $conn->prepare("UPDATE users SET name=?, email=?, role=? WHERE id=?");
                $stmt->bind_param("sssi", $name, $email, $role, $user_id);
            }
            $stmt->execute();
            $status_msg = "Account configuration matrix updated successfully.";
        } else {
            // Insert structural path
            $password = !empty($_POST['password']) ? $_POST['password'] : '123456';
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);
            $stmt->execute();
            $status_msg = "Fresh platform identity profile recorded safely.";
        }
    }

    // ACTION 2: Insert or Update Products (CRUD: Create/Update)
    if ($_POST['action'] === 'save_product') {
        $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = floatval($_POST['price']);
        $stock = intval($_POST['stock']);

        if ($product_id > 0) {
            $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, stock=? WHERE id=?");
            $stmt->bind_param("ssdii", $name, $description, $price, $stock, $product_id);
            $stmt->execute();
            $status_msg = "Catalog inventory variables written cleanly.";
        } else {
            $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, image_url) VALUES (?, ?, ?, ?, '')");
            $stmt->bind_param("ssdi", $name, $description, $price, $stock);
            $stmt->execute();
            $status_msg = "Product listed into public inventory tables.";
        }
    }
}

// ==========================================
// GET DELETION ROUTER (CRUD: Delete)
// ==========================================
if (isset($_GET['delete_target'])) {
    $id = intval($_GET['target_id']);
    
    if ($_GET['delete_target'] === 'user') {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: admin_dashboard.php?msg=user_purged");
        exit;
    } elseif ($_GET['delete_target'] === 'product') {
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: admin_dashboard.php?msg=product_purged");
        exit;
    }
}

// Capture feedback messages from link loops
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'user_purged') $status_msg = "Identity credentials cleared from system records.";
    if ($_GET['msg'] === 'product_purged') $status_msg = "Target inventory record completely dropped.";
}

// Fetch master records arrays
$users = $conn->query("SELECT id, name, email, role FROM users ORDER BY id DESC");
$products = $conn->query("SELECT id, name, description, price, stock FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Administration Suite - MatrixShop</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased min-h-screen flex flex-col md:flex-row">

    <aside class="w-full md:w-64 bg-slate-900 text-white flex flex-col p-6 space-y-6 shrink-0 shadow-xl">
        <div class="border-b border-slate-800 pb-4">
            <span class="text-xl font-black tracking-wider text-indigo-400">MATRIX<span class="text-white">CORE</span></span>
            <p class="text-xs text-slate-400 mt-1 font-mono">System Control Framework</p>
        </div>
        <nav class="space-y-1 flex-grow text-sm font-medium">
            <span class="block bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 px-4 py-3 rounded-xl">
                ⚙️ Master Workspace
            </span>
            <a href="index.php" class="block text-slate-300 hover:bg-slate-800 px-4 py-3 rounded-xl transition-all">
                🌐 View Public Storefront
            </a>
        </nav>
        <div class="border-t border-slate-800 pt-4 text-xs space-y-3">
            <p class="text-slate-400">Authorized as: <strong class="text-white">admin</strong></p>
            <a href="index.php?action=logout" class="block text-center bg-red-600/10 hover:bg-red-600/20 text-red-400 font-bold py-2.5 px-4 border border-red-500/20 rounded-xl transition-colors">
                System Sign-out
            </a>
        </div>
    </aside>

    <main class="flex-1 p-6 md:p-10 space-y-10 overflow-y-auto">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-3xl font-black tracking-tight text-gray-900">Platform Analytics</h2>
                <p class="text-sm text-gray-500 mt-0.5">Global view across client records and inventory states.</p>
            </div>
            <div class="flex gap-2">
                <button onclick="openUserModal()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-xs cursor-pointer transition-all">
                    + Add New Account
                </button>
                <button onclick="openProductModal()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-xs cursor-pointer transition-all">
                    + Insert Product
                </button>
            </div>
        </div>

        <?php if (!empty($status_msg)): ?>
            <div class="p-4 bg-indigo-50 border border-indigo-200 text-indigo-900 font-medium text-sm rounded-xl shadow-xs animate-pulse">
                🔔 System Pipeline Log: <?= htmlspecialchars($status_msg); ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8 items-start">
            
            <div class="xl:col-span-2 bg-white border border-gray-200 rounded-2xl p-6 shadow-xs">
                <h3 class="text-lg font-black tracking-tight mb-4 text-gray-900">Registered Accounts</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-gray-400 font-bold uppercase text-xs">
                                <th class="p-4">UID</th>
                                <th class="p-4">User</th>
                                <th class="p-4">Email Address</th>
                                <th class="p-4">Privilege Status</th>
                                <th class="p-4 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php while ($u = $users->fetch_assoc()): ?>
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="p-4 font-mono text-gray-400">#<?= $u['id']; ?></td>
                                <td class="p-4 font-bold text-gray-900"><?= htmlspecialchars($u['name']); ?></td>
                                <td class="p-4 text-gray-500 font-mono text-xs"><?= htmlspecialchars($u['email']); ?></td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-black tracking-wide <?= $u['role'] === 'admin' ? 'bg-red-50 text-red-600 border border-red-100' : ($u['role'] === 'seller' ? 'bg-amber-50 text-amber-600 border border-amber-100' : 'bg-blue-50 text-blue-600 border border-blue-100') ?>">
                                        <?= strtoupper($u['role']); ?>
                                    </span>
                                </td>
                                <td class="p-4 text-center space-x-2 whitespace-nowrap">
                                    <button onclick='editUser(<?= json_encode($u); ?>)' class="text-indigo-600 hover:text-indigo-900 text-xs font-bold bg-indigo-50 hover:bg-indigo-100 px-2.5 py-1.5 rounded-lg transition-colors">Edit</button>
                                    <a href="admin_dashboard.php?delete_target=user&target_id=<?= $u['id']; ?>" onclick="return confirm('Purge this profile account completely?')" class="text-red-600 hover:text-red-900 text-xs font-bold bg-red-50 hover:bg-red-100 px-2.5 py-1.5 rounded-lg transition-colors">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-xs">
                <h3 class="text-lg font-black tracking-tight mb-4 text-gray-900">Active Catalog Management</h3>
                <div class="divide-y divide-gray-100 max-h-[600px] overflow-y-auto pr-1">
                    <?php while ($p = $products->fetch_assoc()): ?>
                    <div class="py-4 flex justify-between items-center text-sm gap-4 group">
                        <div class="w-2/3">
                            <h4 class="font-bold text-gray-900 line-clamp-1 group-hover:text-indigo-600 transition-colors"><?= htmlspecialchars($p['name']); ?></h4>
                            <p class="text-xs text-gray-400 mt-0.5">Price: $<?= number_format($p['price'], 2); ?> | Stock: <span class="font-bold text-gray-600"><?= $p['stock']; ?></span></p>
                        </div>
                        <div class="flex gap-1 shrink-0">
                            <button onclick='editProduct(<?= json_encode($p); ?>)' class="bg-gray-50 hover:bg-gray-100 text-gray-700 px-2 py-1.5 rounded-lg text-xs font-bold transition-all border border-gray-200">Edit</button>
                            <a href="admin_dashboard.php?delete_target=product&target_id=<?= $p['id']; ?>" onclick="return confirm('Purge item inventory item listing line?')" class="bg-red-50 hover:bg-red-100 text-red-600 px-2 py-1.5 rounded-lg text-xs font-bold transition-all border border-red-100">Purge</a>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </main>

    <div id="userModal" class="hidden fixed inset-0 bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4 z-50 animate-fade-in">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 border border-gray-200 shadow-2xl space-y-4">
            <h3 id="userModalTitle" class="text-xl font-black text-gray-900">Account Management Wizard</h3>
            <form method="POST" class="space-y-4">
                <input type="hidden" name="action" value="save_user">
                <input type="hidden" name="user_id" id="modal_user_id" value="0">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Full Identity Name</label>
                    <input type="text" name="name" id="modal_user_name" required class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Email Account String</label>
                    <input type="email" name="email" id="modal_user_email" required class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Security Access Token (Password)</label>
                    <input type="password" name="password" placeholder="Leave blank to maintain current" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Account System Authorization Level</label>
                    <select name="role" id="modal_user_role" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm">
                        <option value="customer">CUSTOMER</option>
                        <option value="seller">SELLER</option>
                        <option value="admin">ADMIN</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeUserModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-4 py-2.5 rounded-xl text-xs transition-colors cursor-pointer">Cancel</button>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition-colors cursor-pointer">Commit Records</button>
                </div>
            </form>
        </div>
    </div>

    <div id="productModal" class="hidden fixed inset-0 bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4 z-50 animate-fade-in">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 border border-gray-200 shadow-2xl space-y-4">
            <h3 id="productModalTitle" class="text-xl font-black text-gray-900">Inventory Management Wizard</h3>
            <form method="POST" class="space-y-4">
                <input type="hidden" name="action" value="save_product">
                <input type="hidden" name="product_id" id="modal_product_id" value="0">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Product Item Label</label>
                    <input type="text" name="name" id="modal_product_name" required class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Product Description Block</label>
                    <textarea name="description" id="modal_product_desc" required class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm h-24 focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Unit Value ($)</label>
                        <input type="number" step="0.01" name="price" id="modal_product_price" required class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Stock Qty Units</label>
                        <input type="number" name="stock" id="modal_product_stock" required class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeProductModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-4 py-2.5 rounded-xl text-xs transition-colors cursor-pointer">Cancel</button>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition-colors cursor-pointer">Commit Inventory</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Modal State Toggles
        function openUserModal() {
            document.getElementById('userModalTitle').innerText = "+ Add New System Profile Account";
            document.getElementById('modal_user_id').value = "0";
            document.getElementById('modal_user_name').value = "";
            document.getElementById('modal_user_email').value = "";
            document.getElementById('modal_user_role').value = "customer";
            document.getElementById('userModal').classList.remove('hidden');
        }
        function closeUserModal() { document.getElementById('userModal').classList.add('hidden'); }

        function openProductModal() {
            document.getElementById('productModalTitle').innerText = "+ Add New Public Catalog Item Listing";
            document.getElementById('modal_product_id').value = "0";
            document.getElementById('modal_product_name').value = "";
            document.getElementById('modal_product_desc').value = "";
            document.getElementById('modal_product_price').value = "";
            document.getElementById('modal_product_stock').value = "";
            document.getElementById('productModal').classList.remove('hidden');
        }
        function closeProductModal() { document.getElementById('productModal').classList.add('hidden'); }

        // Data bindings for inline CRUD edits
        function editUser(userObj) {
            document.getElementById('userModalTitle').innerText = "⚙️ Modify Profile Parameters: #" + userObj.id;
            document.getElementById('modal_user_id').value = userObj.id;
            document.getElementById('modal_user_name').value = userObj.name;
            document.getElementById('modal_user_email').value = userObj.email;
            document.getElementById('modal_user_role').value = userObj.role;
            document.getElementById('userModal').classList.remove('hidden');
        }

        function editProduct(prodObj) {
            document.getElementById('productModalTitle').innerText = "⚙️ Modify Catalog Product Listing: #" + prodObj.id;
            document.getElementById('modal_product_id').value = prodObj.id;
            document.getElementById('modal_product_name').value = prodObj.name;
            document.getElementById('modal_product_desc').value = prodObj.description;
            document.getElementById('modal_product_price').value = prodObj.price;
            document.getElementById('modal_product_stock').value = prodObj.stock;
            document.getElementById('productModal').classList.remove('hidden');
        }
    </script>
</body>
</html>