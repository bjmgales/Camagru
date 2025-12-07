import { getCamAccess } from './permission/permission.js';

const cleanSnapshotDiv = () => {
  const snapshotContainer = document.querySelector('#snapshot-container');
  const snapshotDiv = snapshotContainer.querySelector('div');
  snapshotDiv.innerHTML = '';
};

const onDeletePicture = () => {
  getCamAccess();
  cleanSnapshotDiv();
};
const onKeepPicture = () => {
  getCamAccess();
  cleanSnapshotDiv();
};

const displayPicture = (url) => {
  const video = document.querySelector('#webcam-container');
  const uploadContainer = document.querySelector('#upload-container');
  const snapshotContainer = document.querySelector('#snapshot-container');
  const picture = new Image(video.videoWidth, video.videoHeight);
  picture.src = url;

  uploadContainer.style.display = 'none';
  takePictureBtn.style = 'display: none';
  video.style = 'display: none';
  snapshotContainer.querySelector('div').appendChild(picture);

  snapshotContainer.style.display = 'block';
  snapshotContainer.style.aspectRatio = picture.width / picture.height;
};

const snapshotClick = () => {
  const audio = new Audio('../sounds/picture.mp3');
  audio.play();

  const video = document.querySelector('#video-element');
  const div = video.parentElement;

  const canvas = document.createElement('canvas');
  canvas.width = video.videoWidth;
  canvas.height = video.videoHeight;
  const context = canvas.getContext('2d');
  context.drawImage(video, 0, 0, canvas.width, canvas.height);
  const blob = canvas.toBlob();
  const url = URL.createObjectURL(blob);
  displayPicture(url);
  div.appendChild(canvas);
};

const getImageUrl = () => {
  try {
    const file = event.target.files[0];
    const url = URL.createObjectURL(file);
    displayPicture(url);
    input.value = '';
  } catch (error) {
    console.error(error);
  }
};

const keepPicture = document.querySelector('#keep-picture');
const deletePicture = document.querySelector('#delete-picture');
const input = document.querySelector('#file-input');
const takePictureBtn = document.querySelector('#take-snapshot');
const uploadDiv = document.querySelector('#upload-div');

takePictureBtn.addEventListener('click', snapshotClick);
uploadDiv.addEventListener('click', () => input.click());
input.addEventListener('change', getImageUrl);
keepPicture.addEventListener('click', onKeepPicture);
deletePicture.addEventListener('click', onDeletePicture);
