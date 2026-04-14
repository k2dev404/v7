<div class="table-top">
    <div class="table-top-right">
        <a class="btn btn-white"
           onclick="return k2.modal.window('add.php?dir=<?= $this->data['dir_format'] ?>&type=dir', {'title':'Создать папку', 'width' : 400, 'type': 'full'})">Создать
            папку</a>
        <a class="btn btn-white"
           onclick="return k2.modal.window('add.php?dir=<?= $this->data['dir_format'] ?>&type=file', {'title':'Создать файл', 'width' : 400, 'type': 'full'})">Создать
            файл</a>
        <a class="btn btn-add"
           onclick="return k2.modal.window('upload.php?dir=<?= $this->data['dir_format'] ?>', {'title':'Загрузить файл', 'width' : 400, 'type': 'full'})">Загрузить
            файл</a>
    </div>
</div>
<div class="table-scroll">
    <form method="post" id="form">
        <input type="hidden" name="session" value="<?= $current['user']['session'] ?>">
        <input type="hidden" name="current_dir" value="<?= $this->data['dir_format'] ?>">
        <table class="table">
            <thead>
            <tr>
                <th width="1%">
                    <label>
                        <input type="checkbox" title="Отметить поля" onclick="k2.table.checkAll(this)">
                    </label>
                </th>
                <?php
                K2\Admin\Table::head($this->data['table_head'], $this->data['table_sort']);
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
                            <label>
                                <input type="checkbox" name="dir[]" value="<?= $item['path_format'] ?>">
                            </label>
                        </td>
                        <td>
                            <a href="?dir=<?= $item['path_format'] ?>" class="fm-table-icon"><img
                                        src="<?= $item['icon'] ?>" alt=""><?= $item['name_format'] ?></a>
                        </td>
                        <td><?= $item['size_format'] ?></td>
                        <td align="center"><?= $item['time_format'] ?></td>
                        <td align="center"><?= $item['chmod'] ?></td>
                        <td align="center" class="action">
                            <div class="table-icon-wrap">
                                <div class="table-icon-more">
                                    <a title="Дополнительные действия"
                                       class="table-icon table-icon-more-link icon-bars hover-blue"></a>
                                    <div class="table-icon-more-pop">
                                        <a onclick="return k2.modal.window('rename.php?path=<?= $item['path_format'] ?>', {'title': 'Переименовать', 'width': 400, 'type': 'full'})">Переименовать</a>
                                    </div>
                                </div>
                                <a href="delete.php?path=<?= $item['path_format'] ?>&type=dir&session=<?= session_id() ?>"
                                   class="table-icon table-icon-delete icon-trash-alt hover-red" title="Удалить"
                                   onclick="return k2.modal.prompt(this)"></a>
                                <a class="table-icon table-icon-edit icon-pencil hover-green" title="Переименовать"
                                   onclick="return k2.modal.window('rename.php?path=<?= $item['path_format'] ?>', {'title': 'Переименовать', 'width': 400, 'type': 'full'})"></a>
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
                            <label>
                                <input type="checkbox" name="file[]" value="<?= $item['path_format'] ?>">
                            </label>
                        </td>
                        <td>
                            <a class="fm-table-icon" href="<?= $item['path'] ?>" target="_blank"
                                <?php
                                if ($item['is_photo']) {
                                    ?>
                                    data-is_photo="true" onclick="return k2.modal.window('photo.php?path=<?= $item['path_format'] ?>', {'title':'<?= $item['name_format'] ?>', 'width' : '60%', 'height': '60%', 'type': 'full', 'resize': true})"
                                    <?php
                                } else {
                                    ?>
                                    onclick="return k2.modal.window('edit.php?path=<?= $item['path_format'] ?>', {'title': '<?= $item['name_format'] ?>', 'width': '60%', 'height': '60%', 'type': 'full', 'resize': true}, function(){k2.filemanager.highlighter();})"
                                    <?php
                                }
                                ?>
                            ><img src="<?= $item['icon'] ?>" align=""><?= $item['name_format'] ?></a>
                        </td>
                        <td><?= $item['size_format'] ?></td>
                        <td align="center"><?= $item['time_format'] ?></td>
                        <td align="center"><?= $item['chmod'] ?></td>
                        <td align="center" class="action">
                            <div class="table-icon-wrap">
                                <div class="table-icon-more">
                                    <a title="Дополнительные действия"
                                       class="table-icon table-icon-more-link icon-bars hover-blue"></a>
                                    <div class="table-icon-more-pop">
                                        <a href="download.php?path=<?= $item['path_format'] ?>">Скачать</a>
                                        <a onclick="return k2.modal.window('rename.php?path=<?= $item['path_format'] ?>', {'title': 'Переименовать', 'width': 400, 'type': 'full'})">Переименовать</a>
                                    </div>
                                </div>
                                <a href="delete.php?path=<?= $item['path_format'] ?>&type=file&session=<?= session_id() ?>"
                                   class="table-icon table-icon-delete icon-trash-alt hover-red" title="Удалить"
                                   onclick="return k2.modal.prompt(this)"></a>
                                <?php
                                if ($item['is_photo']) {
                                    ?>
                                    <a class="table-icon table-icon-edit icon-pencil hover-green" title="Переименовать"
                                       onclick="return k2.modal.window('rename.php?path=<?= $item['path_format'] ?>', {'title': 'Переименовать', 'width': 400, 'type': 'full'})"></a>
                                    <?php
                                } else {
                                    ?>
                                    <a href="edit.php?path=<?= $item['path_format'] ?>"
                                       class="table-icon table-icon-edit icon-pencil hover-green" title="Редактировать"
                                       onclick="return k2.modal.window('edit.php?path=<?= $item['path_format'] ?>', {'title': '<?= $item['name_format'] ?>', 'width': '60%', 'height': '60%', 'type': 'full', 'resize': true}, function(){k2.filemanager.highlighter();})"></a>
                                    <?php
                                }
                                ?>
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
<div class="table-action-panel">
    <div class="col-left">
        <label>
            С отмеченными
            <select id="table-action-panel-select" disabled>
                <option value="">Выбрать действие</option>
                <?php
                $action = [
                    //'copy' => 'Скопировать',
                    //'move' => 'Перенести',
                    //'archive' => 'Архивировать',
                    'delete' => 'Удалить',
                ];
                foreach ($action as $key => $name) {
                    ?>
                    <option value="<?= $key ?>"><?= $name ?></option>
                    <?php
                }
                ?>
            </select>
        </label>
    </div>
</div>
<script>
    $(function () {
        k2.filemanager.init();
    });
</script>