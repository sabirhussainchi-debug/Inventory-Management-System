<h2>Admin Dashboard</h2>
<div class="grid">
  <div class="card">Users<h2><?= count($users) ?></h2></div>
  <div class="card">Orders<h2><?= e($sales['orders']) ?></h2></div>
  <div class="card">Revenue<h2><?= e($sales['revenue']) ?></h2></div>
</div>
<h3>Manage Users</h3>
<div class="table"><table>
  <?php foreach ($users as $u): ?>
  <tr>
    <td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td>
    <td>
      <form method="post">
        <?= csrf() ?><input type="hidden" name="id" value="<?= $u['id'] ?>">
        <select name="role">
          <option value="staff">Staff</option>
          <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>
        <button>Save</button>
      </form>
    </td>
  </tr>
  <?php endforeach ?>
</table></div>