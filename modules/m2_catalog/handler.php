<?php
declare(strict_types=1);

$rest   = $GLOBALS['__route']['rest'] ?? '';
$method = http_method();
$pdo    = db();

function m2_product_row(array $r): array
{
    return [
        'id'          => (int) $r['id'],
        'category_id' => (int) $r['category_id'],
        'name'        => $r['name'],
        'price'       => (float) $r['price'],
        'stock'       => (int) $r['stock'],
    ];
}

if ($method === 'GET' && $rest === '/products') {
    $sql  = 'SELECT * FROM products WHERE 1=1';
    $args = [];

    $cid = param_id($_GET['category_id'] ?? null);
    if ($cid !== null) {
        $sql   .= ' AND category_id = ?';
        $args[] = $cid;
    }

    if (!empty($_GET['q'])) {
        $sql   .= ' AND name LIKE ?';
        $args[] = '%' . $_GET['q'] . '%';
    }

    $sql .= ' ORDER BY id';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($args);
    $rows = array_map('m2_product_row', $stmt->fetchAll());

    send_json(200, ['data' => $rows]);
}

if ($method === 'GET' && preg_match('#^/products/(\d+)$#', $rest, $m)) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([(int) $m[1]]);
    $row = $stmt->fetch();

    if (!$row) {
        send_error(404, 'NOT_FOUND');
    }

    send_json(200, m2_product_row($row));
}

if ($method === 'GET' && $rest === '/categories') {
    $rows = $pdo->query('SELECT id, name FROM categories ORDER BY id')->fetchAll();

    $data = array_map(
        fn($r) => ['id' => (int) $r['id'], 'name' => $r['name']],
        $rows
    );
    send_json(200, ['data' => $data]);
}

send_error(404, 'NOT_FOUND');
