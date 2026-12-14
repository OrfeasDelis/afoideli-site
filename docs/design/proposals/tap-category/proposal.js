/*
 * Tap category proposal interactions:
 * 1. Representative models by function: accessible radiogroup with roving tabindex,
 *    arrow keys, polite result count announcement, and "Show all (16)" disclosure.
 * 2. Sticky section index active location indicator.
 * 3. Preview-only language switcher link rewrite (index.html <-> en.html).
 *
 * The Collections FilterBar (popovers, mobile bottom sheet, chips, live counts, sort)
 * is driven directly by the theme's own listing.js.
 */
(() => {
  "use strict";

  const INITIAL_ALL_COUNT = 8;
  const lang = document.documentElement.lang === "en" ? "en" : "el";

  // 1. Models by function (radiogroup + progressive "Show all" disclosure)
  const fnGroup = document.querySelector("[data-tapcat-fngroup]");
  const modelGrid = document.querySelector("[data-tapcat-modelgrid]");
  const countEl = document.querySelector("[data-tapcat-modelcount]");
  const moreBtn = document.querySelector("[data-tapcat-more]");

  if (fnGroup && modelGrid && countEl && moreBtn) {
    const radios = Array.from(fnGroup.querySelectorAll('[role="radio"]'));
    const cards = Array.from(modelGrid.querySelectorAll(".tapcat-modelcard"));
    let activeFn = "all";
    let expanded = false;

    const formatStatus = (shown, matching) => {
      if (lang === "en") {
        if (activeFn === "all") return `Showing ${shown} of ${matching} representative models`;
        const label = radios.find((r) => r.dataset.fn === activeFn)?.firstElementChild?.textContent || "";
        return `${matching} ${label.toLowerCase()} models shown`;
      }
      if (activeFn === "all") return `Εμφανίζονται ${shown} από ${matching} ενδεικτικά μοντέλα`;
      const label = radios.find((r) => r.dataset.fn === activeFn)?.firstElementChild?.textContent || "";
      return `${matching} ενδεικτικά μοντέλα · ${label}`;
    };

    const renderModels = () => {
      const matching = cards.filter((card) => activeFn === "all" || card.dataset.fn === activeFn);
      const limit = activeFn === "all" && !expanded ? INITIAL_ALL_COUNT : matching.length;
      const shownSet = new Set(matching.slice(0, limit));

      for (const card of cards) {
        card.hidden = !shownSet.has(card);
      }

      const showToggle = activeFn === "all" && matching.length > INITIAL_ALL_COUNT;
      moreBtn.hidden = !showToggle;
      moreBtn.setAttribute("aria-expanded", expanded ? "true" : "false");
      moreBtn.textContent = expanded ? moreBtn.dataset.labelLess : moreBtn.dataset.labelMore;
      countEl.textContent = formatStatus(shownSet.size, matching.length);
    };

    const selectFn = (nextFn, moveFocus) => {
      activeFn = nextFn;
      expanded = false;
      radios.forEach((btn) => {
        const selected = btn.dataset.fn === activeFn;
        btn.setAttribute("aria-checked", selected ? "true" : "false");
        btn.tabIndex = selected ? 0 : -1;
        if (selected && moveFocus) btn.focus();
      });
      renderModels();
    };

    radios.forEach((btn, idx) => {
      btn.addEventListener("click", () => selectFn(btn.dataset.fn || "all", false));
      btn.addEventListener("keydown", (event) => {
        let nextIdx = -1;
        if (event.key === "ArrowRight" || event.key === "ArrowDown") {
          nextIdx = (idx + 1) % radios.length;
        } else if (event.key === "ArrowLeft" || event.key === "ArrowUp") {
          nextIdx = (idx - 1 + radios.length) % radios.length;
        } else if (event.key === "Home") {
          nextIdx = 0;
        } else if (event.key === "End") {
          nextIdx = radios.length - 1;
        }
        if (nextIdx !== -1) {
          event.preventDefault();
          selectFn(radios[nextIdx].dataset.fn || "all", true);
        }
      });
    });

    moreBtn.addEventListener("click", () => {
      expanded = !expanded;
      renderModels();
    });

    renderModels();
  }

  // 2. Sticky section index active location state
  const nav = document.querySelector(".tapcat-index");
  if (nav && "IntersectionObserver" in window) {
    const links = Array.from(nav.querySelectorAll('a[href^="#"]'));
    const targets = links
      .map((a) => ({ link: a, el: document.querySelector(a.getAttribute("href")) }))
      .filter((item) => item.el);

    const setActive = (id) => {
      links.forEach((a) => {
        if (a.getAttribute("href") === `#${id}`) a.setAttribute("aria-current", "location");
        else a.removeAttribute("aria-current");
      });
    };

    const io = new IntersectionObserver(
      (entries) => {
        const visible = entries.filter((e) => e.isIntersecting).sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);
        if (visible.length > 0) setActive(visible[0].target.id);
      },
      { rootMargin: "-20% 0px -65% 0px", threshold: 0 }
    );

    targets.forEach(({ el }) => io.observe(el));
  }

  // 3. Preview stand convenience: switch between index.html and en.html inside /proposals/tap-category/
  if (window.location.pathname.includes("/proposals/tap-category")) {
    const langLinks = document.querySelectorAll(".fb-footer-lang a[lang]");
    langLinks.forEach((a) => {
      if (a.getAttribute("lang") === "el") a.setAttribute("href", "./");
      if (a.getAttribute("lang") === "en") a.setAttribute("href", "./en.html");
    });
  }
})();
