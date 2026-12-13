/* Interactive behaviour for the tile collection page proposal (tile-collection).
 * Plain vanilla JavaScript, loaded with defer after the theme's scripts.
 * All substantive copy, tables, codes and captions live in the HTML before this script runs.
 */
(() => {
  "use strict";

  const d = document;
  const w = window;
  const REDUCED = () => typeof w.matchMedia === "function" && w.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const LANG = d.documentElement.lang === "en" ? "en" : "el";

  const TXT = LANG === "en"
    ? {
        allSizes: "All documented sizes",
        availableSizes: "Available sizes and codes",
        codePrefix: "Code",
        selectSizeHint: "Select a size row to attach its Florim code, or enquire for the colour and surface.",
        switchedSurface: (col, sur) => `Switched to ${col} (${sur}), which offers this surface.`,
        filteredFamily: (name, count) => name === "all" ? `Showing all ${count} colour variants.` : `Showing ${count} variants in ${name}.`,
        showingCount: (shown, total) => `Showing ${shown} of ${total} photographs`,
        allCount: (total) => `${total} photographs`,
        enquirePhoto: "Photograph",
        docRequestPrefix: "Document request",
        pendingImage: "Image pending",
        sampleBadge: "SAMPLE",
        inPhoto: "Shown in this photograph",
        noShown: "No specific product list recorded for this view.",
        photoOf: (i, n) => `${String(i).padStart(2, "0")} / ${String(n).padStart(2, "0")}`,
      }
    : {
        allSizes: "Όλα τα τεκμηριωμένα μεγέθη",
        availableSizes: "Διαθέσιμα μεγέθη και κωδικοί",
        codePrefix: "Κωδ.",
        selectSizeHint: "Επιλέξτε ένα μέγεθος για να επισυναφθεί ο κωδικός Florim, ή ζητήστε δείγματα για το χρώμα και την επιφάνεια.",
        switchedSurface: (col, sur) => `Επιλέχθηκε το ${col} (${sur}), το οποίο διατίθεται σε αυτή την επιφάνεια.`,
        filteredFamily: (name, count) => name === "all" ? `Εμφανίζονται και οι ${count} εκδοχές χρωμάτων.` : `Εμφανίζονται ${count} εκδοχές για το ${name}.`,
        showingCount: (shown, total) => `Εμφανίζονται ${shown} από ${total} φωτογραφίες`,
        allCount: (total) => `${total} φωτογραφίες`,
        enquirePhoto: "Φωτογραφία",
        docRequestPrefix: "Αίτημα αρχείου",
        pendingImage: "Εικόνα σε αναμονή",
        sampleBadge: "ΔΕΙΓΜΑ",
        inPhoto: "Στη φωτογραφία",
        noShown: "Δεν αναγράφονται επιμέρους προϊόντα για αυτή τη λήψη.",
        photoOf: (i, n) => `${String(i).padStart(2, "0")} / ${String(n).padStart(2, "0")}`,
      };

  /** Accessible arrow-key roving tabindex helper for radiogroups. */
  function bindRadioKeys(container, selector, onSelect) {
    container.addEventListener("keydown", (event) => {
      if (event.altKey || event.ctrlKey || event.metaKey) return;
      const keys = ["ArrowRight", "ArrowDown", "ArrowLeft", "ArrowUp", "Home", "End"];
      if (!keys.includes(event.key)) return;
      const radios = Array.from(container.querySelectorAll(selector)).filter((el) => !el.closest("[hidden]"));
      if (radios.length < 2) return;
      const current = radios.indexOf(d.activeElement);
      if (current === -1) return;
      event.preventDefault();
      let next = current;
      if (event.key === "ArrowRight" || event.key === "ArrowDown") next = (current + 1) % radios.length;
      else if (event.key === "ArrowLeft" || event.key === "ArrowUp") next = (current - 1 + radios.length) % radios.length;
      else if (event.key === "Home") next = 0;
      else if (event.key === "End") next = radios.length - 1;
      onSelect(radios[next]);
      radios[next].focus();
    });
  }

  /** Safe wrapper to prefill the theme's shared Enquiry band. */
  function prefillEnquiry(type, label, id, href) {
    const AFD = w.AFD;
    if (AFD && AFD.enquiry && typeof AFD.enquiry.prefill === "function") {
      AFD.enquiry.prefill({
        type,
        context: [{ id, kind: "choice", label, href }],
        focus: true,
      });
    }
  }

  // --------------------------------------------------------------------------
  // 1. Long room gallery (Row / Grid, progressive reveal, accessible Lightbox)
  // --------------------------------------------------------------------------

  function initGallery() {
    const section = d.querySelector('[data-proposal="TileGallery"]');
    if (!section) return;

    const viewport = section.querySelector(".prop-gallery__viewport");
    const items = Array.from(section.querySelectorAll(".prop-gallery__item"));
    const triggers = Array.from(section.querySelectorAll(".prop-gallery__trigger"));
    const modeGroup = section.querySelector('[data-gallery-mode]');
    const modeRadios = modeGroup ? Array.from(modeGroup.querySelectorAll('[role="radio"]')) : [];
    const prevBtn = section.querySelector("[data-gallery-prev]");
    const nextBtn = section.querySelector("[data-gallery-next]");
    const countEl = section.querySelector("[data-gallery-count]");
    const moreBar = section.querySelector("[data-gallery-more]");
    const moreStatus = section.querySelector("[data-gallery-more-status]");
    const moreBtn = section.querySelector("[data-gallery-load-more]");
    const allBtn = section.querySelector("[data-gallery-load-all]");

    const BATCH = 12;
    let isGrid = false;
    let gridLimit = BATCH;

    function updateEdges() {
      if (!viewport || !prevBtn || !nextBtn) return;
      const maxScroll = Math.max(0, viewport.scrollWidth - viewport.clientWidth);
      const atStart = viewport.scrollLeft <= 2;
      const atEnd = viewport.scrollLeft >= maxScroll - 2;
      prevBtn.setAttribute("aria-disabled", atStart ? "true" : "false");
      nextBtn.setAttribute("aria-disabled", atEnd ? "true" : "false");
    }

    function renderMode() {
      section.classList.toggle("is-grid", isGrid);
      modeRadios.forEach((r, idx) => {
        const active = (idx === 1) === isGrid;
        r.setAttribute("aria-checked", active ? "true" : "false");
        r.setAttribute("tabindex", active ? "0" : "-1");
      });

      if (viewport) {
        if (isGrid) {
          viewport.removeAttribute("role");
          viewport.removeAttribute("tabindex");
        } else {
          viewport.setAttribute("role", "region");
          viewport.setAttribute("tabindex", "0");
        }
      }

      const visibleCount = isGrid ? Math.min(gridLimit, items.length) : items.length;
      items.forEach((item, index) => {
        item.classList.toggle("is-deferred", isGrid && index >= gridLimit);
      });

      if (countEl) {
        countEl.textContent = isGrid && visibleCount < items.length
          ? TXT.showingCount(visibleCount, items.length)
          : TXT.allCount(items.length);
      }

      if (moreBar) {
        const hasMore = isGrid && visibleCount < items.length;
        moreBar.classList.toggle("has-more", hasMore);
        if (moreStatus) moreStatus.textContent = TXT.showingCount(visibleCount, items.length);
      }

      if (!isGrid) updateEdges();
    }

    if (modeGroup) {
      modeRadios.forEach((radio, idx) => {
        radio.addEventListener("click", () => {
          isGrid = idx === 1;
          renderMode();
        });
      });
      bindRadioKeys(modeGroup, '[role="radio"]', (radio) => {
        isGrid = modeRadios.indexOf(radio) === 1;
        renderMode();
      });
    }

    if (prevBtn && nextBtn && viewport) {
      const step = (dir) => {
        const disabled = dir < 0 ? prevBtn.getAttribute("aria-disabled") === "true" : nextBtn.getAttribute("aria-disabled") === "true";
        if (disabled) return;
        viewport.scrollBy({ left: dir * viewport.clientWidth * 0.82, behavior: REDUCED() ? "auto" : "smooth" });
      };
      prevBtn.addEventListener("click", () => step(-1));
      nextBtn.addEventListener("click", () => step(1));
      viewport.addEventListener("scroll", updateEdges, { passive: true });
      w.addEventListener("resize", updateEdges, { passive: true });
    }

    if (moreBtn) {
      moreBtn.addEventListener("click", () => {
        gridLimit = Math.min(items.length, gridLimit + BATCH);
        renderMode();
      });
    }

    if (allBtn) {
      allBtn.addEventListener("click", () => {
        gridLimit = items.length;
        renderMode();
      });
    }

    // Lightbox modal
    const dialog = d.getElementById("gallery-lightbox");
    if (dialog) {
      const scrim = dialog.querySelector(".prop-lightbox__scrim");
      const closeBtn = dialog.querySelector("[data-lb-close]");
      const lbPrev = dialog.querySelector("[data-lb-prev]");
      const lbNext = dialog.querySelector("[data-lb-next]");
      const lbCounter = dialog.querySelector("[data-lb-counter]");
      const lbStage = dialog.querySelector("[data-lb-stage]");
      const lbTitle = dialog.querySelector("[data-lb-title]");
      const lbShown = dialog.querySelector("[data-lb-shown]");
      const lbEnquire = dialog.querySelector("[data-lb-enquire]");

      let activeIndex = 0;
      let openerEl = null;

      function focusables() {
        return Array.from(dialog.querySelectorAll('button:not([disabled]), a[href], [tabindex="0"]'))
          .filter((el) => el.offsetParent !== null);
      }

      function renderSlide(index) {
        activeIndex = (index + triggers.length) % triggers.length;
        const btn = triggers[activeIndex];
        const title = btn.dataset.photoTitle || "";
        const src = btn.dataset.photoSrc || "";
        const alt = btn.dataset.photoAlt || "";
        const shownRaw = btn.dataset.photoShown || "";
        const isSample = btn.dataset.photoSample === "true";

        if (lbCounter) lbCounter.textContent = TXT.photoOf(activeIndex + 1, triggers.length);
        if (lbTitle) lbTitle.textContent = isSample ? `${title} · ${TXT.sampleBadge}` : title;

        if (lbStage) {
          lbStage.replaceChildren();
          if (src) {
            const img = d.createElement("img");
            img.src = src;
            img.alt = alt;
            lbStage.append(img);
          } else {
            const empty = d.createElement("div");
            empty.className = "ad-media ad-media--empty";
            empty.setAttribute("role", "img");
            empty.setAttribute("aria-label", `${TXT.pendingImage} · ${title}`);
            const msg = d.createElement("span");
            msg.className = "ad-media__msg";
            msg.textContent = `${TXT.pendingImage} · ${TXT.sampleBadge}`;
            empty.append(msg);
            lbStage.append(empty);
          }
        }

        if (lbShown) {
          lbShown.replaceChildren();
          const lines = shownRaw ? shownRaw.split("||").filter(Boolean) : [];
          if (lines.length === 0) {
            const li = d.createElement("li");
            li.textContent = TXT.noShown;
            lbShown.append(li);
          } else {
            for (const line of lines) {
              const li = d.createElement("li");
              li.textContent = line;
              lbShown.append(li);
            }
          }
        }

        if (lbEnquire) {
          lbEnquire.dataset.enquireLabel = shownRaw
            ? `Florim SensiTerre · ${TXT.enquirePhoto} ${activeIndex + 1} (${shownRaw.split("||")[0]})`
            : `Florim SensiTerre · ${TXT.enquirePhoto} ${activeIndex + 1}`;
        }
      }

      function openLightbox(index, trigger) {
        openerEl = trigger;
        renderSlide(index);
        dialog.hidden = false;
        d.body.style.overflow = "hidden";
        if (closeBtn) closeBtn.focus();
      }

      function closeLightbox() {
        if (dialog.hidden) return;
        dialog.hidden = true;
        d.body.style.overflow = "";
        if (openerEl && typeof openerEl.focus === "function") openerEl.focus();
      }

      triggers.forEach((btn, idx) => {
        btn.addEventListener("click", () => openLightbox(idx, btn));
      });

      if (closeBtn) closeBtn.addEventListener("click", closeLightbox);
      if (scrim) scrim.addEventListener("click", closeLightbox);
      if (lbPrev) lbPrev.addEventListener("click", () => renderSlide(activeIndex - 1));
      if (lbNext) lbNext.addEventListener("click", () => renderSlide(activeIndex + 1));
      if (lbEnquire) {
        lbEnquire.addEventListener("click", () => {
          const label = lbEnquire.dataset.enquireLabel || "Florim SensiTerre";
          closeLightbox();
          prefillEnquiry("info", label, `photo:florim-sensiterre-${activeIndex + 1}`, w.location.pathname);
        });
      }

      dialog.addEventListener("keydown", (event) => {
        if (dialog.hidden) return;
        if (event.key === "Escape") {
          event.preventDefault();
          closeLightbox();
        } else if (event.key === "ArrowLeft") {
          event.preventDefault();
          renderSlide(activeIndex - 1);
        } else if (event.key === "ArrowRight") {
          event.preventDefault();
          renderSlide(activeIndex + 1);
        } else if (event.key === "Tab") {
          const list = focusables();
          if (list.length === 0) return;
          const first = list[0];
          const last = list[list.length - 1];
          if (event.shiftKey && d.activeElement === first) {
            event.preventDefault();
            last.focus();
          } else if (!event.shiftKey && d.activeElement === last) {
            event.preventDefault();
            first.focus();
          }
        }
      });
    }

    renderMode();
  }

  // --------------------------------------------------------------------------
  // 2. Colour -> Surface -> Size & Florim Code Explorer
  // --------------------------------------------------------------------------

  function initExplorer() {
    const root = d.querySelector('[data-proposal="TileExplorer"]');
    const dataEl = d.getElementById("prop-tile-data");
    if (!root || !dataEl) return;

    let data;
    try {
      data = JSON.parse(dataEl.textContent || "{}");
    } catch {
      return;
    }

    const familyPills = Array.from(root.querySelectorAll("[data-family-filter]"));
    const groups = Array.from(root.querySelectorAll("[data-colour-group]"));
    const slabs = Array.from(root.querySelectorAll("[data-colour-id]"));
    const surfaceButtons = Array.from(root.querySelectorAll("[data-surface-id]"));
    const surfaceGroup = root.querySelector("[data-surface-group]");
    const slabsGroup = root.querySelector("[data-slabs-group]");

    const previewImg = root.querySelector("[data-preview-img]");
    const previewFamily = root.querySelector("[data-preview-family]");
    const previewName = root.querySelector("[data-preview-name]");
    const previewScope = root.querySelector("[data-preview-scope]");
    const statusNote = root.querySelector("[data-explorer-status]");
    const formatTag = root.querySelector("[data-format-tag]");
    const formatList = root.querySelector("[data-format-list]");
    const chosenReadout = root.querySelector("[data-chosen-readout]");
    const enquireLink = root.querySelector("[data-explorer-enquire]");
    const saveBtn = root.querySelector("[data-explorer-save]");
    const resetBtn = root.querySelector("[data-explorer-reset]");

    const coloursById = new Map(data.colours.map((c) => [c.id, c]));
    const surfacesById = new Map(data.surfaces.map((s) => [s.id, s]));

    const defaultColourId = data.colours[0].id;
    const defaultSurfaceId = data.colours[0].surfaces[0];

    let activeFamily = "all";
    let colourId = defaultColourId;
    let surfaceId = defaultSurfaceId;
    let selectedCode = null;
    let lastNotice = "";

    // Restore from URL query if present (?col=...&sur=...&code=...)
    const params = new URLSearchParams(w.location.search);
    const qCol = params.get("col");
    const qSur = params.get("sur");
    const qCode = params.get("code");
    if (qCol && coloursById.has(qCol)) {
      colourId = qCol;
      const col = coloursById.get(colourId);
      surfaceId = qSur && col.surfaces.includes(qSur) ? qSur : col.surfaces[0];
    } else if (qSur && surfacesById.has(qSur)) {
      const match = data.colours.find((c) => c.surfaces.includes(qSur));
      if (match) {
        colourId = match.id;
        surfaceId = qSur;
      }
    }
    if (qCode) selectedCode = qCode;

    function rowsForPair(cId, sId) {
      const list = data.formats[sId] || [];
      return list
        .filter((row) => row.codes && row.codes[cId])
        .map((row) => ({ format: row.format, thickness: row.thickness, code: row.codes[cId] }));
    }

    function syncUrl() {
      try {
        const url = new URL(w.location.href);
        if (colourId === defaultColourId && surfaceId === defaultSurfaceId && !selectedCode) {
          url.searchParams.delete("col");
          url.searchParams.delete("sur");
          url.searchParams.delete("code");
        } else {
          url.searchParams.set("col", colourId);
          url.searchParams.set("sur", surfaceId);
          if (selectedCode) url.searchParams.set("code", selectedCode);
          else url.searchParams.delete("code");
        }
        w.history.replaceState(null, "", url.pathname + url.search + url.hash);
      } catch {
        // Ignore if history API is restricted
      }
    }

    function render(updateHistory = false) {
      const col = coloursById.get(colourId);
      const sur = surfacesById.get(surfaceId);
      if (!col || !sur) return;

      const rows = rowsForPair(colourId, surfaceId);
      if (selectedCode && !rows.some((r) => r.code === selectedCode)) selectedCode = null;
      const chosenRow = rows.find((r) => r.code === selectedCode) || null;

      // 1. Update family filter pills & visible groups
      familyPills.forEach((pill) => {
        pill.setAttribute("aria-pressed", pill.dataset.familyFilter === activeFamily ? "true" : "false");
      });
      groups.forEach((grp) => {
        grp.hidden = activeFamily !== "all" && grp.dataset.colourGroup !== activeFamily;
      });

      // 2. Update 16 colour slabs
      slabs.forEach((btn) => {
        const isSelected = btn.dataset.colourId === colourId;
        btn.setAttribute("aria-checked", isSelected ? "true" : "false");
        btn.setAttribute("tabindex", isSelected ? "0" : "-1");
      });

      // 3. Update close-up preview
      if (previewImg) {
        previewImg.src = col.swatch;
        previewImg.alt = `${data.brand} ${data.name} ${col.name} — ${sur.name}`;
      }
      if (previewFamily) previewFamily.textContent = col.group;
      if (previewName) previewName.textContent = col.name;
      if (previewScope) previewScope.textContent = `${sur.name} · ${sur.scope}`;

      // 4. Update surface radio group
      surfaceButtons.forEach((btn) => {
        const sId = btn.dataset.surfaceId;
        const isSelected = sId === surfaceId;
        const nativeToColour = col.surfaces.includes(sId);
        btn.setAttribute("aria-checked", isSelected ? "true" : "false");
        btn.setAttribute("tabindex", isSelected ? "0" : "-1");
        btn.classList.toggle("is-other-variant", !nativeToColour);
      });

      if (statusNote) statusNote.textContent = lastNotice;

      // 5. Update interactive size & code rows
      if (formatTag) formatTag.textContent = `(${col.name} · ${sur.name})`;
      if (formatList) {
        formatList.replaceChildren();
        rows.forEach((row, index) => {
          const isPicked = row.code === selectedCode;
          const btn = d.createElement("button");
          btn.type = "button";
          btn.className = "prop-format-btn";
          btn.setAttribute("role", "radio");
          btn.setAttribute("aria-checked", isPicked ? "true" : "false");
          btn.setAttribute("tabindex", isPicked || (!selectedCode && index === 0) ? "0" : "-1");
          btn.dataset.rowCode = row.code;

          const dot = d.createElement("span");
          dot.className = "prop-format-btn__dot";
          dot.setAttribute("aria-hidden", "true");

          const main = d.createElement("span");
          main.className = "prop-format-btn__main";
          main.textContent = `${row.format} · ${row.thickness}\u00a0mm`;

          const code = d.createElement("span");
          code.className = "prop-format-btn__code";
          code.textContent = `${TXT.codePrefix} ${row.code}`;

          btn.append(dot, main, code);
          btn.addEventListener("click", () => {
            selectedCode = selectedCode === row.code ? null : row.code;
            lastNotice = "";
            render(true);
          });
          formatList.append(btn);
        });
      }

      // 6. Update summary readout, enquiry link, shortlist button, reset button
      const selectionParts = [col.name, sur.name];
      if (chosenRow) selectionParts.push(`${chosenRow.format} · ${chosenRow.thickness}\u00a0mm`, chosenRow.code);
      const selectionLabel = `${data.brand} ${data.name} · ${selectionParts.join(" · ")}`;
      const selectionHref = `${data.href}?col=${encodeURIComponent(colourId)}&sur=${encodeURIComponent(surfaceId)}${chosenRow ? `&code=${encodeURIComponent(chosenRow.code)}` : ""}`;

      if (chosenReadout) {
        chosenReadout.replaceChildren();
        const strong = d.createElement("strong");
        strong.textContent = selectionParts.join(" · ");
        chosenReadout.append(strong);
        if (!chosenRow) {
          const hint = d.createElement("span");
          hint.textContent = ` — ${TXT.allSizes}`;
          chosenReadout.append(hint);
        }
      }

      if (enquireLink) {
        enquireLink.dataset.selectionLabel = selectionLabel;
        enquireLink.dataset.selectionId = `choice:${data.id}-${colourId}-${surfaceId}${chosenRow ? `-${chosenRow.code}` : ""}`;
        enquireLink.dataset.selectionHref = selectionHref;
      }

      if (saveBtn && w.AFD && w.AFD.saved && typeof w.AFD.saved.toggle === "function") {
        w.AFD.saved.toggle(saveBtn, {
          variant: "secondary",
          item: {
            id: `${data.id}-${colourId}-${surfaceId}${chosenRow ? `-${chosenRow.code}` : ""}`,
            kind: "selection",
            name: `${data.name} ${col.name} ${sur.name}${chosenRow ? ` ${chosenRow.format}` : ""}`,
            brand: data.brand,
            href: selectionHref,
            sel: selectionParts.join(" · "),
            image: col.swatch,
          },
        });
      }

      if (resetBtn) {
        const modified = activeFamily !== "all" || colourId !== defaultColourId || surfaceId !== defaultSurfaceId || selectedCode !== null;
        resetBtn.hidden = !modified;
      }

      if (updateHistory) syncUrl();
    }

    function selectColour(nextColourId) {
      const col = coloursById.get(nextColourId);
      if (!col) return;
      colourId = nextColourId;
      if (!col.surfaces.includes(surfaceId)) {
        surfaceId = col.surfaces[0];
      }
      selectedCode = null;
      lastNotice = "";
      render(true);
    }

    function selectSurface(nextSurfaceId) {
      const col = coloursById.get(colourId);
      const sur = surfacesById.get(nextSurfaceId);
      if (!col || !sur) return;
      surfaceId = nextSurfaceId;
      selectedCode = null;
      if (!col.surfaces.includes(nextSurfaceId)) {
        // Stay inside the same colour family when possible (e.g. Cotone -> Cotone Grana)
        const sameFamily = data.colours.find((c) => c.group === col.group && c.surfaces.includes(nextSurfaceId));
        const fallback = sameFamily || data.colours.find((c) => c.surfaces.includes(nextSurfaceId));
        if (fallback) {
          colourId = fallback.id;
          if (activeFamily !== "all" && fallback.group !== activeFamily) activeFamily = fallback.group;
          lastNotice = TXT.switchedSurface(fallback.name, sur.name);
        }
      } else {
        lastNotice = "";
      }
      render(true);
    }

    familyPills.forEach((pill) => {
      pill.addEventListener("click", () => {
        activeFamily = pill.dataset.familyFilter || "all";
        const visibleCount = activeFamily === "all"
          ? data.colours.length
          : data.colours.filter((c) => c.group === activeFamily).length;
        // If current colour is hidden by filter, select the first colour of that family
        const current = coloursById.get(colourId);
        if (activeFamily !== "all" && current && current.group !== activeFamily) {
          const firstInGroup = data.colours.find((c) => c.group === activeFamily);
          if (firstInGroup) {
            colourId = firstInGroup.id;
            if (!firstInGroup.surfaces.includes(surfaceId)) surfaceId = firstInGroup.surfaces[0];
            selectedCode = null;
          }
        }
        lastNotice = TXT.filteredFamily(activeFamily, visibleCount);
        render(true);
      });
    });

    slabs.forEach((btn) => {
      btn.addEventListener("click", () => selectColour(btn.dataset.colourId));
    });
    if (slabsGroup) {
      bindRadioKeys(slabsGroup, "[data-colour-id]", (btn) => selectColour(btn.dataset.colourId));
    }

    surfaceButtons.forEach((btn) => {
      btn.addEventListener("click", () => selectSurface(btn.dataset.surfaceId));
    });
    if (surfaceGroup) {
      bindRadioKeys(surfaceGroup, "[data-surface-id]", (btn) => selectSurface(btn.dataset.surfaceId));
    }

    if (formatList) {
      bindRadioKeys(formatList, "[data-row-code]", (btn) => {
        selectedCode = btn.dataset.rowCode || null;
        lastNotice = "";
        render(true);
      });
    }

    if (enquireLink) {
      enquireLink.addEventListener("click", () => {
        prefillEnquiry(
          "samples",
          enquireLink.dataset.selectionLabel || `${data.brand} ${data.name}`,
          enquireLink.dataset.selectionId || `choice:${data.id}`,
          enquireLink.dataset.selectionHref || data.href,
        );
      });
    }

    if (resetBtn) {
      resetBtn.addEventListener("click", () => {
        activeFamily = "all";
        colourId = defaultColourId;
        surfaceId = defaultSurfaceId;
        selectedCode = null;
        lastNotice = "";
        render(true);
      });
    }

    render(false);
  }

  // --------------------------------------------------------------------------
  // 3. Document & certificate request buttons -> prefill Enquiry band
  // --------------------------------------------------------------------------

  function initDocRequests() {
    for (const link of d.querySelectorAll("[data-prop-doc]")) {
      link.addEventListener("click", () => {
        const docName = link.getAttribute("data-prop-doc") || "";
        if (!docName) return;
        prefillEnquiry(
          "info",
          `Florim SensiTerre · ${TXT.docRequestPrefix}: ${docName}`,
          `doc:florim-sensiterre-${docName.toLowerCase().replace(/[^a-z0-9]+/g, "-")}`,
          w.location.pathname,
        );
      });
    }
  }

  function start() {
    initGallery();
    initExplorer();
    initDocRequests();
  }

  if (d.readyState === "loading") d.addEventListener("DOMContentLoaded", start, { once: true });
  else start();
})();
