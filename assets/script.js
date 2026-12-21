// Prevent accidental double submission; form validation is handled by the server.
document.querySelectorAll('form').forEach((form) => {
  form.addEventListener('submit', () => {
    const button = form.querySelector('button[type="submit"]');
    if (button) button.disabled = true;
  });
});
window.addEventListener('pageshow', () => {
  document.querySelectorAll('button[type="submit"]').forEach((button) => {
    button.disabled = false;
  });
});
