(function () {
  var container = document.querySelector('.success-container');
  var badge = document.querySelector('.success-badge i');

  if (!container) {
    return;
  }

  window.requestAnimationFrame(function () {
    container.classList.add('is-animated');
  });

  if (!badge) {
    return;
  }

  // Subtle repeated pulse to reinforce success state without being distracting.
  window.setTimeout(function () {
    badge.style.animation = 'none';
    window.requestAnimationFrame(function () {
      badge.style.animation = 'scaleIn 0.55s ease';
    });
  }, 520);
})();
