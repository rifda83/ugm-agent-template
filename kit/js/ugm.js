// Tombol menu mobile: buka/tutup .ugm-nav dan sinkronkan aria-expanded.
document.querySelectorAll('.ugm-nav-toggle').forEach(function (btn) {
  var nav = document.getElementById(btn.getAttribute('aria-controls'));
  btn.addEventListener('click', function () {
    var open = nav.classList.toggle('is-open');
    btn.setAttribute('aria-expanded', open);
  });
});
