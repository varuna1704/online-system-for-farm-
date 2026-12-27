// Small enhancements. Every page also works without this file.
(() => {
  const button = document.querySelector('.menu-button');
  const menu = document.getElementById('menu');
  button?.addEventListener('click', () => {
    const open = menu.classList.toggle('open');
    button.setAttribute('aria-expanded', open);
    button.textContent = open ? 'Close' : 'Menu';
  });

  // A line under the header once the page has moved.
  const head = document.querySelector('.site-head');
  const stick = () => head.classList.toggle('stuck', scrollY > 8);
  stick();
  addEventListener('scroll', stick, { passive: true });

  // Search box: suggestions while typing. Without it, "Search" opens the library.
  const box = document.querySelector('.search-box');
  if (box?.showModal) {
    const form = box.querySelector('form');
    const field = form.querySelector('input');
    const note = form.querySelector('.search-note');
    const list = form.querySelector('.search-list');
    const help = note.textContent;
    let latest = 0;
    let wait;
    const open = (e) => { e.preventDefault(); box.showModal(); field.focus(); field.select(); };
    document.querySelectorAll('.search-open').forEach((a) => a.addEventListener('click', open));
    addEventListener('keydown', (e) => {
      if (e.key === '/' && !box.open && !e.target.closest('input,textarea,select')) open(e);
    });
    form.querySelector('[data-close]').addEventListener('click', () => box.close());
    box.addEventListener('click', (e) => { if (e.target === box) box.close(); });
    const look = async () => {
      const q = field.value.trim();
      const turn = latest += 1;
      if (!q) { list.replaceChildren(); note.textContent = help; return; }
      try {
        const reply = await fetch(`${form.dataset.suggest}?q=${encodeURIComponent(q)}`);
        const { total, plants } = await reply.json();
        if (turn !== latest) return;
        list.replaceChildren(...plants.map((p) => {
          const li = document.createElement('li');
          const a = document.createElement('a');
          a.href = p.url;
          [['strong', p.name], ['span', p.hindi], ['small', p.kind]].forEach(([tag, text]) => {
            const el = document.createElement(tag);
            el.textContent = text;
            if (tag === 'span') el.className = 'hindi';
            a.append(el);
          });
          li.append(a);
          return li;
        }));
        note.textContent = total === 0 ? 'No plant by that name yet. Try another spelling.' : total > plants.length ? `${total} plants match. Press Enter to see them all.` : `${total} ${total === 1 ? 'plant matches' : 'plants match'}.`;
      } catch { note.textContent = 'Press Enter to search.'; }
    };
    field.addEventListener('input', () => { clearTimeout(wait); wait = setTimeout(look, 140); });
    form.addEventListener('submit', (e) => { if (!field.value.trim()) e.preventDefault(); });
  }

  // Homepage: turn the year without reloading the page.
  const wheel = document.querySelector('.wheel');
  const months = [...document.querySelectorAll('.home a[data-month]')];
  if (wheel) {
    const names = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    const disc = wheel.querySelector('.turn');
    const rings = [...wheel.querySelectorAll('.ring')];
    const frame = wheel.querySelector('.wheel-photo');
    const [title, hindi, line] = frame.querySelectorAll('p > *');
    const leads = JSON.parse(wheel.dataset.leads);
    const list = (text) => text.split(',').map(Number);
    let month = Number(wheel.querySelector('.wheel-month[aria-current]').dataset.month);
    let turned = -30 * (month - 1);
    let shown = leads[month];

    // [11, 12, 1] becomes "November to January".
    const span = (all) => {
      const starts = all.filter((m) => !all.includes((m + 10) % 12 + 1));
      return starts.map((from) => {
        let to = from;
        while (all.includes(to % 12 + 1) && to % 12 + 1 !== from) to = to % 12 + 1;
        return from === to ? names[from - 1] : `${names[from - 1]} to ${names[to - 1]}`;
      }).join(', ');
    };
    const picture = (slug) => {
      const ring = rings.find((a) => a.dataset.slug === slug);
      const { name, sow, harvest, word } = ring.dataset;
      const sowing = list(sow).includes(month);
      title.textContent = name;
      hindi.textContent = ring.dataset.hindi;
      line.textContent = sowing ? `${word} ${span(list(sow))}` : `Harvest ${span(list(harvest))}`;
      if (slug === shown) return;
      shown = slug;
      const img = new Image();
      img.alt = '';
      img.onload = () => {
        if (shown !== slug) return;
        frame.prepend(...frame.querySelectorAll('img'));
        frame.querySelector('p').before(img);
        setTimeout(() => { while (frame.querySelectorAll('img').length > 1) frame.querySelector('img').remove(); }, 650);
      };
      img.src = ring.dataset.photo;
    };
    const show = (next) => {
      const step = ((next - month + 18) % 12) - 6;
      turned -= step * 30;
      month = next;
      disc.style.transform = `rotate(${turned}deg)`;
      document.querySelectorAll('[data-panel]').forEach((el) => { el.hidden = Number(el.dataset.panel) !== month; });
      wheel.querySelectorAll('.wheel-month').forEach((a) => Number(a.dataset.month) === month ? a.setAttribute('aria-current', 'true') : a.removeAttribute('aria-current'));
      wheel.querySelectorAll('[data-months]').forEach((p) => p.classList.toggle('on', list(p.dataset.months).includes(month)));
      picture(leads[month]);
    };
    months.forEach((a) => a.addEventListener('click', (e) => {
      if (e.metaKey || e.ctrlKey || e.shiftKey) return;
      e.preventDefault();
      const back = a.classList.contains('round') ? (a.nextElementSibling?.classList.contains('round') ? 0 : 1) : -1;
      show(Number(a.dataset.month));
      history.replaceState(null, '', `?month=${month}`);
      if (back >= 0) document.querySelectorAll(`.hero [data-panel="${month}"] .round`)[back].focus({ preventScroll: true });
    }));
    const point = (ring) => {
      wheel.classList.toggle('pointing', Boolean(ring));
      rings.forEach((a) => a.classList.toggle('lit', a === ring));
      picture(ring ? ring.dataset.slug : leads[month]);
    };
    rings.forEach((a) => {
      a.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') point(a); });
      a.addEventListener('pointerleave', () => point(null));
      a.addEventListener('focus', () => { if (a.matches(':focus-visible')) point(a); });
      a.addEventListener('blur', () => point(null));
    });
  }

  // Let the photo that was clicked grow into the plant's own page.
  document.addEventListener('click', (e) => {
    const pic = e.target.closest('a[href*="plant"]')?.querySelector('.pic');
    if (!pic) return;
    document.querySelectorAll('.pic').forEach((el) => { el.style.viewTransitionName = 'none'; });
    pic.style.viewTransitionName = 'plant-photo';
  });
  addEventListener('pageshow', (e) => {
    if (e.persisted) document.querySelectorAll('.pic').forEach((el) => { el.style.viewTransitionName = ''; });
  });

  // Map of India: say which state is under the pointer, and light up its twin in the list of names.
  document.querySelectorAll('.india').forEach((map) => {
    const note = map.querySelector('.india-note');
    const states = [...map.querySelectorAll('a[data-state]')];
    const names = [...document.querySelectorAll('.state-names a[data-state]')];
    const home = states.find((a) => a.hasAttribute('aria-current'));
    const tell = (a) => {
      if (!a && map.dataset.rest) { note.replaceChildren(Object.assign(document.createElement('strong'), { textContent: map.dataset.rest })); return; }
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
