<!-- Applies the middleware before running database routines to insert item data into the cart table. -->

<?php
// app/Controllers/CartController.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Middleware/AuthMiddleware.php';

class CartController {
    private $db;

    public function __construct($conn) {
        $this->db = $conn;
    }

    public function addToCart() {
        AuthMiddleware::enforceAuthentication();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user_id = $_SESSION['user_id'];
            $product_id = intval($_POST['product_id']);
            $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

            $checkStmt = $this->db->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
            $checkStmt->bind_param("ii", $user_id, $product_id);
            $checkStmt->execute();
            $result = $checkStmt->get_result()->fetch_assoc();

            if ($result) {
                $new_qty = $result['quantity'] + $quantity;
                $updateStmt = $this->db->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
                $updateStmt->bind_param("ii", $new_qty, $result['id']);
                $updateStmt->execute();
            } else {
                $insertStmt = $this->db->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
                $insertStmt->bind_param("iii", $user_id, $product_id, $quantity);
                $insertStmt->execute();
            }

            header("Location: cart.php?status=success");
            exit;
        }
    }

    // NEW: Handles item removal from the cart table
    public function removeFromCart() {
        AuthMiddleware::enforceAuthentication();
        
        if (isset($_GET['remove_id'])) {
            $cart_id = intval($_GET['remove_id']);
            $user_id = $_SESSION['user_id'];

            $stmt = $this->db->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ii", $cart_id, $user_id);
            $stmt->execute();

            header("Location: cart.php?status=removed");
            exit;
        }
    }

    // NEW: Processes the cart items into a real order record
    public function checkout() {
        AuthMiddleware::enforceAuthentication();
        $user_id = $_SESSION['user_id'];

        // 1. Fetch current items to calculate total and verify cart isn't empty
        $cartQuery = "SELECT cart.product_id, cart.quantity, products.price 
                      FROM cart 
                      JOIN products ON cart.product_id = products.id 
                      WHERE cart.user_id = ?";
        $stmt = $this->db->prepare($cartQuery);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $itemsResult = $stmt->get_result();

        if ($itemsResult->num_rows === 0) {
            header("Location: cart.php?error=empty_cart");
            exit;
        }

        $total_amount = 0;
        $order_items = [];

        while ($item = $itemsResult->fetch_assoc()) {
            $subtotal = $item['price'] * $item['quantity'];
            $total_amount += $subtotal;
            $order_items[] = $item;
        }

        // 2. Start a transaction to ensure all database steps succeed together
        $this->db->begin_transaction();

        try {
            // Insert parent order
            $orderStmt = $this->db->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'pending')");
            $orderStmt->bind_param("id", $user_id, $total_amount);
            $orderStmt->execute();
            $order_id = $this->db->insert_id;

            // Insert matching individual items
            $itemStmt = $this->db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($order_items as $item) {
                $itemStmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
                $itemStmt->execute();
            }

            // Clear user's shopping cart layout
            $clearStmt = $this->db->prepare("DELETE FROM cart WHERE user_id = ?");
            $clearStmt->bind_param("i", $user_id);
            $clearStmt->execute();

            // Commit transaction data
            $this->db->commit();
            header("Location: cart.php?status=checkout_complete");
            exit;
        } catch (Exception $e) {
            $this->db->rollback();
            header("Location: cart.php?error=checkout_failed");
            exit;
        }
    }
}