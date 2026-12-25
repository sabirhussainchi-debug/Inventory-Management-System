<form method="post" class="card narrow">
  <h2>Buy <?= e($item['name']) ?></h2>
  <p>Price: <?= e($item['price']) ?> | In stock: <?= e($item['quantity']) ?></p>
  <?= csrf() ?>
  <input type="number" name="qty" min="1" max="<?= e($item['quantity']) ?>" value="1" required>
  <input name="card" placeholder="Test card: 4242 4242 4242 4242" required>
  <small>Mock payment only. Never enter a real card.</small>
  <button>Pay Now</button>
</form>