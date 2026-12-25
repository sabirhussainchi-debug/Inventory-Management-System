<form method="post" enctype="multipart/form-data" class="card narrow">
  <h2><?= $id ? 'Edit' : 'Add' ?> Product</h2>
  <?= csrf() ?>
  <label>Name <input name="name" maxlength="150" value="<?= e($item['name']) ?>" required></label>
  <label>SKU <input name="sku" maxlength="50" value="<?= e($item['sku']) ?>" required></label>
  <label>Category
    <select name="category_id">
      <option value="">None</option>
      <?php foreach ($cats as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $item['category_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
      <?php endforeach ?>
    </select>
  </label>
  <label>Quantity <input type="number" name="quantity" min="0" value="<?= e($item['quantity']) ?>" required></label>
  <label>Price <input type="number" name="price" min="0" step="0.01" value="<?= e($item['price']) ?>" required></label>
  <label>Image <input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
  <button>Save</button>
</form>