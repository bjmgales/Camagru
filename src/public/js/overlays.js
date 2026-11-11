import { apiRequest } from './fetchService/api.js';

const overlayDiv = document.querySelector('#overlay-gallery');

// Overlays are stacked in the order they were picked.
let selectedOverlays = [];

export const getSelectedOverlays = () => selectedOverlays;

const toggleOverlay = (overlay, card) => {
  const alreadySelected = selectedOverlays.some((elem) => elem.id === overlay.id);
  selectedOverlays = alreadySelected
    ? selectedOverlays.filter((elem) => elem.id !== overlay.id)
    : [...selectedOverlays, overlay];
  card.style.borderColor = alreadySelected ? 'gray' : '#00d67f';
  document.dispatchEvent(new CustomEvent('overlays-changed', { detail: selectedOverlays }));
};

export const fetchOverlays = async () => {
  const data = await apiRequest('overlays');

  for (const overlay of data.overlays) {
    const card = document.createElement('div');
    card.classList.add('border-2', 'rounded-lg', 'cursor-pointer', 'shrink-0');
    card.title = 'Click to add / remove this overlay';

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
    card.addEventListener('click', () => toggleOverlay(overlay, card));
    overlayDiv.append(card);
  }
};
