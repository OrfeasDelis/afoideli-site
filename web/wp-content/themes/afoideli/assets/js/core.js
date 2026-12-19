/*
 * Afoi Deli theme: core.js, loaded on every page (SPEC 8). The runtime every script shares (window.AFD) and the site's
 * frame, as the Node site's React components draw and drive it: the header and its buttons (components/shell/Header),
 * the search field with its picks (SearchPicks), the menu panel (MenuPanel, MenuGroupView), the saved list (save
 * toggles, the header's count, the drawer: SaveToggle, SavedCount, Shortlist, DrawerFrame, useDrawer), the toast
 * (Toast), the breadcrumb's «…» (Breadcrumb) and what next/image does when a picture fails (its alt text shows).
 * Markup, classes, ARIA attributes, focus moves, the Escape order and the words are the Node site's; where React builds
 * markup only when something opens (the menu panel, the picks), this file builds the same markup from the shell data
 * (the frame's prepared data, D-119).
 *
 * Classic script, defer, ES2020, no dependency. Nodes are built with DOM calls and textContent, never innerHTML.
 * Missing elements or data are checked and skipped: nothing throws. It initialises once.
 */
(() => {
  "use strict";

  const w = window;
  const d = document;
  const AFD = (w.AFD = w.AFD || {});
  if (AFD.core !== undefined) return;
  AFD.lib = AFD.lib || {};
  AFD.core = { started: true };

  // ------------------------------------------------------------------------------------------------------------------
  // The runtime: config, addresses, words, islands, data files.

  function readJsonBlock(id) {
    const element = d.getElementById(id);
    if (element === null) return null;
    try {
      return JSON.parse(element.textContent || "null");
    } catch {
      return null;
    }
  }

  const rawConfig = readJsonBlock("afoideli-config");
  const config = Object.freeze({
    ...(rawConfig !== null && typeof rawConfig === "object" ? rawConfig : {}),
    lang: rawConfig && rawConfig.lang === "en" ? "en" : rawConfig && rawConfig.lang === "el" ? "el" : d.documentElement.lang === "en" ? "en" : "el",
  });
  const LANG = config.lang;
  const HOME = String(config.home || w.location.origin).replace(/\/+$/u, "");
  const THEME = String(config.theme || "").replace(/\/+$/u, "");
  const MEDIA = String(config.media || "").replace(/\/+$/u, "");
  const DATA = String(config.data || `${THEME}/data`).replace(/\/+$/u, "");
  const VERSION = String(config.version || "");
  const SLASH = config.slash !== false;

  /** The site path of this page: the key with the language's prefix, as usePathname gives it on the Node site. */
  const KEY = typeof config.key === "string" ? config.key : null;
  const SITE_PATH = KEY === null ? null : LANG === "en" ? (KEY === "/" ? "/en" : `/en${KEY}`) : KEY;

  /** SPEC 7: the WordPress address of a site path, its query and hash kept; anything that is not a site path as it is. */
  function url(sitePath) {
    if (typeof sitePath !== "string") return `${HOME}/`;
    if (!sitePath.startsWith("/") || sitePath.startsWith("//")) return sitePath;
    const cut = sitePath.search(/[?#]/u);
    const path = cut === -1 ? sitePath : sitePath.slice(0, cut);
    const rest = cut === -1 ? "" : sitePath.slice(cut);
    if (path === "/") return `${HOME}/${rest}`;
    return `${HOME}${SLASH && !path.endsWith("/") ? `${path}/` : path}${rest}`;
  }

  /**
   * A picture's address: the picture store's own (absolute) as it is; a record's /media/… on the picture store; a build
   * file /_next/static/media/<file> in the theme's assets/media; any other path, a file of the site's public/ folder,
   * in the theme's assets/img.
   */
  function media(src) {
    if (typeof src !== "string" || src === "") return "";
    if (!src.startsWith("/") || src.startsWith("//")) return src;
    if (src.startsWith("/media/")) return `${MEDIA}${src}`;
    if (src.startsWith("/_next/static/media/")) return `${THEME}/assets/media/${src.slice("/_next/static/media/".length)}`;
    return `${THEME}/assets/img${src}`;
  }

  /** A data file of the pack, fetched once and versioned; a failed fetch is forgotten, so the next call tries again. */
  const dataFiles = new Map();
  function dataFile(name) {
    const known = dataFiles.get(name);
    if (known !== undefined) return known;
    const address = `${DATA}/${name}${VERSION === "" ? "" : `?v=${encodeURIComponent(VERSION)}`}`;
    const load = fetch(address, { credentials: "same-origin", headers: { Accept: "application/json" } }).then((response) => {
      if (!response.ok) throw new Error(`${name} answered ${response.status}`);
      return response.json();
    });
    dataFiles.set(name, load);
    load.catch(() => dataFiles.delete(name));
    return load;
  }

  let messagesData = null;
  const messages = () =>
    dataFile(`messages-${LANG}.json`).then((value) => {
      messagesData = value !== null && typeof value === "object" ? value : {};
      return messagesData;
    });
  /**
   * The menu's and the enquiry forms' data (FrameNav.menu, EnquirySiteProvider.value), in the shape the pack's
   * shell-<lang>.json had: since D-119 the theme's route answers it from the frame's prepared data, at the address the
   * config names (with the prepared data's version). Fetched once, when the menu or a form first needs it.
   */
  let shellLoad = null;
  function shell() {
    if (shellLoad !== null) return shellLoad;
    const address = typeof config.frame === "string" && config.frame !== "" ? config.frame : null;
    if (address === null) return Promise.resolve({});
    shellLoad = fetch(address, { credentials: "same-origin", headers: { Accept: "application/json" } })
      .then((response) => {
        if (!response.ok) throw new Error(`the frame answered ${response.status}`);
        return response.json();
      })
      .then((value) => (value !== null && typeof value === "object" ? value : {}));
    shellLoad.catch(() => {
      shellLoad = null;
    });
    return shellLoad;
  }

  // The site's words: next-intl's ICU messages, the forms the site uses: {name}, {count, plural, =n {…} one {…} other
  // {…}} with #, apostrophe quoting, and <tag>…</tag> for rich text.

  const parsed = new Map();

  function parseMessage(text) {
    let at = 0;
    const error = () => {
      throw new Error("message");
    };
    function parseNodes(inPlural, endTag) {
      const nodes = [];
      let buffer = "";
      const flush = () => {
        if (buffer !== "") nodes.push(buffer);
        buffer = "";
      };
      while (at < text.length) {
        const c = text[at];
        if (c === "'") {
          const next = text[at + 1];
          if (next === "'") {
            buffer += "'";
            at += 2;
          } else if (next === "{" || next === "}" || next === "<" || (inPlural && next === "#")) {
            const end = text.indexOf("'", at + 1);
            buffer += text.slice(at + 1, end === -1 ? text.length : end).replace(/''/gu, "'");
            at = end === -1 ? text.length : end + 1;
          } else {
            buffer += c;
            at += 1;
          }
        } else if (c === "{") {
          flush();
          nodes.push(parseArgument());
        } else if (c === "}") {
          break;
        } else if (c === "#" && inPlural) {
          flush();
          nodes.push({ type: "pound" });
          at += 1;
        } else if (c === "<" && /^<\/?[A-Za-z][\w-]*>/u.test(text.slice(at))) {
          const tag = /^<(\/?)([A-Za-z][\w-]*)>/u.exec(text.slice(at));
          if (tag[1] === "/") {
            if (tag[2] === endTag) break;
            buffer += tag[0];
            at += tag[0].length;
          } else {
            flush();
            at += tag[0].length;
            const children = parseNodes(inPlural, tag[2]);
            const close = `</${tag[2]}>`;
            if (text.startsWith(close, at)) at += close.length;
            nodes.push({ type: "tag", name: tag[2], children });
          }
        } else {
          buffer += c;
          at += 1;
        }
      }
      flush();
      return nodes;
    }
    function skipSpace() {
      while (at < text.length && /\s/u.test(text[at])) at += 1;
    }
    function word() {
      skipSpace();
      const match = /^[^\s,{}]+/u.exec(text.slice(at));
      if (match === null) error();
      at += match[0].length;
      skipSpace();
      return match[0];
    }
    function parseArgument() {
      at += 1;
      const name = word();
      if (text[at] === "}") {
        at += 1;
        return { type: "arg", name };
      }
      if (text[at] !== ",") error();
      at += 1;
      const kind = word();
      if (kind !== "plural" && kind !== "select" && kind !== "selectordinal") error();
      if (text[at] !== ",") error();
      at += 1;
      const options = {};
      let offset = 0;
      skipSpace();
      while (at < text.length && text[at] !== "}") {
        let key = word();
        if (key.startsWith("offset:")) {
          offset = Number(key.slice(7));
          key = word();
        }
        if (text[at] !== "{") error();
        at += 1;
        options[key] = parseNodes(kind !== "select", null);
        if (text[at] !== "}") error();
        at += 1;
        skipSpace();
      }
      at += 1;
      return { type: kind, name, options, offset };
    }
    const nodes = parseNodes(false, null);
    return nodes;
  }

  const numberFormat = (() => {
    let format = null;
    return (value) => {
      if (format === null) format = new Intl.NumberFormat(LANG);
      return format.format(value);
    };
  })();
  const pluralRules = new Map();
  function pluralCategory(kind, value) {
    const type = kind === "selectordinal" ? "ordinal" : "cardinal";
    if (!pluralRules.has(type)) pluralRules.set(type, new Intl.PluralRules(LANG, { type }));
    return pluralRules.get(type).select(value);
  }

  function formatNodes(nodes, values, pound) {
    const parts = [];
    for (const node of nodes) {
      if (typeof node === "string") parts.push(node);
      else if (node.type === "pound") parts.push(pound === undefined ? "#" : numberFormat(pound));
      else if (node.type === "arg") {
        const value = values[node.name];
        parts.push(typeof value === "number" ? numberFormat(value) : value === undefined || value === null ? `{${node.name}}` : value instanceof Node ? value : String(value));
      } else if (node.type === "select") {
        const value = String(values[node.name]);
        const branch = node.options[value] || node.options.other || [];
        parts.push(...formatNodes(branch, values, pound));
      } else if (node.type === "plural" || node.type === "selectordinal") {
        const value = Number(values[node.name]);
        const shown = value - node.offset;
        const branch = node.options[`=${value}`] || node.options[pluralCategory(node.type, shown)] || node.options.other || [];
        parts.push(...formatNodes(branch, values, shown));
      } else if (node.type === "tag") {
        const inner = formatNodes(node.children, values, pound);
        const render = values[node.name];
        if (typeof render === "function") parts.push(render(inner.length === 1 && typeof inner[0] === "string" ? inner[0] : inner));
        else parts.push(...inner);
      }
    }
    return parts;
  }

  function messageText(key) {
    let node = messagesData;
    for (const part of String(key).split(".")) {
      if (node === null || typeof node !== "object") return undefined;
      node = node[part];
    }
    return typeof node === "string" ? node : undefined;
  }

  /**
   * The site's words in the page's language (messages must have loaded: AFD.messages()). A string; a DocumentFragment
   * when the message has a tag that `values` draws with a function, as next-intl's t.rich does (chunks → Node).
   */
  function t(key, values) {
    const text = messageText(key);
    if (text === undefined) return key;
    let nodes = parsed.get(text);
    if (nodes === undefined) {
      try {
        nodes = parseMessage(text);
      } catch {
        nodes = [text];
      }
      parsed.set(text, nodes);
    }
    const parts = formatNodes(nodes, values || {}, undefined).flat(Infinity);
    if (parts.every((part) => typeof part === "string")) return parts.join("");
    const fragment = d.createDocumentFragment();
    for (const part of parts) fragment.append(part instanceof Node ? part : d.createTextNode(String(part)));
    return fragment;
  }

  const islandsData = (() => {
    const value = readJsonBlock("afoideli-islands");
    return value !== null && typeof value === "object" ? value : {};
  })();

  /** The props of a page island's element (data-afd, data-afd-i), from the islands block; null when there are none. */
  function island(element) {
    if (!(element instanceof Element)) return null;
    const name = element.getAttribute("data-afd") || element.getAttribute("data-afd-slot");
    const index = Number(element.getAttribute("data-afd-i"));
    const list = name === null ? undefined : islandsData[name];
    return Array.isArray(list) && Number.isInteger(index) && list[index] !== undefined ? list[index] : null;
  }

  /** Every instance's props of a page island, in the page's order. */
  const islands = (name) => (Array.isArray(islandsData[name]) ? islandsData[name] : []);

  Object.assign(AFD, { config, url, media, t, island, islands, shell, messages });

  // ------------------------------------------------------------------------------------------------------------------
  // Building markup: elements from DOM calls, text from text nodes.

  const SVG_NS = "http://www.w3.org/2000/svg";
  const SVG_TAGS = new Set(["svg", "path", "circle"]);

  /** An element with its attributes in the given order (null, undefined and false leave one out) and its children. */
  function h(tag, attributes, ...children) {
    const element = SVG_TAGS.has(tag) ? d.createElementNS(SVG_NS, tag) : d.createElement(tag);
    for (const [name, value] of Object.entries(attributes || {})) {
      if (value === null || value === undefined || value === false) continue;
      element.setAttribute(name, value === true ? "" : String(value));
    }
    append(element, children);
    return element;
  }

  function append(parent, children) {
    for (const child of children.flat(Infinity)) {
      if (child === null || child === undefined || child === false || child === "") continue;
      parent.append(child instanceof Node ? child : d.createTextNode(String(child)));
    }
    return parent;
  }

  /** The system's icons the frame draws (components/ui/Icon/paths.ts). */
  const ICONS = {
    close: [["path", { d: "M4.5 4.5l11 11M15.5 4.5l-11 11" }]],
    check: [["path", { d: "M3.75 10.25 8 14.5l8.25-8.75" }]],
    plus: [["path", { d: "M10 3.5v13M3.5 10h13" }]],
    save: [["path", { d: "M5.25 2.75h9.5v14.5L10 13.5l-4.75 3.75z" }]],
    "save-filled": [["path", { d: "M5.25 2.75h9.5v14.5L10 13.5l-4.75 3.75z", fill: "currentColor" }]],
    info: [
      ["circle", { cx: "10", cy: "10", r: "7.25" }],
      ["path", { d: "M10 9v5M10 6.25v.5" }],
    ],
    "chevron-down": [["path", { d: "M5 7.75 10 12.75 15 7.75" }]],
    image: [
      ["path", { d: "M2.75 3.75h14.5v12.5H2.75z" }],
      ["path", { d: "M2.75 13.25l4-4 3.5 3.5 2.25-2.25 4.75 4.75" }],
      ["circle", { cx: "13", cy: "7.25", r: "1.25" }],
    ],
  };

  function icon(name, className) {
    const shapes = ICONS[name] || [];
    return h(
      "svg",
      { class: className ? `ad-icon ${className}` : "ad-icon", viewBox: "0 0 20 20", "aria-hidden": "true", focusable: "false" },
      shapes.map(([tag, attributes]) => h(tag, attributes)),
    );
  }

  /** The «+» that turns to × while its control is expanded (components/shell/Plus). */
  const plus = () => h("i", { class: "xplus", "aria-hidden": "true" }, "+");
  /** The «leads elsewhere» mark (components/shell/Mark). */
  const go = () => h("i", { class: "fb-go", "aria-hidden": "true" });
  /** A label with its written «↗» drawn as the mark (withGo). */
  function withGo(label) {
    const trailing = /\s*↗\s*$/u;
    return trailing.test(label) ? [label.replace(trailing, ""), " ", go()] : [label];
  }

  /** Sets a button's or link's leading text (the text before its <i> mark), as React writes `${words} `. */
  function setLeadingText(element, text) {
    const first = element.firstChild;
    if (first !== null && first.nodeType === Node.TEXT_NODE) {
      if (first.data !== text) first.data = text;
      // React may have split the text in two nodes: keep only one.
      while (first.nextSibling !== null && first.nextSibling.nodeType === Node.TEXT_NODE) first.nextSibling.remove();
    } else element.prepend(d.createTextNode(text));
  }

  const setFlag = (element, name, on) => element.setAttribute(name, on ? "true" : "false");
  function setAttr(element, name, value) {
    if (value === null || value === undefined || value === false) element.removeAttribute(name);
    else if (element.getAttribute(name) !== String(value)) element.setAttribute(name, value === true ? "" : String(value));
  }

  /** Runs `fn` once the site's words are there (or failed to load: then with the keys as words). */
  function withWords(fn) {
    if (messagesData !== null) {
      fn();
      return;
    }
    messages().then(
      () => fn(),
      () => {
        messagesData = messagesData || {};
        fn();
      },
    );
  }

  // ------------------------------------------------------------------------------------------------------------------
  // Behaviour shared by every layer (components/ui/behaviour): the Escape stack, focus, the page lock.

  /** Open Escape layers, oldest first: one Escape closes the innermost (escape-stack.ts). */
  let layers = [];
  function holds(outer, inner) {
    return outer.element !== inner.element && outer.element.contains(inner.element);
  }
  function onEscapeKey(event) {
    if (event.key !== "Escape" || event.defaultPrevented || event.isComposing) return;
    const layer = [...layers].reverse().find((candidate) => !layers.some((other) => holds(candidate, other)));
    if (layer === undefined) return;
    event.preventDefault();
    layer.onEscape();
  }
  /** Makes an element an Escape layer; the returned function closes it. */
  function escapeLayer(element, onEscape) {
    const layer = { element, onEscape };
    if (layers.length === 0) d.addEventListener("keydown", onEscapeKey);
    layers = [...layers, layer];
    return () => {
      if (!layers.includes(layer)) return;
      layers = layers.filter((entry) => entry !== layer);
      if (layers.length === 0) d.removeEventListener("keydown", onEscapeKey);
    };
  }

  const CANDIDATES = "a[href], area[href], button, input, select, textarea, summary, iframe, [tabindex], [contenteditable]";

  /** Whether the element is drawn (focus.ts, isRendered). */
  function isRendered(element) {
    const view = element.ownerDocument.defaultView;
    if (view !== null && view.getComputedStyle(element).visibility !== "visible") return false;
    return typeof element.checkVisibility === "function" ? element.checkVisibility() : true;
  }
  function canFocus(element) {
    if (element.matches(":disabled")) return false;
    if (element instanceof HTMLInputElement && element.type === "hidden") return false;
    if (element.closest("[hidden], [inert]") !== null) return false;
    return isRendered(element);
  }
  const isTabbable = (element) => element.tabIndex >= 0 && canFocus(element);
  const tabbables = (container) => Array.from(container.querySelectorAll(CANDIDATES)).filter(isTabbable);
  /** Moves focus into the container: to `preferred` when it can take it, else to its first control. */
  function focusInside(container, preferred) {
    const target = preferred && container.contains(preferred) && canFocus(preferred) ? preferred : tabbables(container)[0];
    if (target !== undefined) target.focus();
  }
  /** Keeps Tab and Shift+Tab inside the container. */
  function trapTab(event, container) {
    const controls = tabbables(container);
    if (controls.length === 0) {
      event.preventDefault();
      return;
    }
    const first = controls[0];
    const last = controls[controls.length - 1];
    const active = d.activeElement;
    const position = active instanceof HTMLElement ? controls.indexOf(active) : -1;
    if (event.shiftKey && position <= 0) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && (position === -1 || position === controls.length - 1)) {
      event.preventDefault();
      first.focus();
    }
  }

  const LIVE_REGION = '[aria-live]:not([aria-live="off"]), [role="status"], [role="alert"], [role="log"]';
  /** Makes the page outside the layer inert, live regions apart, and returns the function that undoes it (page-lock.ts). */
  function inertOutside(layer) {
    const marked = [];
    const markAllBut = (parent, keep) => {
      for (const child of Array.from(parent.children)) {
        if (child === keep || child.matches(LIVE_REGION)) continue;
        if (child.querySelector(LIVE_REGION) !== null) markAllBut(child, null);
        else if (!child.hasAttribute("inert")) {
          child.setAttribute("inert", "");
          marked.push(child);
        }
      }
    };
    const body = layer.ownerDocument.body;
    for (let node = layer; node.parentElement !== null && node.parentElement !== body; node = node.parentElement) {
      markAllBut(node.parentElement, node);
    }
    let restored = false;
    return () => {
      if (restored) return;
      restored = true;
      for (const element of marked) element.removeAttribute("inert");
    };
  }
  let scrollLocks = 0;
  let pageOverflow = "";
  /** Stops the page scrolling; returns the function that releases this lock. */
  function lockScroll() {
    const root = d.documentElement;
    if (scrollLocks === 0) {
      pageOverflow = root.style.overflow;
      root.style.overflow = "hidden";
    }
    scrollLocks += 1;
    let released = false;
    return () => {
      if (released) return;
      released = true;
      scrollLocks -= 1;
      if (scrollLocks === 0) root.style.overflow = pageOverflow;
    };
  }

  const focusedElement = () => (d.activeElement instanceof HTMLElement && d.activeElement !== d.body ? d.activeElement : null);

  /** Whether a click follows a link: the main button, no modifier key, on a link or inside one (DrawerFrame). */
  const followsLink = (event) =>
    event.button === 0 && !event.altKey && !event.ctrlKey && !event.metaKey && !event.shiftKey && event.target instanceof Element && event.target.closest("a[href]") !== null;

  /**
   * A drawer (useDrawer and DrawerFrame) over markup the page already holds: .ad-drawer with its scrim, panel and head's
   * close button. A modal dialog: focus moves in (to `initialFocus` or the first control), stays in and returns to the
   * opener (else into `fallbackFocus`); Escape, the scrim, the close button and a followed link close it; the page behind
   * is inert and does not scroll. `onChange(open)` follows it.
   */
  function drawer(root, options = {}) {
    const inline = options.inline === true || root.classList.contains("ad-drawer--inline");
    let open = !root.hidden;
    let opener = null;
    let cleanup = null;
    const listeners = new Set(options.onChange ? [options.onChange] : []);
    const notify = () => {
      for (const listener of listeners) listener(open);
    };
    function activate() {
      if (inline) return;
      const returnTo = opener;
      const fallback = options.fallbackFocus ? options.fallbackFocus() : null;
      const removeLayer = escapeLayer(root, close);
      const restorePage = inertOutside(root);
      const unlockScroll = lockScroll();
      focusInside(root, options.initialFocus ? options.initialFocus() : null);
      const onKeyDown = (event) => {
        if (event.key === "Tab") trapTab(event, root);
      };
      d.addEventListener("keydown", onKeyDown);
      cleanup = () => {
        removeLayer();
        d.removeEventListener("keydown", onKeyDown);
        unlockScroll();
        restorePage();
        if (returnTo && returnTo.isConnected) returnTo.focus({ preventScroll: true });
        if (fallback && fallback.isConnected && d.activeElement !== returnTo) focusInside(fallback);
      };
    }
    function show(from) {
      opener = from || focusedElement();
      if (open) return;
      open = true;
      root.hidden = false;
      activate();
      notify();
    }
    function close() {
      if (!open) return;
      open = false;
      root.hidden = true;
      if (cleanup !== null) {
        const done = cleanup;
        cleanup = null;
        done();
      }
      notify();
    }
    const scrim = root.querySelector(":scope > .ad-drawer__scrim");
    if (scrim !== null) scrim.addEventListener("click", close);
    const head = root.querySelector(":scope > .ad-drawer__panel > .ad-drawer__head");
    const closeButton = head === null ? null : head.querySelector(":scope > button.ad-iconbtn");
    if (closeButton !== null) closeButton.addEventListener("click", close);
    const panel = root.querySelector(":scope > .ad-drawer__panel");
    if (panel !== null)
      panel.addEventListener("click", (event) => {
        if (!inline && followsLink(event)) close();
      });
    if (open) activate();
    return {
      root,
      closeButton,
      get open() {
        return open;
      },
      show,
      close,
      subscribe(listener) {
        listeners.add(listener);
        return () => listeners.delete(listener);
      },
    };
  }

  /**
   * A radio group with a roving tab stop (useRovingRadioGroup) over markup the page holds: role="radiogroup" around
   * role="radio" items with aria-checked and tabindex. Arrow keys move and choose, wrapping, Home and End go to the
   * ends, skipping what cannot be chosen; a click chooses. `onChange(radio)` follows each choice.
   */
  function radioGroup(group, options = {}) {
    const radios = () => Array.from(group.querySelectorAll('[role="radio"]'));
    const unavailable = (radio) => radio.matches(":disabled") || radio.getAttribute("aria-disabled") === "true";
    const canChoose = (radio) => !unavailable(radio) && radio.closest("[hidden]") === null && isRendered(radio);
    const MOVES = { ArrowRight: "next", ArrowDown: "next", ArrowLeft: "previous", ArrowUp: "previous", Home: "first", End: "last" };
    let chosen = radios().find((radio) => radio.getAttribute("aria-checked") === "true") || null;
    function plannedTabStop() {
      const all = radios();
      return chosen !== null && all.includes(chosen) && !unavailable(chosen) ? chosen : all.find((radio) => !unavailable(radio)) || null;
    }
    function reachableTabStop() {
      const planned = plannedTabStop();
      if (planned !== null && canChoose(planned)) return planned;
      return radios().find(canChoose) || planned;
    }
    function render() {
      const stop = reachableTabStop();
      for (const radio of radios()) {
        setFlag(radio, "aria-checked", radio === chosen);
        setAttr(radio, "tabindex", radio === stop ? "0" : "-1");
      }
    }
    function select(radio) {
      const changed = radio !== chosen;
      chosen = radio;
      render();
      if (changed && options.onChange) options.onChange(radio);
    }
    function destination(all, from, move) {
      if (move === "first") return all.find(canChoose);
      if (move === "last") return [...all].reverse().find(canChoose);
      const step = move === "next" ? 1 : -1;
      const count = all.length;
      const start = from >= 0 ? from : step > 0 ? -1 : count;
      for (let distance = 1; distance <= count; distance += 1) {
        const radio = all[(((start + step * distance) % count) + count) % count];
        if (canChoose(radio)) return radio;
      }
      return undefined;
    }
    group.addEventListener("keydown", (event) => {
      const move = MOVES[event.key];
      if (move === undefined || event.altKey || event.ctrlKey || event.metaKey) return;
      const all = radios();
      const from = event.target instanceof Node ? all.findIndex((radio) => radio.contains(event.target)) : -1;
      const radio = destination(all, from, move);
      if (radio === undefined) return;
      event.preventDefault();
      select(radio);
      radio.focus();
    });
    group.addEventListener("click", (event) => {
      const radio = event.target instanceof Element ? event.target.closest('[role="radio"]') : null;
      if (radio === null || !group.contains(radio) || unavailable(radio)) return;
      select(radio);
    });
    const observer = new MutationObserver(() => {
      const stop = reachableTabStop();
      if (stop !== null && stop.getAttribute("tabindex") !== "0") render();
    });
    observer.observe(group, { subtree: true, childList: true, attributeFilter: ["hidden", "disabled", "aria-disabled", "style", "class"] });
    return {
      get value() {
        return chosen;
      },
      select,
      render,
    };
  }

  /**
   * A disclosure (useDisclosure) over markup the page holds: a button with aria-expanded and aria-controls, and the
   * panel it names, which carries `hidden`. A click on the button opens and closes it; `onChange(open)` follows each
   * change. `panel` may be left out: it is then the element aria-controls names.
   */
  function disclosure(button, panel, options = {}) {
    const target = panel || d.getElementById(button.getAttribute("aria-controls") || "");
    let open = button.getAttribute("aria-expanded") === "true";
    const listeners = new Set(options.onChange ? [options.onChange] : []);
    function setOpen(next) {
      const value = next === true;
      if (value === open) return;
      open = value;
      setFlag(button, "aria-expanded", open);
      if (target !== null) target.hidden = !open;
      for (const listener of listeners) listener(open);
    }
    const toggle = () => setOpen(!open);
    button.addEventListener("click", toggle);
    return {
      button,
      panel: target,
      get open() {
        return open;
      },
      setOpen,
      toggle,
      subscribe(listener) {
        listeners.add(listener);
        return () => listeners.delete(listener);
      },
    };
  }

  // ------------------------------------------------------------------------------------------------------------------
  // One live region. Give an actionable confirmation more time, including a pause to read or use it.

  const TOAST_DURATION_MS = 2600;
  const toastState = { timer: undefined, visible: false };
  function toastElement() {
    const region = d.querySelector('[data-afd="Toast"]') || Array.from(d.querySelectorAll('[role="status"][aria-live="polite"]')).find((element) => element.querySelector(":scope > .ad-toast") !== null);
    return region === null || region === undefined ? null : region.querySelector(":scope > .ad-toast");
  }
  function hideToast() {
    clearTimeout(toastState.timer);
    toastState.timer = undefined;
    if (!toastState.visible) return;
    toastState.visible = false;
    const element = toastElement();
    if (element !== null) element.hidden = true;
  }
  function toast(text, savedFrom = null) {
    if (typeof text !== "string" || text === "") return;
    const element = toastElement();
    if (element === null) return;
    clearTimeout(toastState.timer);
    element.replaceChildren(icon("check"), h("span", {}, text));
    const list = savedFrom instanceof HTMLElement && AFD.frame?.list?.drawer;
    if (list) {
      const view = h("button", { type: "button", class: "ad-toast__list type-label", "aria-haspopup": "dialog", "aria-controls": list.root.id },
        LANG === "en" ? "View list" : "Προβολή λίστας");
      view.addEventListener("click", () => {
        const opener = savedFrom.isConnected && canFocus(savedFrom) ? savedFrom : d.querySelector(".header-count")?.parentElement;
        list.show(opener);
      });
      const pause = () => clearTimeout(toastState.timer);
      const resume = () => {
        pause();
        if (toastState.visible && d.activeElement !== view) toastState.timer = setTimeout(hideToast, TOAST_DURATION_MS);
      };
      view.addEventListener("pointerenter", pause);
      view.addEventListener("pointerleave", resume);
      view.addEventListener("focus", pause);
      view.addEventListener("blur", resume);
      element.append(view);
    }
    element.hidden = false;
    toastState.visible = true;
    toastState.timer = setTimeout(hideToast, list ? 5000 : TOAST_DURATION_MS);
  }

  // ------------------------------------------------------------------------------------------------------------------
  // The saved list: one store (AFD.lib.savedList, the site's own), every save toggle, the header's count, the counts
  // (SavedCount) and the drawer (Shortlist) follow it.

  const savedLib = AFD.lib.savedList;
  const store = savedLib && savedLib.savedList ? savedLib.savedList : null;
  // Older lists and share links can contain whole collections or retired tile trims.
  // Limit the migration to the old catalogue slugs. Keep product configurations hosted on a collection page.
  function productItem({ kind, href }) {
    if (kind === "collection" || !catalogueHref(href)) return false;
    const url = new URL(href, w.location.origin);
    const path = url.pathname.replace(/^\/en\//u, "/").replace(/\/$/u, "");
    if (path.startsWith("/collections/")) {
      return !!url.searchParams.get("cod") || !!url.searchParams.get("m") || !!url.searchParams.get("t")
        || (path === "/collections/scavolini-poetica" && /^#scavolini-poetica-\d+(?:-\d+)?$/u.test(url.hash));
    }
    const slug = path.slice("/products/".length);
    return !/^ceramica-sant-agostino-lunaris-(?:ang-gradone-120-(?:dx|sx)|gradone-120|battiscopa-60)$/u.test(slug)
      && !/^(?:kronos-pierre-vive|provenza-fornace-provenza)-battiscopa$/u.test(slug)
      && !/^florim-.+-(?:step|l-shaped-element|skirting-board(?:-[69]-mm|-4-6x(?:60|80))?)$/u.test(slug)
      && !/^wow-design-.+-edge(?:-corner|-xl|-nakama|-hm-1-1x(?:15|25|30)cm)?$/u.test(slug);
  }
  const savedItems = () => (store === null ? [] : store.getSnapshot().filter(productItem));
  const savedRenderers = new Set();
  function renderSaved() {
    for (const render of savedRenderers) render(savedItems());
  }

  // The list is local. A tap must work even before the first messages request returns, including a second
  // tap to undo or a change of finish. The fallbacks use the same words as the two message files.
  const saveWord = (key, el, en) => messageText(key) ?? (LANG === "en" ? en : el);
  const addLabel = () => saveWord("ds.save", "Προσθήκη στη λίστα επιλογών", "Add to shortlist");
  const removeLabel = () => saveWord("ds.removeFrom", "Αφαίρεση από τη λίστα επιλογών", "Remove from shortlist");

  // D-124. Keep the existing saved-item schema and IDs intact. Only the organising and image
  // metadata lives alongside the list. A storage exception leaves a working in-memory drawer.
  const listText = (el, en) => LANG === "en" ? en : el;
  const detailKey = "afoideli:shortlist-details:1";
  function readDetails() {
    try { return new Map(JSON.parse(w.localStorage.getItem(detailKey) || "[]")); }
    catch { return new Map(); }
  }
  let details = readDetails();
  const cleanGroup = name => typeof name === "string" ? name.replace(/[\p{Cc}\p{Cf}]/gu, "").trim().slice(0, 48) : "";
  const groupOf = item => cleanGroup(details.get(item.id)?.group);
  function persistDetails() {
    try { w.localStorage.setItem(detailKey, JSON.stringify([...details])); }
    catch { /* Private storage may be unavailable. */ }
  }
  // Accept known media paths only, including after a shared link is opened on a different host.
  function samplePath(value) {
    if (!value || typeof value !== "string") return "";
    const path = MEDIA && value.startsWith(MEDIA + "/") ? value.slice(MEDIA.length) : value;
    return path.startsWith("/") && savedLib?.isOptimizableImageAddress(path) ? path : "";
  }
  function samplesOf(item) {
    const samples = details.get(item.id)?.samples;
    return Array.isArray(samples) ? samples.slice(0, 3).map(samplePath).filter(Boolean) : [];
  }
  function recordChoice(button, props, group = "") {
    let samples = props.swatches;
    if (!Array.isArray(samples)) {
      const selector = button.matches(".sp-save") ? ".sp-option"
        : button.matches(".tp-save") ? ".tp-choice" : button.matches(".ps-save") ? ".ps-choice" : "";
      samples = selector ? Array.from(d.querySelectorAll(selector + " input:checked"), input =>
        input.closest(selector).querySelector(".sp-sample img, .tp-disc img, .ps-square img")) : [];
    }
    const paths = samples.map(sample => samplePath(sample?.src)).filter(Boolean).slice(0, 3);
    if (paths.length || group) {
      details.set(props.item.id, { group, samples: paths });
      persistDetails();
    }
  }
  w.addEventListener("storage", event => {
    if (event.key !== detailKey && event.key !== null) return;
    details = readDetails();
    renderSaved();
    d.dispatchEvent(new CustomEvent("afd:shortlist-group"));
  });

  // Edit is an explicit action, separate from opening an item. Only a choice already in this
  // browser, for this page and exact address may arm a replacement. A normal + still adds.
  let editing = null;
  const editLabel = () => listText("Ενημέρωση λίστας", "Update list");
  const isEditing = (button, item) => editing && store.has(editing.id)
    && button.matches(".sp-save, .tp-save, .ps-save, .tc-save, .site-config__actions button, .fb-product-action button")
    && item.href.split("?")[0] === editing.href.split("?")[0];
  function beginEdit() {
    if (w.location.hash !== "#edit-shortlist" || !SITE_PATH) return;
    const href = SITE_PATH + w.location.search;
    editing = savedItems().find(item => item.href === href);
    w.history.replaceState(w.history.state, "", w.location.pathname + w.location.search);
    if (!editing) return;
    renderSaved();
    toast(listText("Αλλάξτε επιλογή και πατήστε «Ενημέρωση λίστας».", "Change your selection, then choose Update list."));
  }
  function confirmEdit(button, props) {
    const prior = editing;
    const current = props.item;
    const duplicate = store.has(current.id);
    const heading = duplicate ? listText("Η επιλογή υπάρχει ήδη στη λίστα", "This choice is already in your list") : editLabel();
    const modal = h("dialog", { class: "shortlist-edit", "aria-label": heading },
      h("h2", { class: "ad-h3" }, heading),
      h("p", { class: "ad-label" }, current.name),
      h("p", { class: "ad-body-sm" }, current.sel));
    function action(text, handler, primary = false) {
      const node = h("button", { type: "button", class: "ad-btn ad-btn--block " + (primary ? "ad-btn--primary" : "ad-btn--secondary") }, text);
      node.addEventListener("click", () => { modal.close(); handler(); });
      modal.append(node);
    }
    function commit(replace) {
      editing = null;
      if (!store.has(prior.id) || store.has(current.id)) { renderSaved(); return; }
      recordChoice(button, props, groupOf(prior));
      store.add(current);
      if (replace) store.remove(prior.id);
      toast(listText("Η λίστα ενημερώθηκε", "List updated"), button);
    }
    if (!duplicate) {
      action(listText("Αντικατάσταση επιλογής", "Replace saved choice"), () => commit(true), true);
      action(listText("Διατήρηση και των δύο", "Keep both choices"), () => commit(false));
    } else {
      action(listText("Αλλαγή επιλογής", "Change selection"), () => {});
    }
    action(listText("Ακύρωση επεξεργασίας", "Cancel editing"), () => { editing = null; renderSaved(); });
    modal.addEventListener("close", () => modal.remove(), { once: true });
    d.body.append(modal);
    modal.showModal();
  }

  /** Save toggles by element: their item and variant (SaveToggle's props). */
  const toggles = new Map();

  function renderToggle(button, props, items) {
    const saved = items.some((item) => item.id === props.item.id);
    const update = isEditing(button, props.item);
    const indicator = button.querySelector(":scope > .shortlist-updating");
    if (update && !indicator) {
      button.append(h("span", { class: "shortlist-updating" }, editLabel()));
      button.dataset.previousLabel = button.getAttribute("aria-label") || "";
      button.setAttribute("aria-label", editLabel());
    }
    if (!update && indicator) {
      setAttr(button, "aria-label", button.dataset.previousLabel || null);
      delete button.dataset.previousLabel;
      indicator.remove();
    }
    const text = props.variant === "secondary" || props.variant === "ghost";
    if (saved !== (button.getAttribute("aria-pressed") === "true")) {
      // Only the direct icon belongs to the desktop control. The phone's label pair has its own icons.
      button.querySelector(":scope > .ad-icon")?.replaceWith(icon(saved ? "check" : "plus"));
    }
    setFlag(button, "aria-pressed", saved);
    if (text) {
      const label = button.querySelector(":scope > span:not(.ad-spinner):not(.ad-sr):not(.shortlist-updating)");
      // Some buttons already contain both short labels, switched by aria-pressed. Never flatten that pair.
      if (label !== null && label.childElementCount === 0) {
        const words = saved ? saveWord("ds.saved", "Στη λίστα επιλογών", "In your shortlist") : addLabel();
        if (label.textContent !== words) label.textContent = words;
      }
    } else {
      setAttr(button, "aria-label", `${saved ? removeLabel() : addLabel()}: ${props.item.name}`);
    }
  }

  /** Makes a button a save toggle of `props` ({ item, variant? }): pack toggles at start, others (search page) later. */
  function saveToggle(button, props) {
    if (!(button instanceof HTMLElement) || props === null || typeof props !== "object" || props.item === null || typeof props.item !== "object") return;
    if (!productItem(props.item)) {
      toggles.delete(button);
      button.remove();
      return;
    }
    // A picture is optional in storage. PHP records without one may have an explicit null instead.
    if (props.item.image === null || props.item.image === "") props = { ...props, item: { ...props.item, image: undefined } };
    // Older collection templates supply a bookmark. Use the same mark for any visible save icon.
    if (!toggles.has(button) && !button.classList.contains("site-savebtn")) {
      button.querySelector(":scope > .ad-icon")?.replaceWith(icon("plus"));
    }
    toggles.set(button, props);
    setAttr(button, "aria-description", props.item.sel || null);
    const items = savedItems();
    if (items.length > 0 || button.getAttribute("aria-pressed") === "true") renderToggle(button, props, items);
  }

  d.addEventListener("click", (event) => {
    const button = event.target instanceof Element ? event.target.closest("button") : null;
    const props = button === null ? undefined : toggles.get(button);
    if (props === undefined || store === null) return;
    if (isEditing(button, props.item)) {
      confirmEdit(button, props);
      return;
    }
    if (!store.has(props.item.id)) recordChoice(button, props);
    const nowSaved = store.toggle(props.item);
    const message = nowSaved
      ? saveWord("ds.addedToast", "Προστέθηκε στη λίστα επιλογών", "Added to your shortlist")
      : saveWord("ds.removedToast", "Αφαιρέθηκε από τη λίστα επιλογών", "Removed from your shortlist");
    const feedback = button.parentElement?.classList.contains("mobile-actions") ? message : `${message}: ${props.item.name}`;
    toast(feedback, nowSaved ? button : null);
  });

  savedRenderers.add((items) => {
    for (const [button, props] of toggles) {
      if (!button.isConnected) {
        toggles.delete(button);
        continue;
      }
      renderToggle(button, props, items);
    }
    for (const count of d.querySelectorAll('[data-afd="SavedCount"]')) {
      const value = String(items.length);
      setAttr(count, "data-count", value);
      if (count.textContent !== value) count.textContent = value;
    }
  });

  // ------------------------------------------------------------------------------------------------------------------
  // The search field with its picks (components/shell/SearchPicks): a combobox whose picks the server finds over every
  // published record (AFD.lib.search, search.js; the plugin's search route, D-116), asked once typing pauses.

  const KIND_KEYS = { brand: "kindBrand", collection: "kindCollection", product: "kindProduct" };
  /** The word of a kind under a pick: the shell's, and the common word «Showroom» for the kind the shell has none for. */
  const kindWord = (kind) => (kind === "showroom" ? t("site.common.showroom") : t(`site.shell.${KIND_KEYS[kind]}`));
  let picksInstances = 0;

  /**
   * A search field: { id, placeholder, light, onOpen(sitePath), onEscape? }. Returns { root, input, destroy }.
   * Every address it gives onOpen is a site path; links are drawn with AFD.url.
   */
  function searchPicks({ id, placeholder, light = false, onOpen, onEscape }) {
    const lib = AFD.lib.search;
    const results = `${LANG === "en" ? "/en" : ""}/search`;
    const listId = `${id}-picks`;
    picksInstances += 1;
    const instance = `afd-p${picksInstances}`;
    const optionId = (position) => `${instance}-option-${position}`;
    const label = t("ds.searchLabel");
    let value = "";
    let active = -1;
    let destroyed = false;
    let options = [];
    // Only the current query may offer a destination, including during the pause before the request.
    let state = { status: "idle", answer: null };
    let asked = 0;
    let pause = 0;

    const input = h("input", {
      id,
      role: "combobox",
      autocomplete: "off",
      placeholder,
      "aria-expanded": "false",
      "aria-autocomplete": "list",
      type: "search",
      value: "",
    });
    const status = h("p", { class: "sr-only", role: "status" });
    const root = h("div", { class: light ? "header-search-field is-light" : "header-search-field" }, h("label", { for: id, class: "sr-only" }, label), input, status);
    let list = null;

    function want(query) {
      w.clearTimeout(pause);
      if (!lib || !lib.isAsking(query)) {
        asked += 1;
        state = { status: "idle", answer: null };
        return;
      }
      const ticket = (asked += 1);
      const send = () =>
        lib.ask(query).then(
          (answer) => {
            if (destroyed || ticket !== asked) return;
            state = { status: "ready", answer };
            render();
          },
          () => {
            if (destroyed || ticket !== asked) return;
            state = { status: "failed", answer: null };
            render();
          },
        );
      state = { status: "loading", answer: null };
      pause = w.setTimeout(send, lib.PAUSE_MS);
    }

    function optionsNow() {
      if (!lib) return { state: { status: "idle", answer: null }, options: [] };
      return { state, options: lib.pickOptions(state, value, results) };
    }

    function render() {
      const now = optionsNow();
      const state = now.state;
      options = now.options || [];
      const asking = lib ? lib.isAsking(value) : false;
      if (active >= options.length) active = -1;
      const activeId = active >= 0 && active < options.length ? optionId(active) : null;
      setFlag(input, "aria-expanded", options.length > 0);
      setAttr(input, "aria-controls", options.length > 0 ? listId : null);
      setAttr(input, "aria-activedescendant", activeId);
      if (options.length > 0) {
        const next = h("div", { class: "header-picks", id: listId, role: "listbox", "aria-label": label });
        options.forEach((option, position) => {
          const target = lib.optionHref(option);
          const link = h("a", { id: optionId(position), role: "option", "aria-selected": position === active ? "true" : "false", tabindex: "-1", href: url(target) });
          if (option.kind === "pick") {
            append(link, [h("span", {}, option.entry.name), h("small", {}, lib.pickLine(kindWord(option.entry.kind), option.entry))]);
          } else {
            append(link, [h("span", {}, t("site.shell.searchAll")), " ", option.total === null ? null : h("small", {}, String(option.total))]);
          }
          link.addEventListener("click", (event) => {
            const plain = event.button === 0 && !event.metaKey && !event.ctrlKey && !event.shiftKey && !event.altKey;
            if (!plain) return;
            event.preventDefault();
            onOpen(target);
          });
          next.append(link);
        });
        if (list === null) input.after(next);
        else list.replaceWith(next);
        list = next;
      } else if (list !== null) {
        list.remove();
        list = null;
      }
      const none = asking && state.status === "ready" && state.answer.total === 0;
      const words = asking && state.status === "ready" ? (none ? t("site.shell.searchNone") : t("site.shell.searchResults", { count: state.answer.total })) : "";
      setAttr(status, "class", none ? "header-picks fb-search-none" : "sr-only");
      if (status.textContent !== words) status.textContent = words;
    }

    function change(next) {
      want(next);
      active = -1;
      value = next;
      if (input.value !== next) input.value = next;
      input.setAttribute("value", next);
      render();
    }

    input.addEventListener("input", () => change(input.value));
    input.addEventListener("keydown", (event) => {
      if (event.isComposing) return;
      if (event.key === "ArrowDown" || event.key === "ArrowUp") {
        if (options.length === 0) return;
        event.preventDefault();
        active = lib.nextActive(active, event.key, options.length);
        render();
        if (id === "header-search" && input.closest(".home-search")) {
          list?.querySelector('[aria-selected="true"]')?.scrollIntoView({ block: "nearest" });
        }
      } else if (event.key === "Enter") {
        event.preventDefault();
        const target = lib ? lib.enterHref(options, active, value, results) : null;
        if (target !== null) onOpen(target);
      } else if (event.key === "Escape") {
        if (value !== "") {
          event.preventDefault();
          change("");
        } else if (onEscape !== undefined) {
          event.preventDefault();
          onEscape();
        }
      }
    });
    render();
    return {
      root,
      input,
      destroy() {
        destroyed = true;
        w.clearTimeout(pause);
      },
    };
  }

  /** Leaves for a site path, as router.push does on the Node site: the page at its WordPress address. */
  function navigate(sitePath) {
    w.location.assign(url(sitePath));
  }

  // ------------------------------------------------------------------------------------------------------------------
  // The header (components/shell/Header) and the menu panel (components/shell/MenuPanel), which share whether the menu
  // is open (FrameNav).

  const ENTRANCE_DELAY_MS = 10;

  function initFrame() {
    const header = d.querySelector('header[data-afd="FrameNav"]') || d.querySelector("header.header");
    const cluster = header === null ? null : header.querySelector(".header-cluster");
    const searchButton = cluster === null ? null : cluster.querySelector(":scope > button.hbtn--search");
    const listButton = cluster === null ? null : cluster.querySelector(':scope > button[aria-haspopup="dialog"]');
    const menuButton = d.getElementById("menu-toggle");
    const light = header !== null && header.classList.contains("header--light");

    // Use the same dialog on every route, with inline search for older browsers.
    const dialogSearch = searchButton && typeof HTMLDialogElement !== "undefined" && HTMLDialogElement.prototype.showModal;
    let searchPanel = null;
    if (dialogSearch) {
      searchButton.setAttribute("aria-haspopup", "dialog");
      searchButton.setAttribute("aria-controls", "home-search");
      searchButton.setAttribute("aria-label", searchButton.textContent.replace("+", "").trim());
    }
    let headerSearch = null;
    function closeSearch() {
      if (headerSearch === null) return;
      headerSearch.destroy();
      if (searchPanel) {
        searchPanel.close();
        searchPanel.remove();
        searchPanel = null;
      }
      headerSearch.root.remove();
      headerSearch = null;
      setLeadingText(searchButton, `${t("ds.search")} `);
      setFlag(searchButton, "aria-expanded", false);
      searchButton.focus();
    }
    function openSearch() {
      if (headerSearch !== null || cluster === null || !AFD.lib.search) return;
      headerSearch = searchPicks({
        id: "header-search",
        placeholder: t("site.shell.searchPlaceholder"),
        light,
        onOpen: (target) => {
          closeSearch();
          navigate(target);
        },
        onEscape: closeSearch,
      });
      if (dialogSearch) {
        const close = h("button", { type: "button", class: "hbtn" }, t("ds.close"), plus());
        close.addEventListener("click", closeSearch);
        headerSearch.input.autofocus = true;
        searchPanel = h("dialog", { class: "home-search", id: "home-search", "aria-label": t("ds.searchLabel") },
          h("div", { class: "shell" },
            h("div", { class: "home-search-top" }, h("span", { class: "kicker" }, t("ds.search")), close),
            headerSearch.root));
        searchPanel.addEventListener("cancel", (event) => {
          event.preventDefault();
          closeSearch();
        });
        searchPanel.addEventListener("click", (event) => {
          if (event.target === searchPanel && event.clientY >= searchPanel.getBoundingClientRect().bottom) closeSearch();
        });
        d.body.append(searchPanel);
        searchPanel.showModal();
      } else {
        searchButton.before(headerSearch.root);
        setLeadingText(searchButton, `${t("ds.close")} `);
      }
      setFlag(searchButton, "aria-expanded", true);
      headerSearch.input.focus();
    }
    if (searchButton !== null) searchButton.addEventListener("click", () => withWords(() => (headerSearch !== null ? closeSearch() : openSearch())));

    // «Λίστα»: the saved list's drawer, and the count on the button.
    const listRoot = d.getElementById("list-drawer") || d.querySelector('[data-afd="Shortlist"]');
    const list = listRoot === null ? null : initShortlist(listRoot);
    if (listButton !== null) {
      if (list !== null) {
        listButton.addEventListener("click", () => list.drawer.show(listButton));
        list.drawer.subscribe((open) => {
          setFlag(listButton, "aria-expanded", open);
          if (open) hideToast();
        });
      }
      const short = listButton.firstChild?.textContent.trim() || t("site.shell.listShort");
      const full = listButton.getAttribute("aria-label") || short;
      const badge = h("span", { class: "header-count type-caption ad-tech", "aria-hidden": "true", hidden: true });
      listButton.insertBefore(badge, listButton.querySelector(".xplus"));
      savedRenderers.add((items) => {
        const count = items.length > 0 ? ` (${items.length})` : "";
        setAttr(listButton, "aria-label", full + count);
        badge.hidden = items.length === 0;
        badge.textContent = items.length > 99 ? "99+" : String(items.length);
      });
    }

    // «Μενού»: the menu panel.
    let menu = null;
    let opening = false;
    function closeMenu() {
      if (menu === null) return;
      const closing = menu;
      menu = null;
      closing.close();
      if (menuButton !== null) {
        setLeadingText(menuButton, `${t("ds.menu")} `);
        setFlag(menuButton, "aria-expanded", false);
      }
      const returnTo = d.getElementById(closing.returnFocusTo);
      if (returnTo !== null) returnTo.focus({ preventScroll: true });
    }
    function openMenu(fromTouch = false) {
      if (menu !== null || opening || header === null) return;
      opening = true;
      Promise.all([messages(), shell()]).then(
        ([, data]) => {
          opening = false;
          const nav = data && data.FrameNav;
          if (menu !== null || !nav || !nav.menu) return;
          if (menuButton !== null) {
            setLeadingText(menuButton, `${t("ds.close")} `);
            setFlag(menuButton, "aria-expanded", true);
          }
          menu = menuPanel(header, nav.menu, closeMenu, menuButton !== null ? menuButton.getAttribute("aria-controls") || "menu-panel" : "menu-panel", fromTouch);
        },
        () => {
          opening = false;
        },
      );
    }
    if (menuButton !== null) menuButton.addEventListener("click", (event) => (menu !== null ? closeMenu() : openMenu(event.pointerType === "touch")));

    AFD.frame = Object.assign(AFD.frame || {}, { openSearch: () => withWords(openSearch), closeSearch, openMenu, closeMenu, list });
  }

  /** The menu panel, drawn after the header while open (OpenMenuPanel). Returns { close, returnFocusTo }. */
  function menuPanel(header, data, onClose, panelId, fromTouch) {
    const current = (href) => (SITE_PATH !== null && href === SITE_PATH ? "page" : null);
    const link = (href, attributes, ...children) => h("a", { ...attributes, href: url(href) }, ...children);

    const search = searchPicks({
      id: "panel-search",
      placeholder: t("site.shell.panelSearch"),
      onOpen: (target) => {
        onClose();
        navigate(target);
      },
    });
    const en = LANG === "en";
    const groups = data.columns.flat();
    // Load only the pictured category, from the theme's configured media store.
    const sources = {
      tiles: "/media/wow-design/abbey-stone/1-2.webp",
      sanitary: "/media/ceramica-cielo/enjoy/20260224-8616-enjoy-collection-img-2.webp",
      furniture: "/media/ceramica-cielo/ares/20260612-9315-ares-vert-3.webp",
      mirrors: "/media/antonio-lupi/collage/collage-opening-1607350168917-home-page.webp",
      accessories: "/media/decor-walther/brownie/brownie-sbg-1-06.webp",
      taps: "/media/treemme/aurelia/aurelia-ambient-02.webp",
      "natural-materials": "/media/euval/matheria/83-10-koren-still.webp",
      parquet: "/media/original-parquet/impregnati/tintonocemiele-ambientazione.webp",
      "wall-panels": "/media/4design/arch/arch-copertina-arch-new.webp",
      kitchens: "/media/scavolini/poetica/card.webp",
      wellness: "/media/effe/yoku/sh-gallery-1.webp",
      radiators: "/media/tubes/terre/tubes-terre-terracotta-trasparente-lr-02.webp",
      shading: "/media/mutina/emisferi/ambient-02-17497-z-260608-mutina-0359-2640.webp",
      enclosures: "/img/categories/enclosures-indissima-walk-in.jpg",
      ...(data.categoryImages || {}),
    };
    const wide = w.matchMedia("(min-width: 851px)");
    const dest = (e) => link(e.href, { "aria-current": current(e.href) }, e.label.replace(/\s*↗$/u, ""));
    const make = (c, ...nodes) => h("div", { class: c }, ...nodes);
    const button = (label, fn) => {
      const b = h("button", { type: "button" }, label);
      b.onclick = fn;
      return b;
    };
    const scrim = make("panel-scrim");
    scrim.setAttribute("aria-hidden", "true");
    const close = button(en ? "Close" : "Κλείσιμο", onClose);
    close.className = "exit";
    const shade = h("img", { alt: "" }),
      caption = h("span", {}),
      picture = h("a", { class: "still" }, shade, caption);
    const list = make("directory"),
      body = make("spread", list, picture);
    let last, selection;
    shade.onerror = () => {
      shade.hidden = true;
    };
    shade.onload = () => {
      shade.hidden = false;
    };
    function show(key, e) {
      if (!e || last === key) return;
      last = key;
      selection = e;
      if (wide.matches && sources[key]) shade.src = media(sources[key]);
      shade.hidden = !sources[key];
      caption.textContent = e.label;
      picture.href = url(e.href);
      if (wide.matches && !matchMedia("(prefers-reduced-motion: reduce)").matches)
        shade.animate([{ opacity: 0.55 }, { opacity: 1 }], { duration: 280 });
      list.querySelectorAll(".line").forEach((row) => row.classList.toggle("chosen", row.dataset.key === key));
    }
    function row(e, key, g) {
      const a = dest(e),
        r = make("line", a);
      r.dataset.key = key;
      const block = make("branch", r);
      block.onmouseenter = block.onfocusin = () => show(key, e);
      if (g?.links.length) {
        const inner = make("fold-inner", make("choices", ...g.links.map(dest)));
        const fold = make("fold", inner);
        fold.id = "options-" + key;
        fold.setAttribute("inert", "");
        const more = button("", () => {
          const open = fold.hasAttribute("inert");
          more.setAttribute("aria-expanded", String(open));
          fold.toggleAttribute("inert", !open);
          show(key, e);
        });
        more.setAttribute("aria-label", (en ? "Subcategories · " : "Υποκατηγορίες · ") + e.label);
        more.setAttribute("aria-controls", fold.id);
        more.setAttribute("aria-expanded", "false");
        fold.addEventListener("keydown", (ev) => {
          if (ev.key === "Escape") {
            ev.preventDefault();
            more.focus();
            more.click();
          }
        });
        r.append(more);
        block.append(fold);
      }
      return block;
    }
    const col = (label, rows) => make("column", h("h2", {}, label), ...rows);
    const group = (title, ids) =>
      col(
        title,
        ids
          .map((id) => groups.find((g) => g.id === id))
          .filter(Boolean)
          .map((g) => row(g.title, g.id, g)),
      );
    const products = button(en ? "Products" : "Προϊόντα", () => draw(0)),
      rooms = button(en ? "Spaces" : "Χώροι", () => draw(1)),
      info = button(en ? "More" : "Περισσότερα", () => draw(2));
    close.setAttribute("aria-label", en ? "Close" : "Κλείσιμο");
    const top = make("top", products, rooms, info, ...data.library.links.map(dest), close);
    const bottom = make("below", dest(data.allProducts), ...data.showrooms.links.map(dest), dest(data.enquiry));
    const panel = h(
      "div",
      {
        id: panelId,
        class: "menu-panel concept",
        tabindex: "-1",
        role: "dialog",
        "aria-modal": "true",
        "aria-label": en ? "Menu" : "Μενού",
      },
      make("inside", top, make("menu-search", search.root), body, bottom),
    );
    const first = ["tiles", "natural-materials", "parquet", "wall-panels", "shading", "kitchens", "wellness"];
    const second = ["sanitary", "taps", "furniture", "mirrors", "enclosures", "accessories", "radiators"];
    for (const g of groups) if (!first.includes(g.id) && !second.includes(g.id)) first.push(g.id);
    let activeSection = 0;
    function draw(i) {
      activeSection = i;
      last = null;
      [products, rooms, info].forEach((b, j) => b.setAttribute("aria-pressed", String(i === j)));
      if (i === 0)
        list.replaceChildren(
          group(en ? "Surfaces & fittings" : "Επιφάνειες & εξοπλισμός", first),
          group(en ? "Bathroom & heating" : "Μπάνιο & θέρμανση", second),
        );
      if (i === 1)
        list.replaceChildren(
          col(
            en ? "By space" : "Ανά χώρο",
            data.spaces.links.map((e, j) => row(e, ["sanitary", "kitchens", "tiles", "shading"][j])),
          ),
          col("Showrooms", data.showrooms.links.map(dest)),
        );
      if (i === 2)
        list.replaceChildren(
          col(en ? "Explore" : "Ανακαλύψτε", data.library.links.map(dest)),
          col("Showrooms", data.showrooms.links.map(dest)),
        );
      panel.scrollTop = 0;
      show(
        i === 1 ? "sanitary" : "tiles",
        i === 1 ? data.spaces.links[0] : (groups.find((g) => g.id === "tiles")?.title ?? groups[0]?.title),
      );
    }
    function resizeMenu() {
      if (wide.matches && activeSection === 2) draw(0);
      else if (wide.matches && selection) {
        const key = last;
        last = null;
        show(key, selection);
      }
    }
    wide.addEventListener("change", resizeMenu);
    draw(0);
    scrim.onclick = onClose;
    panel.addEventListener("click", (ev) => {
      if (ev.target instanceof Element && ev.target.closest("a") && !ev.defaultPrevented) onClose();
    });
    header.after(scrim, panel);
    const removeLayer = escapeLayer(panel, onClose);
    const entrance = setTimeout(() => panel.classList.add("open"), ENTRANCE_DELAY_MS);
    // Touch opens the menu without activating the on-screen keyboard.
    focusInside(panel, !wide.matches && !fromTouch ? search.input : panel);
    d.body.classList.add("panel-open");
    const onKeyDown = (event) => {
      if (event.key === "Tab") trapTab(event, panel);
    };
    d.addEventListener("keydown", onKeyDown);

    return {
      returnFocusTo: "menu-toggle",
      close() {
        clearTimeout(entrance);
        removeLayer();
        d.removeEventListener("keydown", onKeyDown);
        wide.removeEventListener("change", resizeMenu);
        search.destroy();
        scrim.remove();
        panel.remove();
        d.body.classList.remove("panel-open");
      },
    };
  }

  // ------------------------------------------------------------------------------------------------------------------
  // The saved list's drawer (components/ui/Shortlist): its rows follow the store; removing a row hands focus on.

  // A read-only snapshot, carried in the fragment (never in a request). Include just catalogue
  // fields. Give rooms ordinal numbers instead of exporting a customer's private project names.
  const shareStart = "#shortlist=";
  function catalogueHref(href) {
    if (typeof href !== "string" || href.length > 700 ||
      !/^\/(?:en\/)?(?:products|collections)\/[a-z0-9][a-z0-9-]*\/?(?:\?[a-zA-Z0-9%_&=+.-]+)?(?:#[a-z0-9-]+)?$/u.test(href)) return false;
    const params = new URL(href, w.location.origin).searchParams;
    return Array.from(params).every(([key, value]) =>
      /^(?:fin|cod|bas|cab|tow|sel|col|sur|fn|g|m|f|t|c|w|cc|cf|o|a|af)$/u.test(key)
      && !/[\p{Cc}\p{Cf}]/u.test(value));
  }
  function listAddress(items) {
    const groups = new Map([["", 0]]);
    const rows = items.map(item => {
      const room = groupOf(item);
      if (!groups.has(room)) groups.set(room, groups.size);
      return [item.href, item.brand, item.name, item.sel || "", samplePath(item.image), samplesOf(item), groups.get(room)];
    });
    const data = encodeURIComponent(JSON.stringify(rows)).replace(/%([0-9A-F]{2})/gu, (_, pair) =>
      String.fromCharCode(parseInt(pair, 16)));
    const fragment = shareStart + w.btoa(data).replaceAll("/", "_").replaceAll("+", "-").replace(/=+$/u, "");
    return readShared(fragment) ? url(LANG === "en" ? "/en" : "/") + fragment : null;
  }
  function readShared(fragment) {
    if (!fragment.startsWith(shareStart) || fragment.length > 32000) return null;
    try {
      const bytes = w.atob(fragment.slice(shareStart.length).replaceAll("_", "/").replaceAll("-", "+"));
      const rows = JSON.parse(decodeURIComponent(Array.from(bytes, c => "%" + c.charCodeAt(0).toString(16).padStart(2, "0")).join("")));
      if (!Array.isArray(rows) || !rows.length || rows.length > 150) return null;
      const products = rows.map(([href, brand, name, sel, image, samples, number]) => {
        if (!catalogueHref(href) || ![brand, name, sel].every(value => typeof value === "string" && value.length < 700 &&
            !/[\p{Cc}\p{Cf}]/u.test(value)) || !name.trim() || !Number.isInteger(number) || number < 0 ||
            number > rows.length || !Array.isArray(samples)) throw new Error("Invalid shortlist");
        const room = number ? listText("Ομάδα ", "Group ") + number : "";
        return { href, brand, name, sel, image: samplePath(image), samples: samples.slice(0, 3).map(samplePath).filter(Boolean), room };
      }).filter(productItem);
      return products.length ? products : null;
    } catch { return null; }
  }

  function initShortlist(root) {
    const body = root.querySelector(".ad-drawer__body > div");
    const empty = body?.querySelector(".ad-shortlist__empty");
    const foot = root.querySelector(".ad-drawer__foot");
    const title = root.querySelector(".ad-drawer__head .ad-h3");
    const ownTitle = Array.from(title.childNodes);
    const control = drawer(root);
    let organising = false;
    let shared = null;
    const ungrouped = listText("Χωρίς ομάδα", "Ungrouped");
    const newGroup = listText("Νέα ομάδα…", "New group…");
    const action = (label, run) => {
      const button = h("button", { type: "button", class: "shortlist-action" }, label);
      button.addEventListener("click", run);
      return button;
    };
    const tools = h("div", { class: "shortlist-tools" });
    const output = h("div", { class: "shortlist-output", role: "status", hidden: true });
    const organise = action("", () => {
      organising = !organising;
      render(savedItems());
    });
    const share = action(listText("Κοινοποίηση", "Share"), () => {
      if (!output.hidden) { hideOutput(); return; }
      const address = listAddress(savedItems());
      share.setAttribute("aria-expanded", "true");
      output.hidden = false;
      if (!address) {
        output.replaceChildren(listText("Η λίστα δεν χωρά σε έναν σύνδεσμο.", "This list cannot fit in one link."));
        return;
      }
      const privacy = listText("Κοινοποιούνται μόνο τα είδη και οι ομάδες με αριθμούς.", "Only the items and numbered groups are shared.");
      const input = h("input", { type: "text", readonly: true, "aria-label": listText("Σύνδεσμος λίστας", "List link"), value: address });
      const copy = action(listText("Αντιγραφή", "Copy"), async () => {
        try {
          await w.navigator.clipboard.writeText(address);
          copy.textContent = listText("Αντιγράφηκε", "Copied");
        } catch { input.focus(); input.select(); }
      });
      input.addEventListener("focus", () => input.select());
      output.replaceChildren(h("p", {}, privacy), input, copy);
    });
    function hideOutput() {
      share.setAttribute("aria-expanded", "false");
      output.hidden = true;
      output.replaceChildren();
    }
    tools.append(organise, share);
    body.before(tools, output);

    function move(items, name) {
      for (const item of items) {
        details.set(item.id, { group: cleanGroup(name), samples: samplesOf(item) });
      }
      persistDetails();
      render(savedItems());
      d.dispatchEvent(new CustomEvent("afd:shortlist-group"));
      const target = Array.from(body.querySelectorAll("select")).find(node => node.dataset.entry === items[0].id);
      (target || organise).focus();
    }
    function nameGroup(anchor, items, previous) {
      const input = h("input", { type: "text", value: previous, maxlength: "48", required: true,
        placeholder: listText("π.χ. Κύριο μπάνιο", "e.g. Main bathroom"),
        "aria-label": listText("Χώρος ή έργο", "Room or project") });
      const cancel = action(listText("Ακύρωση", "Cancel"), () => {
        editor.remove();
        if (anchor instanceof HTMLSelectElement) anchor.value = groupOf(items[0]);
        anchor.focus();
      });
      const editor = h("form", { class: "shortlist-editor" },
        h("label", {}, listText("Χώρος ή έργο", "Room or project"), input),
        h("button", { class: "shortlist-action", type: "submit" }, listText("Αποθήκευση", "Save")), cancel);
      editor.addEventListener("submit", event => {
        event.preventDefault();
        if (cleanGroup(input.value)) move(items, input.value);
        else input.focus();
      });
      body.querySelector(".shortlist-editor")?.querySelector("button[type=button]")?.click();
      anchor.closest("li, .shortlist-group").append(editor);
      input.focus();
      input.select();
    }
    function row(item, rooms) {
      const thumb = item.image
        ? h("img", { alt: "", loading: "lazy", width: "112", height: "112", decoding: "async", src: media(item.image) })
        : h("span", { class: "ad-shortlist__thumb" });
      const samples = shared ? item.samples : samplesOf(item);
      const choice = h("a", { class: "ad-shortlist__choice", href: url(item.href) },
        h("span", { class: "ad-brand-label" }, item.brand),
        h("span", { class: "ad-label" }, item.name),
        samples.length ? h("span", { class: "shortlist-samples" }, samples.map(path =>
          h("img", { src: media(path), width: 26, height: 26, alt: "", loading: "lazy" }))) : null,
        item.sel ? h("span", { class: "ad-shortlist__selection ad-body-sm ad-tech" }, item.sel) : null);
      const info = h("div", { class: "shortlist-info" }, choice);
      const result = h("li", { class: "ad-shortlist__item" }, thumb, info);
      if (shared) return result;
      if (item.kind === "selection" && catalogueHref(item.href) && !item.href.includes("#")) {
        info.append(h("a", { class: "shortlist-action", href: url(item.href) + "#edit-shortlist",
          "aria-label": listText("Αλλαγή επιλογής", "Edit selection") + " · " + item.name }, listText("Αλλαγή", "Edit")));
      }
      if (organising) {
        const select = h("select", { "data-entry": item.id, "aria-label": listText("Μετακίνηση", "Move") + " · " + item.name },
          h("option", { value: "" }, ungrouped), rooms.map(room => h("option", { value: room }, room)), h("option", {}, newGroup));
        select.value = groupOf(item);
        select.addEventListener("change", () => {
          if (select.selectedIndex === select.length - 1) nameGroup(select, [item], "");
          else move([item], select.value);
        });
        info.append(select);
      }
      const remove = h("button", { type: "button", class: "ad-iconbtn", "aria-label": removeLabel() + " · " + item.name,
        "aria-description": item.sel }, icon("close"));
      remove.addEventListener("click", () => {
        const index = Array.from(body.querySelectorAll(".ad-iconbtn")).indexOf(remove);
        store.remove(item.id);
        const buttons = body.querySelectorAll(".ad-iconbtn");
        (buttons[Math.min(index, buttons.length - 1)] || control.closeButton)?.focus();
      });
      result.append(remove);
      return result;
    }

    function render(personal) {
      if (!control.open) return;
      const items = shared || personal;
      hideOutput();
      tools.hidden = Boolean(shared) || !items.length;
      foot.hidden = Boolean(shared) || !items.length;
      if (!items.length) {
        organising = false;
        body.replaceChildren(empty || h("p", { class: "ad-shortlist__empty" }, t("site.enquiry.listEmpty")));
        return;
      }
      organise.textContent = organising ? listText("Τέλος", "Done") : listText("Οργάνωση", "Organise");
      setFlag(organise, "aria-pressed", organising);
      const groups = new Map();
      for (const item of items) {
        const group = shared ? item.room : groupOf(item);
        if (!groups.has(group)) groups.set(group, []);
        groups.get(group).push(item);
      }
      const rooms = Array.from(groups.keys()).filter(Boolean);
      const fragment = d.createDocumentFragment();
      for (const [group, entries] of groups) {
        if (rooms.length) {
          const label = h("div", { class: "shortlist-group" }, h("h3", {}, group || ungrouped));
          if (group && organising && !shared) {
            const rename = action(listText("Μετονομασία", "Rename"), () => nameGroup(rename, entries, group));
            label.append(rename);
          }
          fragment.append(label);
        }
        fragment.append(h("ul", {}, entries.map(item => row(item, rooms))));
      }
      body.replaceChildren(fragment);
    }
    function showShared() {
      if (!w.location.hash.startsWith(shareStart)) return;
      shared = readShared(w.location.hash);
      if (!shared) {
        toast(listText("Ο σύνδεσμος λίστας δεν είναι έγκυρος.", "This list link is invalid."));
        return;
      }
      const heading = listText("Κοινόχρηστη λίστα", "Shared list") + " (" + shared.length + ")";
      title.textContent = heading;
      root.setAttribute("aria-label", heading);
      if (control.open) render(savedItems());
      else control.show();
    }
    const originalLabel = root.getAttribute("aria-label");
    control.subscribe(open => {
      if (open) { render(savedItems()); return; }
      organising = false;
      if (shared) {
        shared = null;
        title.replaceChildren(...ownTitle);
        root.setAttribute("aria-label", originalLabel);
        if (w.location.hash.startsWith(shareStart)) w.history.replaceState(w.history.state, "", w.location.pathname + w.location.search);
      }
      renderSaved();
    });
    w.addEventListener("hashchange", () => {
      if (shared && !w.location.hash.startsWith(shareStart)) control.close();
      showShared();
      beginEdit();
    });
    savedRenderers.add(render);
    return { drawer: control, render, showShared };
  }

  // ------------------------------------------------------------------------------------------------------------------
  // The breadcrumb's «…» (components/shell/Breadcrumb): the whole trail, and focus on to its first link.

  d.addEventListener("click", (event) => {
    const button = event.target instanceof Element ? event.target.closest("nav.crumb li.crumb-more > button") : null;
    if (button === null) return;
    const nav = button.closest("nav.crumb");
    if (!nav.classList.contains("expanded")) {
      const rest = Array.from(nav.classList).filter((name) => name !== "crumb" && name !== "expanded");
      nav.setAttribute("class", ["crumb", "expanded", ...rest].join(" "));
    }
    const trail = nav.querySelector(":scope > ol");
    const first = trail === null ? null : trail.querySelector("a");
    if (first !== null) first.focus();
  });

  // ------------------------------------------------------------------------------------------------------------------
  // next/image: a picture that fails once the page runs shows its alt text (the transparent colour comes off).

  d.addEventListener(
    "error",
    (event) => {
      const image = event.target;
      if (!(image instanceof HTMLImageElement) || !image.hasAttribute("data-nimg")) return;
      if (image.style.color === "transparent") image.style.removeProperty("color");
    },
    true,
  );

  // ------------------------------------------------------------------------------------------------------------------
  // Start.

  // On a phone the two original actions travel together. Sticky stops at the end of the product sheet,
  // so related cards and the enquiry form never sit underneath a different product's save button.
  function phoneActions() {
    if (!store || !w.matchMedia) return;
    const sheet = d.querySelector("main :is(.sp-sheet, .tp-sheet, .ps-sheet, .fb-product-sheet, .tc-order)");
    if (!sheet) return;
    const save = sheet.querySelector(".sp-save, .tp-save, .ps-save, .fb-product-action [data-afd=SaveToggle], .tc-save");
    const ask = sheet.querySelector(".sp-actions > a[data-request], .tp-ask, .ps-request, .fb-product-action > a.ad-btn--primary, a[data-request=tile]");
    if (!save || !ask || save.hidden) return;
    const phone = w.matchMedia("(max-width: 760px)");
    const label = save.getAttribute("aria-label");
    const add = h("span", { class: "mobile-add" }, icon("plus"), LANG === "en" ? "Add to list" : "Προσθήκη στη λίστα");
    const kept = h("span", { class: "mobile-in-list" }, icon("check"), LANG === "en" ? "In your list" : "Στη λίστα");
    const bar = h("div", { class: "mobile-actions type-label" });
    // Paired finish links are interactive. Plain readouts stay with their controls in the sheet.
    const selection = sheet.querySelector(".sp-finish-links");
    const selectionAt = d.createComment("finishes");
    const saveAt = d.createComment("save");
    const askAt = d.createComment("enquiry");

    function layout() {
      const focused = d.activeElement;
      const keyboard = focused?.matches(":focus-visible");
      if (phone.matches) {
        save.before(saveAt);
        ask.before(askAt);
        save.removeAttribute("aria-label");
        save.append(add, kept);
        if (selection) {
          selection.before(selectionAt);
          bar.append(selection);
        }
        bar.append(save, ask);
        sheet.append(bar);
      } else if (bar.isConnected) {
        saveAt.replaceWith(save);
        askAt.replaceWith(ask);
        if (selection) selectionAt.replaceWith(selection);
        add.remove();
        kept.remove();
        setAttr(save, "aria-label", label);
        bar.remove();
      }
      if (focused === ask || focused === save || selection?.contains(focused)) {
        focused.focus({ preventScroll: true });
        if (keyboard) focused.scrollIntoView({ block: "nearest", behavior: "instant" });
      }
    }

    layout();
    phone.addEventListener("change", layout);
  }

  function initFooter() {
    const footer = d.querySelector("footer.footer");
    const map = footer?.querySelector(".footer-sitemap");
    const title = map?.querySelector("h2");
    const groups = [...(map?.querySelectorAll(".footer-col") || [])];
    if (!title || !groups.length || groups.some((g) => !g.querySelector(".kicker"))) return;
    const en = LANG === "en";
    const contact = h("div", { class: "footer-direct" });
    // Match the localized showroom links to the pack's public contact directory.
    const directory = config.contacts;
    for (const link of map.querySelectorAll("a[href]")) {
      const address = link.querySelector("small");
      if (!address || !link.pathname.includes("/showrooms/")) continue;
      const name = link.firstChild.textContent.trim();
      const room = directory?.showrooms?.find((item) => item.showroom === name);
      const email = room?.email || directory?.email;
      contact.append(h("address", {},
        h("a", { class: "room-name", href: link.href }, name),
        h("span", {}, address.textContent),
        (room?.phones || []).map((phone) => h("a", { href: phone.href }, phone.label)),
        email && h("a", { href: email.href }, email.label),
      ));
    }
    const intro = h("div", { class: "footer-intro" });
    title.before(intro);
    intro.append(title, contact);
    const rows = groups.map((group, index) => {
      const label = group.querySelector(".kicker");
      const id = "afd-footer-" + index;
      const content = h("div", { class: "footer-links" }, [...group.querySelectorAll("a")]);
      const panel = h("div", { id, class: "footer-fold", inert: true }, content);
      const button = h(
        "button",
        { type: "button", "aria-controls": id, "aria-expanded": "false" },
        label.textContent,
        h("i", { "aria-hidden": "true" }),
      );
      group.replaceChildren(button, panel);
      return { button, panel };
    });
    function select(item) {
      for (const row of rows) {
        row.button.setAttribute("aria-expanded", String(item === row));
        row.panel.toggleAttribute("inert", item !== row);
      }
    }
    for (const row of rows) {
      row.button.addEventListener("click", () => select(row.panel.hasAttribute("inert") ? row : null));
      row.button.parentElement.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && !row.panel.hasAttribute("inert")) {
          event.preventDefault();
          select(null);
          row.button.focus();
        }
      });
    }
    const bottom = footer.querySelector(".footer-bottom");
    if (bottom) {
      const up = h("button", { type: "button", class: "footer-up" }, en ? "Back to top" : "Πάνω", h("i", { "aria-hidden": "true" }));
      up.addEventListener("click", () => {
        d.querySelector("header a[href], header button")?.focus({ preventScroll: true });
        w.scrollTo({ top: 0, behavior: w.matchMedia("(prefers-reduced-motion: reduce)").matches ? "instant" : "smooth" });
      });
      bottom.append(up);
    }
    footer.classList.add("footer-index");
  }

  function start() {
    initFrame();
    initFooter();
    // Wait for the deferred family scripts to bind and restore their controls before moving either one.
    if (d.readyState === "complete") phoneActions();
    else w.addEventListener("DOMContentLoaded", phoneActions, { once: true });
    for (const button of d.querySelectorAll('[data-afd="SaveToggle"]')) saveToggle(button, island(button));
    // Words are fetched at the visitor's first sign of use, so that the first click finds them, and otherwise once the
    // page has loaded and the browser is idle: the Node site has its words in the page, so a first action there never
    // waits for them, and here the page families draw a first change only once they have them.
    const early = () => {
      for (const type of ["pointerover", "focusin", "touchstart", "keydown"]) d.removeEventListener(type, early, true);
      messages().catch(() => undefined);
    };
    for (const type of ["pointerover", "focusin", "touchstart", "keydown"]) d.addEventListener(type, early, { capture: true, passive: true });
    const whenIdle = () => (typeof w.requestIdleCallback === "function" ? w.requestIdleCallback(early, { timeout: 2000 }) : w.setTimeout(early, 200));
    if (d.readyState === "complete") whenIdle();
    else w.addEventListener("load", whenIdle, { once: true });
    if (store !== null) {
      store.subscribe(() => {
        let prune = false;
        for (const id of details.keys()) {
          if (!store.has(id)) { details.delete(id); prune = true; }
        }
        if (prune) persistDetails();
        renderSaved();
      });
      store.load();
      beginEdit();
      AFD.frame?.list?.showShared();
    }
    AFD.ready = true;
  }

  AFD.ui = Object.freeze({
    h,
    append,
    icon,
    plus,
    go,
    withGo,
    setFlag,
    setAttr,
    setLeadingText,
    escapeLayer,
    isRendered,
    canFocus,
    tabbables,
    focusInside,
    trapTab,
    inertOutside,
    lockScroll,
    drawer,
    radioGroup,
    disclosure,
    toast,
    withWords,
    searchPicks,
    navigate,
  });
  AFD.saved = Object.freeze({ store, toggle: saveToggle, items: savedItems, groupOf });

  if (d.readyState === "loading") d.addEventListener("DOMContentLoaded", start, { once: true });
  else start();
})();
