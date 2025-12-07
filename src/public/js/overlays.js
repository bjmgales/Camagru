const overlayDiv = document.querySelector('#overlay-gallery');

export const fetchOverlays = () => {
  const paths = [
    '/uploads/overlays/defaults/elie.png',
    '/uploads/overlays/defaults/manu.png',
    '/uploads/overlays/defaults/franck.png',
    '/uploads/overlays/defaults/test.svg',
  ];

  for (let path of paths) {
    const div = document.createElement('div');
    div.classList.add('border-2');
    div.classList.add('rounded-lg');

    const image = new Image();
    image.src = path;
    image.style.width = '100%';
    image.style.height = '100%';
    image.style.objectFit = 'contain';
    div.style.width = '180px';
    div.style.height = '100px';
    div.style.aspectRatio = '16 / 9';
    div.style.backgroundColor = '#1C2132';
    div.style.borderColor = 'gray';
    div.append(image);
    overlayDiv.append(div);
  }
};

const ITEM_WIDTH = 180;
const GAP = 12;

const recalculateWidth = () => {
  if (!overlayDiv) return;

  const itemCount = overlayDiv.children.length;
  console.log(itemCount);
  if (itemCount === 0) return;

  overlayDiv.style.maxWidth = 'none';
  const currentWidth = overlayDiv.clientWidth;

  const maxItems = Math.floor((currentWidth + GAP) / (ITEM_WIDTH + GAP));
  const requiredWidth = maxItems * (ITEM_WIDTH + GAP) - GAP;
  overlayDiv.style.maxWidth = `${requiredWidth}px`;

  console.log({ itemCount, columns: maxItems, requiredWidth, currentWidth });
};

window.addEventListener('resize', recalculateWidth);
window.addEventListener('load', recalculateWidth);
