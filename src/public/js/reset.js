import { messages } from './const/message.js';
import { apiRequest } from './fetchService/api.js';
import { setMessage } from './utils.js';

const form = document.querySelector('#resetForm');
const password = form.querySelector('.password');
const confirmPassword = form.querySelector('.confirmPassword');
const messageSpan = form.querySelector('.message');
const token = new URLSearchParams(window.location.search).get('token');

if (!token) window.location.replace('/login');

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  if (password.value !== confirmPassword.value) {
    setMessage(messageSpan, messages.PASSWORD_MISMATCH, 'red');
    return;
  }
  try {
    await apiRequest('password-reset', {
      method: 'POST',
      body: JSON.stringify({ token, password: password.value }),
    });
    window.location.href = '/login?reset=success';
  } catch (err) {
    const key = err.details?.['error'];
    setMessage(messageSpan, messages[key] ?? messages.ERROR, 'red');
  }
});
