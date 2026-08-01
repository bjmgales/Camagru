import { apiRequest } from './fetchService/api.js';

const thumbnailsDiv = document.querySelector('#thumbnails');

const buildThumbnail = (picture) => {
  const card = document.createElement('div');
  card.className = 'relative border-2 rounded-lg shrink-0';
  card.style.borderColor = 'gray';

  const image = new Image();
  image.src = picture.file_path;
  image.className = 'w-full rounded-md';
  card.append(image);

  const deleteBtn = document.createElement('button');
  deleteBtn.className = 'absolute top-1 right-1 hover:opacity-70';
  deleteBtn.title = 'Delete this picture';
  const cross = new Image();
  cross.src = './img/cross.svg';
  cross.className = 'w-[22px]';
  deleteBtn.append(cross);
  deleteBtn.addEventListener('click', async () => {
    try {
      await apiRequest('pictures', { method: 'DELETE', body: JSON.stringify({ id: picture.id }) });
      card.remove();
    } catch {
      /* picture already gone or not ours: nothing to update */
    }
  });
  card.append(deleteBtn);

  return card;
};

export const addThumbnail = (picture) => {
  thumbnailsDiv.prepend(buildThumbnail(picture));
};

export const loadThumbnails = async () => {
  const data = await apiRequest('pictures');
  thumbnailsDiv.textContent = '';
  for (const picture of data.pictures) {
    thumbnailsDiv.append(buildThumbnail(picture));
  }
};
