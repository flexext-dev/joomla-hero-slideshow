(function () {
    'use strict';

    function initHeroSlider(root) {
        if (!root || root.dataset.flxInit === '1') {
            return;
        }
        root.dataset.flxInit = '1';

        var slides = root.querySelectorAll('[data-flx-hs-slide]');
        if (slides.length < 2) {
            return;
        }

        var dots = root.querySelectorAll('[data-flx-hs-dot]');
        var prevBtn = root.querySelector('[data-flx-hs-prev]');
        var nextBtn = root.querySelector('[data-flx-hs-next]');
        var toggleBtn = root.querySelector('[data-flx-hs-toggle]');
        var viewport = root.querySelector('[data-flx-hs-viewport]');

        var current = 0;
        var interval = parseInt(root.getAttribute('data-flx-interval') || '5500', 10);
        if (isNaN(interval) || interval < 2500) {
            interval = 5500;
        }

        var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var autoplay = root.getAttribute('data-flx-autoplay') === '1' && !reducedMotion;
        var userPaused = !autoplay;
        var timer = null;

        function goTo(index) {
            var nextIndex = ((index % slides.length) + slides.length) % slides.length;
            current = nextIndex;

            for (var i = 0; i < slides.length; i++) {
                var active = i === current;
                slides[i].classList.toggle('is-active', active);
                slides[i].setAttribute('aria-hidden', active ? 'false' : 'true');
                var cta = slides[i].querySelector('.flx-hs-cta');
                if (cta) {
                    cta.setAttribute('tabindex', active ? '0' : '-1');
                }
            }

            for (var j = 0; j < dots.length; j++) {
                var dotActive = j === current;
                dots[j].classList.toggle('is-active', dotActive);
                dots[j].setAttribute('aria-selected', dotActive ? 'true' : 'false');
            }
        }

        function stopTimer() {
            if (timer) {
                window.clearInterval(timer);
                timer = null;
            }
        }

        function startTimer() {
            stopTimer();
            if (!userPaused) {
                timer = window.setInterval(function () {
                    goTo(current + 1);
                }, interval);
            }
        }

        function syncToggleUi() {
            if (!toggleBtn) {
                return;
            }
            var pauseLbl = root.getAttribute('data-label-pause') || 'Pause';
            var playLbl = root.getAttribute('data-label-play') || 'Play';
            toggleBtn.setAttribute('aria-pressed', userPaused ? 'true' : 'false');
            toggleBtn.setAttribute('aria-label', userPaused ? playLbl : pauseLbl);
            toggleBtn.textContent = userPaused ? playLbl : pauseLbl;
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                goTo(current - 1);
                startTimer();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                goTo(current + 1);
                startTimer();
            });
        }

        for (var d = 0; d < dots.length; d++) {
            (function (idx) {
                dots[idx].addEventListener('click', function () {
                    goTo(idx);
                    startTimer();
                });
            })(d);
        }

        if (toggleBtn) {
            syncToggleUi();
            toggleBtn.addEventListener('click', function () {
                userPaused = !userPaused;
                syncToggleUi();
                if (userPaused) {
                    stopTimer();
                } else {
                    startTimer();
                }
            });
        }

        root.addEventListener('mouseenter', stopTimer);
        root.addEventListener('mouseleave', startTimer);
        root.addEventListener('focusin', stopTimer);
        root.addEventListener('focusout', startTimer);

        root.addEventListener('keydown', function (ev) {
            if (ev.key === 'ArrowLeft') {
                ev.preventDefault();
                goTo(current - 1);
                startTimer();
            } else if (ev.key === 'ArrowRight') {
                ev.preventDefault();
                goTo(current + 1);
                startTimer();
            }
        });

        if (viewport) {
            var touchStartX = 0;
            viewport.addEventListener('touchstart', function (ev) {
                if (ev.touches && ev.touches.length === 1) {
                    touchStartX = ev.touches[0].clientX;
                }
            }, { passive: true });

            viewport.addEventListener('touchend', function (ev) {
                if (!ev.changedTouches || ev.changedTouches.length === 0) {
                    return;
                }
                var dx = ev.changedTouches[0].clientX - touchStartX;
                if (Math.abs(dx) > 45) {
                    goTo(dx > 0 ? current - 1 : current + 1);
                    startTimer();
                }
            }, { passive: true });
        }

        startTimer();
    }

    function boot() {
        var sliders = document.querySelectorAll('[data-flx-heroslider="1"]');
        for (var i = 0; i < sliders.length; i++) {
            initHeroSlider(sliders[i]);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
