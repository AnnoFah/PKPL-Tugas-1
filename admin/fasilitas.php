<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';
require_once 'templates/header.php';

$database = new Database();
$conn = $database->connect();

try {
    $stmt = $conn->prepare("SELECT id, nama, kategori, status FROM fasilitas ORDER BY nama ASC");
    $stmt->execute();
    $fasilitas_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $fasilitas_list = [];
}
?>

<main class="content">
    <div class="content-header">
        <h1>Manajemen Fasilitas</h1>
        <a href="fasilitas_form.php" class="btn">Tambah Fasilitas Baru</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama Fasilitas</th>
                <th>Kategori</th>
                <th>Status</th>
                <th width="15%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($fasilitas_list)): ?>
                <tr>
                    <td colspan="4" style="text-align:center;">Belum ada data fasilitas.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($fasilitas_list as $fasilitas): ?>
                <tr>
                    <td><?php echo htmlspecialchars($fasilitas['nama'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($fasilitas['kategori'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><span class="status <?php echo strtolower($fasilitas['status']); ?>"><?php echo ucfirst($fasilitas['status']); ?></span></td>
                    <td>
                        <a href="fasilitas_form.php?id=<?php echo (int)$fasilitas['id']; ?>" class="btn-aksi edit">Edit</a>
                        <form action="fasilitas_hapus.php" method="POST" style="display:inline;" onsubmit="return confirm('Anda yakin ingin menghapus data fasilitas ini?')">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="id" value="<?php echo (int)$fasilitas['id']; ?>">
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