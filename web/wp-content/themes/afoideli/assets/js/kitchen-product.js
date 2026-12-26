/*
 * Afoi Deli theme: kitchen-product.js, on a kitchen variation's page only, after kitchens.js (inc/kitchen-product.php).
 * Without it the photograph stands whole, with its finishes in words beside it.
 *
 *   - A point of the photograph brings that place close and says its part and its material. «Full view», Escape or a tap on
 *     the photograph brings the whole back, and focus returns to the point.
 *   - The corner's button opens the photograph whole on the screen, in a dialog that gives focus back. The picture itself
 *     is fetched only then.
 *
 * Plain script, no library.
 */
(() => {
  "use strict";
  const d = document;
  const page = d.querySelector('main.k-page[data-page="variation"]');
  const scene = page?.querySelector(".k-scene");
  if (!scene) return;

  const box = page.querySelector(".k-inspect");
  const dots = [...scene.querySelectorAll(".k-dot")];
  const full = page.querySelector("dialog.k-full");
  let chosen = null;
  if (box !== null) {
    const clear = box.querySelector(".k-clear");
    const look = (dot) => {
      const before = chosen;
      chosen = dot;
      if (dot !== null) {
        scene.style.setProperty("--x", dot.style.left);
        scene.style.setProperty("--y", dot.style.top);
      }
      for (const item of dots) item.setAttribute("aria-pressed", String(item === dot));
      for (const tip of box.querySelectorAll("[data-tip]")) tip.hidden = tip.dataset.tip !== dot?.dataset.focus;
      box.querySelector("p").hidden = dot !== null;
      clear.hidden = dot === null;
      scene.classList.toggle("is-zoom", dot !== null);
      (dot !== null ? clear : before)?.focus({ preventScroll: true });
    };
    for (const dot of dots) dot.addEventListener("click", () => look(dot));
    clear.addEventListener("click", () => look(null));
    scene.querySelector("img")?.addEventListener("click", () => {
      if (chosen !== null) look(null);
    });
    d.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && chosen !== null && d.querySelector("dialog[open]") === null) look(null);
    });
  }

  // Where the photograph's file fails there is nothing to look at closely (kitchens.js puts the pending frame in its place).
  const photo = scene.querySelector("img");
  const gone = () => {
    for (const node of [...dots, box, scene.querySelector("[data-expand]")]) node?.remove();
  };
  if (photo === null || (photo.complete && photo.naturalWidth === 0)) gone();
  else photo.addEventListener("error", gone, { once: true });

  const expand = scene.querySelector("[data-expand]");
  if (full === null || expand === null) return;
  const img = full.querySelector("img");
  expand.addEventListener("click", () => {
    if (!img.hasAttribute("src")) img.src = photo.src || img.dataset.src;
    full.showModal();
  });
  full.querySelector("[data-close]").addEventListener("click", () => full.close());
  full.addEventListener("click", (event) => {
    if (event.target === full) full.close();
  });
  full.addEventListener("close", () => expand.focus({ preventScroll: true }));
})();
