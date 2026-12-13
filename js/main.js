// SHARED JS (leader only): mobile menu toggle.
var navToggle = document.getElementById('nav-toggle');
var siteNav = document.getElementById('site-nav');

if (navToggle && siteNav) {
  navToggle.addEventListener('click', function () {
    var isOpen = siteNav.classList.toggle('open');
    navToggle.setAttribute('aria-expanded', isOpen);
  });
}
