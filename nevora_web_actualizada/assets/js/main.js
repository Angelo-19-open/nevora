const navToggle = document.querySelector('.nav-toggle');
const mainNav = document.querySelector('.main-nav');
const navBackdrop = document.querySelector('.nav-backdrop');
const toast = document.querySelector('#toast');

function closeNav() {
  if (!navToggle || !mainNav) return;
  mainNav.classList.remove('open');
  navToggle.classList.remove('active');
  navToggle.setAttribute('aria-expanded', 'false');
  navBackdrop?.classList.remove('show');
  document.body.classList.remove('nav-open');
}

function openNav() {
  if (!navToggle || !mainNav) return;
  mainNav.classList.add('open');
  navToggle.classList.add('active');
  navToggle.setAttribute('aria-expanded', 'true');
  navBackdrop?.classList.add('show');
  document.body.classList.add('nav-open');
}

if (navToggle && mainNav) {
  navToggle.addEventListener('click', () => {
    mainNav.classList.contains('open') ? closeNav() : openNav();
  });

  mainNav.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', closeNav);
  });

  navBackdrop?.addEventListener('click', closeNav);
  window.addEventListener('keydown', event => {
    if (event.key === 'Escape') closeNav();
  });
}

function showToast(message) {
  if (!toast) return;
  toast.textContent = message;
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 2300);
}

document.querySelectorAll('.js-add-cart').forEach(form => {
  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const button = form.querySelector('button[type="submit"]');
    const original = button ? button.textContent : '';
    if (button) button.textContent = 'Añadiendo...';
    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { 'X-Requested-With': 'fetch' }
      });
      const data = await response.json();
      document.querySelectorAll('.nav-cart b').forEach(el => el.textContent = data.count);
      showToast('Producto añadido al carrito ✨');
    } catch (error) {
      form.submit();
    } finally {
      if (button) button.textContent = original;
    }
  });
});

document.querySelectorAll('.filter-pill').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.filter-pill').forEach(item => item.classList.remove('active'));
    btn.classList.add('active');
    const filter = btn.dataset.filter;
    document.querySelectorAll('.product-card[data-category]').forEach(card => {
      const visible = filter === 'all' || card.dataset.category === filter;
      card.style.display = visible ? '' : 'none';
    });
  });
});

document.querySelectorAll('.cart-update .qty').forEach(input => {
  input.addEventListener('change', () => input.closest('form').submit());
});
