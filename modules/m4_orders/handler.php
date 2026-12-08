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

# FIXME: when auth module is done
# $user_id = isset($_SESSION["user_id"]) ? $_SESSION["user_id"] : "";
# if ($user_id === "") {
#     send_error(401, 'AUTH_REQUIRED');
# }
$user_id = 1;

switch (http_method()) {
    // case "POST":
    case "GET":
        $id = param_id(ltrim($rest, "/"));
        if ($id !== "") {
            $stmt = $pdo->prepare("SELECT is_admin FROM users WHERE id = ?;");
            $stmt->execute([$user_id]);
            $result = $stmt->fetch();

            if ($result["is_admin"] !== 1) {
                send_error(403, 'FORBIDDEN');
                break;
            }
            $stmt = $pdo->prepare("SELECT id, user_id, total, created_at FROM orders WHERE id = ?;");
            $stmt->execute([$id]);
            $result = $stmt->fetch();
            send_json(200, $result);

            break;
        }
        $stmt = $pdo->prepare("SELECT id, total, created_at FROM orders WHERE user_id = ?;");
        $stmt->execute([$user_id]);
        $result = $stmt->fetchAll();
        #send_json(200, $result);
        break;
}
