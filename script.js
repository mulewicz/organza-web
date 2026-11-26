const toggle = document.querySelector('.menu-toggle');
const navigation = document.querySelector('.main-nav');
toggle?.addEventListener('click', () => {
  const open = navigation.classList.toggle('open');
  toggle.setAttribute('aria-expanded', String(open));
  toggle.setAttribute('aria-label', open ? 'Zamknij menu' : 'Otwórz menu');
});
navigation?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
  navigation.classList.remove('open');
  toggle?.setAttribute('aria-expanded', 'false');
  toggle?.setAttribute('aria-label', 'Otwórz menu');
}));
const filters = document.querySelectorAll('.filter');
const cards = document.querySelectorAll('.project-card');
filters.forEach(button => button.addEventListener('click', () => {
  const active = button.dataset.filter;
  filters.forEach(item => {
    const selected = item === button;
    item.classList.toggle('active', selected);
    item.setAttribute('aria-pressed', String(selected));
  });
  cards.forEach(card => { card.hidden = active !== 'all' && !card.dataset.category.split(' ').includes(active); });
}));

// Team carousel: buttons, swipe, keyboard and manual horizontal scrolling.
(() => {
  const track = document.querySelector('.team-track');
  if (!track) return;
  const slides = [...track.querySelectorAll('.team-slide')];
  const previous = document.querySelector('.team-prev');
  const next = document.querySelector('.team-next');
  const count = document.querySelector('.team-slider-count');
  const activeIndex = () => {
    const left = track.getBoundingClientRect().left;
    return slides.reduce((best, slide, i) =>
      Math.abs(slide.getBoundingClientRect().left - left) <
      Math.abs(slides[best].getBoundingClientRect().left - left) ? i : best, 0);
  };
  const update = () => {
    const index = activeIndex();
    previous.disabled = index === 0;
    next.disabled = index === slides.length - 1;
    const label = `${String(index + 1).padStart(2, '0')} / ${String(slides.length).padStart(2, '0')}`;
    if (count.textContent !== label) count.textContent = label;
  };
  const move = direction => {
    const index = Math.max(0, Math.min(slides.length - 1, activeIndex() + direction));
    track.scrollBy({left: slides[index].getBoundingClientRect().left - track.getBoundingClientRect().left,
      behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth'});
  };
  previous.addEventListener('click', () => move(-1));
  next.addEventListener('click', () => move(1));
  track.addEventListener('keydown', event => {
    if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
      event.preventDefault(); move(event.key === 'ArrowRight' ? 1 : -1);
    }
  });
  let frame;
  track.addEventListener('scroll', () => {
    cancelAnimationFrame(frame); frame = requestAnimationFrame(update);
  }, {passive: true});
  window.addEventListener('resize', update);
  update();
})();

// Close the shared mobile navigation with Escape and restore focus.
document.addEventListener('keydown', event => {
  if (event.key === 'Escape' && navigation?.classList.contains('open')) {
    navigation.classList.remove('open');
    toggle?.setAttribute('aria-expanded', 'false');
    toggle?.setAttribute('aria-label', 'Otwórz menu');
    toggle?.focus();
  }
});


// Reveal photographs and section headings once as they enter the viewport.
(() => {
  const preference = matchMedia('(prefers-reduced-motion: reduce)');
  if (preference.matches || !('IntersectionObserver' in window) || !Element.prototype.animate) return;

  const compact = matchMedia('(max-width: 680px)').matches;
  const headings = [...document.querySelectorAll(
    '.section-heading h2, .team-intro h2, .social-intro h2, .story-chapter > h2, .sgh-story > h2'
  )];
  headings.forEach(heading => {
    const line = document.createElement('span');
    line.className = 'section-motion-line';
    line.setAttribute('aria-hidden', 'true');
    heading.append(line);
  });

  const photographs = [...document.querySelectorAll('main img')]
    .filter(photo => !photo.closest('.team-slider, .site-header, .collab-logos, .wordmark'))
    .map(photo => photo.closest(
      '.editorial-session-photo, .project-image, figure, .collage-tile, .talk-index-image'
    ) || photo);
  const targets = [...new Set([...photographs, ...headings])];
  const played = new WeakSet();
  const running = new Set();
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting || preference.matches) return;
      const target = entry.target;
      if (played.has(target)) return;
      played.add(target);
      observer.unobserve(target);

      // Only stagger photographs that enter together in the same visible row.
      const siblings = [...target.parentElement.children].filter(child => targets.includes(child));
      const index = Math.max(0, siblings.indexOf(target));
      const delay = Math.min(index, 3) * (compact ? 40 : 85);
      const animation = target.animate([
        {opacity: .15, translate: '0 ' + (compact ? '10px' : '22px')},
        {opacity: 1, translate: '0 0'}
      ], {
        duration: compact ? 450 : 680,
        delay,
        easing: 'cubic-bezier(.2,.7,.2,1)',
        fill: 'backwards'
      });
      running.add(animation);
      animation.finished.then(() => running.delete(animation)).catch(() => running.delete(animation));
      const line = target.querySelector(':scope > .section-motion-line');
      if (line) {
        const underline = line.animate(
          [{transform: 'scaleX(0)'}, {transform: 'scaleX(1)'}],
          {duration: 650, delay: delay + 140, easing: 'ease-out', fill: 'backwards'}
        );
        running.add(underline);
        underline.finished.then(() => running.delete(underline)).catch(() => running.delete(underline));
      }
    });
  }, {threshold: 0, rootMargin: '0px 0px -32px 0px'});
  targets.forEach(target => observer.observe(target));

  preference.addEventListener('change', event => {
    if (!event.matches) return;
    observer.disconnect();
    running.forEach(animation => animation.cancel());
    running.clear();
  });
})();

// Accessible full-screen viewer for photographs within detail galleries.
(() => {
  if (!document.querySelector('body.session-detail, body.session-story')) return;
  if (!window.HTMLDialogElement) return;
  const candidates = [...document.querySelectorAll('main img')].filter(image =>
    !image.closest('.site-header, .next-session') &&
    !image.matches('.brand-logo') &&
    !image.closest('a')
  );
  const photos = candidates.filter((image, index) =>
    candidates.findIndex(other => other.src === image.src) === index
  );
  if (!photos.length) return;

  const dialog = document.createElement('dialog');
  dialog.className = 'photo-viewer';
  dialog.setAttribute('aria-label', 'Pełnoekranowa galeria zdjęć');
  dialog.innerHTML = `
    <button class="photo-viewer-close" type="button" aria-label="Zamknij podgląd" autofocus>×</button>
    <button class="photo-viewer-play" type="button" aria-pressed="false">Odtwórz</button>
    <button class="photo-viewer-prev" type="button" aria-label="Poprzednie zdjęcie">←</button>
    <figure class="photo-viewer-frame">
      <div class="photo-viewer-stage"><img alt=""></div>
      <figcaption aria-live="polite"></figcaption>
    </figure>
    <button class="photo-viewer-next" type="button" aria-label="Następne zdjęcie">→</button>
  `;
  document.body.append(dialog);
  const image = dialog.querySelector('img');
  const caption = dialog.querySelector('figcaption');
  const previous = dialog.querySelector('.photo-viewer-prev');
  const next = dialog.querySelector('.photo-viewer-next');
  let current = 0;
  let trigger;
  let savedOverflow;
  let slideshowTimer;
  let playing = false;
  let photoRequest = 0;
  let displayedSource = '';
  let loadingPhoto = false;
  const stage = dialog.querySelector('.photo-viewer-stage');
  const motionPreference = matchMedia('(prefers-reduced-motion: reduce)');
  const activeEffects = new Set();
  const clearEffects = () => {
    activeEffects.forEach(effect => effect.cancel());
    activeEffects.clear();
    stage.querySelectorAll('.photo-viewer-outgoing').forEach(layer => layer.remove());
  };
  const runEffect = (element, frames, options, cleanup = () => {}) => {
    const effect = element.animate(frames, options);
    activeEffects.add(effect);
    effect.finished.then(() => {
      activeEffects.delete(effect);
      cleanup();
    }).catch(() => activeEffects.delete(effect));
  };
  motionPreference.addEventListener('change', () => {
    if (motionPreference.matches) clearEffects();
  });
  const play = dialog.querySelector('.photo-viewer-play');
  const stopSlideshow = () => {
    playing = false;
    clearTimeout(slideshowTimer);
    play.textContent = 'Odtwórz';
    play.setAttribute('aria-pressed', 'false');
    caption.setAttribute('aria-live', 'polite');
  };
  const scheduleSlide = () => {
    clearTimeout(slideshowTimer);
    if (playing && dialog.open && image.complete && !loadingPhoto) {
      slideshowTimer = setTimeout(() => display(current + 1), 4500);
    }
  };
  const startSlideshow = () => {
    if (photos.length < 2) return;
    playing = true;
    play.textContent = 'Pauza';
    play.setAttribute('aria-pressed', 'true');
    caption.setAttribute('aria-live', 'off');
    scheduleSlide();
  };
  image.addEventListener('error', stopSlideshow);

  const display = async index => {
    const direction = index < current ? -1 : 1;
    current = (index + photos.length) % photos.length;
    const requestedIndex = current;
    const request = ++photoRequest;
    loadingPhoto = true;
    const photo = photos[current];
    const source = photo.currentSrc || photo.src;
    clearTimeout(slideshowTimer);
    const ready = new Image();
    ready.src = source;
    try {
      await ready.decode();
    } catch {
      if (request === photoRequest) { loadingPhoto = false; stopSlideshow(); }
      return;
    }
    if (request !== photoRequest || !dialog.open) return;

    loadingPhoto = false;
    clearEffects();
    const previousSource = displayedSource;
    image.src = source;
    image.alt = photo.alt;
    displayedSource = source;
    caption.textContent = `${requestedIndex + 1} / ${photos.length}${photo.alt ? ' — ' + photo.alt : ''}`;

    if (!motionPreference.matches && image.animate) {
      const compact = matchMedia('(max-width: 680px)').matches;
      const distance = compact ? 20 : 55;
      const duration = compact ? 550 : 900;
      if (previousSource && previousSource !== source) {
        const outgoing = document.createElement('img');
        outgoing.className = 'photo-viewer-outgoing';
        outgoing.src = previousSource;
        outgoing.alt = '';
        outgoing.setAttribute('aria-hidden', 'true');
        stage.prepend(outgoing);
        runEffect(outgoing, [
          {opacity: 1, transform: 'translateX(0) scale(1)'},
          {opacity: 0, transform: `translateX(${-direction * distance}px) scale(.97)`}
        ], {duration, easing: 'cubic-bezier(.22,.7,.2,1)', fill: 'forwards'}, () => outgoing.remove());
      }
      runEffect(image, [
        {opacity: 0, transform: `translateX(${direction * distance}px) scale(.965)`},
        {opacity: 1, transform: 'translateX(0) scale(1)'}
      ], {duration, easing: 'cubic-bezier(.22,.7,.2,1)'});
      runEffect(caption, [{opacity: 0}, {opacity: 1}], {duration: 500});
    }
    scheduleSlide();
  };
  const openViewer = (index, source, autoplay = false) => {
    trigger = source;
    stopSlideshow();
    displayedSource = '';
    display(index);
    savedOverflow = document.body.style.overflow;
    document.body.style.overflow = 'hidden';
    dialog.showModal();
    if (autoplay) startSlideshow();
  };
  document.querySelectorAll('[data-slideshow]').forEach(button => {
    button.addEventListener('click', () => openViewer(0, button, true));
  });
  play.hidden = previous.hidden = next.hidden = photos.length < 2;
  play.addEventListener('click', () => playing ? stopSlideshow() : startSlideshow());
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) stopSlideshow();
  });
  candidates.forEach(photo => {
    photo.classList.add('gallery-photo-trigger');
    photo.tabIndex = 0;
    photo.setAttribute('role', 'button');
    photo.setAttribute('aria-haspopup', 'dialog');
    photo.setAttribute('aria-label', `Powiększ zdjęcie${photo.alt ? ': ' + photo.alt : ''}`);
    const open = () => {
      openViewer(photos.findIndex(item => item.src === photo.src), photo);
    };
    photo.addEventListener('click', open);
    photo.addEventListener('keydown', event => {
      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        open();
      }
    });
  });
  dialog.querySelector('.photo-viewer-close').addEventListener('click', () => dialog.close());
  previous.addEventListener('click', () => { stopSlideshow(); display(current - 1); });
  next.addEventListener('click', () => { stopSlideshow(); display(current + 1); });
  dialog.addEventListener('keydown', event => {
    if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
      event.preventDefault();
      stopSlideshow();
      display(current + (event.key === 'ArrowRight' ? 1 : -1));
    }
  });
  dialog.addEventListener('click', event => {
    if (event.target === dialog) dialog.close();
  });
  let swipeStart;
  stage.addEventListener('pointerdown', event => {
    if (event.pointerType === 'mouse' || !event.isPrimary) return;
    swipeStart = {x: event.clientX, y: event.clientY, id: event.pointerId};
    stage.setPointerCapture(event.pointerId);
  });
  stage.addEventListener('pointerup', event => {
    if (!swipeStart || swipeStart.id !== event.pointerId) return;
    const dx = event.clientX - swipeStart.x;
    const dy = event.clientY - swipeStart.y;
    swipeStart = null;
    if (Math.abs(dx) < 50 || Math.abs(dx) < Math.abs(dy) * 1.4) return;
    stopSlideshow();
    display(current + (dx < 0 ? 1 : -1));
  });
  stage.addEventListener('pointercancel', () => { swipeStart = null; });
  dialog.addEventListener('close', () => {
    ++photoRequest;
    loadingPhoto = false;
    clearEffects();
    displayedSource = '';
    stopSlideshow();
    document.body.style.overflow = savedOverflow;
    image.removeAttribute('src');
    trigger?.focus({preventScroll: true});
  });
})();


// Keep navigation state predictable when the device rotates.
matchMedia('(min-width: 981px)').addEventListener('change', event => {
  if (!event.matches || !navigation || !toggle) return;
  navigation.classList.remove('open');
  toggle.setAttribute('aria-expanded', 'false');
  toggle.setAttribute('aria-label', 'Otwórz menu');
});


// Mobile editorial rhythm: cover depth, full-bleed frames and chapter colour.
(() => {
  const mobile = matchMedia('(max-width:680px)');
  const reduceMotion = matchMedia('(prefers-reduced-motion:reduce)');
  const cover = document.querySelector('.mobile-editorial-cover');
  const hero = document.querySelector('.magazine-hero');
  const chapterPalette = document.body.classList.contains('jazz')
    ? ['#171315', '#28191f', '#541f2b', '#21171c']
    : document.body.classList.contains('dolls')
      ? ['#eedde2', '#e6c8d5', '#dcb9ca', '#f0dce5']
      : null;
  const chapters = chapterPalette ? [...document.querySelectorAll('.story-chapter')] : [];

  if (document.querySelector('body.session-detail,body.session-story')) {
    document.querySelectorAll(
      '.story-row.solo>figure, .studio-photo-grid>figure:nth-child(6n+1), .women-grid>figure:nth-child(6n+1), ' +
      '.fairies-grid>figure:nth-child(6n+1), .office-photo-grid>figure:nth-child(6n+1), ' +
      '.heat-grid>figure:nth-child(6n+1), .nymph-grid>figure:nth-child(6n+1), ' +
      '.autumn-grid>figure:nth-child(6n+1), .warsaw-grid>figure:nth-child(6n+1)'
    ).forEach(figure => figure.classList.add('mobile-bleed'));
  }

  if (!cover && !chapters.length) return;
  let queued = false;
  let currentChapter = -1;
  const update = () => {
    queued = false;
    if (!mobile.matches) {
      cover?.style.removeProperty('--mobile-cover-scale');
      document.body.style.removeProperty('--chapter-atmosphere');
      currentChapter = -1;
      return;
    }
    if (cover && hero && !reduceMotion.matches) {
      const progress = Math.max(0, Math.min(1, (56 - hero.getBoundingClientRect().top) / (innerHeight * .85)));
      cover.style.setProperty('--mobile-cover-scale', String(1.065 - progress * .065));
    }
    if (chapters.length) {
      let active = 0;
      chapters.forEach((chapter, index) => {
        if (chapter.getBoundingClientRect().top < innerHeight * .6) active = index + 1;
      });
      if (active !== currentChapter) {
        currentChapter = active;
        document.body.style.setProperty('--chapter-atmosphere', chapterPalette[Math.min(active, chapterPalette.length - 1)]);
      }
    }
  };
  const requestUpdate = () => {
    if (!queued) { queued = true; requestAnimationFrame(update); }
  };
  window.addEventListener('scroll', requestUpdate, {passive:true});
  window.addEventListener('resize', requestUpdate, {passive:true});
  mobile.addEventListener('change', requestUpdate);
  reduceMotion.addEventListener('change', requestUpdate);
  requestUpdate();
})();
