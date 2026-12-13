<?php
$artikel = [];
$pesan = "";
try {
    $db = new Database();
    $artikel = $db->getAllArtikel();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = "Data artikel tidak dapat dimuat.";
}
$isAdmin = (Auth::user()["role"] ?? "") === "admin";
?>
<h2>Daftar Artikel</h2>
<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php if (Auth::check()): ?>
    <p><a href="/Lab10Web/artikel/tambah">Tambah Artikel</a></p>
<?php endif; ?>
<table border="1" cellpadding="6">
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Isi</th>
        <?php if (Auth::check()): ?><th>Aksi</th><?php endif; ?>
    </tr>
    <?php foreach ($artikel as $i => $row): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= nl2br(htmlspecialchars($row["isi"], ENT_QUOTES, "UTF-8")) ?></td>
        <?php if (Auth::check()): ?>
        <td>
            <a href="/Lab10Web/artikel/ubah?id=<?= (int) $row["id"] ?>">Ubah</a>
            <?php if ($isAdmin): ?>
            <form method="post" action="/Lab10Web/artikel/hapus"
                  onsubmit="return confirm('Hapus artikel ini?')">
                <input type="hidden" name="id" value="<?= (int) $row["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
            <?php endif; ?>
        </td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
</table>
