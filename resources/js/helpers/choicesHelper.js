import Choices from 'choices.js';

window.Choices = Choices;
const choicesInstances = new WeakMap();

/**
 * Initialize Choices.js on a single select element
 * @param {HTMLSelectElement} selectEl
 * @param {Object} customOptions
 * @param {boolean} forceReload
 */
export function initChoiceElement(selectEl, customOptions = {}, forceReload = false) {
    if (!selectEl || selectEl.tagName !== 'SELECT') {
        return null;
    }

    if (
        selectEl.dataset.noChoices === 'true' ||
        selectEl.classList.contains('no-choices') ||
        selectEl.classList.contains('no-select2')
    ) {
        return null;
    }

    // Skip internal selects from DataTables (e.g., page length)
    if (selectEl.classList.contains('dataTable-selector') || selectEl.getAttribute('name')?.endsWith('_length')) {
        return null;
    }

    // Skip SweetAlert selects and any select inside SweetAlert container/popup
    if (
        selectEl.classList.contains('swal2-select') ||
        selectEl.classList.contains('swal2-input') ||
        selectEl.closest('.swal2-container, .swal2-popup, .swal2-content, .swal2-html-container, .swal2-actions')
    ) {
        return null;
    }

    // Skip Quill editor selects/toolbars (e.g. font, size, header, align)
    if (
        selectEl.closest('.ql-toolbar, .ql-container, .ql-snow, .quill-editor, [data-quill], #root, #editor') ||
        selectEl.classList.contains('ql-font') ||
        selectEl.classList.contains('ql-size') ||
        selectEl.classList.contains('ql-header') ||
        selectEl.classList.contains('ql-align') ||
        (typeof selectEl.className === 'string' && selectEl.className.includes('ql-'))
    ) {
        return null;
    }

    // If already initialized and force reload is requested, destroy old instance first
    if (selectEl._choicesInstance) {
        if (forceReload) {
            try {
                selectEl._choicesInstance.destroy();
            } catch (e) {}
            delete selectEl._choicesInstance;
            choicesInstances.delete(selectEl);
        } else {
            return selectEl._choicesInstance;
        }
    }

    // If enclosed in a leftover or detached Choices container, unwrap it
    if (selectEl.closest('.choices__inner')) {
        const outerChoices = selectEl.closest('.choices');
        if (outerChoices && outerChoices.parentNode) {
            outerChoices.parentNode.insertBefore(selectEl, outerChoices);
            outerChoices.remove();
        }
    }

    const isMultiple = selectEl.hasAttribute('multiple');
    const isSearchable = selectEl.dataset.searchable !== 'false';
    const isClearable = isMultiple || selectEl.dataset.clearable === 'true';

    // Find placeholder text
    let placeholderText = selectEl.getAttribute('placeholder') || selectEl.dataset.placeholder;
    if (!placeholderText) {
        const emptyOption = selectEl.querySelector('option[value=""]');
        if (emptyOption && emptyOption.textContent.trim()) {
            placeholderText = emptyOption.textContent.trim();
        } else {
            placeholderText = isMultiple ? 'Pilih satu atau lebih...' : 'Pilih opsi...';
        }
    }

    const defaultOptions = {
        searchEnabled: isSearchable,
        searchPlaceholderValue: 'Cari opsi...',
        searchResultLimit: 50,
        itemSelectText: '',
        shouldSort: false,
        allowHTML: true,
        removeItemButton: isClearable,
        placeholder: true,
        placeholderValue: placeholderText,
        silent: true,
        classNames: {
            containerOuter: 'choices' + (selectEl.classList.contains('form-select-sm') ? ' choices-sm' : ''),
        },
        ...customOptions,
    };

    try {
        const instance = new Choices(selectEl, defaultOptions);
        choicesInstances.set(selectEl, instance);
        selectEl._choicesInstance = instance;

        // Synchronize on programmatic value change
        attachSyncListener(selectEl, instance);

        // Observe options mutations (childList changes)
        observeSelectOptions(selectEl);

        return instance;
    } catch (err) {
        return null;
    }
}

/**
 * Synchronize Choices instance when native select value is changed via jQuery or vanilla JS
 */
function attachSyncListener(selectEl, instance) {
    if (selectEl._choicesSyncAttached) return;
    selectEl._choicesSyncAttached = true;

    selectEl.addEventListener('change', function (e) {
        // If event is dispatched by Choices itself, skip
        if (e.detail && e.detail.__fromChoices) return;

        // If single select, sync selected value to Choices
        if (!selectEl.multiple && instance && typeof instance.setChoiceByValue === 'function') {
            try {
                if (selectEl.value !== undefined && selectEl.value !== null) {
                    instance.setChoiceByValue(selectEl.value);
                }
            } catch (err) {}
        }
    });
}

/**
 * Watch for DOM mutations inside the <select> (e.g. $('#sel').html(...), $('#sel').empty().append(...))
 */
function observeSelectOptions(selectEl) {
    if (selectEl._choicesOptionObserver) return;

    let isUpdating = false;
    const observer = new MutationObserver((mutations) => {
        if (isUpdating) return;
        let childListChanged = false;
        for (const m of mutations) {
            if (m.type === 'childList') {
                childListChanged = true;
                break;
            }
        }

        if (childListChanged && selectEl._choicesInstance) {
            isUpdating = true;
            setTimeout(() => {
                try {
                    if (selectEl._choicesInstance) {
                        selectEl._choicesInstance.destroy();
                        delete selectEl._choicesInstance;
                        choicesInstances.delete(selectEl);
                    }
                    initChoiceElement(selectEl, {}, true);
                } catch (err) {}
                isUpdating = false;
            }, 30);
        }
    });

    observer.observe(selectEl, { childList: true });
    selectEl._choicesOptionObserver = observer;
}

/**
 * Initialize all select elements within a root container
 */
export function initAllChoices(root = document) {
    if (!root) return;
    const elements = root.querySelectorAll('select:not(.no-choices):not(.no-select2):not(.swal2-select)');
    elements.forEach((el) => {
        if (el.closest('.ql-toolbar, .ql-container, .ql-snow, .quill-editor, [data-quill], #root, #editor')) return;
        if (el.closest('.swal2-container, .swal2-popup, .swal2-content, .swal2-html-container, .swal2-actions')) return;
        if (el.closest('.choices') && el._choicesInstance) return;
        if (el.closest('template')) return;
        initChoiceElement(el);
    });
}

/**
 * Reload / refresh choices on specific select or container
 */
export function reloadChoices(target) {
    if (!target) {
        initAllChoices(document);
        return;
    }
    const elements =
        typeof target === 'string'
            ? document.querySelectorAll(target)
            : target instanceof HTMLElement
                ? target.tagName === 'SELECT'
                    ? [target]
                    : target.querySelectorAll('select:not(.no-choices):not(.no-select2):not(.swal2-select)')
                : target;

    if (elements && elements.forEach) {
        elements.forEach((el) => {
            if (el && el.tagName === 'SELECT') {
                if (!el.closest('.swal2-container, .swal2-popup')) {
                    initChoiceElement(el, {}, true);
                }
            }
        });
    }
}

// Global functions
window.initChoiceElement = initChoiceElement;
window.initAllChoices = initAllChoices;
window.initChoices = initAllChoices;
window.reloadChoices = reloadChoices;

// Auto-run on DOM ready
document.addEventListener('DOMContentLoaded', () => {
    initAllChoices(document);

    // Auto-init on any Bootstrap Modal shown
    document.addEventListener('shown.bs.modal', (e) => {
        initAllChoices(e.target);
    });

    // Global observer for dynamically injected selects (e.g. AJAX content or partials)
    const bodyObserver = new MutationObserver((mutations) => {
        for (const mutation of mutations) {
            for (const node of mutation.addedNodes) {
                if (node.nodeType === Node.ELEMENT_NODE) {
                    if (
                        (node.closest &&
                            node.closest('.ql-toolbar, .ql-container, .ql-snow, .quill-editor, [data-quill], #root, #editor, .swal2-container, .swal2-popup')) ||
                        node.classList.contains('swal2-container') ||
                        node.classList.contains('swal2-popup')
                    ) {
                        continue;
                    }
                    if (
                        node.tagName === 'SELECT' &&
                        !node.classList.contains('no-choices') &&
                        !node.classList.contains('no-select2') &&
                        !node.classList.contains('swal2-select') &&
                        !node.closest('.ql-toolbar, .ql-container, .ql-snow, .quill-editor, [data-quill], #root, #editor, .swal2-container, .swal2-popup')
                    ) {
                        initChoiceElement(node);
                    } else if (node.querySelectorAll) {
                        const newSelects = node.querySelectorAll('select:not(.no-choices):not(.no-select2):not(.swal2-select)');
                        if (newSelects.length > 0) {
                            newSelects.forEach((sel) => {
                                if (!sel.closest('.ql-toolbar, .ql-container, .ql-snow, .quill-editor, [data-quill], #root, #editor, .swal2-container, .swal2-popup')) {
                                    initChoiceElement(sel);
                                }
                            });
                        }
                    }
                }
            }
        }
    });
    bodyObserver.observe(document.body, { childList: true, subtree: true });
});

// Auto-init on jQuery AJAX completions (for dynamically loaded modal content)
if (window.jQuery) {
    window.jQuery(document).ajaxComplete(() => {
        setTimeout(() => {
            initAllChoices(document);
        }, 60);
    });

    // Provide jQuery plugin $.fn.choices
    window.jQuery.fn.choices = function (options) {
        return this.each(function () {
            if (!this.closest('.swal2-container, .swal2-popup') && !this.classList.contains('swal2-select')) {
                initChoiceElement(this, options, true);
            }
        });
    };

    // Bridge $.fn.select2 to Choices so existing scripts seamlessly use Choices.js
    window.jQuery.fn.select2 = function (options) {
        return this.each(function () {
            if (!this.closest('.swal2-container, .swal2-popup') && !this.classList.contains('swal2-select')) {
                initChoiceElement(this, options, true);
            }
        });
    };

    // Bridge $.fn.reloadChoices
    window.jQuery.fn.reloadChoices = function (options) {
        return this.each(function () {
            if (!this.closest('.swal2-container, .swal2-popup') && !this.classList.contains('swal2-select')) {
                initChoiceElement(this, options, true);
            }
        });
    };
}
