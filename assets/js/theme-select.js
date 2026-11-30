(function () {
    if (window.__qcThemeSelectInit) return;
    window.__qcThemeSelectInit = true;

    function enhanceSelect(sel) {
        if (!sel || sel.dataset.qcEnhanced === '1') return;
        if (sel.classList.contains('qc-ts-ignore') || sel.classList.contains('select2-hidden-accessible')) return;
        if (sel.multiple || (sel.size && sel.size > 1)) return;
        if (sel.closest('.dataTables_length') || sel.closest('#google_translate_element') || sel.closest('#qc-theme-drawer')) return;

        sel.dataset.qcEnhanced = '1';

        var wrapper = document.createElement('div');
        wrapper.className = 'qc-select-wrap';
        sel.parentNode.insertBefore(wrapper, sel);
        wrapper.appendChild(sel);

        // Keep select in DOM for form submit, validation & jQuery .val()
        sel.classList.add('qc-select-native');

        var trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'qc-select-trigger form-control';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        var labelSpan = document.createElement('span');
        labelSpan.className = 'qc-select-label';
        var arrowSpan = document.createElement('span');
        arrowSpan.className = 'qc-select-arrow';
        arrowSpan.innerHTML = '&#9662;';
        trigger.appendChild(labelSpan);
        trigger.appendChild(arrowSpan);

        var menu = document.createElement('div');
        menu.className = 'qc-select-menu';
        menu.setAttribute('role', 'listbox');

        wrapper.appendChild(trigger);
        wrapper.appendChild(menu);

        function syncLabel() {
            var opt = sel.options[sel.selectedIndex];
            labelSpan.textContent = opt ? opt.text : '';
        }

        function buildOptions() {
            menu.innerHTML = '';
            for (var i = 0; i < sel.options.length; i++) {
                (function (opt) {
                    var item = document.createElement('div');
                    item.className = 'qc-select-option' + (opt.selected ? ' is-selected' : '') + (opt.disabled ? ' is-disabled' : '');
                    item.textContent = opt.text;
                    item.setAttribute('role', 'option');
                    item.setAttribute('data-value', opt.value);
                    if (!opt.disabled) {
                        item.addEventListener('click', function (e) {
                            e.stopPropagation();
                            sel.value = opt.value;
                            sel.dispatchEvent(new Event('change', { bubbles: true }));
                            if (window.jQuery) {
                                window.jQuery(sel).trigger('change');
                            }
                            syncLabel();
                            buildOptions();
                            closeAll();
                        });
                    }
                    menu.appendChild(item);
                })(sel.options[i]);
            }
            syncLabel();
        }

        function closeAll() {
            document.querySelectorAll('.qc-select-wrap.open').forEach(function (w) {
                w.classList.remove('open');
                var t = w.querySelector('.qc-select-trigger');
                if (t) t.setAttribute('aria-expanded', 'false');
            });
        }

        trigger.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var isOpen = wrapper.classList.contains('open');
            closeAll();
            if (!isOpen) {
                buildOptions();
                wrapper.classList.add('open');
                trigger.setAttribute('aria-expanded', 'true');
            }
        });

        sel.addEventListener('change', function () {
            syncLabel();
            menu.querySelectorAll('.qc-select-option').forEach(function (el) {
                el.classList.toggle('is-selected', el.getAttribute('data-value') === sel.value);
            });
        });

        // Watch for dynamic option changes (e.g. Country -> State -> City AJAX)
        var obs = new MutationObserver(function () {
            buildOptions();
        });
        obs.observe(sel, { childList: true, subtree: true, attributes: true });

        buildOptions();
    }

    function initAll() {
        document.querySelectorAll('select.form-control').forEach(enhanceSelect);
    }

    document.addEventListener('click', function () {
        document.querySelectorAll('.qc-select-wrap.open').forEach(function (w) {
            w.classList.remove('open');
            var t = w.querySelector('.qc-select-trigger');
            if (t) t.setAttribute('aria-expanded', 'false');
        });
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }

    // Re-scan when modals open or AJAX updates DOM
    var bodyObs = new MutationObserver(function () {
        initAll();
    });
    if (document.body) {
        bodyObs.observe(document.body, { childList: true, subtree: true });
    } else {
        document.addEventListener('DOMContentLoaded', function () {
            bodyObs.observe(document.body, { childList: true, subtree: true });
        });
    }
})();
