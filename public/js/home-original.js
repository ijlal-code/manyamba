document.addEventListener('DOMContentLoaded', () => {
 const nav = document.querySelector('.top-nav');
 const menu = document.querySelector('#menu');
 const menuButton = document.querySelector('#menu-button');
 const back = document.querySelector('#back-to-top');
 const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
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
