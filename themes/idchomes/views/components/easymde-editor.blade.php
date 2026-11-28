@once
    @vite('themes/' . config('settings.theme') . '/js/easymde-entry.js', config('settings.theme'))
@endonce

@script
    <script>
        const initializeEditor = () => {
            const editor = new EasyMDE({
                element: document.getElementById('editor'),
                spellChecker: false,
                placeholder: {{ \Illuminate\Support\Js::from(__('idcinteraction.reply_placeholder')) }},
                previewImagesInEditor: true,
                autoDownloadFontAwesome: false,
                status: [{
                    className: 'upload-image',
                    defaultValue: '',
                }],
                toolbar: [{
                        name: 'bold',
                        action: EasyMDE.toggleBold,
                    }, {
                        name: 'italic',
                        action: EasyMDE.toggleItalic,
                    }, {
                        name: 'strikethrough',
                        action: EasyMDE.toggleStrikethrough,
                    }, {
                        name: 'link',
                        action: EasyMDE.drawLink,
                    }, '|',
                    {
                        name: 'heading',
                        action: EasyMDE.toggleHeadingSmaller,
                    }, '|',
                    {
                        name: 'quote',
                        action: EasyMDE.toggleBlockquote,
                    }, {
                        name: 'code',
                        action: EasyMDE.toggleCodeBlock,

                    }, {
                        name: 'unordered-list',
                        action: EasyMDE.toggleUnorderedList,
                    }, {
                        name: 'ordered-list',
                        action: EasyMDE.toggleOrderedList,
                    }, '|',
                    {
                        name: 'undo',
                        action: EasyMDE.undo,
                    }, {
                        name: 'redo',
                        action: EasyMDE.redo,
                    },

                ],
            });

            // Render toolbar controls without depending on an external icon font.
            const toolbar = editor.gui && editor.gui.toolbar;
            const marks = ['B','I','S','↗','H','❞','</>','• ≡','1.','↶','↷'];
            const names = {{ \Illuminate\Support\Js::from([__('idcinteraction.bold'),__('idcinteraction.italic'),__('idcinteraction.strike'),__('idcinteraction.link'),__('idcinteraction.heading'),__('idcinteraction.quote'),__('idcinteraction.code'),__('idcinteraction.bullets'),__('idcinteraction.numbered'),__('idcinteraction.undo'),__('idcinteraction.redo')]) }};
            if (toolbar) toolbar.querySelectorAll('button').forEach((button, index) => {
                if (!marks[index]) return;
                button.textContent = marks[index];
                button.title = names[index];
                button.setAttribute('aria-label', names[index]);
            });
            editor.codemirror.on('change', function() {
                @this.set('message', editor.value(), false);
            });

            @if(request()->routeIs('tickets.create'))
            @php
                $contentLanguage = str_starts_with(app()->getLocale(), 'zh') ? 'zh' : 'en';
                $ticketTemplate = trim((string) theme('ticket_template_'.$contentLanguage)) ?: __('idcticket.template');
            @endphp
            const ticketTemplate = {{ \Illuminate\Support\Js::from($ticketTemplate) }};
            const insertTicketTemplate = () => {
                if (editor.value().trim() || String($wire.message || '').trim()) return;
                editor.value(ticketTemplate);
                $wire.set('message', ticketTemplate, false);
            };
            if ({{ theme('ticket_autofill', true) ? 'true' : 'false' }}) insertTicketTemplate();
            window.addEventListener('idc-insert-ticket-template', insertTicketTemplate);
            document.addEventListener('livewire:navigating', () => window.removeEventListener('idc-insert-ticket-template', insertTicketTemplate), { once: true });
            @endif

            // Listen for event called saved
            $wire.on('saved', () => {
                editor.clearAutosavedValue();
                editor.value('');
            });
        };

        if (window.EasyMDE) {
            initializeEditor();
        } else {
            document.addEventListener('easymde:ready', initializeEditor, { once: true });
        }
    </script>
@endscript
