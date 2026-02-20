// script.js - client-side validation + show/hide password

document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('login-form');
  const username = document.getElementById('username');
  const password = document.getElementById('password');

  const usernameError = document.getElementById('username-error');
  const passwordError = document.getElementById('password-error');
  const serverError = document.getElementById('server-error');

  // eye toggle
  const togglePasswordBtn = document.getElementById('togglePassword');
  togglePasswordBtn.addEventListener('click', () => {
    const shown = password.type === 'text';
    password.type = shown ? 'password' : 'text';
    togglePasswordBtn.classList.toggle('active', !shown);
    togglePasswordBtn.setAttribute('aria-label', shown ? 'Show password' : 'Hide password');
  });

  function validateUsername() {
    const val = username.value.trim();
    if (!val) {
      usernameError.textContent = 'Username is required.';
      return false;
    }
    if (/\s/.test(val)) {
      usernameError.textContent = 'No spaces allowed in username.';
      return false;
    }
    usernameError.textContent = '';
    return true;
  }

  function validatePassword() {
    const val = password.value;
    const errors = [];
    if (val.length < 8) errors.push('at least 8 characters');
    if (!/[A-Z]/.test(val)) errors.push('one uppercase letter');
    if (!/[a-z]/.test(val)) errors.push('one lowercase letter');
    if (!/[0-9]/.test(val)) errors.push('one number');
    // optional: symbol requirement
    // if (!/[^A-Za-z0-9]/.test(val)) errors.push('one special character');

    if (errors.length) {
      passwordError.textContent = 'Password must contain: ' + errors.join(', ') + '.';
      return false;
    }
    passwordError.textContent = '';
    return true;
  }

  username.addEventListener('input', validateUsername);
  password.addEventListener('input', validatePassword);

  form.addEventListener('submit', (e) => {
    serverError.textContent = '';
    // client-side validation before submit
    const okU = validateUsername();
    const okP = validatePassword();
    if (!okU || !okP) {
      e.preventDefault();
      return;
    }
    // Optionally you could perform async fetch here for AJAX login.
    // For now, allow form to submit to login.php (server-side will validate too).
  });

});
