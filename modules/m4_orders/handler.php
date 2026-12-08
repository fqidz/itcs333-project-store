<?php
declare(strict_types=1);

/**
 * ITCS333 Project starter — m4_orders handler (module under construction).
 * Implement the endpoints in contracts/ for your module.
 * The routing context is in $GLOBALS['__route'] ('area', 'rest', 'uri').
 * Use db() from src/db.php and the helpers in src/http.php.
 */

require __DIR__ . "/../../src/db.php"
require __DIR__ . "/../../src/http.php"

session_start();

$rest = $GLOBALS['__route']['rest'] ?? '';
$pdo = db();

// TODO: implement your module's endpoints here (see contracts/).

// send_error(501, 'NOT_IMPLEMENTED', ['module' => 'm4_orders', 'rest' => $rest]);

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
