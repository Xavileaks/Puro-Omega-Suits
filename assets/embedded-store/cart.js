(() => {
    'use strict';
    function submitQuantity(input) {
        if (input.reportValidity() && (window.parent === window || !input.closest('#puroomega-store'))) input.form.requestSubmit();
    }
    document.addEventListener('change', event => {
        if (event.target.matches('.posu-cart .pc-qty')) submitQuantity(event.target);
    });
    document.addEventListener('click', async event => {
        const button = event.target.closest('.posu-cart .pc-action');
        if (!button) return;
        const cart = button.closest('.posu-cart');
        if (button.matches('.pc-back') && cart.closest('#puroomega-store')) {
            event.preventDefault();
            document.getElementById('puroomega-store').scrollIntoView();
        }
        // In the iframe the MU integration handles quantities in capture phase.
        if (button.matches('.pc-plus,.pc-minus') && (window.parent === window || !cart.closest('#puroomega-store'))) {
            const input = button.closest('.pc-item').querySelector('.pc-qty');
            const before = input.value;
            if (button.matches('.pc-plus')) input.stepUp();
            else input.stepDown();
            if (before !== input.value) submitQuantity(input);
        }
        if (!button.matches('.pc-share')) return;
        const message = cart.querySelector('.pc-message');
        const output = cart.querySelector('.pc-url');
        const config = window.WCSharedCartTest || {};
        const fallback = window.bepsAtcParams || {};
        button.disabled = true;
        message.textContent = '';
        output.hidden = true;
        try {
            const nonce = config.nonce || fallback.sharedCartNonce;
            const url = config.ajaxUrl || fallback.ajaxUrl;
            if (!nonce || !url) throw new Error();
            const response = await fetch(url, {
                method: 'POST', mode: 'same-origin',
                headers: cart.closest('#puroomega-store') && window.parent !== window ? {'X-PuroOmega-Frame': '1'} : {},
                body: new URLSearchParams({action: 'wc_shared_cart_create', nonce})
            });
            const result = await response.json();
            if (!result.success || !result.data?.url) throw new Error();
            output.value = result.data.url;
            output.hidden = false;
            try {
                await navigator.clipboard.writeText(output.value);
                message.textContent = message.dataset.copied;
            } catch { output.select(); }
        } catch { message.textContent = message.dataset.error; }
        finally { button.disabled = false; }
    });
})();
