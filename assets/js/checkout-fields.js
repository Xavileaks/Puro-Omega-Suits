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
    const $ = window.jQuery;
    let alternativeCountry = null;
    let frame = 0;
    let observed = null;
    const observer = new MutationObserver(records => {
        // SelectWoo changes its own classes on focus, open and search.
        if (records.some(({ target }) => !target.parentElement?.closest('.form-row'))) schedule();
    });

    function separateAddress() {
        return document.querySelector('form.checkout #beps-billing-different:checked');
    }

    // The BEPS checkout uses billing_country for the optional second address.
    // Keep an explicit selection independent of the primary address during AJAX.
    function restoreCountry() {
        if (!separateAddress()) {
            alternativeCountry = null;
            return;
        }
        if (!alternativeCountry) return;
        const country = document.querySelector('.beps-billing-address-wrap #billing_country');
        if (!country || country.disabled || country.value === alternativeCountry) return;
        if (!Array.from(country.options).some(option => option.value === alternativeCountry && !option.disabled)) {
            alternativeCountry = null;
            return;
        }
        // The province list already follows the choice. Avoid another checkout request.
        $(country).val(alternativeCountry).trigger('change.select2');
    }

    $('form.checkout')
        .on('change', '#beps-billing-different', function () {
            alternativeCountry = null;
            schedule();
        })
        .on('change select2:select', '.beps-billing-address-wrap #billing_country', function (event) {
            if (separateAddress() && (event.originalEvent || event.type === 'select2:select')) {
                alternativeCountry = event.params?.data?.id || this.value;
            }
        });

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

        restoreCountry();
        // Compute changes first. Removing the grid while a select is open can dismiss it.
        const roles = new Map();
        const mark = (element, role) => roles.set(element, role);
        const fields = new Map();
        details.querySelectorAll(groups).forEach(group => {
            if (group.matches('.beps-is-hidden, [hidden]') || group.style.display === 'none') return;
            const rows = Array.from(group.children).filter(row => {
                if (!row.matches('.form-row')) return false;
                if (row.getAttribute(marker) === 'skip') row.removeAttribute(marker);
                if (!row.getClientRects().length) return false;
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
        const clearUnused = node => {
            if (!roles.has(node) && node.hasAttribute(marker)) node.removeAttribute(marker);
        };
        clearUnused(details);
        details.querySelectorAll('[' + marker + ']').forEach(clearUnused);
        roles.forEach((role, node) => {
            if (node.getAttribute(marker) !== role) node.setAttribute(marker, role);
        });
    }

    // SelectWoo fires change (and a nested update_checkout) before select2:select.
    // Let WooCommerce finish updating provinces before reconciling the country.
    $(document.body).on('update_checkout updated_checkout', () => queueMicrotask(restoreCountry))
        .on('country_to_state_changed updated_checkout init_checkout', schedule);
    window.addEventListener('resize', schedule);
    window.addEventListener('pageshow', schedule);
    layout();
})();
