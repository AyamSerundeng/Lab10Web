<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<h2>Daftar Artikel dari API</h2>
<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<form id="form-artikel" data-csrf="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <label>Judul</label>
    <input type="text" id="judul" required>
    <label>Isi</label>
    <textarea id="isi" required></textarea>
    <button type="submit">Simpan Artikel</button>
</form>
<p id="pesan-api" aria-live="polite"></p>

<script src="/Lab10Web/assets/js/artikel-api.js" defer></script>