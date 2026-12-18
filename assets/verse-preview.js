/** Local lazy previews. Normal links remain the progressive-enhancement fallback. */
(/** Install one progressively enhanced same-site preview controller. @returns {void} */ function () {
 'use strict';
 const config = window.dailyScriptureVersePreview;
 if (!config || window.dailyScripturePreviewReady) return;
 window.dailyScripturePreviewReady = true;
 const cache = new Map();
 let active = null, panel = null, closeTimer, sequence = 0, restoring = false;
 /** Close the preview and optionally restore its triggering link's focus. @param {boolean} restore Return focus. @returns {void} */
 function close(restore) {
  const previous = active; sequence++;
  if (panel) panel.remove();
  if (previous) { delete previous.dataset.dsTouchOpen; previous.setAttribute('aria-expanded', 'false'); previous.removeAttribute('aria-controls'); }
  active = panel = null;
  if (restore && previous && previous.isConnected) { restoring = true; previous.focus(); restoring = false; }
 }
 /** Position a fixed panel without moving the surrounding page. @returns {void} */
 function position() {
  if (!panel || !active) return;
  const rect = active.getBoundingClientRect();
  panel.style.left = Math.max(8, Math.min(rect.left, innerWidth - panel.offsetWidth - 8)) + 'px';
  const below = innerHeight - rect.bottom - 16, above = rect.top - 16;
  const placeBelow = below >= Math.min(panel.scrollHeight, 420) || below >= above;
  panel.style.maxHeight = Math.max(120, Math.min(innerHeight - 16, placeBelow ? below : above)) + 'px';
  panel.style.top = Math.max(8, placeBelow ? rect.bottom + 8 : rect.top - panel.offsetHeight - 8) + 'px';
 }
 /** Create text-only content. @param {string} tag HTML tag. @param {string} text Plain text. @returns {HTMLElement} Safe node. */
 function node(tag, text) { const item = document.createElement(tag); item.textContent = text; return item; }
 /** Open one local excerpt; coalesce repeated requests, and ignore stale responses. @param {HTMLAnchorElement} link Trigger. @param {boolean} focus Move keyboard focus into preview. @returns {void} */
 function open(link, focus) {
  clearTimeout(closeTimer);
  if (active === link) { if (focus) panel.querySelector('button').focus(); return; }
  close(false); active = link;
  const id = ++sequence;
  panel = document.createElement('section'); panel.className = 'ds-verse-preview'; panel.id = 'ds-verse-preview';
  panel.setAttribute('role', 'dialog'); panel.setAttribute('aria-label', link.dataset.dsReference);
  const button = node('button', config.close); button.type = 'button'; button.className = 'ds-verse-preview__close';
  button.addEventListener('click', /** Close and restore the trigger after an explicit button action. @returns {void} */ () => close(true)); panel.append(button);
  const content = node('div', config.loading); content.setAttribute('role', 'status'); panel.append(content);
  const destination = node('a', config.open); destination.href = link.href; panel.append(destination);
  panel.addEventListener('pointerenter', /** Keep the preview open while its surface is used. @returns {void} */ () => clearTimeout(closeTimer));
  panel.addEventListener('pointerleave', leave);
  panel.addEventListener('focusin', /** Keep the preview open while its surface is used. @returns {void} */ () => clearTimeout(closeTimer));
  panel.addEventListener('focusout', leave);
  document.body.append(panel); link.setAttribute('aria-expanded', 'true'); link.setAttribute('aria-controls', panel.id);
  position(); if (focus) button.focus();
  const key = link.dataset.dsEdition + ':' + link.dataset.dsReference;
  if (!cache.has(key)) {
   const url = new URL(config.url, location.href);
   // The endpoint is always on this website, including non-pretty REST URLs.
   if (url.origin !== location.origin) { content.textContent = config.failed; return; }
   url.searchParams.set('reference', link.dataset.dsReference); url.searchParams.set('edition', link.dataset.dsEdition);
   if (cache.size >= 60) cache.delete(cache.keys().next().value);
   cache.set(key, fetch(url, {credentials: 'omit', referrerPolicy: 'no-referrer'}).then(/** Reject unavailable excerpts before decoding. @param {Response} response Same-site endpoint response. @returns {Promise<Object>} Decoded excerpt. */ response => {
    if (!response.ok) throw new Error('unavailable'); return response.json();
   }).catch(/** Allow retries after a failed request. @param {Error} error Fetch or response error. @returns {never} Propagates rejection to the visible status. */ error => { cache.delete(key); throw error; }));
  }
  cache.get(key).then(/** Fill only the still-active preview with safe text and fixed source credits. @param {Object} data Bounded server excerpt. @returns {void} */ data => {
   if (id !== sequence || active !== link) return;
   content.replaceChildren(node('strong', data.reference + ' · ' + data.edition));
   const quote = document.createElement('blockquote'); quote.lang = data.language;
   Object.entries(data.verses).forEach(/** Append a plain-text verse. @param {Array} entry Verse number and unchanged text. @returns {void} */ ([number, text]) => quote.append(node('p', number + ' ' + text)));
   content.append(quote);
   if (data.truncated) content.append(node('p', config.more));
   // Credits come only from the same-site endpoint's wp_kses_post-filtered fixed edition metadata.
   const credits = document.createElement('div'); credits.className = 'ds-verse-preview__credits'; credits.innerHTML = data.credits; content.append(credits);
   position();
  }).catch(/** Keep the normal link usable when local preview data is missing. @returns {void} */ () => { if (id === sequence && active === link) { content.textContent = config.failed; position(); } });
 }
 /** Keep a preview open while pointer or keyboard focus is on either surface. @returns {void} */
 function leave() { clearTimeout(closeTimer); closeTimer = setTimeout(/** Close only after pointer and keyboard focus have left both surfaces. @returns {void} */ () => { if (panel && !panel.matches(':hover') && !panel.contains(document.activeElement) && active !== document.activeElement && !active.matches(':hover')) close(false); }, 220); }
 document.addEventListener('pointerover', /** Handle an eligible reference interaction without changing ordinary link behavior. @param {Event} event Pointer, focus, click or key event. @returns {void} */ event => { const link = event.target.closest('a[data-ds-preview]'); if (link && event.pointerType !== 'touch') open(link, false); });
 document.addEventListener('pointerout', /** Handle an eligible reference interaction without changing ordinary link behavior. @param {Event} event Pointer, focus, click or key event. @returns {void} */ event => { if (event.target.closest('a[data-ds-preview]')) leave(); });
 document.addEventListener('focusin', /** Handle an eligible reference interaction without changing ordinary link behavior. @param {Event} event Pointer, focus, click or key event. @returns {void} */ event => { const link = event.target.closest('a[data-ds-preview]'); if (link && !restoring) open(link, false); });
 document.addEventListener('focusout', /** Handle an eligible reference interaction without changing ordinary link behavior. @param {Event} event Pointer, focus, click or key event. @returns {void} */ event => { if (event.target.closest('a[data-ds-preview]')) leave(); });
 let touchTarget = null;
 document.addEventListener('pointerdown', /** Handle an eligible reference interaction without changing ordinary link behavior. @param {Event} event Pointer, focus, click or key event. @returns {void} */ event => { touchTarget = event.pointerType === 'touch' ? event.target.closest('a[data-ds-preview]') : null; }, true);
 document.addEventListener('click', /** Handle an eligible reference interaction without changing ordinary link behavior. @param {Event} event Pointer, focus, click or key event. @returns {void} */ event => {
  const link = event.target.closest('a[data-ds-preview]');
  if (link && touchTarget === link && !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey) {
   // Focus may already have opened the panel before the synthesized touch click.
   if (link.dataset.dsTouchOpen !== '1' || active !== link) { event.preventDefault(); open(link, false); link.dataset.dsTouchOpen = '1'; }
  } else if (active && !panel.contains(event.target) && !active.contains(event.target)) close(false);
  touchTarget = null;
 });
 document.addEventListener('keydown', /** Handle an eligible reference interaction without changing ordinary link behavior. @param {Event} event Pointer, focus, click or key event. @returns {void} */ event => {
  if (event.key === 'Escape' && active) { event.preventDefault(); close(true); }
  if (event.key === 'ArrowDown' && event.target.matches('a[data-ds-preview]')) { event.preventDefault(); open(event.target, true); }
 });
 window.addEventListener('resize', position);
 window.addEventListener('scroll', position, {passive: true});
}());
