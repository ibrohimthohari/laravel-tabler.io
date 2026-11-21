import Quill from 'quill';
import QuillTableBetter from 'quill-table-better';

window.Quill = Quill;
window.QuillTableBetter = QuillTableBetter;

let quillFormatsRegistered = false;

/**
 * Register Quill Table Better module and custom Font / Size whitelists once
 */
function registerQuillExtensions() {
    if (quillFormatsRegistered) return;
    quillFormatsRegistered = true;

    if (typeof QuillTableBetter !== 'undefined') {
        try {
            Quill.register(
                {
                    'modules/table-better': QuillTableBetter,
                },
                true
            );
        } catch (e) {}
    }

    try {
        const Font = Quill.import('formats/font');
        Font.whitelist = ['arial', 'times-new-roman', 'courier-new', 'serif', 'sans-serif'];
        Quill.register(Font, true);

        const Size = Quill.import('attributors/style/size');
        Size.whitelist = ['10pt', '11pt', '12pt', '14pt', '18pt', '24pt', '36pt'];
        Quill.register(Size, true);
    } catch (e) {}
}

export const DEFAULT_QUILL_TOOLBAR = [
    // FONT & SIZE
    [
        { font: ['arial', 'times-new-roman', 'courier-new', 'serif', 'sans-serif'] },
        { size: ['10pt', '11pt', '12pt', '14pt', '18pt', '24pt', '36pt'] },
    ],

    // TEXT STYLE
    ['bold', 'italic', 'underline', 'strike'],

    // COLOR
    [{ color: [] }, { background: [] }],

    // SCRIPT
    [{ script: 'sub' }, { script: 'super' }],

    // HEADER & ALIGN
    [{ header: 1 }, { header: 2 }, { align: [] }],

    // LIST & INDENT
    [{ list: 'ordered' }, { list: 'bullet' }, { indent: '-1' }, { indent: '+1' }],

    // BLOCK
    ['blockquote', 'code-block'],

    // MEDIA
    ['link', 'image', 'video', 'formula'],

    // TABLE (PLUGIN)
    ['table-better'],

    // CLEAN
    ['clean'],
];

/**
 * Initialize Quill.js on a target element or selector
 * @param {string|HTMLElement} target
 * @param {Object} customOptions
 * @returns {Quill|null}
 */
export function initQuill(target = '#editor', customOptions = {}) {
    registerQuillExtensions();

    const container = typeof target === 'string' ? document.querySelector(target) : target;
    if (!container || !(container instanceof HTMLElement)) {
        return null;
    }

    // Return existing instance unless reset is explicitly requested
    if (container._quillInstance && !customOptions.reset) {
        return container._quillInstance;
    }

    // Clean any previous toolbar placed immediately before container when resetting
    if (customOptions.reset) {
        const prevEl = container.previousElementSibling;
        if (prevEl && prevEl.classList.contains('ql-toolbar')) {
            prevEl.remove();
        }
        container.innerHTML = '';
        delete container._quillInstance;
    }

    const modules = {
        toolbar: customOptions.toolbar || DEFAULT_QUILL_TOOLBAR,
        ...(customOptions.modules || {}),
    };

    if (typeof QuillTableBetter !== 'undefined' && customOptions.tableBetter !== false) {
        modules.table = false;
        modules['table-better'] = {
            toolbarTable: true,
            menus: ['column', 'row', 'merge', 'table', 'cell', 'wrap', 'copy', 'delete'],
            ...(customOptions.tableBetterOptions || {}),
        };
        if (QuillTableBetter.keyboardBindings) {
            modules.keyboard = {
                bindings: QuillTableBetter.keyboardBindings,
                ...(modules.keyboard || {}),
            };
        }
    }

    const { toolbar, tableBetter, tableBetterOptions, reset, ...restOptions } = customOptions;

    const options = {
        theme: 'snow',
        placeholder: container.dataset.placeholder || 'Tulis sesuatu di sini...',
        ...restOptions,
        modules,
    };

    const editor = new Quill(container, options);
    container._quillInstance = editor;

    try {
        if (editor.getLength() <= 1) {
            editor.format('font', 'arial');
            editor.format('size', '11pt');
        }
    } catch (e) {}

    // Ensure clicking anywhere inside the editor box focuses the cursor
    if (!container._quillFocusBound) {
        container._quillFocusBound = true;
        container.addEventListener('click', function (e) {
            if (!editor.hasFocus() && !e.target.closest('.ql-toolbar')) {
                editor.focus();
                const len = editor.getLength();
                editor.setSelection(Math.max(0, len - 1), 0, 'silent');
            } else if (e.target === container) {
                editor.focus();
                const len = editor.getLength();
                editor.setSelection(Math.max(0, len - 1), 0, 'silent');
            }
        });
    }

    // Optional auto-sync to a hidden input/textarea via data-input="#selector"
    const inputSelector = container.dataset.input || container.dataset.target;
    if (inputSelector) {
        const targetInput = document.querySelector(inputSelector);
        if (targetInput) {
            // Load initial value from input if editor is empty
            if (targetInput.value && editor.getLength() <= 1) {
                editor.clipboard.dangerouslyPasteHTML(String(targetInput.value).trim(), 'silent');
            }
            editor.on('text-change', () => {
                const html = editor.root.innerHTML;
                targetInput.value = html === '<p><br></p>' ? '' : html;
            });
        }
    }

    return editor;
}

/**
 * Alias matching sso-office convention (defaults to #root)
 */
export function quillInitialize(target = '#root', customOptions = {}) {
    return initQuill(target, { reset: true, ...customOptions });
}

/**
 * Auto-initialize all .quill-editor or [data-quill] elements within a root
 */
export function initAllQuill(root = document) {
    if (!root) return;
    const elements = root.querySelectorAll('.quill-editor, [data-quill]');
    elements.forEach((el) => {
        if (el.closest('template')) return;
        if (el._quillInstance || el.classList.contains('ql-container')) return;
        initQuill(el);
    });
}

// Global helpers
window.initQuill = initQuill;
window.quillInitialize = quillInitialize;
window.initAllQuill = initAllQuill;

document.addEventListener('DOMContentLoaded', () => {
    registerQuillExtensions();
    initAllQuill(document);

    document.addEventListener('shown.bs.modal', (e) => {
        initAllQuill(e.target);
    });

    const bodyObserver = new MutationObserver((mutations) => {
        for (const mutation of mutations) {
            for (const node of mutation.addedNodes) {
                if (node.nodeType === Node.ELEMENT_NODE) {
                    if (node.matches && node.matches('.quill-editor, [data-quill]')) {
                        initQuill(node);
                    } else if (node.querySelectorAll) {
                        const editors = node.querySelectorAll('.quill-editor, [data-quill]');
                        editors.forEach((el) => initQuill(el));
                    }
                }
            }
        }
    });
    bodyObserver.observe(document.body, { childList: true, subtree: true });
});
