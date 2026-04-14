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

include __DIR__ . '/header.php';
?>
<div class="file-library">
    <div class="file-library-window-top">
        <div class="table-top file-library-table-top">
            <div class="nav-back">
                <div class="nav-back-box">
                    <a href="?">
                        <span class="nav-home icon-home"></span>
                    </a>
                    <?php
                    foreach ($this->data['back'] as $item) {
                        ?>
                        <a href="?dir=<?= $item['id'] ?>"><?= html($item['name']) ?></a>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <div class="table-top-right">
                <a class="btn btn-white"
                   onclick="return k2.modal.window('add.php?dir=<?= $this->data['dir'] ?>&type=dir', {'title':'Создать папку', 'width' : 400, 'type': 'full'})">Создать
                    папку</a>
                <a class="btn btn-add"
                   onclick="return k2.modal.window('upload.php?dir=<?= $this->data['dir'] ?>', {'title':'Загрузить файл', 'width' : 400, 'type': 'full'})">Загрузить
                    файл</a>
            </div>
        </div>
    </div>
    <div class="file-library-window">
        <div class="file-library-window-body">
            <div class="file-library-window-left">
                <div class="table-scroll">
                    <form method="post" id="form">
                        <input type="hidden" name="session" value="<?= $session->getId() ?>">
                        <table class="table">
                            <thead>
                            <tr>
                                <?php
                                K2\Admin\Table::head($this->data['table_head']);
                                ?>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            if (!empty($this->data['list']['dir'])) {
                                foreach ($this->data['list']['dir'] as $item) {
                                    ?>
                                    <tr>
                                        <td>
                                            <a href="?dir=<?= $item['id'] ?>" class="fm-table-icon"><img src="<?= $item['icon'] ?>" alt=""><?= html($item['name']) ?></a>
                                        </td>
                                        <td><?= $item['size_format'] ?></td>
                                        <td align="center"><?= $item['time_format'] ?></td>
                                        <td align="center" class="action">
                                            <div class="table-icon-wrap">
                                                <a href="delete.php?id=<?= $item['id'] ?>&type=dir&session=<?= $session->getId() ?>" class="table-icon table-icon-delete icon-trash-alt hover-red" title="Удалить" onclick="return k2.modal.prompt(this)"></a>
                                                <a class="table-icon table-icon-edit icon-pencil hover-green" title="Переименовать" onclick="return k2.modal.window('rename.php?id=<?= $item['id'] ?>&type=dir', {'title': 'Переименовать', 'width': 400, 'type': 'full'})"></a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }

                            if (!empty($this->data['list']['file'])) {
                                foreach ($this->data['list']['file'] as $item) {
                                    ?>
                                    <tr>
                                        <td>
                                            <a href="<?= $item['path'] ?>" class="fm-table-icon" data-size="<?= $item['size_format'] ?>" data-name="<?= html($item['name']) ?>" data-photo="<?= (int)$item['is_photo'] ?>" target="_blank" onclick="return fb.preview(this)"><img src="<?= $item['icon'] ?>" align="" alt=""><?= $item['name'] ?></a>
                                        </td>
                                        <td><?= $item['size_format'] ?></td>
                                        <td align="center"><?= $item['time_format'] ?></td>
                                        <td align="center" class="action">
                                            <div class="table-icon-wrap">
                                                <a href="delete.php?id=<?= $item['id'] ?>&type=file&session=<?= $session->getId() ?>" class="table-icon table-icon-delete icon-trash-alt hover-red" title="Удалить" onclick="return k2.modal.prompt(this)"></a>
                                                <a href="<?= $item['path'] ?>" data-size="<?= $item['size_format'] ?>" data-name="<?= html($item['name']) ?>" data-photo="<?= (int)$item['is_photo'] ?>" class="table-icon icon-arrow-circle-right hover-blue" title="Выбрать изображение" onclick="return fb.preview(this)"></a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }

                            if (empty($this->data['list']['dir']) && empty($this->data['list']['file'])) {
                                ?>
                                <tr>
                                    <td colspan="6" class="table-empty">Нет данных</td>
                                </tr>
                                <?php
                            }
                            ?>
                            </tbody>
                        </table>
                    </form>
                </div>
            </div>
            <div class="file-library-window-right">
                <div class="file-library-preview">
                    <div class="fm-preview-box">
                        <div class="file-library-preview-photo">
                            <span>Предварительный просмотр</span>
                        </div>
                        <div class="file-library-preview-control">
                            <div class="file-library-preview-file-name" title=""></div>
                            <div class="file-library-preview-button">
                                <a class="btn" onclick="return fb.insert(this)">Вставить</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
include __DIR__ . '/footer.php';