document.addEventListener('DOMContentLoaded', () => {
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Header shadow on scroll ---------- */
  const header = document.getElementById('siteHeader');
  if (header) {
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ---------- Mobile nav toggle ---------- */
  const navToggle = document.getElementById('navToggle');
  const navLinks = document.getElementById('navLinks');
  if (navToggle && navLinks) {
    navToggle.addEventListener('click', () => {
      const isOpen = navLinks.classList.toggle('is-open');
      navToggle.classList.toggle('is-open', isOpen);
      navToggle.setAttribute('aria-expanded', String(isOpen));
    });
    navLinks.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
      navLinks.classList.remove('is-open');
      navToggle.classList.remove('is-open');
    }));
  }

  /* ---------- Terminal typing effect (hero) ---------- */
  const terminalBody = document.getElementById('terminalBody');
  if (terminalBody) {
    const lines = terminalBody.querySelectorAll('.line');
    if (prefersReducedMotion) {
      lines.forEach(l => (l.style.opacity = 1));
    } else {
      lines.forEach((line, i) => {
        setTimeout(() => { line.style.transition = 'opacity .35s ease'; line.style.opacity = 1; }, 400 + i * 480);
      });
    }
  }

  /* ---------- Scroll reveal ---------- */
  const revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealEls.length && !prefersReducedMotion) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    revealEls.forEach(el => io.observe(el));
  } else {
    revealEls.forEach(el => el.classList.add('is-visible'));
  }

  /* ---------- Project filters ---------- */
  const filterBar = document.getElementById('filters');
  const grid = document.getElementById('projectGrid');
  const emptyState = document.getElementById('emptyState');
  if (filterBar && grid) {
    const cards = grid.querySelectorAll('.project-card');
    filterBar.addEventListener('click', (e) => {
      const btn = e.target.closest('.filter-btn');
      if (!btn) return;
      filterBar.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('is-active'));
      btn.classList.add('is-active');
      const filter = btn.dataset.filter;
      let visibleCount = 0;
      cards.forEach(card => {
        const match = filter === 'todos' || card.dataset.category === filter;
        card.hidden = !match;
        if (match) visibleCount++;
      });
      if (emptyState) emptyState.hidden = visibleCount !== 0;
    });
  }

  /* ---------- Contact form: char counter + client-side validation ---------- */
  const form = document.getElementById('contactForm');
  if (form) {
    const mensaje = document.getElementById('mensaje');
    const charCount = document.getElementById('charCount');

    const updateCount = () => {
      if (mensaje && charCount) charCount.textContent = `${mensaje.value.length} / 600`;
    };
    if (mensaje) {
      updateCount();
      mensaje.addEventListener('input', updateCount);
    }

    const validators = {
      nombre: (v) => v.trim().length >= 3,
      correo: (v) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()),
      servicio: (v) => v.trim().length > 0,
      mensaje: (v) => v.trim().length >= 20 && v.trim().length <= 600,
    };

    const validateField = (input) => {
      const rule = validators[input.name];
      if (!rule) return true;
      const field = input.closest('.field');
      const ok = rule(input.value);
      if (field) field.classList.toggle('has-error', !ok);
      return ok;
    };

    form.querySelectorAll('input[name], select[name], textarea[name]').forEach((input) => {
      input.addEventListener('blur', () => validateField(input));
    });

    form.addEventListener('submit', (e) => {
      let valid = true;
      form.querySelectorAll('input[name], select[name], textarea[name]').forEach((input) => {
        if (!validateField(input)) valid = false;
      });
      if (!valid) {
        e.preventDefault();
        const firstError = form.querySelector('.has-error');
        if (firstError) firstError.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'center' });
        return;
      }
      const submitBtn = document.getElementById('submitBtn');
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Enviando...';
      }
      // El formulario continúa su envío normal (POST) hacia procesar_contacto.php
    });
  }
});
