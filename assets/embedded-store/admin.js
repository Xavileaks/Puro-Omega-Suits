(() => {
    'use strict';
    const panel = document.querySelector('[data-posu-stores]');
    if (!panel) return;
    const list = panel.querySelector('[data-store-list]');
    const blank = list.firstElementChild.cloneNode(true);
    blank.querySelectorAll('[data-store-field]').forEach(field => { field.value = ''; });

    function receiveHeight(frame) {
        const origin = new URL(frame.src).origin;
        window.addEventListener('message', event => {
            const data = event.data;
            if (event.origin !== origin || !frame.contentWindow || event.source !== frame.contentWindow ||
                data?.type !== 'puroomega:height' || !Number.isSafeInteger(data.height) ||
                data.height < 1 || data.height > 100000) return;
            frame.style.height = data.height + 'px';
        });
        const measure = () => frame.contentWindow?.postMessage({type: 'puroomega:measure'}, origin);
        frame.addEventListener('load', measure);
        window.addEventListener('pageshow', measure);
        measure();
    }

    function templateId(row) {
        const value = row.querySelector('input').value.trim();
        return /^[1-9]\d*$/.test(value) ? value : value.match(/^\[elementor-template\s+id\s*=\s*(["']?)([1-9]\d*)\1\s*\/?\]$/)?.[2];
    }

    function update() {
        Array.from(list.children).forEach((row, i) => {
            row.querySelectorAll('[data-store-field]').forEach(field => {
                field.name = 'posu_settings[embedded_store][rules][' + i + '][' + field.dataset.storeField + ']';
            });
            row.querySelector('[data-store-copy]').disabled = !templateId(row);
            row.querySelector('[data-store-snippet]').hidden = true;
        });
    }
    panel.addEventListener('input', update);
    panel.addEventListener('click', async event => {
        const button = event.target.closest('button');
        if (!button) return;
        const row = button.closest('[data-store-row]');
        if (button.hasAttribute('data-store-copy')) {
            const id = templateId(row);
            if (!id) return;
            const frame = document.createElement('iframe');
            frame.src = panel.dataset.base + id + '/';
            frame.title = 'Puro Omega';
            frame.style.cssText = 'width:100%;height:800px;border:0;display:block';
            const code = frame.outerHTML + '\n<script>(' + receiveHeight.toString() + ')(document.currentScript.previousElementSibling);</script>';
            try {
                await navigator.clipboard.writeText(code);
                const label = button.querySelector('.screen-reader-text');
                const icon = button.querySelector('.dashicons');
                label.textContent = button.dataset.copied;
                icon.classList.replace('dashicons-admin-page', 'dashicons-yes-alt');
                clearTimeout(button.resetIcon);
                button.resetIcon = setTimeout(() => {
                    label.textContent = button.title;
                    icon.classList.replace('dashicons-yes-alt', 'dashicons-admin-page');
                }, 1600);
            } catch {
                const output = row.querySelector('[data-store-snippet]');
                output.hidden = false;
                output.value = code;
                output.select();
            }
            return;
        }
        if (button.hasAttribute('data-store-remove')) row.remove();
        if (button.hasAttribute('data-store-add') || !list.children.length) {
            list.append(blank.cloneNode(true));
            list.lastElementChild.querySelector('input').focus();
        }
        update();
        list.dispatchEvent(new Event('change', {bubbles:true}));
    });
    update();
})();
