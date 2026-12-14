/* app.js — tab Login/Registrasi (halaman auth) & slider sorotan (dashboard) */
(function () {
    'use strict';

    /* ----- Tab Login / Registrasi ----- */
    const tabs = Array.prototype.slice.call(document.querySelectorAll('.tab[data-panel]'));
    const panel = Array.prototype.slice.call(document.querySelectorAll('.panel'));
    if (tabs.length) {
        const pilih = function (id) {
            if (!panel.some(function (p) { return p.id === id; })) return;
            panel.forEach(function (p) { p.classList.toggle('aktif', p.id === id); });
            tabs.forEach(function (t) {
                const on = t.dataset.panel === id;
                t.classList.toggle('aktif', on);
                t.setAttribute('aria-selected', String(on));
            });
        };
        tabs.forEach(function (t) {
            t.addEventListener('click', function () { pilih(t.dataset.panel); history.replaceState(null, '', '#' + t.dataset.panel); });
        });
        Array.prototype.forEach.call(document.querySelectorAll('a[href$="#login"], a[href$="#registrasi"]'), function (a) {
            a.addEventListener('click', function (e) {
                e.preventDefault();
                pilih(a.hash.slice(1));
                history.replaceState(null, '', a.hash);
            });
        });
        window.addEventListener('hashchange', function () { pilih(location.hash.slice(1)); });
        if (location.hash) pilih(location.hash.slice(1));
    }

    /* ----- Slider sorotan (tenang: fade lambat, jeda saat disorot) ----- */
    const hero = document.getElementById('hero');
    if (!hero) return;
    const slide = Array.prototype.slice.call(hero.querySelectorAll('.slide'));
    const titik = document.getElementById('hero-titik');
    let i = 0, timer = null;

    slide.forEach(function (s, n) {
        const b = document.createElement('button');
        b.type = 'button';
        b.setAttribute('aria-label', 'Slide ' + (n + 1));
        b.addEventListener('click', function () { tampil(n); mulai(); });
        titik.appendChild(b);
    });
    function tampil(n) {
        i = (n + slide.length) % slide.length;
        slide.forEach(function (s, k) { s.classList.toggle('aktif', k === i); });
        Array.prototype.forEach.call(titik.children, function (b, k) { b.classList.toggle('aktif', k === i); });
    }
    function mulai() {
        clearInterval(timer);
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        timer = setInterval(function () { tampil(i + 1); }, 8000);
    }
    document.getElementById('hero-prev').addEventListener('click', function () { tampil(i - 1); mulai(); });
    document.getElementById('hero-next').addEventListener('click', function () { tampil(i + 1); mulai(); });
    hero.addEventListener('mouseenter', function () { clearInterval(timer); });
    hero.addEventListener('mouseleave', mulai);
    tampil(0);
    mulai();
})();
