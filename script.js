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
