import { messages } from './const/message.js';
import { apiRequest } from './fetchService/api.js';
import { getSelectedOverlays } from './overlays.js';
import { getCamAccess } from './permission/permission.js';
import { addThumbnail } from './thumbnails.js';
import { setMessage } from './utils.js';

const MAX_UPLOAD_BYTES = 8 * 1024 * 1024;

const webcamContainer = document.querySelector('#webcam-container');
const uploadContainer = document.querySelector('#upload-container');
const snapshotContainer = document.querySelector('#snapshot-container');
const snapshotPreview = document.querySelector('#snapshot-preview');
const overlayPreview = document.querySelector('#overlay-preview');
const saveMessage = document.querySelector('#save-message');
const keepPicture = document.querySelector('#keep-picture');
const deletePicture = document.querySelector('#delete-picture');
const input = document.querySelector('#file-input');
const takePictureBtn = document.querySelector('#take-snapshot');
const uploadAltBtn = document.querySelector('#upload-alt');
const uploadDiv = document.querySelector('#upload-div');
const uploadHint = document.querySelector('#upload-hint');

let pendingImage = null;
let saving = false;

const renderOverlays = (container, overlays) => {
  for (const overlay of overlays) {
    const overlayImage = new Image();
    overlayImage.src = overlay.file_path;
    overlayImage.className = 'absolute inset-0 w-full h-full object-contain pointer-events-none';
    container.appendChild(overlayImage);
  }
};

const renderSnapshot = () => {
  snapshotPreview.textContent = '';
  const picture = new Image();
  picture.src = pendingImage;
  picture.className = 'block w-full';
  snapshotPreview.appendChild(picture);
  renderOverlays(snapshotPreview, getSelectedOverlays());
};

const onOverlaysChanged = (overlays) => {
  const hasOverlay = overlays.length > 0;
  takePictureBtn.disabled = !hasOverlay;
  uploadAltBtn.disabled = !hasOverlay;
  uploadHint.textContent = hasOverlay ? '' : 'Select an overlay first.';
  document.querySelector('#capture-hint').textContent = hasOverlay
    ? ''
    : 'Select one or more overlays to enable capture & upload.';
  overlayPreview.textContent = '';
  renderOverlays(overlayPreview, overlays);
  if (pendingImage) {
    renderSnapshot();
    keepPicture.disabled = !hasOverlay || saving;
  }
};

const backToCapture = () => {
  pendingImage = null;
  keepPicture.disabled = true;
  snapshotPreview.textContent = '';
  setMessage(saveMessage, '');
  snapshotContainer.style.display = 'none';
  getCamAccess();
};

const showPreview = (dataUrl) => {
  pendingImage = dataUrl;
  renderSnapshot();

  webcamContainer.style.display = 'none';
  uploadContainer.style.display = 'none';
  snapshotContainer.style.display = 'flex';
  keepPicture.disabled = false;
};

const snapshotClick = () => {
  if (!getSelectedOverlays().length) return;
  const audio = new Audio('../sounds/picture.mp3');
  audio.play().catch(() => {});

  const video = document.querySelector('#video-element');
  const canvas = document.createElement('canvas');
  canvas.width = video.videoWidth;
  canvas.height = video.videoHeight;
  if (!canvas.width || !canvas.height) return;
  const context = canvas.getContext('2d');
  context.drawImage(video, 0, 0, canvas.width, canvas.height);
  showPreview(canvas.toDataURL('image/png'));
};

const onFileSelected = (event) => {
  const file = event.target.files[0];
  input.value = '';
  if (!file || !getSelectedOverlays().length) return;
  if (!['image/png', 'image/jpeg'].includes(file.type) || file.size > MAX_UPLOAD_BYTES) {
    setMessage(uploadHint, messages.INVALID_IMAGE, 'red');
    return;
  }
  const reader = new FileReader();
  reader.onload = () => showPreview(reader.result);
  reader.readAsDataURL(file);
};

const onKeepPicture = async () => {
  const overlays = getSelectedOverlays();
  if (!pendingImage || !overlays.length || saving) return;
  saving = true;
  keepPicture.disabled = true;
  try {
    const data = await apiRequest('pictures', {
      method: 'POST',
      body: JSON.stringify({ overlay_ids: overlays.map((overlay) => overlay.id), image: pendingImage }),
    });
    addThumbnail(data.picture);
    backToCapture();
  } catch (err) {
    const key = err.details?.['error'];
    setMessage(saveMessage, messages[key] ?? messages.ERROR, 'red');
    keepPicture.disabled = false;
  }
  saving = false;
};

document.addEventListener('overlays-changed', (event) => onOverlaysChanged(event.detail));
takePictureBtn.addEventListener('click', snapshotClick);
uploadDiv.addEventListener('click', () => getSelectedOverlays().length && input.click());
uploadAltBtn.addEventListener('click', () => input.click());
input.addEventListener('change', onFileSelected);
keepPicture.addEventListener('click', onKeepPicture);
deletePicture.addEventListener('click', backToCapture);
