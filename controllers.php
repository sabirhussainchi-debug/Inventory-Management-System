<?php
function auth(string $mode): void {
    $error = '';
    if (isPost()) {
        $name = input('name');
        $email = input('email');
        $pass = input('password');
        if ($mode === 'register') {
            if (!$name || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL))
                $error = 'Enter a valid name and email.';
            elseif (!preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,}$/', $pass))
                $error = 'Password needs 8+ characters with a letter and a number.';
            elseif (query('SELECT id FROM users WHERE email = ?', [$email])->fetch())
                $error = 'Email already registered.';
            else {
                $role = query('SELECT COUNT(*) FROM users')->fetchColumn() ? 'staff' : 'admin';
                query('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)',
                    [$name, $email, password_hash($pass, PASSWORD_DEFAULT), $role]);
                notify($email, 'Welcome', "Hi $name, your inventory account is ready.");
                go('login', 'Account created. Please log in.');
            }
        } else {
            $user = query('SELECT * FROM users WHERE email = ?', [$email])->fetch();
            if ($user && password_verify($pass, $user['password'])) {
                session_regenerate_id(true);
                unset($user['password']);
                $_SESSION['user'] = $user;
                go('dashboard');
            }
            $error = 'Wrong email or password.';
        }
    }
    view('auth', compact('mode', 'error'));
}

function dashboard(): void {
    view('dashboard', [
        'stats' => stats(),
        'activity' => query('SELECT * FROM activity ORDER BY id DESC LIMIT 8')->fetchAll(),
    ]);
}

function productList(): void {
    $search = input('q');
    $cat = (int)input('cat');
    $low = input('low') === '1';
    $current = max(1, (int)input('p'));
    [$rows, $pages] = products($search, $cat, $low, $current);
    view('products', compact('search', 'cat', 'low', 'current', 'rows', 'pages') + ['cats' => categories()]);
}

function productForm(): void {
    if (!isAdmin()) go('products', 'Only admin can add or edit products.');
    $id = (int)input('id');
    $item = ['name'=>'', 'sku'=>'', 'category_id'=>'', 'quantity'=>0, 'price'=>0];
    if ($id) $item = query('SELECT * FROM products WHERE id = ?', [$id])->fetch() ?: go('products', 'Product not found.');
    $error = '';
    if (isPost()) {
        foreach (['name','sku','category_id','quantity','price'] as $k) $item[$k] = input($k);
        $qty = filter_var($item['quantity'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>0]]);
        $price = filter_var($item['price'], FILTER_VALIDATE_FLOAT);
        if (!$item['name'] || !$item['sku'] || $qty === false || $price === false || $price < 0)
            $error = 'Fill all fields with valid values.';
        else try {
            $data = [$item['name'], $item['sku'], (int)$item['category_id'] ?: null, $qty, $price];
            if ($id) query('UPDATE products SET name=?, sku=?, category_id=?, quantity=?, price=? WHERE id=?', [...$data, $id]);
            else query('INSERT INTO products (name,sku,category_id,quantity,price) VALUES (?,?,?,?,?)', $data);
            logActivity(($id ? 'Updated ' : 'Added ') . $item['name']);
            $pid = $id ?: (int)query('SELECT id FROM products WHERE sku=?', [$item['sku']])->fetchColumn();
            $msg = saveImage($pid);
            lowStockAlert($item['name'], $qty);
            go('products', $msg ?: 'Product saved.');
        } catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') throw $ex;
            $error = 'SKU already exists or category is invalid.';
        }
    }
    view('form', compact('item', 'error', 'id') + ['cats' => categories()]);
}

function categoryPage(): void {
    if (!isAdmin()) go('dashboard', 'Admins only.');
    if (isPost()) {
        if (input('delete')) {
            query('DELETE FROM categories WHERE id = ?', [(int)input('delete')]);
            logActivity('Deleted a category');
        } else {
            $name = input('name');
            if (!$name || strlen($name) > 100) go('categories', 'Enter a valid name.');
            if (query('SELECT id FROM categories WHERE name = ?', [$name])->fetch()) go('categories', 'Category already exists.');
            query('INSERT INTO categories (name) VALUES (?)', [$name]);
            logActivity("Added category $name");
        }
        go('categories', 'Done.');
    }
    view('categories', ['cats' => categories()]);
}