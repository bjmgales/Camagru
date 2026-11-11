import { USERNAME } from './const/const.js';
import { messages } from './const/message.js';
import { apiRequest, fetchMe } from './fetchService/api.js';
import { createElem, setMessage } from './utils.js';

const grid = document.querySelector('#gallery-grid');
const emptyState = document.querySelector('#gallery-empty');
const prevBtn = document.querySelector('#prev-page');
const nextBtn = document.querySelector('#next-page');
const pageIndicator = document.querySelector('#page-indicator');

let currentPage = Number(new URLSearchParams(window.location.search).get('page')) || 1;
let totalPages = 1;
let authenticated = false;

const formatDate = (sqlDate) => {
  const date = new Date(sqlDate.replace(' ', 'T'));
  return isNaN(date) ? sqlDate : date.toLocaleString();
};

const buildComment = (comment) => {
  const row = createElem('div', 'text-sm break-words');
  row.append(createElem('span', 'font-bold', comment.username + ' '));
  row.append(createElem('span', 'text-gray-300', comment.content));
  return row;
};

const buildLikeButton = (image) => {
  const likeBtn = createElem('button', 'flex items-center gap-1 hover:opacity-75');
  const heart = createElem('span', '', image.liked ? '❤️' : '🤍');
  const count = createElem('span', 'text-sm', String(image.likes));
  likeBtn.append(heart, count);
  likeBtn.title = authenticated ? 'Like / unlike' : 'Login to like pictures';

  likeBtn.addEventListener('click', async () => {
    if (!authenticated) {
      window.location.href = '/login';
      return;
    }
    try {
      const data = await apiRequest('like', { method: 'POST', body: JSON.stringify({ image_id: image.id }) });
      heart.textContent = data.liked ? '❤️' : '🤍';
      count.textContent = String(data.likes);
    } catch {
      /* image removed meanwhile: refresh the page list */
      loadGallery();
    }
  });
  return likeBtn;
};

const buildCommentForm = (image, commentsList) => {
  const form = createElem('form', 'flex gap-2 items-start mt-2');
  const textarea = document.createElement('textarea');
  textarea.required = true;
  textarea.maxLength = 500;
  textarea.rows = 1;
  textarea.placeholder = authenticated ? 'Add a comment…' : 'Login to comment';
  textarea.disabled = !authenticated;
  textarea.className = 'flex-1 bg-gray-800 rounded-md p-2 text-sm text-white border border-gray-600';
  const submit = createElem('button', 'gradient-btn-theme');
  submit.append(createElem('span', '', 'send'));
  submit.disabled = !authenticated;
  const errorSpan = createElem('span', 'text-xs');
  form.append(textarea, submit);

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!authenticated) {
      window.location.href = '/login';
      return;
    }
    try {
      const data = await apiRequest('comment', {
        method: 'POST',
        body: JSON.stringify({ image_id: image.id, content: textarea.value }),
      });
      commentsList.append(buildComment(data.comment));
      commentsList.scrollTop = commentsList.scrollHeight;
      textarea.value = '';
      setMessage(errorSpan, '');
    } catch (err) {
      const key = err.details?.['error'];
      setMessage(errorSpan, messages[key] ?? messages.ERROR, 'red');
    }
  });
  return { form, errorSpan };
};

const buildCard = (image) => {
  const card = createElem('div', 'bordered h-fit');
  const inner = createElem('div', 'flex flex-col gap-2');

  const picture = new Image();
  picture.src = image.file_path;
  picture.className = 'w-full rounded-md';
  picture.loading = 'lazy';
  inner.append(picture);

  const infoRow = createElem('div', 'flex justify-between items-center');
  const author = createElem('div', 'flex flex-col');
  author.append(createElem('span', 'font-bold text-sm', image.username));
  author.append(createElem('span', 'text-xs text-gray-400', formatDate(image.created_at)));
  infoRow.append(author, buildLikeButton(image));
  inner.append(infoRow);

  const commentsList = createElem('div', 'flex flex-col gap-1 max-h-28 overflow-y-auto');
  for (const comment of image.comments) commentsList.append(buildComment(comment));
  inner.append(commentsList);

  const { form, errorSpan } = buildCommentForm(image, commentsList);
  inner.append(form, errorSpan);

  card.append(inner);
  return card;
};

const loadGallery = async () => {
  const data = await apiRequest(`gallery?page=${currentPage}`);
  authenticated = data.authenticated;
  currentPage = data.page;
  totalPages = data.total_pages;

  grid.textContent = '';
  for (const image of data.images) grid.append(buildCard(image));

  emptyState.style.display = data.images.length ? 'none' : 'flex';
  pageIndicator.textContent = `page ${currentPage} / ${totalPages}`;
  prevBtn.disabled = currentPage <= 1;
  nextBtn.disabled = currentPage >= totalPages;
};

const changePage = (delta) => {
  currentPage = Math.min(Math.max(1, currentPage + delta), totalPages);
  const url = new URL(window.location);
  url.searchParams.set('page', currentPage);
  window.history.replaceState({}, '', url);
  loadGallery();
};

prevBtn.addEventListener('click', () => changePage(-1));
nextBtn.addEventListener('click', () => changePage(1));

document.querySelector('.cameraBtn').addEventListener('click', () => {
  window.location.href = '/home';
});

const setupHeader = async () => {
  try {
    const userData = await fetchMe();
    setMessage(document.querySelector('#username-span'), userData[USERNAME]);
    const logoutButton = document.querySelector('.logoutButton');
    logoutButton.style.display = '';
    logoutButton.addEventListener('click', async () => {
      await apiRequest('logout', { method: 'POST' });
      window.location.reload();
    });
  } catch {
    document.querySelector('#login-link').style.display = '';
  }
};

setupHeader();
loadGallery();
