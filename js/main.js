document.addEventListener('DOMContentLoaded', function () {
  var toggle = document.getElementById('navToggle');
  var nav = document.getElementById('mainNav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    nav.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () {
        nav.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // Lightbox simple para galerías de imágenes
  var galleryLinks = document.querySelectorAll('.gallery a[data-lightbox]');
  if (galleryLinks.length) {
    var overlay = document.createElement('div');
    overlay.style.cssText = 'display:none;position:fixed;inset:0;background:rgba(10,15,18,.92);z-index:100;align-items:center;justify-content:center;padding:24px;cursor:zoom-out;';
    var img = document.createElement('img');
    img.style.cssText = 'max-width:92vw;max-height:88vh;border-radius:6px;box-shadow:0 20px 60px rgba(0,0,0,.5);';
    overlay.appendChild(img);
    document.body.appendChild(overlay);
    overlay.addEventListener('click', function () { overlay.style.display = 'none'; });
    galleryLinks.forEach(function (a) {
      a.addEventListener('click', function (e) {
        e.preventDefault();
        img.src = a.getAttribute('href');
        overlay.style.display = 'flex';
      });
    });
  }
});
