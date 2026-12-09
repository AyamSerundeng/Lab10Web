<h2>Kelola Pengguna</h2>
<p>Halaman ini hanya dapat diakses oleh role admin.</p>

<?php
$db = new Database();
$users = $db->getAllUsers();
?>
<table>
    <tr><th>ID</th><th>Nama</th><th>Email</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int) $u["id"] ?></td>
        <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <?php endforeach; ?>
</table>