<thead><tr><?php foreach ($fields as $label): ?><th scope="col"><?= esc($label) ?></th><?php endforeach ?></tr></thead>
<tbody>
    <?php foreach ($rows as $row): ?>
        <tr><?php foreach ($fields as $field => $label): ?><td><?= esc(isset($row[$field]) ? (in_array($field, ['status', 'payment_status'], true) ? status_label($row[$field]) : $row[$field]) : '-') ?></td><?php endforeach ?></tr>
    <?php endforeach ?>
</tbody>
