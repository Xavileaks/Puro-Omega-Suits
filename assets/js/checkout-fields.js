/* Keep WooCommerce's controls in place, including the country and state selectors. */
(() => {
    'use strict';

    const groups = [
        '.woocommerce-shipping-fields__field-wrapper',
        '.woocommerce-billing-fields__field-wrapper',
        '.beps-billing-contact',
        '.beps-billing-address-wrap'
    ].join(',');
    const marker = 'data-posu-layout';
    const mark = (element, role) => element.setAttribute(marker, role);
    let frame = 0;
    let observed = null;
    const observer = new MutationObserver(schedule);

    function schedule() {
        if (!frame) frame = requestAnimationFrame(layout);
    }

    function layout() {
        frame = 0;
        const details = document.querySelector('form.checkout #customer_details');
        if (!details) return;
        if (observed !== details) {
            observer.disconnect();
            observed = details;
            observer.observe(details, {
                subtree: true, childList: true, attributes: true,
                attributeFilter: ['class', 'style', 'hidden', 'type']
            });
        }

        // Measure the theme's current visibility before applying our layout.
        details.removeAttribute(marker);
        details.querySelectorAll('[' + marker + ']').forEach(node => node.removeAttribute(marker));
        const fields = new Map();
        details.querySelectorAll(groups).forEach(group => {
            const rows = Array.from(group.children).filter(row => {
                if (!row.matches('.form-row') || !row.getClientRects().length) return false;
                if (getComputedStyle(row).visibility === 'hidden') {
                    mark(row, 'skip');
                    return false;
                }
                return true;
            });
            if (rows.length) fields.set(group, rows);
        });

        // Puro Omega splits one visible address and its contact fields across two columns.
        // The optional second address remains an independent grid.
        const shipping = details.querySelector('.beps-shipping-primary .woocommerce-shipping-fields__field-wrapper');
        const contact = details.querySelector('.beps-billing-contact');
        if (fields.has(shipping) && fields.has(contact)) {
            fields.set(details, fields.get(shipping).concat(fields.get(contact)));
            for (const group of [shipping, contact]) {
                fields.delete(group);
                for (let node = group; node !== details; node = node.parentElement) {
                    mark(node, 'join');
                }
            }
        }

        fields.forEach((rows, group) => {
            mark(group, 'grid');
            const address = rows.find(row => row.matches('#shipping_address_1_field, #billing_address_1_field'));
            const wide = rows.length % 2 ? address || rows[rows.length - 1] : null;
            rows.forEach(row => mark(row, row === wide ? 'wide' : 'field'));
        });
    }

    window.jQuery(document.body).on('country_to_state_changed updated_checkout init_checkout', schedule);
    window.addEventListener('resize', schedule);
    window.addEventListener('pageshow', schedule);
    layout();
})();
