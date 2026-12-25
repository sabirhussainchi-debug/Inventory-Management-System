<h2>Orders</h2>
<div class="table"><table>
  <tr><th>Ref</th><th>User</th><th>Product</th><th>Qty</th><th>Total</th><th>Date</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <?php foreach (['txn_ref','user_name','product_name','quantity','total','created_at'] as $k): ?>
      <td><?= e($r[$k]) ?></td>
    <?php endforeach ?>
  </tr>
  <?php endforeach ?>
</table></div>