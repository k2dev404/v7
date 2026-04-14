$(function () {
    window.interval = [];

    let templates = {
        'wrapper': '<div class="k2-border-wrapper" id="%id%"></div>',
        'operation': '<div class="k2-border-operation %class%"><div class="k2-border-operation__box">%content%</div></div>',
        'borderTop': '<div class="k2-border k2-border__top"></div>',
        'borderBottom': '<div class="k2-border k2-border__bottom"></div>',
        'borderLeft': '<div class="k2-border k2-border__left"></div>',
        'borderRight': '<div class="k2-border k2-border__right"></div>',
        'operationItem': '<a href="%url%" class="k2-border-icon k2-border-operation__%icon%" title="%title%"></a>',
    };

    let borderOperation = $('.k2-border-operation');

    $(document).on('mouseenter', '.k2-border-operation', function () {
        let id = $(this).closest('.k2-border-wrapper').attr('id');
        clearInterval(interval[id]);
    });

    $(document).on('mouseleave', '.k2-border-operation', function () {
        let id = $(this).closest('.k2-border-wrapper').attr('id');
        closeBorder(id);
    });

    $(document).on('click', '.k2-border-icon', function () {
        let isAdd = $(this).hasClass('k2-border-operation__element-add') || $(this).hasClass('k2-border-operation__category-add');
        let isEdit = $(this).hasClass('k2-border-operation__element-edit') || $(this).hasClass('k2-border-operation__category-edit');
        let isDelete = $(this).hasClass('k2-border-operation__element-delete') || $(this).hasClass('k2-border-operation__category-delete');
        let url = $(this).attr('href');
        let title = $(this).attr('title');

        if (isDelete) {
            k2edit.modal.prompt(this);
        } else {
            k2edit.modal.window(url + '&ajax=1&edit_mode=1', {
                 'title': title,
                 'type': 'iframe',
                 'width': '60%',
                 'height': '80%',
                 'resize': true
             });

            $('.k2-modal-admin-link').attr('href', url);
        }

        return false;
    });

    $(document).on('click', '.k2-btn-save', function () {
        document.getElementById('k2-modal-iframe').contentWindow.document.getElementsByClassName('form-sub-apply')[0].click();

        return false;
    });

    borderOperation.hover(function () {
        clearInterval(interval);
    }, function () {
        closeBorder();
    });

    $('[data-mode-fields]').each(function () {
        let obj = $(this);
        let fields = obj.data('mode-fields');
        let position = obj.data('mode-position');
        let id = obj.data('mode-id');

        let htmlOperationIcon = '';

        for (let key in fields) {
            let icon = fields[key].icon;
            let title = fields[key].title;
            let url = fields[key].url;
            let operation = fields[key].operation;

            let template = templates.operationItem;

            template = template.replace('%title%', title);
            template = template.replace('%url%', url);
            template = template.replace('%icon%', icon);

            htmlOperationIcon += template;
        }

        let htmlOperation = (templates.operation).replace('%class%', 'k2-border-operation__position--' + position);

        htmlOperation = htmlOperation.replace('%content%', htmlOperationIcon);
        htmlOperation += templates.borderTop + templates.borderBottom + templates.borderLeft + templates.borderRight

        let htmlWrapper = (templates.wrapper).replace('%id%', id);

        let wrapper = $(htmlWrapper).append(htmlOperation);

        $('body').prepend(wrapper);

        $(this).hover(function () {
            let left = obj.offset().left;
            let top = obj.offset().top;
            let width = obj.innerWidth();
            let height = obj.innerHeight();


            $('.k2-border__top', wrapper).css({
                'top': top,
                'left': left,
                'width': width,
                'height': '2px'
            });

            $('.k2-border__bottom', wrapper).css({
                'top': top + height,
                'left': left,
                'width': width,
                'height': '2px'
            });

            $('.k2-border__left', wrapper).css({
                'top': top,
                'left': left,
                'width': '2px',
                'height': height
            });

            $('.k2-border__right', wrapper).css({
                'top': top,
                'left': left + width,
                'width': '2px',
                'height': height
            });

            let css = {
                'top': top
            }

            if (position === 'left') {
                css.left = left
            }

            let operation = $('.k2-border-operation', wrapper);

            operation.css(css);

            wrapper.addClass('k2-border-wrapper--show');

            if (position === 'right') {
                operation.css('left', (left + width - operation.width() - 2));
            }

            if (typeof window.interval[id] !== 'undefined') {
                clearTimeout(window.interval[id]);
            }

        }, function () {
            closeBorder(id);
        });
    });

    function closeBorder(id) {
        window.interval[id] = setTimeout(function () {
            $('#' + id).removeClass('k2-border-wrapper--show');
        }, 300);
    }

    k2edit.modal.init();

    /*
    k2edit.modal.window('/k2/admin/section/content/element/edit.php?section=1&container=27&category=0&id=1&ajax=1&edit_mode=1', {
        'title': 'Файловая библиотека',
        'type': 'iframe',
        'width': '60%',
        'height': '90%',
        'resize': true
    });*/
});

const k2edit = {
    init: function () {
        k2.modal.init();
    },
    modal: {
        init: function () {
            $(document).on('keyup', function (e) {
                if (e.key === 'Escape') {
                    $('.k2-modal:last').remove();
                }
            });
            $(document).on('click', '.k2-btn-cancel', function () {
                $('.k2-modal:last').remove();

                return false;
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

            let html = '<div class="k2-modal ' + opt.class + '">' +
                '<div class="k2-modal-content" style="' + s.join(' ') + '">';

            html += '<form action="' + url + '" method="post" class="k2-modal-form" enctype="multipart/form-data">';

            if (opt.header) {
                html += '<div class="k2-modal-header">' +
                    '<div class="k2-modal-title">' + opt.title + '</div>' +
                    '<div class="k2-modal-action">';

                if (opt.resize) {
                    html += '<div class="k2-modal-action-btn k2-modal-action-btn-resize"></div>';
                }

                html += '<div class="k2-modal-action-btn k2-modal-action-btn-close"></div>' +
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
                html += '<div class="k2-modal-body">';

                if (opt.type) {
                    if (opt.type === 'inline') {
                        html += opt.content.body;
                    }

                    if (opt.type === 'iframe') {
                        html += '<iframe src="' + url + '" width="100%" height="100%" frameborder="no" scrolling="yes" id="k2-modal-iframe"></iframe>';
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
                    html += '<div class="k2-modal-footer">' +
                        '<div class="k2-modal-footer-box">' +
                        '<a href="/k2/admin/" class="k2-modal-admin-link">Перейти в панель управления</a>' +
                        '<div class="k2-modal-footer-btn">' +
                        '<button type="submit" class="k2-btn k2-btn-save">Сохранить</button>' +
                        '<button type="submit" class="k2-btn k2-btn-white k2-btn-cancel">Отменить</button>' +
                        '</div></div>' +
                        '</div>';
                }
            }

            html += '</form>' +
                '</div>';

            $(html).prependTo('body');

            let mc = $('.k2-modal-content');

            console.log($(window).scrollTop());

            mc.css({
                'top': ($(window).height() - mc.height()) / 2 + 'px',
                'left': ($(window).width() - mc.width()) / 2 + 'px'
            });

            $(document).on('click', '.k2-modal-action-btn-resize', function () {
                $(this).closest('.k2-modal').toggleClass('k2-modal-maximize');
            });

            $(document).on('click', '.k2-modal-action-btn-close', function () {
                $(document).off('click', '.k2-modal-action-btn-resize');

                $(this).closest('.k2-modal').remove();
            });

            if (typeof (arguments[2]) !== 'undefined') {
                let c = arguments[2];
                c();
            }

            return false;
        },
        alert: function (text) {
            let html = '<div class="k2-modal-alert-text">' + text + '</div>' +
                '<div class="k2-modal-alert-button">' +
                '<button type="button" class="btn k2-modal-alert-btn-yes">Закрыть</button>' +
                '</div>';

            let option = {
                'type': 'inline',
                'class': 'k2-modal-alert',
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

            k2edit.modal.window('', option);

            $(document).on('click', '.k2-modal-alert-btn-yes', function () {
                $(this).closest('.k2-modal').remove();
            });

            if (typeof (arguments[1]) !== 'undefined') {
                let c = arguments[1];

                $(document).on('click', '.k2-modal-alert-btn-yes', function () {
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

            let html = '<div class="k2-modal-prompt-text">' + text + '</div>' +
                '<div class="k2-modal-prompt-buttons">' +
                '<button type="button" class="k2-btn k2-modal-prompt-btn-yes">Да</button>' +
                '<button type="button" class="k2-btn k2-btn-white k2-btn-cancel">Нет</button>' +
                '</div>';

            let option = {
                'class': 'k2-modal-prompt',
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

            k2edit.modal.window('', option);

            $(document).on('click', '.k2-modal-prompt-buttons .btn', function () {
                $(this).closest('.k2edit-modal').remove();
            });

            $(document).on('click', '.k2-modal-prompt-btn-yes', function () {
                return callback();
            });

            return false;
        },
    }
};