export const fillInnerHtml = (element, text, color) => {
  element.textContent = text;
  if (color) element.style.color = color;
};

// User-provided values must never be injected as HTML: textContent only.
export const setMessage = fillInnerHtml;

export const createElem = (tag, className, textContent) => {
  const elem = document.createElement(tag);
  if (className) elem.className = className;
  if (textContent !== undefined) elem.textContent = textContent;
  return elem;
};
