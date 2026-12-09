<?php
declare(strict_types=1);

/**
 * --ITCS333 Project starter — m3_cart handler (module under construction).
 * Implement the endpoints in contracts/ for your module.
 * The routing context is in $GLOBALS['__route'] ('area', 'rest', 'uri').
 * Use db() from src/db.php and the helpers in src/http.php.
 */
$rest = $GLOBALS['__route']['rest']??'';
$method = http_method();
$pdo=db();

function m3_check_user():int
{
    if(empty($_SESSION['user_id'])){
        send_error(401,'AUTH_REQUIRED');
    }
    return(int) $_SESSION['user_id'];
}
function m3_check_qty(array $body): int
{
    if (isset($body['qty'])) {
        $qty = (int) $body['qty'];
    } else {
        $qty = 0;
    }

    if ($qty < 1) {
        send_error(422, 'VALIDATION', ['fields' => ['qty' => 'must be >= 1']]);
    }

    return $qty;
}
function m3_line(array $r):array
{
    $unitPrice = (float) $r['price'];
    $qty = (int) $r['qty'];
    $subtotal = round($unitPrice * $qty, 2);

    return [
        'id' => (int) $r['id'],
        'product_id' => (int) $r['product_id'],
        'qty' => $qty,
        'unit_price' => $unitPrice,
        'subtotal' => $subtotal,
    ];
}

if($method === 'GET' && $rest===''){
    $userId=m3_check_user();
    $stmt = $pdo->prepare(
        'SELECT c.id, c.product_id, c.qty, p.price
         FROM cart_items c
         JOIN products p ON p.id = c.product_id
         WHERE c.user_id = ?
         ORDER BY c.id'
    );
    $stmt->execute([$userId]);
    $lines = array_map('m3_line', $stmt->fetchAll());
    $total = round(array_sum(array_column($lines, 'subtotal')), 2);
    send_json(200, ['data' => $lines, 'total' => $total]);
}
if($method === 'POST' && $rest === ''){
    $userId = m3_check_user();
    $body = json_body();
    $qty = m3_check_qty($body);

    if(isset($body['product_id'])){
        $productId = param_id((string) $body['product_id']);
    }else{
        $productId = null;
    }

    if ($productId === null) {
        send_error(422, 'VALIDATION', ['fields' => ['product_id' => 'required']]);
    }

    $stmt = $pdo->prepare('SELECT id, price FROM products WHERE id = ?');
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    if(!$product){
        send_error(404, 'PRODUCT_NOT_FOUND');
    }
    $id = db_insert_and_get_id($pdo, 'cart_items', [
        'user_id' => $userId,
        'product_id' => $productId,
        'qty' => $qty,
    ]);
    send_json(201, m3_line([
        'id' => $id,
        'product_id' => $productId,
        'qty' => $qty,
        'price' => $product['price'],
    ]));
}
if($method === 'PATCH' && preg_match('#^/(\d+)$#', $rest, $mm)){
$userId = m3_check_user();
$cartItemId = param_id(ltrim($rest , '/'));

if($cartItemId === null){
    send_error(404 , 'NOT_FOUND');
}

$body = json_body();
$qty = m3_check_qty($body);
$stmt = $pdo->prepare(
        'SELECT c.id, c.product_id, p.price
         FROM cart_items c
         JOIN products p ON p.id = c.product_id
         WHERE c.id = ? AND c.user_id = ?'
    );
$stmt->execute([$cartItemId, $userId]);
    $row = $stmt->fetch();

    if (!$row) {
        send_error(404, 'NOT_FOUND');
    }

    $updateStmt = $pdo->prepare('UPDATE cart_items SET qty = ? WHERE id = ? AND user_id = ?');
    $updateStmt->execute([$qty, $cartItemId, $userId]);

    send_json(200, m3_line([
        'id' => $cartItemId,
        'product_id' => $row['product_id'],
        'qty' => $qty,
        'price' => $row['price'],
    ]));
}

if ($method === 'DELETE' && str_starts_with($rest, '/')) {
    $userId = m3_check_user();
    $cartItemId = param_id(ltrim($rest, '/'));

    if (!$cartItemId) {
        send_error(404, 'NOT_FOUND');
    }

    $stmt = $pdo->prepare('DELETE FROM cart_items WHERE id = ? AND user_id = ?');
    $stmt->execute([$cartItemId, $userId]);

    if ($stmt->rowCount() === 0) {
        send_error(404, 'NOT_FOUND');
    }

    send_json(200, ['deleted' => true]);
}

send_error(404, 'NOT_FOUND');
// TODO: implement your module's endpoints here (see contracts/).

send_error(501, 'NOT_IMPLEMENTED', ['module' => 'm3_cart', 'rest' => $rest]);
