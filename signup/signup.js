const togglePassword = document.querySelector('#togglePassword');
const passwordInput = document.querySelector('#Password');

if (togglePassword && passwordInput) {
  togglePassword.addEventListener('click', () => {
    const isPassword = passwordInput.getAttribute('type') === 'password';
    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
    togglePassword.classList.toggle('bxs-lock-alt', !isPassword);
    togglePassword.classList.toggle('bxs-lock-open-alt', isPassword);
  });
}

const toggleConfirm = document.querySelector('#toggleConfirmPassword');
const confirmInput = document.querySelector('#ConfirmPassword');

if (toggleConfirm && confirmInput) {
  toggleConfirm.addEventListener('click', () => {
    const isPassword = confirmInput.getAttribute('type') === 'password';
    confirmInput.setAttribute('type', isPassword ? 'text' : 'password');
    toggleConfirm.classList.toggle('bxs-lock-alt', !isPassword);
    toggleConfirm.classList.toggle('bxs-lock-open-alt', isPassword);
  });
}
