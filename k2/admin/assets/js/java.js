$(function () {
    k2.init();

    $(document).on('dblclick', '.table tr', function (e) {
        let url = $(this).data('url');

        if (url) {
            reloadAjaxContent(url);
        }
    });

    { // .file-control-col-control-delete
        $(document).on('click', '.file-control-col-control-delete', function () {
            let p = $(this).closest('.file-control-item');
            let i = $('.deleteInputHidden', $(this).closest('.file-control-item'));

            i.val(1);
            p.hide();

            return false;
        });

        $('.file-control-multiple').sortable({
            placeholder: 'file-control-move-layer',
            beforeStop: function (event, ui) {
                $('.file-control-multiple').each(function (n) {
                    $('.sortInputHidden', $(this)).each(function (n) {
                        $(this).val((n + 1) * 10);
                    });
                });
            }
        });

        $(document).on('click', '.file-control-col-control-edit', function () {
            $('.file-control-item').toggleClass('file-control-show-alt');
        });
    }

    { // .form-tab
        $(document).on('click', '.form-tab-link a', function () {
            let a = $(this).index();

            $('.form-tab-link a').removeClass('form-tab-link-active');
            $('.form-tab-item-active').removeClass('form-tab-item-active');

            $(this).addClass('form-tab-link-active');

            $('.form-tab-content .form-tab-item:eq(' + a + ')').addClass('form-tab-item-active');

            $('#active-tab-number').val(a);
        });
    }

    { // .transcription-icon
        $(document).on('click', '.transcription-icon', function () {
            let f = $('.transcription-icon');

            if ($(this).hasClass('icon-lock')) {
                f.removeClass('icon-lock').addClass('icon-lock-open');

                k2.transcription.now($('#transcription-from'), $('#transcription-to'));
            } else {
                f.removeClass('icon-lock-open').addClass('icon-lock');
            }

            return false;
        });
    }

    $(document).on('click', '.tree-link', function () {
        let url = $(this).attr('href');

        $('.tree-link-active').removeClass('tree-link-active');
        $(this).addClass('tree-link-active');

        return reloadAjaxContent(url);
    });

    $(document).on('click', '.ajax-link', function () {
        let url = $(this).attr('href');

        return reloadAjaxContent(url);
    });

    $(document).on('click', '.menu a', function () {
        let url = $(this).attr('href');
        let li = $(this).closest('li');

        if ($(this).closest('.menu-item-pop').length) {
            li.removeClass('menu-item--hover');
        }

        return reloadAjaxContent(url);
    });
});

function reloadAjaxContent(url) {
    if (k2.tools.keyPressed === 'Control') {
        return true;
    }

    let size = url.split('?');
    let ajax = url;

    if (size.length < 2) {
        ajax += '?';
    } else {
        ajax += '&';
    }

    if (url.indexOf('/k2/admin/section/') !== 0) {
        $('.tree-link-active').removeClass('tree-link-active');
    }

    $.get(ajax + 'ajax=y', function (data) {
        let obj = $('.ajax-content', data);

        if (obj.length) {
            $('.main-content-scroll').html(obj.html());

            history.pushState({url}, '', url);

            k2.reinit();
        } else {
            location.href = url;
        }
    });

    return false;
}

window.addEventListener('popstate', (event) => {
    location.href = document.location.href;
});