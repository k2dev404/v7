const k2 = {
    init: function () {
        k2.tools.init();
        k2.event();
        k2.modal.init();
        k2.tree.init();
        k2.mainResize.init();
        k2.table.init();

        k2.reinit();
    },
    reinit: function () {
        k2.transcription.init($('#transcription-from'), $('#transcription-to'));

        if (window.highlighter) {
            k2.highlighter();
        }

        $('.table').tableDnD({
            dragHandle: 'table-td-move'
        });

        k2.table.option();
        k2.table.reinit();
        k2.tinymce.init();
        k2.calendar.init();
    },
    event: function () {
        $('.menu-item')
            .on('mouseenter', function () {
                $(this).addClass('menu-item--hover');
            })
            .on('mouseleave', function () {
                $(this).removeClass('menu-item--hover');
            });
    },
    tree: {
        init: function () {
            k2.tree.drag.init();

            $('.tree-action-delete').each(function () {
                $(this).attr('href', $(this).attr('href') + '&session=' + window.session);
            });

            if (window.section) {
                $('.tree a[data-id=' + window.section + ']').addClass('tree-link-active');
            }

            $(document).on('click', '.tree .tree-icon-folder', function () {
                let p = $(this).closest('li');
                let ul = $(' > ul', p);

                if (ul.length < 1) {
                    return false;
                }

                p.toggleClass('tree-child-show');

                if ($(this).hasClass('icon-plus')) {
                    $(this).removeClass('icon-plus').addClass('icon-minus');
                } else {
                    $(this).addClass('icon-plus').removeClass('icon-minus');
                }

                let list = [];
                $('.tree .tree-child-show').each(function () {
                    list.push($(' > .tree-section > a', $(this)).attr('data-id'));
                });

                $.cookie('k2_admin_tree_' + $('.tree').data('site'), list, {expires: 365, path: '/'});
            });

            let c = $.cookie('k2_admin_tree_' + $('.tree').data('site'));

            if (!c || !c.length) {
                return false;
            }

            let list = c.split(',');

            $('.tree a').each(function () {
                if ($.inArray($(this).data('id') + '', list) !== -1) {
                    let li = $(this).closest('li');

                    li.addClass('tree-child-show');

                    $(' > .tree-section > .tree-icon-folder', li).removeClass('icon-plus').addClass('icon-minus');
                }
            });
        },
        drag: {
            init: function () {
                let a = $('.tree .tree-section > a');

                a.draggable(
                    {
                        delay: 300,
                        helper: 'clone',
                        cursorAt: {
                            top: -10,
                            left: -10
                        },
                        start: function (event, ui) {
                            k2.tree.drag.obj.from = event.target;

                            $(event.target).closest('li').addClass('tree-drag-parent');

                            $('.tree').addClass('tree-drag-stop-action');
                            $('.tree .tree-section').append('<i class="tree-drag-line"></i>');

                            a.on('mouseover mouseout', function (event) {
                                if (event.type === 'mouseover') {
                                    if (!$(this).closest('.tree-drag-parent').length) {
                                        $(this).addClass('tree-drag-link-hover');

                                        k2.tree.drag.obj.to = $(this);
                                        k2.tree.drag.obj.type = 1;
                                    }
                                } else {
                                    $(this).removeClass('tree-drag-link-hover');
                                    k2.tree.drag.obj.type = 0;
                                }
                            });

                            $('.tree-drag-line').on('mouseover mouseout', function (event) {
                                if (event.type === 'mouseover') {
                                    if (!$(this).closest('.tree-drag-parent').length) {
                                        $(this).addClass('tree-drag-line-hover');

                                        k2.tree.drag.obj.to = $(' > a', $(this).parent());
                                        k2.tree.drag.obj.type = 2;
                                    }
                                } else {
                                    $(this).removeClass('tree-drag-line-hover');
                                    k2.tree.drag.obj.type = 0;
                                }
                            });
                        },
                        drag: function (event, ui) {

                        },
                        stop: function () {
                            $('.tree').removeClass('tree-drag-stop-action');
                            $('.tree-drag-parent').removeClass('tree-drag-parent');
                            $('.tree-drag-line').remove();

                            a.removeClass('tree-drag-link-hover').off('mouseover mouseout');

                            if (k2.tree.drag.obj.type) {
                                let type = k2.tree.drag.obj.type;
                                let from = $(k2.tree.drag.obj.from);
                                let to = $(k2.tree.drag.obj.to);

                                k2.modal.prompt(this, 'Перенести раздел "' + from.text() + '"?', function () {
                                    location.href = '/k2/admin/section/move.php?from=' + from.data('id') + '&to=' + to.data('id') + '&type=' + type + '&session=' + window.session;
                                })
                            }
                        },
                    }
                );
            }
            ,
            'obj': {
                'from': {},
                'to': {},
                'type': 0
            }
        }
    },
    treeMove: {
        init: function () {
            $(document).on('click', '.move-tree i', function () {
                let li = $(this).closest('li');
                let ul = $(' > ul', li);
                let i = $(this);

                if (ul.length < 1) {
                    return false;
                }

                if (i.hasClass('icon-plus')) {
                    i.removeClass('icon-plus').addClass('icon-minus');
                } else {
                    i.addClass('icon-plus').removeClass('icon-minus');
                }

                li.toggleClass('tree-child-show');

                return false;
            });

            $(document).on('click', '.move-tree a', function () {
                let i = $(this);
                let li = $(this).parent();

                if ($(' > ul', li).length) {
                    li.addClass('tree-child-show');
                }

                $('.move-tree-link-active').removeClass('move-tree-link-active');
                i.addClass('move-tree-link-active');

                parent.$('#btn-move').attr('disabled', '');

                if ($(this).hasClass('move-tree-link-container') || $(this).hasClass('move-tree-link-category')) {
                    parent.$('#btn-move').removeAttr('disabled');

                    parent.$('#moveInputType').val($(this).attr('data-type'));
                    parent.$('#moveInputId').val($(this).attr('data-id'));
                }

                return false;
            });
        }
    },
    mainResize: {
        init: function () {
            $(document).on('mousedown', '.main-resize', function () {
                $('body').disableSelect();

                $(document).on('mousemove', 'body', function (e) {
                    k2.mainResize.start(e);
                });

                $(document).on('mouseup', 'body', function (e) {
                    k2.mainResize.end(e);
                });
            });
        },
        start: function (e) {
            let w = e.clientX;

            if (w < 250) {
                w = 250;
            }

            if (w > 600) {
                w = 600;
            }

            k2.mainResize.width = w;

            $('.main-left').css('width', w);
        },
        end: function () {
            $(document).off('mousemove mouseup', 'body');
            $.cookie('k2_admin_tree_width', k2.mainResize.width, {expires: 365, path: '/'});

            $('body').enableSelect();
        }
    },
    modal: {
        init: function () {
            $(document).on('keyup', function (e) {
                if (e.key === 'Escape') {
                    $('.modal:last').remove();
                }
            });
        },
        window: function (url) {
            let opt = {
                'class': '',
                'title': '',
                'type': 'inline',
                'content': {
                    'body': '',
                    'footer': ''
                },
                'width': 400,
                'height': '',
                'min': {
                    'width': 500,
                    'height': 200
                },
                'max': {
                    'width': 10000,
                    'height': 10000
                },
                'resize': false,
                'header': true,
                'button': true,
                'form': true,
                'footer': true
            };

            if (typeof (arguments[1]) !== 'undefined') {
                $.extend(opt, arguments[1]);
            }

            let s = [];

            if (opt.width) {
                let w = opt.width;
                if (!/%/.test(w)) {
                    w += 'px';
                }
                s.push('width: ' + w + ';');
            }

            if (opt.height) {
                let h = opt.height;
                if (!/%/.test(h)) {
                    h += 'px';
                }
                s.push('height: ' + h + ';');
            }

            if (opt.min.width) {
                s.push('min-width: ' + opt.min.width + 'px;');
            }

            if (opt.min.height) {
                s.push('min-height: ' + opt.min.height + 'px;');
            }

            if (opt.max.height) {
                s.push('max-height: ' + opt.max.height + 'px;');
            }

            let html = '<div class="modal ' + opt.class + '">' +
                '<div class="modal-content" style="' + s.join(' ') + '">';

            html += '<form action="' + url + '" method="post" class="form modal-form" enctype="multipart/form-data">';

            if (opt.header) {
                html += '<div class="modal-header">' +
                    '<div class="modal-title">' + opt.title + '</div>' +
                    '<div class="modal-action">';

                if (opt.resize) {
                    html += '<div class="modal-action-btn modal-action-btn-resize"></div>';
                }

                html += '<div class="modal-action-btn modal-action-btn-close"></div>' +
                    '</div>' +
                    '</div>';
            }

            if (opt.type && opt.type === 'full') {
                $.ajax({
                    type: 'POST',
                    url: url,
                    data: $('#form').serialize(),
                    async: false,
                    success: function (data) {
                        html += data;
                    }
                });
            } else {
                html += '<div class="modal-body">';

                if (opt.type) {
                    if (opt.type === 'inline') {
                        html += opt.content.body;
                    }

                    if (opt.type === 'iframe') {
                        html += '<iframe src="' + url + '" width="100%" height="100%" frameborder="no" scrolling="no"></iframe>';
                    }

                    if (opt.type === 'ajax') {
                        $.ajax({
                            type: 'POST',
                            url: url,
                            data: {},
                            async: false,
                            success: function (data) {
                                html += data;
                            }
                        });
                    }
                }

                html += '</div>';

                if (opt.footer) {
                    html += '<div class="modal-footer">' +
                        '<div class="modal-footer-box"><label></label>' +
                        '<div class="modal-footer-btn">' +
                        '<button type="submit" class="btn">Сохранить</button>' +
                        '</div></div>' +
                        '</div>';
                }
            }

            html += '</form>' +
                '</div>';

            $(html).prependTo('body');

            let mc = $('.modal-content');

            mc.css({
                'top': ($(window).height() - mc.height()) / 2 + $(window).scrollTop() + 'px',
                'left': ($(window).width() - mc.width()) / 2 + $(window).scrollLeft() + 'px'
            });

            mc.draggable({
                cursor: 'move',
                handle: $('.modal-title'),
                iframeFix: true,
                containment: 'document'
            });

            $(document).on('click', '.modal-action-btn-resize', function () {
                $(this).closest('.modal').toggleClass('modal-maximize');
            });

            $(document).on('click', '.modal-action-btn-close', function () {
                $(document).off('click', '.modal-action-btn-resize');

                $(this).closest('.modal').remove();
            });

            if (typeof (arguments[2]) !== 'undefined') {
                let c = arguments[2];
                c();
            }

            return false;
        },
        alert: function (text) {
            let html = '<div class="modal-alert-text">' + text + '</div>' +
                '<div class="modal-alert-button">' +
                '<button type="button" class="btn modal-alert-btn-yes">Закрыть</button>' +
                '</div>';

            let option = {
                'type': 'inline',
                'class': 'modal-alert',
                'title': '',
                'content': {
                    'body': html,
                    'footer': ''
                },
                'width': 500,
                'height': 190,
                'min': {
                    'width': 500,
                },
                'resize': false,
                'header': false,
                'footer': false
            };

            k2.modal.window('', option);

            $(document).on('click', '.modal-alert-btn-yes', function () {
                $(this).closest('.modal').remove();
            });

            if (typeof (arguments[1]) !== 'undefined') {
                let c = arguments[1];

                $(document).on('click', '.modal-alert-btn-yes', function () {
                    return c();
                });
            }
        },
        prompt: function (_this) {
            let text = 'Действительно удалить?';
            let callback = function () {
                location.href = _this.href;
            };

            if (typeof (arguments[1]) !== 'undefined') {
                text = arguments[1];
            }

            if (typeof (arguments[2]) !== 'undefined') {
                callback = arguments[2];
            }

            let html = '<div class="modal-prompt-text">' + text + '</div>' +
                '<div class="modal-prompt-buttons">' +
                '<button type="button" class="btn modal-prompt-btn-yes">Да</button>' +
                '<button type="button" class="btn btn-white modal-prompt-btn-no">Нет</button>' +
                '</div>';

            let option = {
                'class': 'modal-prompt',
                'title': '',
                'content': {
                    'body': html,
                    'footer': ''
                },
                'width': 500,
                'height': 190,
                'min': {
                    'width': 500,
                },
                'resize': false,
                'header': false,
                'button': false,
                'footer': false
            };

            k2.modal.window('', option);

            $('.modal-prompt-btn-yes').focus();

            $(document).on('click', '.modal-prompt-buttons .btn', function () {
                $(this).closest('.modal').remove();
            });

            $(document).on('click', '.modal-prompt-btn-yes', function () {
                return callback();
            });

            return false;
        },
    },
    table: {
        init: function () {
            $(document).on('change', '.table:not(.table-disable-checked) tbody input[type=checkbox]', function () {
                let p = $(this).closest('tr');
                let isModal = $(this).closest('.modal').length;

                if ($(this)[0].checked) {
                    p.addClass('table-tr-checked');
                } else {
                    p.removeClass('table-tr-checked');
                }

                if (!isModal) {
                    if ($('.table tbody input[type=checkbox]:checked').length) {
                        $('#table-action-panel-select').removeAttr('disabled');
                    } else {
                        $('#table-action-panel-select').attr('disabled', '');
                    }
                }
            });

            $(document).on('change', '#table-size-page', function () {
                let url = $(this).attr('data-url');

                if (url.substr(url.length - 1) === '/') {
                    url += '?';
                } else {
                    url += '&';
                }

                location.href = url + 'page_size=' + $(this).val();
            });

            $(document).on('change', '#table-action-panel-select', function () {
                let v = $(this).val();
                let form = $('#form', $(this).closest('.content'));

                if (v === 'active') {
                    k2.modal.prompt(this, 'Активировать элементы?', function () {
                        form.attr('action', 'active.php').submit();
                    });
                }

                if (v === 'deactive') {
                    k2.modal.prompt(this, 'Деактивировать элементы?', function () {
                        form.attr('action', 'deactive.php').submit();
                    });
                }

                if (v === 'delete') {
                    k2.modal.prompt(this, undefined, function () {
                        form.attr('action', 'delete.php').submit();
                    });
                }

                if (v === 'move') {
                    k2.modal.window('/k2/admin/section/content/move.php', {
                        'title': 'Перенести',
                        'type': 'full',
                        'width': '60%',
                        'height': '60%',
                        'resize': true
                    }, function () {

                    });
                }
            });

            $(document).on('click', '.table-icon-more-link', function () {
                let p = $(this).parent();
                let pop = $('.table-icon-more-pop');
                let o = p.offset();

                p.toggleClass('table-icon-more-active');

                pop.css({'left': o.left, 'top': o.top});

                $(document).mouseup(function (e) {
                    if (p.has(e.target).length === 0) {
                        p.removeClass('table-icon-more-active');
                    }
                });

                $(document).on('focusout', '.table-icon-more', function () {
                    p.removeClass('table-icon-more-active');
                });

                return false;
            });

            $(document).on('click', '.form-info-icon', function () {
                let p = $(this).closest('.form-info');

                p.toggleClass('form-info-show');

                $.cookie('k2_form_info', (p.hasClass('form-info-show') ? 0 : 1), {'path': '/', 'expires': 365});

                return false;
            });
        },
        reinit: function () {
            if ($('.table-td-move').length) {
                let v = '';

                $('.table').tableDnD({
                    dragHandle: 'table-td-move',
                    onDragStart: function () {
                        v = $($.tableDnD.currentTable.parentNode).serialize();
                    },
                    onDrop: function () {
                        let form = $($.tableDnD.currentTable.parentNode);
                        let action = $('input[name=sort_action]', form).val();

                        if (action && v !== form.serialize()) {
                            $.post(action, form.serialize(), function (data) {
                                $('.content').append('<div class="complete-fade">Данные сохранены</div>');
                            });
                        }
                    }
                });
            }
        },
        checkAll: function (_this) {
            $('tbody input[type=checkbox]', $(_this).closest('table')).prop('checked', $(_this)[0].checked ? 'checked' : false).trigger('change');
        },
        option: function () {
            $(document).on('click', '.table-icon-option-add', function () {
                let t = $('#template-tr').html();
                let p = $(this).closest('tr');

                p.after(t);

                $('.table').tableDnD({
                    dragHandle: 'table-td-move'
                });

                return false;
            });

            $(document).on('click', '.table-icon-option-delete', function () {
                let _this = this;

                let p = $(_this).closest('tr');
                let o = $('.option-input-delete', p);


                if (p.attr('data-has-id')) {
                    k2.modal.prompt(this, undefined, function () {
                        if (o.length) {
                            $('.option-input-delete', p).val(1);
                            p.hide();
                        } else {
                            p.remove();
                        }
                    });
                } else {
                    p.remove();
                }

                return false;
            });

            $(document).on('change', '.option-input-default', function () {
                if ($(this).is(':checked')) {
                    $('.option-input-default').removeAttr('checked');
                    $('.option-input-default').prop('checked', false);
                    $(this).prop('checked', true);
                }

                return false;
            });
        }
    },
    require: function (file) {
        let callback = false;

        if (typeof (arguments[1]) !== 'undefined') {
            callback = arguments[1];
        }

        $(function () {
            file.forEach(function (elm, index) {
                $.ajax({
                    url: elm,
                    dataType: 'script',
                    async: false,
                    cache: true,
                    success: function () {
                        if (callback && file.length - 1 === index) {
                            callback.call();
                        }
                    }
                });
            });
        });
    },
    highlighter: function () {
        let textarea = $('textarea[data-code]');

        if (textarea.length) {
            let listTextarea = [];

            textarea.each(function (n) {
                listTextarea[n] = CodeMirror.fromTextArea($(this)[0], {
                    lineNumbers: true,
                    matchBrackets: false,
                    mode: 'php',
                    indentUnit: 5,
                    indentWithTabs: true,
                    //theme: 'darcula'
                });

                $('.CodeMirror', $(this).parent()).append('<div class="highlighter-resize" data-pos="' + n + '"/>');
            });

            var start_y;
            var start_h;
            var start_p;

            $(document).on('mousedown', '.highlighter-resize', function (e) {
                let parent = $(e.target).parent();

                start_p = $(this).attr('data-pos');
                start_y = e.clientY;
                start_h = parent.height();

                $(document).on('mousemove', 'body', function (e) {
                    listTextarea[start_p].setSize(null, Math.max(250, (start_h + e.clientY - start_y)));
                });

                $(document).on('mouseup', 'body', function (e) {
                    $(document).off('mousemove mouseup', 'body');
                });
            });

        }
    },
    template: {
        transcription: function () {
            k2.transcription.init($('#template-transcription-from'), $('#template-transcription-to'), true);
        }
    },
    transcription: {
        replace: function (from) {
            from = from.toLowerCase();

            let word = {
                'а': 'a',
                'б': 'b',
                'в': 'v',
                'г': 'g',
                'д': 'd',
                'е': 'e',
                'ё': 'yo',
                'ж': 'zh',
                'з': 'z',
                'и': 'i',
                'й': 'j',
                'к': 'k',
                'л': 'l',
                'м': 'm',
                'н': 'n',
                'о': 'o',
                'п': 'p',
                'р': 'r',
                'с': 's',
                'т': 't',
                'у': 'u',
                'ф': 'f',
                'х': 'x',
                'ц': 'cz',
                'ч': 'ch',
                'ш': 'sh',
                'щ': 'sch',
                'ы': 'y',
                'э': 'e',
                'ю': 'y',
                'я': 'ya'
            };
            let to = '';

            for (let i = 0, l = from.length; i < l; i++) {
                if (word[from[i]]) {
                    to += word[from[i]];
                } else if (/[a-z0-9]/.test(from[i])) {
                    to += from[i];
                } else {
                    to += '-';
                }
            }

            to = to.replace(/(^\s+)|(\s+$)/g, '');
            to = to.replace(/(\&#\d+;)+/g, '');
            to = to.replace(/[^a-zA-Z0-9\-\_ ]+/g, '');
            to = to.replace(/[ ]+/g, '-');
            to = to.replace(/[-]+/g, '-');

            return to;
        },
        init: function (from, to, php) {
            from.keyup(function () {
                let icon = $('.transcription-icon', from.parent());

                if (icon.length && icon.hasClass('icon-lock')) {
                    return;
                }

                let v = k2.transcription.replace(from.val());

                if (php && v.length) {
                    v += '.php';
                }

                to.val(v);
            });
        },
        now: function (from, to) {
            to.val(k2.transcription.replace(from.val()));
        }
    },
    phpcodeapply: function () {
        let w = 500;
        let h = 400;
        let left = (screen.width / 2) - (w / 2);
        let top = (screen.height / 2) - (h / 2);
        let form = $('.form');

        form.attr('target', 'code').attr('onselected', 'return false;');

        window.open('', 'code', 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);

        form.submit();

        return false;
    },
    setting: {
        init: function () {
            $('.table').tableDnD({
                dragHandle: 'table-td-move'
            });
        }
    },
    filemanager: {
        init: function () {

        },
        highlighter: function () {
            let t = $('.file-edit-textarea');
            let hi = $('.highlighter-on-input');

            if (hi.length && hi.is(':checked')) {
                let mode = hi.attr('data-mode');
                let option = {
                    'lineNumbers': true,
                    'matchBrackets': false,
                    'mode': mode,
                    'indentUnit': 5,
                    'indentWithTabs': true
                };

                CodeMirror.fromTextArea(t[0], option);

                $(document).on('change', '.highlighter-on-input', function () {
                    if ($(this).is(':checked')) {
                        CodeMirror.fromTextArea(t[0], option);
                    } else {

                        if ($('.CodeMirror').length) {
                            $('.CodeMirror')[0].CodeMirror.toTextArea();
                        }
                    }
                });
            }

            $('form', t.closest('.modal-form')).submit();

            $(document).on('submit', '.modal-form', function () {
                if ($('.file-edit-textarea', $(this)).length) {
                    let c = t.val();

                    $.post($(this).attr('action') + '&action=save', {'action': 'save', 'content': c}, function () {
                        $('body').append('<div class="complete-fade complete-modal-fade">Данные сохранены</div>');
                    });

                    return false;
                }
            });
        }
    },
    calendar: {
        init: function () {
            $('input[data-type=date]').datepicker({
                dateFormat: 'dd.mm.yyyy',
                position: 'right top',
                autoClose: true
            });

            $('input[data-type=date_time]').datepicker({
                dateFormat: 'dd.mm.yyyy',
                timepicker: true,
                position: 'right top'
            });

            $('input[data-type^=date]').each(function (i) {
                $(this).parent().addClass('form-item-field-label-data');
            });
        }
    },
    tools: {
        keyPressed: '',
        init: function () {
            $(document).keydown(function (event) {
                k2.tools.keyPressed = event.key;
            });

            $(document).keyup(function () {
                k2.tools.keyPressed = '';
            });
        },
        addRoot: function (text) {
            $('.form-item-field input[name=root]').val(text);
        }
    },
    module: {
        seoSitemap: {
            delay: 1,
            containment: {},
            error: function () {
                this.html('<p>В ходе выполнения возникла ошибка</a> сгенерирован</p><button class="btn form-sub-apply" onclick="k2.module.seoSitemap.progress(k2.module.seoSitemap); return false;">Повторить</button>');
            },
            html: function (text) {
                this.containment.html(text);
            },
            ajax: function (url, callback) {
                let o = this;

                $.ajax({
                    type: 'POST',
                    url: url,
                    async: false,
                    dataType: 'json',
                    success: function (data) {
                        if (data.step) {
                            callback(data);
                        } else {
                            o.error(data);
                        }
                    },
                    error: function (data) {
                        o.error(data);
                    }
                });
            },
            init: function (delay) {
                this.delay = delay;
                this.containment = $('.modal-seo-sitemap-progress');
                this.progress();
            },
            progress: function () {
                let o = this;

                setTimeout(function () {
                    o.ajax('make.php?action=start', function (data) {
                        if (data.step === 'progress') {
                            o.html('Обработано ссылок: ' + data.total);
                            o.progress(o.delay);
                        }

                        if (data.step === 'complete') {
                            o.html('<p>Файл <a href="' + data.path + '" target="_blank">' + data.name + '</a> сгенерирован</p><button class="btn form-sub-apply modal-action-btn-close">Закрыть</button>');
                        }
                    });

                }, o.delay * 1000);
            }
        }
    },
    tinymce: {
        'init': function () {
            $('textarea.tinymce').tinymce({
                height: 300,

                plugins: 'preview searchreplace autolink directionality visualblocks visualchars fullscreen image link media table hr anchor toc advlist lists imagetools textpattern code',
                toolbar: 'formatselect | bold italic strikethrough forecolor backcolor | link | alignleft aligncenter alignright alignjustify  | numlist bullist outdent indent | removeformat code',

                language: 'ru',
                content_css: '/k2/plugin/tinymce/tinymce.css',
                relative_urls: false,
                remove_script_host: true,
                accessibility_warnings: false,
                theme_advanced_resizing: true,
                theme_advanced_resize_horizontal: false,

                automatic_uploads: true,

                file_picker_types: 'image',
                file_picker_callback: function (cb) {
                    window.cb = cb;
                    k2.modal.window('/k2/admin/system/file-library/', {
                        'title': 'Файловая библиотека',
                        'type': 'full',
                        'width': '60%',
                        'height': '60%',
                        'resize': true
                    });
                }
            });
        }
    }
};