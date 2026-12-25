<h2>Dashboard</h2>
<div class="grid">
  <?php foreach ($stats as $label => $value): ?>
    <div class="card"><?= e($label) ?><h2><?= e($value) ?></h2></div>
  <?php endforeach ?>
</div>
<h3>Recent Activity</h3>
<div class="table"><table>
  <?php foreach ($activity as $a): ?>
    <tr><td><?= e($a['user_name']) ?></td><td><?= e($a['action']) ?></td><td><?= e($a['created_at']) ?></td></tr>
  <?php endforeach ?>
</table></div>