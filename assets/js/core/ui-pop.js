/**
 * UI Pop: shared open/close for panels that use the hidden attribute
 * (shop filter, search modal). Pairs with assets/css/components/ui-pop.css.
 *
 * open(el, done)  unhides, then adds .is-open on the next frame so the
 *                 animation runs; done() fires once it is visible
 *                 (e.g. to focus an input)
 * close(el) removes .is-open, hides again once the close animation ends
 *
 * enter(items, dir) fades a set of elements in one by one (drifting in
 *           from the side by dir 1 / -1), e.g. a carousel's new page
 *
 * numberIn(input, dir) animates a number input's new value rising in
 *           (dir 1) or dropping in (dir -1), e.g. quantity +/- buttons
 *
 * flyToCart(img) sends a copy of a product photo flying onto the header
 *           cart icon; runs automatically on add to cart button clicks
 *
 * The header cart count also pops (grows a little and settles) whenever
 * its number changes, however it gets updated.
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

    function enter(items, dir) {
        Array.prototype.forEach.call(items, function (el, i) {
            if (!el.animate) return;
            el.getAnimations().forEach(function (a) { a.cancel(); });
            el.animate([
                { opacity: 0, transform: 'translateX(' + ((dir || 0) * 16) + 'px)', filter: 'blur(2px)' },
                { opacity: 1, transform: 'none', filter: 'blur(0px)' }
            ], {
                duration: 1100,
                delay: i * 60,
                easing: 'cubic-bezier(0.16, 1, 0.3, 1)',
                fill: 'backwards'
            });
        });
    }

    function popBadge(el) {
        if (!el.animate) return;
        el.animate([
            { transform: 'scale(1)' },
            { transform: 'scale(1.35)', offset: 0.3 },
            { transform: 'scale(1)' }
        ], { duration: 700, easing: 'cubic-bezier(0.16, 1, 0.3, 1)' });
    }

    // While a product is flying to the cart, the badge keeps showing the
    // old number; the new number appears and pops on landing, together
    // with the cart icon, instead of changing as soon as the cart updates
    // (which is usually mid-flight).
    // On a slow server the cart may not have updated yet when it lands,
    // so the badge adds the quantity itself right away (optimistic); when
    // the server's number arrives it is applied quietly, no second pop.
    var flying = 0;
    var last = {};
    var awaiting = 0; // optimistic adds not yet confirmed by the server

    function badges() {
        return document.querySelectorAll('.site-header .cart-count');
    }

    function showPending() {
        badges().forEach(function (el, i) {
            if (el.dataset.pending === undefined) return;
            var n = el.dataset.pending;
            delete el.dataset.pending;
            last[i] = n;
            el.textContent = n;
            el.style.display = (n === '0' || n === '') ? 'none' : '';
            if (n !== '0' && n !== '') popBadge(el);
        });
    }

    // Watch the header for cart count changes (WooCommerce fragments may
    // replace the badge element, our scripts may only change its text)
    function watchCartCount() {
        var header = document.querySelector('.site-header');
        if (!header || !window.MutationObserver) return;
        function read() {
            badges().forEach(function (el, i) {
                var n = el.textContent.trim();
                if (last[i] === undefined) { last[i] = n; return; }
                if (n === last[i]) return;

                if (flying) {
                    // Hold the new number back until the product lands
                    el.dataset.pending = n;
                    el.textContent = last[i];
                    el.style.display = (last[i] === '0' || last[i] === '') ? 'none' : '';
                    return;
                }
                last[i] = n;
                if (awaiting) return; // server catching up with our optimistic number
                if (n !== '0' && n !== '') popBadge(el);
            });
        }
        read();

        // WooCommerce has applied the server's cart (fragments are in place
        // before it fires added_to_cart), so the optimistic add is confirmed
        if (window.jQuery) {
            window.jQuery(document.body).on('added_to_cart', function () {
                setTimeout(function () { awaiting = 0; }, 0);
            });
        }
        new MutationObserver(read).observe(header, { childList: true, characterData: true, subtree: true });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', watchCartCount);
    } else {
        watchCartCount();
    }

    // Fly to cart: when an add to cart button is clicked, a copy of the
    // product photo shrinks into a rounded tile (the "wrap"), then jumps in
    // an arc onto the header cart icon, which gives a little bounce as it
    // lands (the count badge pops on its own once the cart updates)
    var ADD_BUTTONS = '.add_to_cart_button, .single_add_to_cart_button, .add-to-cart-button, .product-card__add-to-cart';

    function productImageFor(button) {
        var card = button.closest('li.product, .wbr-card, .product-card');
        if (card) {
            return card.querySelector('.wbr-card__slide.is-active img') || card.querySelector('img');
        }
        if (button.closest('.summary, form.cart')) {
            return document.querySelector('.woocommerce-product-gallery .flex-active-slide img') ||
                   document.querySelector('.woocommerce-product-gallery img');
        }
        return null;
    }

    function addOptimistic(qty) {
        awaiting++;
        badges().forEach(function (el, i) {
            var n = String((parseInt(last[i], 10) || 0) + qty);
            last[i] = n;
            el.textContent = n;
            el.style.display = '';
            popBadge(el);
        });
        // Safety net: if the server never confirms, stop waiting
        setTimeout(function () { awaiting = Math.max(0, awaiting - 1); }, 10000);
    }

    function flyToCart(img, qty) {
        var target = document.querySelector('.header-cart-wrapper > .header-action, .header-cart-wrapper > a');
        if (!img || !target || !document.body.animate) return;

        var from = img.getBoundingClientRect();
        var to = target.getBoundingClientRect();
        if (!from.width || !to.width) return;

        flying++;
        function landed() {
            flying = Math.max(0, flying - 1);
            var serverDone = Array.prototype.some.call(badges(), function (el) {
                return el.dataset.pending !== undefined;
            });
            if (serverDone) {
                if (!flying) showPending();
            } else {
                addOptimistic(qty || 1);
            }
        }

        // Start as a square tile centred on the photo, at most 160px
        var size = Math.min(160, from.width, from.height);
        var startX = from.left + from.width / 2 - size / 2;
        var startY = from.top + from.height / 2 - size / 2;
        var dx = to.left + to.width / 2 - (startX + size / 2);
        var dy = to.top + to.height / 2 - (startY + size / 2);
        var end = 26 / size; // lands about the size of the icon

        var outer = document.createElement('div');
        var tile = document.createElement('div');
        var copy = img.cloneNode(false);
        copy.removeAttribute('srcset');
        copy.removeAttribute('sizes');
        outer.setAttribute('aria-hidden', 'true');
        outer.style.cssText = 'position:fixed;left:' + startX + 'px;top:' + startY + 'px;width:' + size + 'px;height:' + size +
            'px;z-index:100000;pointer-events:none;';
        tile.style.cssText = 'width:100%;height:100%;border-radius:18px;overflow:hidden;background:#fff;' +
            'box-shadow:0 12px 32px rgba(0,0,0,0.18);';
        copy.style.cssText = 'width:100%;height:100%;object-fit:contain;display:block;';
        tile.appendChild(copy);
        outer.appendChild(tile);
        document.body.appendChild(outer);

        // Wrap: the photo tightens into a rounded tile
        var wrap = tile.animate([
            { transform: 'scale(1)', borderRadius: '18px' },
            { transform: 'scale(0.82)', borderRadius: '28px' }
        ], { duration: 220, easing: 'cubic-bezier(0.4, 0, 0.2, 1)', fill: 'forwards' });

        wrap.finished.then(function () {
            // Jump: X glides across, Y rises first then drops in, giving an arc
            var dur = 850;
            outer.animate([
                { transform: 'translate(0, 0)' },
                { transform: 'translate(' + dx + 'px, ' + dy + 'px)' }
            ], { duration: dur, easing: 'cubic-bezier(0.45, 0, 0.25, 1)', fill: 'forwards' });

            tile.animate([
                { transform: 'translateY(0) scale(0.82)', borderRadius: '28px', opacity: 1, filter: 'blur(0px)' },
                { transform: 'translateY(-90px) scale(0.6)', borderRadius: '40%', opacity: 1, filter: 'blur(0px)', offset: 0.35 },
                { transform: 'translateY(0) scale(' + end + ')', borderRadius: '50%', opacity: 0.4, filter: 'blur(1px)' }
            ], { duration: dur, easing: 'cubic-bezier(0.33, 0, 0.67, 1)', fill: 'forwards' }).finished.then(function () {
                outer.remove();
                landed();
                target.animate([
                    { transform: 'scale(1)' },
                    { transform: 'scale(1.22)', offset: 0.35 },
                    { transform: 'scale(1)' }
                ], { duration: 600, easing: 'cubic-bezier(0.16, 1, 0.3, 1)' });
            });
        }).catch(function () { outer.remove(); landed(); });
    }

    document.addEventListener('click', function (e) {
        var button = e.target.closest && e.target.closest(ADD_BUTTONS);
        if (!button) return;
        if (button.disabled || button.classList.contains('disabled') ||
            button.classList.contains('wc-variation-selection-needed') || button.classList.contains('loading')) return;
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        var qtyInput = button.closest('form.cart') && button.closest('form.cart').querySelector('input.qty');
        var qty = parseInt(button.dataset.quantity || (qtyInput && qtyInput.value) || 1, 10) || 1;
        flyToCart(productImageFor(button), qty);
    }, true);

    window.aaaposPop = { open: open, close: close, toggle: toggle, isOpen: isOpen, numberIn: numberIn, enter: enter, flyToCart: flyToCart };
})();