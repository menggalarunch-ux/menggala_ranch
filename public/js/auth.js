document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-toggle-target]').forEach((button) => {
    button.addEventListener('click', () => togglePasswordVisibility(button));
  });
});

function togglePasswordVisibility(button) {
  const targetId = button.getAttribute('data-toggle-target');
  if (!targetId) {
    return;
  }

  const input = document.getElementById(targetId);
  if (!input) {
    return;
  }

  const isPassword = input.type === 'password';
  input.type = isPassword ? 'text' : 'password';

  const openIcon = button.querySelector('.toggle-eye-open');
  const closedIcon = button.querySelector('.toggle-eye-closed');

  if (openIcon && closedIcon) {
    openIcon.classList.toggle('hidden', !isPassword);
    closedIcon.classList.toggle('hidden', isPassword);
  }
}

