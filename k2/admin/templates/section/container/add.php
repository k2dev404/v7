<?php
/**
 * @var $this Admin
 * @var $request Request
 * @var array $current
 * @var $session Session
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Session;

$section = $request->get('section', $request::TYPE_ASBINT);
?>
<script>
    $(function () {
        $(document).on('change', 'select[name=component]', function () {
            location.href = '?section=<?= $section ?>&component=' + $(this).val();
        });
    });
</script>