<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';
require_once 'templates/header.php';

$database = new Database();
$conn = $database->connect();

try {
    $stmt = $conn->prepare("SELECT id, nama_usaha, kategori, pemilik, status FROM umkm ORDER BY nama_usaha ASC");
    $stmt->execute();
    $umkm_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $umkm_list = [];
}
?>

<main class="content">
    <div class="content-header">
        <h1>Manajemen UMKM</h1>
        <a href="umkm_form.php" class="btn">Tambah UMKM Baru</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama Usaha</th>
                <th>Kategori</th>
                <th>Pemilik</th>
                <th>Status</th>
                <th width="15%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($umkm_list)): ?>
                <tr>
                    <td colspan="5" style="text-align:center;">Belum ada data UMKM.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($umkm_list as $umkm): ?>
                <tr>
                    <td><?php echo htmlspecialchars($umkm['nama_usaha'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($umkm['kategori'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($umkm['pemilik'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><span class="status <?php echo strtolower($umkm['status']); ?>"><?php echo ucfirst($umkm['status']); ?></span></td>
                    <td>
                        <a href="umkm_form.php?id=<?php echo (int)$umkm['id']; ?>" class="btn-aksi edit">Edit</a>
                        <form action="umkm_hapus.php" method="POST" style="display:inline;" onsubmit="return confirm('Anda yakin ingin menghapus data UMKM ini?')">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="id" value="<?php echo (int)$umkm['id']; ?>">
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