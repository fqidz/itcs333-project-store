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

switch (http_method()) {
    // case "POST":
    case "GET":
        $stmt = $pdo->prepare("SELECT id, total, created_at FROM orders WHERE user_id = ?;")->fetchAll(PDO::FETCH_ASSOC);
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        send_json(200, $result);
        break;
}
