document.querySelectorAll('.confirm').forEach(form =>
  form.addEventListener('submit', e => {
    if (!confirm('Are you sure you want to delete this?')) e.preventDefault();
  })
);

document.getElementById('eye')?.addEventListener('click', () => {
  const p = document.getElementById('password');
  p.type = p.type === 'password' ? 'text' : 'password';
});