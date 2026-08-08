document.addEventListener('DOMContentLoaded', () => {
  // Cierra las alertas de éxito/error automáticamente después de unos segundos
  document.querySelectorAll('.alert').forEach((alert) => {
    setTimeout(() => {
      alert.style.transition = 'opacity .4s ease';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 400);
    }, 5000);
  });
});
