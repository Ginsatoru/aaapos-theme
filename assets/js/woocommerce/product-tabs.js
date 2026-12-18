/**
 * Product tabs: smooth switching with the theme's ease (same as the
 * dropdowns, see assets/css/components/ui-pop.css).
 *
 * - A black pill slides between the tabs (iOS segmented control style)
 * - The panel area glides from its old height to the new one while the
 *   new panel fades up and unblurs (CSS: product-tabs-related.css)
 *
 * WooCommerce still switches the tabs itself; this only animates it.
 *
 * @package AAAPOS
 */
(function () {
    'use strict';

    var EASE = 'cubic-bezier(0.16, 1, 0.3, 1)';

    function init(wrap) {
        var list = wrap.querySelector('.tabs');
        if (!list || list.querySelector('.tab-pill')) return;

        var pill = document.createElement('span');
        pill.className = 'tab-pill';
        pill.setAttribute('aria-hidden', 'true');
        list.appendChild(pill);
        list.classList.add('has-pill');

        function place(animate) {
            var link = list.querySelector('li.active a');
            if (!link) return;
            pill.style.transition = animate ? '' : 'none';
            pill.style.left = link.offsetLeft + 'px';
            pill.style.top = link.offsetTop + 'px';
            pill.style.width = link.offsetWidth + 'px';
            pill.style.height = link.offsetHeight + 'px';
            if (!animate) pill.offsetWidth; // apply without transition
        }

        place(false);
        window.addEventListener('resize', function () { place(false); });

        // Follow the active tab however it changes (WooCommerce also sets
        // the first tab active on load, or from a #reviews link)
        new MutationObserver(function () {
            place(!!pill.style.width);
        }).observe(list, { attributes: true, attributeFilter: ['class'], subtree: true });

        // Snapshot the height before WooCommerce swaps the panel (capture
        // phase runs first), then glide to the new height before the next paint
        wrap.addEventListener('click', function (e) {
            var link = e.target.closest('.tabs li a');
            if (!link || link.parentNode.classList.contains('active')) return;

            var before = wrap.getBoundingClientRect().height;

            requestAnimationFrame(function () {
                var after = wrap.getBoundingClientRect().height;
                if (wrap.animate && Math.abs(after - before) > 1) {
                    wrap.style.overflow = 'hidden';
                    wrap.animate(
                        [{ height: before + 'px' }, { height: after + 'px' }],
                        { duration: 650, easing: EASE }
                    ).onfinish = function () { wrap.style.overflow = ''; };
                }
            });
        }, true);
    }

    function start() {
        document.querySelectorAll('.woocommerce-tabs').forEach(init);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();
