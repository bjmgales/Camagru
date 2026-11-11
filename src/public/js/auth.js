import { PASSWORD_REGEXP, SUCCESS, USERNAME_REGEXP } from './const/const.js';
import { messages } from './const/message.js';
import { apiRequest, fetchMe } from './fetchService/api.js';
import { setMessage } from './utils.js';

const params = new URLSearchParams(window.location.search);

const login = async () => {
  const { userID, password, messageSpan } = loginCredentials;
  try {
    const data = await apiRequest('login', {
      method: 'POST',
      body: JSON.stringify({ id: userID.value, password: password.value }),
    });
    if (data[SUCCESS]) window.location.href = '/home';
  } catch (err) {
    const key = err.details?.['error'];
    setMessage(messageSpan, messages[key] ?? messages.ERROR, 'red');
  }
};

const signUp = async () => {
  const { email, password, messageSpan, username, confirmPassword } = signupCredentials;
  if (password?.value != confirmPassword?.value) {
    setMessage(messageSpan, messages['PASSWORD_MISMATCH'], 'red');
    return;
  }
  if (!USERNAME_REGEXP.test(username.value)) {
    setMessage(messageSpan, messages.USERNAME_INVALID, 'red');
    return;
  }
  if (!PASSWORD_REGEXP.test(password.value)) {
    setMessage(messageSpan, messages.PASSWORD_INVALID, 'red');
    return;
  }

  try {
    const data = await apiRequest('signup', {
      method: 'POST',
      body: JSON.stringify({ email: email.value, username: username.value, password: password.value }),
    });
    setMessage(messageSpan, messages[data['message']] + ' ' + email.value, 'green');
  } catch (err) {
    const key = err.details?.['error'];
    setMessage(messageSpan, messages[key] ?? messages.ERROR, 'red');
  }
};

const forgotPassword = async () => {
  const { email, messageSpan } = forgotCredentials;
  try {
    const data = await apiRequest('password-forgot', {
      method: 'POST',
      body: JSON.stringify({ email: email.value }),
    });
    setMessage(messageSpan, messages[data['message']], 'green');
  } catch (err) {
    const key = err.details?.['error'];
    setMessage(messageSpan, messages[key] ?? messages.ERROR, 'red');
  }
};

const loginCredentials = {
  userID: document.querySelector('#loginForm .userId'),
  password: document.querySelector('#loginForm .password'),
  submit: document.querySelector('#loginForm'),
  messageSpan: document.querySelector('#loginForm .message'),
};
const signupCredentials = {
  email: document.querySelector('#signupForm .mail'),
  username: document.querySelector('#signupForm .username'),
  password: document.querySelector('#signupForm .password'),
  confirmPassword: document.querySelector('#signupForm .confirmPassword'),
  submit: document.querySelector('#signupForm'),
  messageSpan: document.querySelector('#signupForm .message'),
};
const forgotCredentials = {
  email: document.querySelector('#forgotForm .mail'),
  submit: document.querySelector('#forgotForm'),
  messageSpan: document.querySelector('#forgotForm .message'),
};

loginCredentials.submit?.addEventListener('submit', (e) => {
  e.preventDefault();
  login();
});

signupCredentials.submit?.addEventListener('submit', (e) => {
  e.preventDefault();
  signUp();
});

forgotCredentials.submit?.addEventListener('submit', (e) => {
  e.preventDefault();
  forgotPassword();
});

document.querySelector('#forgotToggle')?.addEventListener('click', () => {
  document.querySelector('#forgotWrap').classList.toggle('hidden');
});

const showGlobalMessage = () => {
  const globalMessage = document.querySelector('#global-message');
  const verification = params.get('verification');
  if (verification === 'success') setMessage(globalMessage, messages.VERIFICATION_SUCCESS, 'green');
  else if (verification === 'failure') setMessage(globalMessage, messages.VERIFICATION_FAILURE, 'red');
  else if (params.get('reset') === 'success') setMessage(globalMessage, messages.RESET_SUCCESS, 'green');
  else if (params.has('not-connected')) setMessage(globalMessage, messages.LOGIN_REQUIRED, 'orange');
};

const redirectIfLogged = async () => {
  try {
    await fetchMe();
    window.location.replace('/home');
  } catch {
    showGlobalMessage();
  }
};

redirectIfLogged();
