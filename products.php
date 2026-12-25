<h2>Products</h2>
<?php if (isAdmin()): ?><a class="btn" href="?page=form">+ Add Product</a><?php endif ?>
<form class="filters">
  <input type="hidden" name="page" value="products">
  <input name="q" placeholder="Search name or SKU" value="<?= e($search) ?>">
  <select name="cat">
    <option value="">All categories</option>
    <?php foreach ($cats as $c): ?>
      <option value="<?= $c['id'] ?>" <?= $cat == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
    <?php endforeach ?>
  </select>
  <label><input type="checkbox" name="low" value="1" <?= $low ? 'checked' : '' ?>> Low stock</label>
  <button>Filter</button>
</form>
<div class="table"><table>
  <tr><th>Image</th><th>Name</th><th>SKU</th><th>Category</th><th>Qty</th><th>Price</th><th>Actions</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><?php if (!empty($r['image'])): ?><img src="uploads/<?= e($r['image']) ?>" width="50" alt=""><?php endif ?></td>
    <td><?= e($r['name']) ?></td><td><?= e($r['sku']) ?></td><td><?= e($r['category'] ?? '-') ?></td>
    <td class="<?= $r['quantity'] <= 5 ? 'low' : '' ?>"><?= $r['quantity'] ?></td><td><?= e($r['price']) ?></td>
    <td>
      <?php if ($r['quantity'] > 0): ?><a href="?page=buy&id=<?= $r['id'] ?>">Buy</a><?php else: ?>Out of stock<?php endif ?>
      <?php if (isAdmin()): ?>
      <a href="?page=form&id=<?= $r['id'] ?>">Edit</a>
      <form method="post" action="?page=delete" class="confirm">
        <?= csrf() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="danger">Delete</button>
      </form>
      <?php endif ?>
    </td>
  </tr>
  <?php endforeach ?>
  <?php if (!$rows): ?><tr><td colspan="7">No products found.</td></tr><?php endif ?>
</table></div>
<?php for ($i = 1; $i <= $pages; $i++): ?>
  <a class="btn" href="?<?= e(http_build_query(['page'=>'products','q'=>$search,'cat'=>$cat,'low'=>(int)$low,'p'=>$i])) ?>"><?= $i ?></a>
<?php endfor ?>