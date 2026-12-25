<?php $login = $mode === 'login'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
body:has(.lp) main{max-width:none;margin:0;padding:0}
main:has(.lp)>.msg{position:fixed;top:16px;right:16px;z-index:5;color:#fff}
.lp{display:grid;grid-template-columns:1.15fr 1fr;min-height:100vh;background:#f1f5fd;color:#0b1f4d}
.lp-brand{display:flex;flex-direction:column;align-items:center;justify-content:center;padding:40px;text-align:center;color:#fff;
  background:linear-gradient(160deg,#06142eb3,#0b255980),url('assets/warehouse.jpg') center/cover,#0b2559}
.lp-logo{font-size:64px;color:#60a5fa}
.lp-brand h1{margin:16px 0 0;font-size:clamp(34px,4vw,52px)}
.lp-brand h1 span{color:#3b92ff}
.lp-brand em{color:#bfdbfe;letter-spacing:2px}
.lp-brand ul{list-style:none;padding:0;margin-top:36px;text-align:left}
.lp-brand li{display:flex;align-items:center;gap:14px;margin:16px 0}
.lp-brand li i{display:grid;place-items:center;width:44px;height:44px;border-radius:12px;background:#1668e3}
.lp-panel{display:flex;align-items:center;justify-content:center;padding:24px}
.lp-card{width:100%;max-width:420px;display:flex;flex-direction:column;gap:16px;padding:38px;border-radius:20px;
  background:#fff;box-shadow:0 24px 60px #1e3a8a21;text-align:center}
.lp-card h2,.lp-card p{margin:0}
.lp-card p{color:#64748b}
.lp-avatar{align-self:center;display:grid;place-items:center;width:72px;height:72px;border-radius:50%;background:#1668e3;color:#fff;font-size:30px}
.lp-field{display:flex;align-items:center;gap:12px;padding:0 14px;border:1px solid #cbd5e1;border-radius:12px;color:#475569}
.lp-field:focus-within{border-color:#1668e3;box-shadow:0 0 0 4px #1668e324;color:#1668e3}
.lp-field input{flex:1;min-width:0;padding:14px 0;border:0;background:none;color:#0b1f4d;outline:none!important}
.lp-card #toggle{padding:6px;background:none;color:#64748b}
.lp-row{display:flex;flex-wrap:wrap;justify-content:space-between;gap:8px;font-size:14px}
.lp-row input{width:16px;height:16px;padding:0;vertical-align:-3px}
.lp-card a{color:#1668e3;font-weight:600}
.lp-card .lp-submit{padding:15px;background:linear-gradient(90deg,#0b5ed7,#2f8bff)}
@media(max-width:850px){.lp{grid-template-columns:1fr}.lp-brand{padding:28px 20px}.lp-brand ul,.lp-brand em{display:none}.lp-card{padding:26px}}
</style>

<div class="lp">
  <section class="lp-brand">
    <i class="fa-solid fa-box-open lp-logo"></i>
    <h1>Inventory<span>Pro</span></h1>
    <p>Smart Inventory Management System</p>
    <em>Track • Manage • Grow</em>
    <ul>
      <li><i class="fa-solid fa-chart-line"></i> Real-Time Stock Tracking</li>
      <li><i class="fa-solid fa-shield-halved"></i> Secure Inventory Management</li>
      <li><i class="fa-solid fa-cart-flatbed"></i> Easy Product &amp; Order Management</li>
    </ul>
  </section>

  <section class="lp-panel">
    <form method="post" class="lp-card">
      <div class="lp-avatar"><i class="fa-solid fa-user"></i></div>
      <h2><?= $login ? 'Welcome Back!' : 'Create Account' ?></h2>
      <p><?= $login ? 'Sign in to your account' : 'Register to get started' ?></p>
      <?= csrf() ?>
      <?php if (!$login): ?>
        <div class="lp-field"><i class="fa-solid fa-user"></i><input name="name" placeholder="Full Name" required></div>
      <?php endif ?>
      <div class="lp-field"><i class="fa-solid fa-envelope"></i>
        <input type="email" name="email" id="email" placeholder="Email Address" required></div>
      <div class="lp-field"><i class="fa-solid fa-lock"></i>
        <input type="password" name="password" id="password" placeholder="Password" required>
        <button type="button" id="toggle" aria-label="Show password"><i class="fa-solid fa-eye"></i></button></div>
      <?php if ($login): ?>
        <div class="lp-row">
          <label><input type="checkbox" id="remember"> Remember my email</label>
          <a href="#" onclick="alert('Please contact your administrator.');return false">Forgot Password?</a>
        </div>
      <?php endif ?>
      <button class="lp-submit"><i class="fa-solid fa-right-to-bracket"></i> <?= $login ? 'Login' : 'Register' ?></button>
      <div>
        <?= $login ? "Don't have an account?" : 'Already have an account?' ?>
        <a href="?page=<?= $login ? 'register' : 'login' ?>"><?= $login ? 'Register Here' : 'Login Here' ?></a>
      </div>
    </form>
  </section>
</div>

<script>
const pass = document.getElementById('password');
const email = document.getElementById('email');
const remember = document.getElementById('remember');

document.getElementById('toggle').onclick = () => pass.type = pass.type === 'password' ? 'text' : 'password';

if (remember) {
  const saved = localStorage.getItem('email');
  if (saved) { email.value = saved; remember.checked = true; }
  email.form.addEventListener('submit', () =>
    remember.checked ? localStorage.setItem('email', email.value) : localStorage.removeItem('email'));
}
</script>