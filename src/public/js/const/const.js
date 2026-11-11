export const NOT_CONNECTED = 'not-connected';
export const USERNAME = 'username';
export const EMAIL = 'email';
export const SUCCESS = 'success';
export const AUTHENTICATED = 'authenticated';

// Mirrors of the server-side rules (src/config/config.php).
export const PASSWORD_REGEXP = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\w\s])(?!.*\s).{8,72}$/;
export const USERNAME_REGEXP = /^[A-Za-z0-9](?:[A-Za-z0-9_]{0,20}[A-Za-z0-9])$/;
