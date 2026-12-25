<?php
const MAIL_USER = 'yourgmail@gmail.com';
const MAIL_PASS = 'your-16-char-app-password';

function notify(string $to, string $subject, string $body): void {
    if (MAIL_USER === 'yourgmail@gmail.com') return; // email not set up yet
    $msg = "From: " . MAIL_USER . "\r\nTo: $to\r\nSubject: $subject\r\n\r\n$body\r\n";
    $stream = fopen('php://temp', 'r+');
    fwrite($stream, $msg);
    rewind($stream);
    $ch = curl_init('smtps://smtp.gmail.com:465');
    curl_setopt_array($ch, [
        CURLOPT_USERNAME => MAIL_USER, CURLOPT_PASSWORD => MAIL_PASS,
        CURLOPT_MAIL_FROM => '<' . MAIL_USER . '>', CURLOPT_MAIL_RCPT => ["<$to>"],
        CURLOPT_UPLOAD => true, CURLOPT_INFILE => $stream,
        CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10,
    ]);
    if (curl_exec($ch) === false) error_log('Mail: ' . curl_error($ch));
}

function lowStockAlert(string $name, int $qty): void {
    if ($qty > 5) return;
    foreach (query("SELECT email FROM users WHERE role='admin'")->fetchAll() as $a)
        notify($a['email'], 'Low stock alert', "$name has only $qty left.");
}

function saveImage(int $id): string {
    $f = $_FILES['image'] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return '';
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2 * 1024 * 1024) return 'Product saved, but image must be under 2MB.';
    $info = getimagesize($f['tmp_name']);
    $ext = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'][$info['mime'] ?? ''] ?? null;
    if (!$ext) return 'Product saved, but only JPG, PNG or WEBP images are allowed.';
    $file = bin2hex(random_bytes(12)) . ".$ext";
    if (!move_uploaded_file($f['tmp_name'], __DIR__ . "/../uploads/$file")) return 'Product saved, but image upload failed.';
    query('UPDATE products SET image=? WHERE id=?', [$file, $id]);
    return '';
}

function buyPage(): void {
    $item = query('SELECT * FROM products WHERE id=?', [(int)input('id')])->fetch() ?: go('products', 'Product not found.');
    $error = '';
    if (isPost()) {
        $qty = (int)input('qty');
        $card = str_replace(' ', '', input('card'));
        if ($qty < 1) $error = 'Enter a valid quantity.';
        elseif ($card !== '4242424242424242') $error = 'Payment declined. Use the test card.';
        else {
            db()->beginTransaction();
            $ok = query('UPDATE products SET quantity=quantity-? WHERE id=? AND quantity>=?', [$qty, $item['id'], $qty])->rowCount();
            if ($ok) {
                $u = $_SESSION['user'];
                $total = $qty * $item['price'];
                $ref = 'TXN-' . strtoupper(bin2hex(random_bytes(5)));
                query('INSERT INTO orders (user_id,user_name,product_name,quantity,total,txn_ref) VALUES (?,?,?,?,?,?)',
                    [$u['id'], $u['name'], $item['name'], $qty, $total, $ref]);
                logActivity("Sold $qty x {$item['name']}");
                db()->commit();
                notify($u['email'], 'Payment receipt', "{$item['name']} x $qty\nTotal: $total\nRef: $ref");
                lowStockAlert($item['name'], $item['quantity'] - $qty);
                go('orders', "Payment successful: $ref");
            }
            db()->rollBack();
            $error = 'Not enough stock.';
        }
    }
    view('buy', compact('item', 'error'));
}

function ordersPage(): void {
    $rows = isAdmin()
        ? query('SELECT * FROM orders ORDER BY id DESC LIMIT 50')->fetchAll()
        : query('SELECT * FROM orders WHERE user_id=? ORDER BY id DESC LIMIT 50', [$_SESSION['user']['id']])->fetchAll();
    view('orders', compact('rows'));
}

function adminPage(): void {
    if (!isAdmin()) go('dashboard', 'Admins only.');
    if (isPost()) {
        $id = (int)input('id');
        $role = input('role') === 'admin' ? 'admin' : 'staff';
        if ($id === (int)$_SESSION['user']['id']) go('admin', 'You cannot change your own role.');
        query('UPDATE users SET role=? WHERE id=?', [$role, $id]);
        go('admin', 'Role updated.');
    }
    view('admin', [
        'users' => query('SELECT id,name,email,role FROM users')->fetchAll(),
        'sales' => query('SELECT COUNT(*) orders, COALESCE(SUM(total),0) revenue FROM orders')->fetch(),
    ]);
}