document.addEventListener('DOMContentLoaded', function() {
    console.log('script.js loaded');
    // small test: show a non-intrusive message
    const el = document.getElementById('js-test');
    if (el) el.textContent = 'JavaScript loaded and working ✅';
  });