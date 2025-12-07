export const getCamAccess = async () => {
  const video = document.querySelector('#video-element');
  const snapshotContainer = document.querySelector('#snapshot-container');
  snapshotContainer.style.display = 'none';

  if (navigator.mediaDevices.getUserMedia) {
    navigator.mediaDevices
      .getUserMedia({ video: true })
      .then((stream) => {
        video.srcObject = stream;
        document.querySelector('#webcam-container').style.display = 'flex';
      })
      .catch(() => {
        document.querySelector('#upload-container').style.display = 'flex';
      });
  }
};
