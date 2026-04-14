<?php
/**
 * @var $this Controller
 */

use K2\System\Controller;

?>
<div class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <form action="" method="post" class="ajax-modal-form form-message">
        <input type="hidden" name="modal" value="message">
        <input type="hidden" name="user" value="<?= $this->result['user'] ?>">
        <input type="hidden" name="answer" value="<?= $this->result['answer'] ?>">
        <input type="hidden" name="action" value="send">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Написать сообщение</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group form-group-full">
                            <label for="message-text" class="col-form-label">Сообщение</label>
                            <textarea name="text" class="form-control" id="message-text" required></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Отправить</button>
                </div>
            </div>
        </div>
    </form>
</div>