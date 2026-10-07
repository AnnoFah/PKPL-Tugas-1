<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';
require_once 'templates/header.php';

$database = new Database();
$conn = $database->connect();

try {
    $stmt = $conn->prepare("SELECT id, judul, kategori, penulis, status, created_at FROM berita ORDER BY created_at DESC");
    $stmt->execute();
    $berita_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $berita_list = [];
}
?>

<main class="content">
    <div class="content-header">
        <h1>Manajemen Berita</h1>
        <a href="berita_form.php" class="btn">Tambah Berita Baru</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Penulis</th>
                <th>Tanggal Terbit</th>
                <th>Status</th>
                <th width="15%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($berita_list)): ?>
                <tr>
                    <td colspan="6" style="text-align:center;">Belum ada berita.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($berita_list as $berita): ?>
                <tr>
                    <td><?php echo htmlspecialchars($berita['judul'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($berita['kategori'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($berita['penulis'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo format_date($berita['created_at']); ?></td>
                    <td><span class="status <?php echo strtolower($berita['status']); ?>"><?php echo ucfirst($berita['status']); ?></span></td>
                    <td>
                        <a href="berita_form.php?id=<?php echo (int)$berita['id']; ?>" class="btn-aksi edit">Edit</a>
                        <form action="berita_hapus.php" method="POST" style="display:inline;" onsubmit="return confirm('Anda yakin ingin menghapus berita ini?')">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="id" value="<?php echo (int)$berita['id']; ?>">
                            <button type="submit" class="btn-aksi delete" style="border:none;cursor:pointer;">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</main>

<?php require_once 'templates/footer.php'; ?>