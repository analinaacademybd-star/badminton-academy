(function () {
  'use strict';
  const body = document.body;
  const menuToggle = document.querySelector('.menu-toggle');
  const drawer = document.querySelector('.mobile-drawer');
  const closeEls = document.querySelectorAll('[data-drawer-close]');
  function closeDrawer() {
    body.classList.remove('drawer-open');
    if (menuToggle) menuToggle.setAttribute('aria-expanded', 'false');
    if (drawer) drawer.setAttribute('aria-hidden', 'true');
  }
  if (menuToggle && drawer) {
    menuToggle.addEventListener('click', function () {
      const open = !body.classList.contains('drawer-open');
      body.classList.toggle('drawer-open', open);
      menuToggle.setAttribute('aria-expanded', String(open));
      drawer.setAttribute('aria-hidden', String(!open));
    });
    closeEls.forEach(el => el.addEventListener('click', closeDrawer));
    drawer.querySelectorAll('a').forEach(link => link.addEventListener('click', closeDrawer));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDrawer(); });
  }

  const revealItems = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    revealItems.forEach(item => observer.observe(item));
  } else revealItems.forEach(item => item.classList.add('is-visible'));

  const tabs = document.querySelectorAll('[data-gallery-tab]');
  tabs.forEach(tab => tab.addEventListener('click', () => {
    const target = tab.dataset.galleryTab;
    tabs.forEach(item => {
      const active = item === tab;
      item.classList.toggle('is-active', active);
      item.setAttribute('aria-selected', String(active));
    });
    document.querySelectorAll('[data-gallery-panel]').forEach(panel => panel.classList.toggle('is-active', panel.dataset.galleryPanel === target));
  }));

  const lightbox = document.querySelector('.lightbox');
  const lightboxImage = lightbox && lightbox.querySelector('img');
  const lightboxClose = lightbox && lightbox.querySelector('.lightbox-close');
  document.querySelectorAll('[data-lightbox-image]').forEach(item => item.addEventListener('click', () => {
    if (!lightbox || !lightboxImage) return;
    lightboxImage.src = item.dataset.lightboxImage;
    lightboxImage.alt = item.getAttribute('aria-label') || '';
    lightbox.classList.add('is-open');
    lightbox.setAttribute('aria-hidden', 'false');
    body.style.overflow = 'hidden';
    if (lightboxClose) lightboxClose.focus();
  }));
  function closeLightbox() {
    if (!lightbox) return;
    lightbox.classList.remove('is-open');
    lightbox.setAttribute('aria-hidden', 'true');
    body.style.overflow = '';
    if (lightboxImage) lightboxImage.src = '';
  }
  if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
  if (lightbox) lightbox.addEventListener('click', e => { if (e.target === lightbox) closeLightbox(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });

  const whatsapp = document.querySelector('.whatsapp-float');
  let lastY = window.scrollY;
  let ticking = false;
  function handleScroll() {
    const currentY = window.scrollY;
    if (whatsapp) {
      if (currentY > lastY && currentY > 180) whatsapp.classList.add('is-hidden');
      else whatsapp.classList.remove('is-hidden');
    }
    lastY = currentY;
    ticking = false;
  }
  window.addEventListener('scroll', () => {
    if (!ticking) { window.requestAnimationFrame(handleScroll); ticking = true; }
  }, { passive: true });

  // Count-up values are intentionally presentation-only; original text remains if reduced motion is enabled.
  const counters = document.querySelectorAll('[data-count]');
  if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const countObserver = new IntersectionObserver(entries => entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const node = entry.target;
      const end = parseInt(node.dataset.count, 10);
      if (!Number.isFinite(end) || end < 1 || end > 100000) { countObserver.unobserve(node); return; }
      const original = node.textContent;
      const suffix = original.replace(/[0-9,]/g, '');
      const start = performance.now();
      const duration = 1000;
      function frame(now) {
        const progress = Math.min(1, (now - start) / duration);
        node.textContent = Math.round(end * (1 - Math.pow(1 - progress, 3))).toLocaleString() + suffix;
        if (progress < 1) requestAnimationFrame(frame);
      }
      requestAnimationFrame(frame);
      countObserver.unobserve(node);
    }), { threshold: 0.7 });
    counters.forEach(counter => countObserver.observe(counter));
  }
})();
