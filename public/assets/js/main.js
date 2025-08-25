// Tiny enhancement: instant search filter (keyboard-friendly, no SPA)
(function () {
  // Search instant filter
  const form = document.querySelector('form[data-enhance="filter"]');
  if (form) {
    const input = form.querySelector('input[name="q"]');
    const list = document.getElementById('search-results');
    if (input && list) {
      input.addEventListener('input', () => {
        const q = input.value.trim().toLowerCase();
        list.querySelectorAll('[data-filter-text]').forEach(item => {
          const hay = item.getAttribute('data-filter-text') || '';
          item.style.display = hay.includes(q) ? '' : 'none';
        });
      });
    }
  }
})();
