import { apiRequest } from './fetchService/api.js';

const overlayDiv = document.querySelector('#overlay-gallery');

let selectedOverlay = null;

export const getSelectedOverlay = () => selectedOverlay;

const selectOverlay = (overlay, card) => {
  selectedOverlay = overlay;
  overlayDiv.querySelectorAll('div').forEach((elem) => (elem.style.borderColor = 'gray'));
  card.style.borderColor = '#00d67f';
  document.dispatchEvent(new CustomEvent('overlay-selected', { detail: overlay }));
};

export const fetchOverlays = async () => {
  const data = await apiRequest('overlays');

  for (const overlay of data.overlays) {
    const card = document.createElement('div');
    card.classList.add('border-2', 'rounded-lg', 'cursor-pointer', 'shrink-0');

    const image = new Image();
    image.src = overlay.file_path;
    image.style.width = '100%';
    image.style.height = '100%';
    image.style.objectFit = 'contain';
    card.style.width = '180px';
    card.style.height = '100px';
    card.style.backgroundColor = '#1C2132';
    card.style.borderColor = 'gray';
    card.append(image);
    card.addEventListener('click', () => selectOverlay(overlay, card));
    overlayDiv.append(card);
  }
};
