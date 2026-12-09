<?php $user = Auth::user(); ?>
<h2>Profil Saya</h2>
<table>
    <tr><td>Nama</td><td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td></tr>
    <tr><td>Email</td><td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td></tr>
    <tr><td>Role</td><td><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></td></tr>
</table>
<p><a href="/Lab10Web/dashboard/index">Kembali ke Dashboard</a></p> 