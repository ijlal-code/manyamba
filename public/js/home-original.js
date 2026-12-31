document.addEventListener('DOMContentLoaded', () => {
 const nav = document.querySelector('.top-nav');
 const menu = document.querySelector('#menu');
 const menuButton = document.querySelector('#menu-button');
 const back = document.querySelector('#back-to-top');
 const slides = Array.from(document.querySelectorAll('.slide'));
 const dots = Array.from(document.querySelectorAll('.slide-dots button'));
 const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
 let current = 0;
 let timer;
 function show(index) {
  if (!slides.length) return;
  current = (index + slides.length) % slides.length;
  slides.forEach((slide, i) => {
   const active = i === current;
   slide.classList.toggle('active', active);
   slide.setAttribute('aria-hidden', String(!active));
   slide.inert = !active;
   if (dots[i]) { dots[i].classList.toggle('active', active); dots[i].setAttribute('aria-pressed', String(active)); }
  });
 }
 function stop() { window.clearInterval(timer); }
 function start() { stop(); if (!reducedMotion.matches && slides.length > 1) timer = window.setInterval(() => show(current + 1), 7000); }
 dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); start(); }));
 document.querySelector('.slide-nav.prev')?.addEventListener('click', () => { show(current - 1); start(); });
 document.querySelector('.slide-nav.next')?.addEventListener('click', () => { show(current + 1); start(); });
 const hero = document.querySelector('.hero');
 hero?.addEventListener('mouseenter', stop);
 hero?.addEventListener('mouseleave', start);
 hero?.addEventListener('focusin', stop);
 hero?.addEventListener('focusout', event => { if (!hero.contains(event.relatedTarget)) start(); });
 reducedMotion.addEventListener?.('change', start);
 show(0); start();
 menuButton?.addEventListener('click', () => {
  const open = menu.classList.toggle('open');
  menuButton.setAttribute('aria-expanded', String(open));
  nav.classList.toggle('menu-open', open);
 });
 menu?.addEventListener('click', event => {
  if (event.target.closest('a')) { menu.classList.remove('open'); menuButton.setAttribute('aria-expanded','false'); nav.classList.remove('menu-open'); }
 });
 function onScroll() { nav.classList.toggle('transparent', window.scrollY < 40); back.hidden = window.scrollY < 600; }
 window.addEventListener('scroll', onScroll, {passive:true}); onScroll();
 back?.addEventListener('click', () => window.scrollTo({top:0, behavior: reducedMotion.matches ? 'auto' : 'smooth'}));
 if ('IntersectionObserver' in window && !reducedMotion.matches) {
  document.documentElement.classList.add('motion-ready');
  const observer = new IntersectionObserver(entries => entries.forEach(entry => {
   if (entry.isIntersecting) { entry.target.classList.add('visible'); observer.unobserve(entry.target); }
  }), {threshold:0.08, rootMargin:'0px 0px -20px 0px'});
  document.querySelectorAll('.reveal').forEach(element => observer.observe(element));
 }
});
