<script>
    $(function () {
        let cv = $('select[name=url_template_category]').val();
        let ev = $('select[name=url_template_element]').val();

        $(document).on('change', 'select[name=url_template_category]', function () {
            if ($(this).val() !== cv) {
                k2.modal.alert('<b>Внимание!</b> Всем существующим категориям и элементам<br>будут сгенерированы новые адреса');
            }
        });

        $(document).on('change', 'select[name=url_template_element]', function () {
            if ($(this).val() !== ev) {
                k2.modal.alert('<b>Внимание!</b> Всем существующим элементам будут сгенерированы новые адреса');
            }
        });
    });
</script>