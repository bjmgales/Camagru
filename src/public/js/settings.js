import { PASSWORD_REGEXP, USERNAME_REGEXP } from './const/const.js';
import { messages } from './const/message.js';
import { apiRequest } from './fetchService/api.js';
import { setMessage } from './utils.js';

const profile = {
  form: document.querySelector('#profileForm'),
  username: document.querySelector('#profileForm .username'),
  email: document.querySelector('#profileForm .mail'),
  notify: document.querySelector('#profileForm .notify'),
  messageSpan: document.querySelector('#profileForm .message'),
};

const password = {
  form: document.querySelector('#passwordForm'),
  current: document.querySelector('#passwordForm .currentPassword'),
  next: document.querySelector('#passwordForm .password'),
  confirm: document.querySelector('#passwordForm .confirmPassword'),
  messageSpan: document.querySelector('#passwordForm .message'),
};

const loadSettings = async () => {
  try {
    const data = await apiRequest('settings');
    profile.username.value = data.username;
    profile.email.value = data.email;
    profile.notify.checked = data.notify_on_comment;
    setMessage(document.querySelector('#username-span'), data.username);
  } catch {
    window.location.replace('/login?not-connected=true');
  }
};

profile.form.addEventListener('submit', async (e) => {
  e.preventDefault();
  if (!USERNAME_REGEXP.test(profile.username.value)) {
    setMessage(profile.messageSpan, messages.USERNAME_INVALID, 'red');
    return;
  }
  try {
    const data = await apiRequest('settings', {
      method: 'POST',
      body: JSON.stringify({
        username: profile.username.value,
        email: profile.email.value,
        notify_on_comment: profile.notify.checked,
      }),
    });
    setMessage(profile.messageSpan, messages.SETTINGS_SAVED, 'green');
    setMessage(document.querySelector('#username-span'), data.username);
  } catch (err) {
    const key = err.details?.['error'];
    setMessage(profile.messageSpan, messages[key] ?? messages.ERROR, 'red');
  }
});

password.form.addEventListener('submit', async (e) => {
  e.preventDefault();
  if (password.next.value !== password.confirm.value) {
    setMessage(password.messageSpan, messages.PASSWORD_MISMATCH, 'red');
    return;
  }
  if (!PASSWORD_REGEXP.test(password.next.value)) {
    setMessage(password.messageSpan, messages.PASSWORD_INVALID, 'red');
    return;
  }
  try {
    await apiRequest('settings', {
      method: 'POST',
      body: JSON.stringify({
        current_password: password.current.value,
        password: password.next.value,
      }),
    });
    setMessage(password.messageSpan, messages.SETTINGS_SAVED, 'green');
    password.form.reset();
  } catch (err) {
    const key = err.details?.['error'];
    setMessage(password.messageSpan, messages[key] ?? messages.ERROR, 'red');
  }
});

document.querySelector('.cameraBtn').addEventListener('click', () => (window.location.href = '/home'));
document.querySelector('.galleryBtn').addEventListener('click', () => (window.location.href = '/gallery'));

loadSettings();
