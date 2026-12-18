/**
 * UI Pop: shared open/close for panels that use the hidden attribute
 * (shop filter, search modal). Pairs with assets/css/components/ui-pop.css.
 *
 * open(el, done)  unhides, then adds .is-open on the next frame so the
 *                 animation runs; done() fires once it is visible
 *                 (e.g. to focus an input)
 * close(el) removes .is-open, hides again once the close animation ends
 *
 * numberIn(input, dir) animates a number input's new value rising in
 *           (dir 1) or dropping in (dir -1), e.g. quantity +/- buttons
 *
 * Dropdowns that are never hidden (account, cart, nav menus) just toggle
 * .is-open on their wrapper and need nothing from here.
 *
 * @package AAAPOS
 */
(function () {
    'use strict';

    var CLOSE_MS = 320; // matches the 0.3s close transition in ui-pop.css
    var timers = new WeakMap();

    function isOpen(el) {
        return el.dataset.popOpen === '1';
    }

    function open(el, done) {
        clearTimeout(timers.get(el));
        el.dataset.popOpen = '1';
        el.hidden = false;
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                if (!isOpen(el)) return;
                el.classList.add('is-open');
                if (done) done();
            });
        });
    }

    function close(el) {
        el.dataset.popOpen = '';
        el.classList.remove('is-open');
        timers.set(el, setTimeout(function () {
            if (!isOpen(el)) el.hidden = true;
        }, CLOSE_MS));
    }

    function toggle(el) {
        isOpen(el) ? close(el) : open(el);
    }

    // The input's own text and padding are often locked by !important
    // styles, so the text is hidden for a moment and drawn by a moving
    // text-shadow instead, which lands exactly where the real text sits.
    function numberIn(input, dir) {
        if (!input || !input.animate) return;
        var color = getComputedStyle(input).color;
        var clear = color.replace(/rgba?\(([^)]+)\)/, function (m, c) {
            return 'rgba(' + c.split(',').slice(0, 3).join(',') + ',0)';
        });
        input.getAnimations().forEach(function (a) { a.cancel(); });
        input.style.setProperty('-webkit-text-fill-color', 'transparent');
        var anim = input.animate([
            { textShadow: '0 ' + (dir * 12) + 'px 3px ' + clear },
            { textShadow: '0 0 0 ' + color }
        ], { duration: 450, easing: 'cubic-bezier(0.16, 1, 0.3, 1)' });
        input._numAnim = anim;
        anim.onfinish = function () {
            // Only the latest change restores the text (fast clicks restart it)
            if (input._numAnim === anim) input.style.removeProperty('-webkit-text-fill-color');
        };
    }

    window.aaaposPop = { open: open, close: close, toggle: toggle, isOpen: isOpen, numberIn: numberIn };
})();
