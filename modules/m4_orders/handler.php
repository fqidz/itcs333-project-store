<?php
declare(strict_types=1);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

/**
 * ITCS333 Project starter — m4_orders handler (module under construction).
 * Implement the endpoints in contracts/ for your module.
 * The routing context is in $GLOBALS['__route'] ('area', 'rest', 'uri').
 * Use db() from src/db.php and the helpers in src/http.php.
 */

# require __DIR__ . "/../../src/db.php";
# require __DIR__ . "/../../src/http.php";

# session_start();

$rest = $GLOBALS['__route']['rest'] ?? '';
$pdo = db();

$user_id = isset($_SESSION["user_id"]) ? $_SESSION["user_id"] : "";
if ($user_id === "") {
    send_error(401, 'AUTH_REQUIRED');
}
#$user_id = 1;

switch (http_method()) {
    case "POST":
        $stmt = $pdo->prepare("
            SELECT cart_items.product_id, cart_items.qty, products.price as unit_price, products.stock
                FROM cart_items
                JOIN products ON cart_items.product_id = products.id
                WHERE cart_items.user_id = ?;"
        );
        $stmt->execute([$user_id]);
        $cart_items = $stmt->fetchAll();
        if (empty($cart_items)) {
            send_error(400, 'CART_EMPTY');
            break;
        }


        $total = 0.0;
        foreach ($cart_items as $item) {
            if ($item["qty"] > $item["stock"]) {
                send_error(409, "INSUFFICIENT_STOCK", [ "product_id" => $item["product_id"] ]);
                break;
            }
            $total += $item["qty"] * $item["unit_price"];
        }

        $pdo->beginTransaction();

        $currentOrderId = intval($pdo->query("SELECT MAX(id) + 1 as curr_id FROM orders;")->fetch()["curr_id"]);
        if ($currentOrderId === 0) {
            $currentOrderId = 1;
        }
        $createdAt = gmdate('Y-m-d\TH:i:s\Z');
        $stmt = $pdo->prepare("INSERT INTO orders (id, user_id, total, created_at) VALUES
            (?, ?, ?, ?);");
        $stmt->execute([$currentOrderId, $user_id, $total, $createdAt]);

        $decrementStmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?;");
        $orderItemStmt = $pdo->prepare("INSERT INTO order_items (id, order_id, product_id, qty, unit_price) VALUES
            ((SELECT MAX(id) + 1 FROM order_items), ?, ?, ?, ?);");
        foreach ($cart_items as &$item) {
            $product_id = $item["product_id"];
            $qty = $item["qty"];
            $unit_price = $item["unit_price"];

            $decrementStmt->execute([$qty, $product_id]);
            $orderItemStmt->execute([$currentOrderId, $product_id, $qty, $unit_price]);
            unset($item["stock"]);
        }
        $stmt = $pdo->prepare("DELETE FROM cart_items WHERE user_id = ?;");
        $stmt->execute([$user_id]);

        $order = [
            "id" => $currentOrderId,
            "user_id" => $user_id,
            "total" => $total,
            "created_at" => $createdAt,
            "items" => $cart_items
        ];
        $pdo->commit();

        send_json(201, $order);
        break;

    case "GET":
        $id = param_id(ltrim($rest, "/"));
        if (!empty($id)) {
            $stmt = $pdo->prepare("SELECT is_admin FROM users WHERE id = ?;");
            $stmt->execute([$user_id]);
            $result = $stmt->fetch();

            $orderResult = null;

            if ($result["is_admin"] === 1) {
                $stmt = $pdo->prepare("SELECT id, user_id, total, created_at FROM orders WHERE id = ?;");
                $stmt->execute([$id]);
                $result = $stmt->fetch();
                if (!$result) {
                    send_error(404, 'NOT_FOUND');
                    break;
                }
                $orderResult = $result;
            } else {
                // send the data if user owns the order
                $stmt = $pdo->prepare("SELECT id, user_id, total, created_at FROM orders WHERE id = ? AND user_id = ?;");
                $stmt->execute([$id, $user_id]);
                $result = $stmt->fetch();
                if (!$result) {
                    send_error(403, 'FORBIDDEN');
                    break;
                }
                $orderResult = $result;
            }
            $stmt = $pdo->prepare("SELECT product_id, qty, unit_price FROM order_items WHERE order_id = ?;");
            $stmt->execute([$id]);
            $cart_items = $stmt->fetchAll();
            $orderResult["items"] = $cart_items;
            send_json(200, $orderResult);
            break;
        }
        $stmt = $pdo->prepare("SELECT id, total, created_at FROM orders WHERE user_id = ?;");
        $stmt->execute([$user_id]);
        $result = $stmt->fetchAll();
        send_json(200, ["data" => $result]);
        break;
}
