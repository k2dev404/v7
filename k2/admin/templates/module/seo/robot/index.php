<script>
    $(function () {
        $(document).on('change', '#robot-site', function () {
            location.href = '?site=' + $(this).val();
        });
    });
</script>