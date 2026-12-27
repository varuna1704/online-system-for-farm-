// Small enhancements. Every page also works without this file.
(() => {
  const button = document.querySelector('.menu-button');
  const menu = document.getElementById('menu');
  button?.addEventListener('click', () => {
    const open = menu.classList.toggle('open');
    button.setAttribute('aria-expanded', open);
    button.textContent = open ? 'Close' : 'Menu';
  });

  // Homepage: switch months without reloading the page.
  const months = [...document.querySelectorAll('.months a')];
  const show = (n) => {
    document.querySelectorAll('.month').forEach((el) => { el.hidden = el.dataset.month !== n; });
    months.forEach((a) => a.dataset.month === n ? a.setAttribute('aria-current', 'true') : a.removeAttribute('aria-current'));
  };
  months.forEach((a) => a.addEventListener('click', (e) => {
    if (e.metaKey || e.ctrlKey || e.shiftKey) return;
    e.preventDefault();
    show(a.dataset.month);
    history.replaceState(null, '', a.getAttribute('href'));
  }));
  document.querySelector('.months')?.addEventListener('keydown', (e) => {
    const step = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
    if (!step) return;
    e.preventDefault();
    const at = months.indexOf(document.activeElement);
    const next = months[(at + step + 12) % 12];
    next.focus();
    next.click();
  });

  // Map of India: say which state is under the pointer, and light up its twin in the list of names.
  document.querySelectorAll('.india').forEach((map) => {
    const note = map.querySelector('.india-note');
    const states = [...map.querySelectorAll('a[data-state]')];
    const names = [...document.querySelectorAll('.state-names a[data-state]')];
    const home = states.find((a) => a.hasAttribute('aria-current'));
    const tell = (a) => {
      if (!a) { note.textContent = matchMedia('(hover:hover)').matches ? 'Point at a state, then click to open it.' : 'Tap a state to open it.'; return; }
      const line = (tag, text) => { const el = document.createElement(tag); el.textContent = text; return el; };
      note.replaceChildren(line('strong', a.dataset.name), line('span', `${a.dataset.count} crops`));
      if (a.dataset.few) note.append(line('span', `Local: ${a.dataset.few}`));
    };
    const light = (code) => {
      [...states, ...names].forEach((a) => a.classList.toggle('lit', a.dataset.state === code));
      tell(states.find((a) => a.dataset.state === code) ?? home);
    };
    [...states, ...names].forEach((a) => {
      a.addEventListener('pointerenter', () => light(a.dataset.state));
      a.addEventListener('pointerleave', () => light(''));
      a.addEventListener('focus', () => light(a.dataset.state));
      a.addEventListener('blur', () => light(''));
    });
    tell(home);
  });

  // A photo that can't load leaves a plain tinted panel instead of a broken icon.
  const blank = (img) => img.classList.add('missing');
  document.querySelectorAll('img').forEach((img) => {
    if (img.complete && img.currentSrc && img.naturalWidth === 0) blank(img);
    img.addEventListener('error', () => blank(img));
  });

  document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (e) => { if (!confirm(form.dataset.confirm)) e.preventDefault(); });
  });

  // Library filters apply as soon as one is chosen.
  document.querySelectorAll('form[data-auto] select').forEach((el) => {
    el.addEventListener('change', () => el.form.requestSubmit());
  });
  // Leave empty filters out of the address.
  document.querySelectorAll('form[data-auto]').forEach((form) => {
    form.addEventListener('submit', () => {
      const empty = [...form.elements].filter((el) => el.name && !el.value);
      empty.forEach((el) => { el.disabled = true; });
      setTimeout(() => empty.forEach((el) => { el.disabled = false; }), 0);
    });
  });

  // Photos and introductions from Wikipedia. Until one arrives, or if there is none,
  // the plate with the plant's name stays.
  const API = 'https://en.wikipedia.org/w/api.php?origin=*&format=json&formatversion=2&action=query&redirects=1&';
  const remember = (key, value) => { try { sessionStorage.setItem(key, JSON.stringify(value)); } catch { /* private mode */ } };
  const recall = (key) => { try { return JSON.parse(sessionStorage.getItem(key)); } catch { return null; } };

  const ask = async (titles, extra) => {
    const reply = await fetch(API + extra + '&titles=' + encodeURIComponent(titles.join('|')));
    if (!reply.ok) return {};
    const { query } = await reply.json();
    const next = {};
    [...(query?.normalized ?? []), ...(query?.redirects ?? [])].forEach((r) => { next[r.from] = r.to; });
    const pages = Object.fromEntries((query?.pages ?? []).map((p) => [p.title, p]));
    return Object.fromEntries(titles.map((t) => {
      let name = t;
      for (let i = 0; i < 4 && next[name]; i += 1) name = next[name];
      return [t, pages[name]];
    }));
  };
  const isPhoto = (name) => /\.(jpe?g|png|webp)$/i.test(name ?? '') && !/map|distribution|range/i.test(name);

  const place = (box, info) => {
    if (!info) return;
    const img = new Image();
    img.alt = '';
    img.decoding = 'async';
    img.onload = () => { box.append(img); box.classList.add('has-photo'); };
    img.src = info.src;
    const credit = box.parentElement.querySelector('[data-credit]');
    if (credit) {
      const a = document.createElement('a');
      a.href = 'https://commons.wikimedia.org/wiki/File:' + encodeURIComponent(info.file);
      a.textContent = 'Photo author and licence';
      credit.replaceChildren(a);
      credit.hidden = false;
    }
  };

  const loadPhotos = async (boxes) => {
    const waiting = new Map();
    boxes.forEach((box) => {
      const title = box.dataset.wiki;
      const size = box.closest('.plant-photo') ? 960 : 500;
      box.removeAttribute('data-wiki');
      const known = recall(`photo:${size}:${title}`);
      if (known !== null) { place(box, known); return; }
      const key = `${size}|${title}`;
      waiting.set(key, [...(waiting.get(key) ?? []), box]);
    });
    for (const size of [960, 500]) {
      const titles = [...waiting.keys()].filter((k) => k.startsWith(`${size}|`)).map((k) => k.slice(4));
      for (let i = 0; i < titles.length; i += 50) {
        const batch = titles.slice(i, i + 50);
        ask(batch, `prop=pageimages&piprop=thumbnail|name&pilimit=50&pithumbsize=${size}`).then((found) => {
          batch.forEach((t) => {
            const page = found[t];
            const info = page?.thumbnail && isPhoto(page.pageimage) ? { src: page.thumbnail.source, file: page.pageimage } : false;
            remember(`photo:${size}:${t}`, info);
            waiting.get(`${size}|${t}`).forEach((box) => place(box, info));
          });
        }).catch(() => { /* offline or blocked: the name plates stay */ });
      }
    }
  };
  const pending = (root) => [...root.querySelectorAll('.pic[data-wiki]')].filter((b) => !b.closest('[hidden]'));
  loadPhotos(pending(document));
  months.forEach((a) => a.addEventListener('click', () => loadPhotos(pending(document))));

  const about = document.querySelector('[data-wiki-text]');
  if (about) {
    const title = about.dataset.wikiText;
    ask([title], 'prop=extracts&exintro=1&explaintext=1&exchars=700').then((found) => {
      const page = found[title];
      if (!page?.extract || page.extract.length < 60) return;
      const [text, source] = about.querySelectorAll('p');
      text.textContent = page.extract;
      const a = document.createElement('a');
      a.href = 'https://en.wikipedia.org/wiki/' + encodeURIComponent(page.title.replaceAll(' ', '_'));
      a.textContent = 'Read more on Wikipedia';
      source.append(a, ' (text under CC BY-SA 4.0)');
      about.hidden = false;
    }).catch(() => { /* the section stays hidden */ });
  }

  // Stop double submits.
  document.querySelectorAll('form[method=post]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      if (e.defaultPrevented) return;
      setTimeout(() => form.querySelectorAll('button').forEach((b) => { b.disabled = true; }), 0);
    });
  });
  addEventListener('pageshow', (e) => {
    if (e.persisted) document.querySelectorAll('button:disabled').forEach((b) => { b.disabled = false; });
  });
})();
