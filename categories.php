<h2>Categories</h2>
<form method="post" class="filters">
  <?= csrf() ?><input name="name" placeholder="New category" required><button>Add</button>
</form>
<div class="table"><table>
  <?php foreach ($cats as $c): ?>
  <tr><td><?= e($c['name']) ?></td><td>
    <?php if (isAdmin()): ?>
    <form method="post" class="confirm">
      <?= csrf() ?><button class="danger" name="delete" value="<?= $c['id'] ?>">Delete</button>
    </form>
    <?php endif ?>
  </td></tr>
  <?php endforeach ?>
</table></div>