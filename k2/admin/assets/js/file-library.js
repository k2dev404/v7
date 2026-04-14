let fb = {
    init: function () {

    },
    preview: function (_this) {
        let name = $(_this).data('name');
        //let size = $(_this).data('size');
        let photo = $(_this).data('photo');
        let url = $(_this).attr('href');

        let html = '<a href="' + url + '" target="_blank"><img src="' + (photo === 1 ? url : '/k2/admin/asset/images/icon/ext/empty.png') + '" alt=""></a>';

        $('.file-library-preview-photo').html(html);
        $('.file-library-preview-file-name').text(name).attr('title', name);

        $('.file-library-preview-button .btn').attr('href', url);

        $('.file-library-preview-control').show();

        return false;
    },
    insert: function (_this) {
        let url = $(_this).attr('href');

        parent.window.cb(url);
        parent.$('.modal-action-btn-close').click();

        return false;
    }
};