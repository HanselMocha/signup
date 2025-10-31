const passwordInput = document.getElementById('password');
const togglePassword = document.getElementById('togglePassword');

if (passwordInput && togglePassword) {
  togglePassword.addEventListener('click', () => {
    const type = passwordInput.type === 'password' ? 'text' : 'password';
    passwordInput.type = type;


    togglePassword.classList.toggle('bxs-lock-alt');
    togglePassword.classList.toggle('bxs-lock-open-alt');
  });
}
