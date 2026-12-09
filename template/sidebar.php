<nav>
<?php if (Auth::check()): ?>
    <a href="/Lab10Web/dashboard/index">Dashboard</a>
    <a href="/Lab10Web/profil/index">Profil</a>
    <a href="/Lab10Web/artikel/index">Daftar Artikel</a>
    <a href="/Lab10Web/artikel/tambah">Tambah Artikel</a>
<?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
    <a href="/Lab10Web/admin/kelola">Kelola Pengguna</a>
<?php endif; ?>
    <a href="/Lab10Web/auth/logout">Logout</a>
<?php else: ?>
    <a href="/Lab10Web/auth/login">Login</a>
    <a href="/Lab10Web/auth/register">Registrasi</a>
<?php endif; ?>
</nav>