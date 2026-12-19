/*
 * PartSpec admin editor — original, unminified source.
 * Uses WordPress-provided jQuery, editor, media and i18n APIs.
 * No compilation or build step is required.
 */
(function ($) {
    'use strict';
    const t = wp.i18n.__;
    let uid = 0;
    // Initialize one product or reusable-tab editor.
    function init(root) {
        const $root = $(root), list = $root.find('.ps-list'), global = root.dataset.global === '1';
        let data, cats;
        try {
            data = JSON.parse(root.dataset.tabs);
            cats = JSON.parse(root.dataset.categories);
        }
        catch (e) {
            return;
        }
        function button(label, fn) {
            return $('<button>', {
                type: 'button',
                    class: 'button',
                    text: label
            }).on('click', fn);
        }
        function field(label, el) {
            return $('<label>', {
                class: 'ps-field'
            }).append($('<span>').text(label), el);
        }
        // Create a tab and its editable controls.
        function add(r) {
            const id = 'partspec_editor_' + (++uid), box = $('<section>', {
                class: 'ps-tab'
            }).appendTo(list);
            box.data('kind', r.kind);
            const title = $('<input>',
                {
                type: 'text',
                    class: 'ps-title',
                    value: r.title || '',
                    placeholder: t('Tab title', 'partspec-product-tabs-specifications-for-woocommerce')
            });
            const enabled = $('<input>', {
                type: 'checkbox',
                    class: 'ps-enabled'
            }).prop('checked', r.enabled !== false);
            const head = $('<div>', {
                class: 'ps-head'
            }).append(title,
                $('<label>').append(enabled, document.createTextNode(' ' + t('Visible', 'partspec-product-tabs-specifications-for-woocommerce'))));
            // Preserve editor content while moving the tab in the list.
            function move(up) {
                const target = up ? box.prev() : box.next();
                if (!target.length) {
                    return;
                }
                const editor = wp.editor.getContent(id);
                wp.editor.remove(id);
                if (up) {
                    box.insertBefore(target);
                }
                else {
                    box.insertAfter(target);
                }
                box.find('textarea.ps-content').val(editor);
                setup();
            }
            head.append(button('↑', () => move(true)).attr('aria-label', t('Move up', 'partspec-product-tabs-specifications-for-woocommerce')),
                button('↓', () => move(false)).attr('aria-label', t('Move down', 'partspec-product-tabs-specifications-for-woocommerce')),
                button(t('Remove', 'partspec-product-tabs-specifications-for-woocommerce'),
                () => {
                if (window.confirm(t('Remove this tab?', 'partspec-product-tabs-specifications-for-woocommerce'))) {
                    wp.editor.remove(id);
                    box.remove();
                }
            }));
            box.append(head);
            // Global tabs may be restricted to selected product categories.
            if (global) {
                const select = $('<select>', {
                    multiple: true,
                        class: 'ps-cats',
                        size: 4
                });
                cats.forEach(c => select.append($('<option>', {
                    value: c.id,
                        text: c.name
                }).prop('selected',
                    (r.categories || []).map(String).includes(String(c.id)))));
                box.append(field(t('Categories (none = all products)', 'partspec-product-tabs-specifications-for-woocommerce'), select));
            }
            // Structured specification and compatibility rows.
            if (['spec', 'models'].includes(r.kind)) {
                const rows = $('<div>', {
                    class: 'ps-rows'
                }).appendTo(box);
                const labels = r.kind === 'spec' ? [t('Specification', 'partspec-product-tabs-specifications-for-woocommerce'), t('Value', 'partspec-product-tabs-specifications-for-woocommerce')] : [t('Manufacturer / Brand', 'partspec-product-tabs-specifications-for-woocommerce'), t('Model / Reference', 'partspec-product-tabs-specifications-for-woocommerce')];
                function pair(p) {
                    const line = $('<div>', {
                        class: 'ps-pair'
                    }).appendTo(rows);
                    line.append($('<input>',
                        {
                        type: 'text',
                            class: 'ps-a',
                            placeholder: labels[0],
                            value: p[0],
                            'aria-label': labels[0]
                    }),
                        $('<input>',
                        {
                        type: 'text',
                            class: 'ps-b',
                            placeholder: labels[1],
                            value: p[1],
                            'aria-label': labels[1]
                    }),
                        button('×', () => line.remove()).attr('aria-label', t('Remove row', 'partspec-product-tabs-specifications-for-woocommerce')));
                }
                (r.rows || []).forEach(pair);
                box.append(button(t('Add table row', 'partspec-product-tabs-specifications-for-woocommerce'), () => pair(['', ''])));
            }
            box.append(button(t('Add image', 'partspec-product-tabs-specifications-for-woocommerce'),
                () => {
                const frame = wp.media({
                    title: t('Choose image', 'partspec-product-tabs-specifications-for-woocommerce'),
                        library: {
                        type: 'image'
                    },
                        multiple: false
                });
                frame.on('select',
                    () => {
                    const a = frame.state().get('selection').first().toJSON();
                    const html = $('<div>').append($('<img>', {
                        src: a.url,
                            alt: a.alt || ''
                    })).html();
                    const ed = window.tinymce && window.tinymce.get(id);
                    if (ed && !ed.isHidden())
                        ed.insertContent(html);
                    else {
                        const area = document.getElementById(id);
                        const start = area.selectionStart, end = area.selectionEnd;
                        area.value = area.value.slice(0, start) + html + area.value.slice(end);
                    }
                });
                frame.open();
            }));
            box.append(field(t('Rich text content', 'partspec-product-tabs-specifications-for-woocommerce'),
                $('<textarea>', {
                id: id,
                    class: 'ps-content',
                    rows: 7
            }).val(r.content || '')));
            function setup() {
                wp.editor.initialize(id,
                    {
                    tinymce: {
                        wpautop: true,
                            toolbar1: 'formatselect,bold,italic,underline,bullist,numlist,link,unlink,forecolor,alignleft,aligncenter,alignright,removeformat',
                            toolbar2: ''
                    },
                        quicktags: true
                });
            }
            setup();
        }
        data.forEach(add);
        const names = {
            rich: t('Extra information', 'partspec-product-tabs-specifications-for-woocommerce'),
                spec: t('Specifications', 'partspec-product-tabs-specifications-for-woocommerce'),
                models: t('Compatible models', 'partspec-product-tabs-specifications-for-woocommerce'),
                install: t('Installation instructions', 'partspec-product-tabs-specifications-for-woocommerce'),
                warranty: t('Warranty', 'partspec-product-tabs-specifications-for-woocommerce')
        };
        $root.on('click',
            '.ps-add',
            function () {
            const kind = this.dataset.kind;
            add({
                kind,
                    title: names[kind],
                    enabled: true,
                    rows: [],
                    content: '',
                    categories: []
            });
        });
        // Serialize the editor into hidden form fields before submission.
        function serialize() {
            const out = [];
            list.children().each(function () {
                const b = $(this), id = b.find('.ps-content').attr('id');
                out.push({
                    kind: b.data('kind'),
                        title: b.find('.ps-title').val(),
                        enabled: b.find('.ps-enabled').prop('checked'),
                        content: wp.editor.getContent(id),
                        categories: b.find('.ps-cats').val() || [],
                        rows: b.find('.ps-pair').map(function () {
                        return [[$(this).find('.ps-a').val(), $(this).find('.ps-b').val()]];
                    }).get()
                });
            });
            $root.find('[name=partspec_data]').val(JSON.stringify(out));
            $root.find('[name=partspec_ready]').val('1');
        }
        const form = root.closest('form');
        if (form)
            form.addEventListener('submit', serialize, true);
    }
    $(function () {
        $('.partspec-editor').each(function () {
            init(this);
        });
    });
})(jQuery);
