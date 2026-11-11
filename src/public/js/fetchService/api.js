import { AUTHENTICATED } from '../const/const.js';

let csrfToken = null;

const getCsrf = async () => {
  if (csrfToken) return csrfToken;
  const response = await fetch('/api/csrf', { credentials: 'include' });
  const data = await response.json();
  csrfToken = data.csrf;
  return csrfToken;
};

export async function apiRequest(endpoint, options = {}) {
  const method = (options.method ?? 'GET').toUpperCase();
  const headers = { 'Content-Type': 'application/json', ...(options.headers ?? {}) };
  if (method !== 'GET') headers['X-CSRF-Token'] = await getCsrf();

  const response = await fetch(`/api/${endpoint}`, {
    credentials: 'include',
    ...options,
    headers,
  });

  const data = await response.json();
  // Client errors come back as 200 + { error, status } (see error_response in utils.php).
  if (!response.ok || data.error) {
    const err = new Error(`API error: ${data.status ?? response.status}`);
    err.details = data;
    throw err;
  }
  return data;
}

export const checkUser = async () => {
  try {
    await fetchMe();
    if (window.location.pathname === '/') window.location.replace('/home');
    return true;
  } catch {
    window.location.replace('/login?not-connected=true');
    return false;
  }
};

export const fetchMe = async () => {
  const data = await apiRequest('me');
  if (!data[AUTHENTICATED]) throw new Error('not authenticated');
  return data;
};
