(function () {
    'use strict';

    var header = document.getElementById('site-header');
    var menuToggle = document.getElementById('menu-toggle');
    var mobileMenu = document.getElementById('mobile-menu');

    /* Header – přepínání průhledného/tmavého pozadí při scrollu */
    function handleScroll() {
        if (!header) return;
        header.classList.toggle('scrolled', window.scrollY > 80);
    }
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    /* Mobilní hamburger menu */
    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', function () {
            var isOpen = menuToggle.classList.toggle('active');
            mobileMenu.classList.toggle('open');
            menuToggle.setAttribute('aria-expanded', isOpen);
            mobileMenu.setAttribute('aria-hidden', !isOpen);
            document.body.style.overflow = isOpen ? 'hidden' : '';
        });

        mobileMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                menuToggle.classList.remove('active');
                mobileMenu.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
                mobileMenu.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            });
        });
    }

    /* Smooth scroll s offsetem pro fixní header */
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            var id = this.getAttribute('href');
            if (id === '#') return;
            var target = document.querySelector(id);
            if (!target) return;
            e.preventDefault();
            var offset = header ? header.offsetHeight + 20 : 20;
            window.scrollTo({
                top: target.getBoundingClientRect().top + window.scrollY - offset,
                behavior: 'smooth'
            });
        });
    });

    /* Kalkulačka úspor plastových lahví
       Výpočty: lahve = osoby × lahve/den × 250 pracovních dní × roky
       Odpad: 0.025 kg/lahev | CO₂: 0.082 kg/lahev | Cena: 11.75 Kč/lahev */
    var widget = document.getElementById('calculator-widget');
    if (widget) {
        var persons = document.getElementById('calc-persons');
        var bottles = document.getElementById('calc-bottles');
        var years = document.getElementById('calc-years');

        function fmt(n) { return Math.round(n).toLocaleString('cs-CZ'); }

        function calc() {
            var p = parseInt(persons.value);
            var b = parseInt(bottles.value);
            var y = parseInt(years.value);

            document.getElementById('calc-persons-val').textContent = p;
            document.getElementById('calc-bottles-val').textContent = b;
            document.getElementById('calc-years-val').textContent = y;

            var total = p * b * 250 * y;
            document.getElementById('calc-result-bottles').textContent = fmt(total);
            document.getElementById('calc-result-waste').textContent = fmt(total * 0.025);
            document.getElementById('calc-result-co2').textContent = fmt(total * 0.082);
            document.getElementById('calc-result-money').textContent = fmt(total * 11.75);
        }

        [persons, bottles, years].forEach(function (el) {
            if (el) el.addEventListener('input', calc);
        });
        calc();
    }
})(); 