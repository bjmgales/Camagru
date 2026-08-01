import { USERNAME } from './const/const.js';
import { fetchMe } from './fetchService/api.js';
import { fetchOverlays } from './overlays.js';
import { getCamAccess } from './permission/permission.js';
import { loadThumbnails } from './thumbnails.js';
import { setMessage } from './utils.js';

const welcomeUser = async () => {
  try {
    const userData = await fetchMe();
    const usernameSpan = document.querySelector('#username-span');
    setMessage(usernameSpan, `${userData[USERNAME]}`);
    getCamAccess();
    fetchOverlays();
    loadThumbnails();
  } catch {
    window.location.replace('/login?not-connected=true');
  }
};

const galleryBtn = document.querySelector('.galleryBtn');
galleryBtn.addEventListener('click', () => {
  window.location.href = '/gallery';
});

welcomeUser();
