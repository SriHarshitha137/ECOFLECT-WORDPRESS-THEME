(function () {
  'use strict';

  const header = document.querySelector('.site-header');
  const menuButton = document.querySelector('.menu-toggle');
  const navigation = document.querySelector('.primary-navigation');

  function updateHeader() {
    if (header) header.classList.toggle('is-scrolled', window.scrollY > 12);
  }

  function closeMenu() {
    if (!menuButton || !navigation) return;
    menuButton.setAttribute('aria-expanded', 'false');
    menuButton.setAttribute('aria-label', 'Open menu');
    navigation.classList.remove('is-open');
    document.body.classList.remove('menu-open');
  }

  updateHeader();
  window.addEventListener('scroll', updateHeader, { passive: true });

  if (menuButton && navigation) {
    menuButton.addEventListener('click', function () {
      const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
      menuButton.setAttribute('aria-expanded', String(!isOpen));
      menuButton.setAttribute('aria-label', isOpen ? 'Open menu' : 'Close menu');
      navigation.classList.toggle('is-open', !isOpen);
      document.body.classList.toggle('menu-open', !isOpen);
    });

    navigation.addEventListener('click', function (event) {
      if (event.target.closest('a')) closeMenu();
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeMenu();
        menuButton.focus();
      }
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth >= 960) closeMenu();
    });
  }

  document.querySelectorAll('.filter-button').forEach(function (button) {
    button.addEventListener('click', function () {
      const filter = button.dataset.filter;
      const cards = document.querySelectorAll('.filterable-product');
      let visibleCount = 0;

      document.querySelectorAll('.filter-button').forEach(function (item) {
        const active = item === button;
        item.classList.toggle('is-active', active);
        item.setAttribute('aria-pressed', String(active));
      });

      cards.forEach(function (card) {
        const show = filter === 'all' || card.dataset.category === filter;
        card.hidden = !show;
        if (show) visibleCount += 1;
      });

      const emptyState = document.querySelector('.filter-empty');
      if (emptyState) emptyState.hidden = visibleCount !== 0;
    });
  });

  const contactForm = document.querySelector('#ecoflect-contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', function (event) {
      const requiredFields = contactForm.querySelectorAll('[required]');
      let isValid = true;
      let firstInvalid = null;

      requiredFields.forEach(function (field) {
        const wrapper = field.closest('.field');
        const error = wrapper ? wrapper.querySelector('.field-error') : null;
        let message = '';

        if (!field.value.trim()) {
          message = 'This field is required.';
        } else if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value.trim())) {
          message = 'Please enter a valid email address.';
        }

        if (wrapper) wrapper.classList.toggle('has-error', Boolean(message));
        field.setAttribute('aria-invalid', String(Boolean(message)));
        if (error) error.textContent = message;

        if (message) {
          isValid = false;
          if (!firstInvalid) firstInvalid = field;
        }
      });

      if (!isValid) {
        event.preventDefault();
        firstInvalid.focus();
      }
    });

    contactForm.querySelectorAll('input, textarea').forEach(function (field) {
      field.addEventListener('input', function () {
        const wrapper = field.closest('.field');
        const error = wrapper ? wrapper.querySelector('.field-error') : null;
        if (wrapper) wrapper.classList.remove('has-error');
        field.removeAttribute('aria-invalid');
        if (error) error.textContent = '';
      });
    });
  }

  document.querySelectorAll('a[href^="#"]:not([href="#"])').forEach(function (link) {
    link.addEventListener('click', function (event) {
      const target = document.querySelector(link.hash);
      if (!target) return;
      event.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      history.pushState(null, '', link.hash);
    });
  });

  document.querySelectorAll('[data-auto-dismiss]').forEach(function (notice) {
    window.setTimeout(function () {
      notice.style.transition = 'opacity 300ms ease';
      notice.style.opacity = '0';
      window.setTimeout(function () { notice.remove(); }, 300);
    }, 6000);
  });
}());
