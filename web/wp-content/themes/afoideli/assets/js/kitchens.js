/*
 * Afoi Deli theme: kitchens.js, on the kitchens' three pages, before each one's own script (inc/kitchen-collection.php).
 *
 *   - «Request an appointment» opens the page's own request band on the showroom visit, and moves focus to it.
 *   - A picture whose file does not answer shows the site's pending frame in its place, its name kept beside it.
 *
 * Plain script, no library.
 */
(() => {
  "use strict";
  const page = document.querySelector("main.k-page");
  if (page === null) return;

  for (const link of page.querySelectorAll("a[data-ask]")) {
    link.addEventListener("click", (event) => {
      if (event.button || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || !window.AFD?.enquiry?.prefill) return;
      // Followed by the browser, the fragment would take the focus the band is about to give.
      event.preventDefault();
      if (location.hash !== "#enquiry") history.pushState(history.state, "", location.pathname + location.search + "#enquiry");
      document.getElementById("enquiry")?.scrollIntoView();
      window.AFD.enquiry.prefill({ type: link.dataset.ask, focus: true });
    });
  }

  const words = document.documentElement.lang === "en" ? "Image pending" : "Εικόνα σε αναμονή";
  function pending(img) {
    const frame = document.createElement("span");
    const message = document.createElement("span");
    frame.className = "ad-media--empty k-empty";
    message.className = "ad-media__msg";
    message.textContent = words;
    frame.append(message);
    (img.closest("picture") || img).replaceWith(frame);
  }
  for (const img of page.querySelectorAll(".k img")) {
    if (img.complete && img.naturalWidth === 0 && img.currentSrc !== "") pending(img);
    else img.addEventListener("error", () => pending(img), { once: true });
  }
})();
