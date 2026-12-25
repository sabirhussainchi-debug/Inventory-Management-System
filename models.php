<?php
function logActivity(string $action): void {
    query('INSERT INTO activity (user_name, action) VALUES (?, ?)', [$_SESSION['user']['name'], $action]);
}
function categories(): array { return query('SELECT * FROM categories ORDER BY name')->fetchAll(); }

function products(string $search, int $cat, bool $low, int $page): array {
    $where = 'WHERE (p.name LIKE ? OR p.sku LIKE ?)';
    $args = ["%$search%", "%$search%"];
    if ($cat) { $where .= ' AND p.category_id = ?'; $args[] = $cat; }
    if ($low) $where .= ' AND p.quantity <= 5';
    $total = query("SELECT COUNT(*) FROM products p $where", $args)->fetchColumn();
    $offset = ($page - 1) * 8;
    $rows = query("SELECT p.*, c.name category FROM products p
        LEFT JOIN categories c ON c.id = p.category_id $where
        ORDER BY p.id DESC LIMIT 8 OFFSET $offset", $args)->fetchAll();
    return [$rows, max(1, (int)ceil($total / 8))];
}
function stats(): array {
    return query('SELECT COUNT(*) Products, COALESCE(SUM(quantity),0) Units,
        COALESCE(SUM(quantity*price),0) `Stock Value`,
        COALESCE(SUM(quantity<=5),0) `Low Stock` FROM products')->fetch();
}