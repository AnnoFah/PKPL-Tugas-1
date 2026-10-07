<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';
require_once 'templates/header.php';

$database = new Database();
$conn = $database->connect();

try {
    $stmt = $conn->prepare("SELECT * FROM kegiatan_rutin ORDER BY urutan_tampilan ASC, id ASC");
    $stmt->execute();
    $kegiatan_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $kegiatan_list = [];
}
?>

<main class="content">
    <div class="content-header">
        <h1>Manajemen Kegiatan Rutin</h1>
        <a href="kegiatan_rutin_form.php" class="btn">Tambah Kegiatan Baru</a>
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%">Ikon</th>
                <th>Nama Kegiatan</th>
                <th width="15%">Urutan</th>
                <th width="15%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($kegiatan_list)): ?>
                <tr>
                    <td colspan="4" style="text-align:center;">Belum ada data kegiatan rutin.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($kegiatan_list as $kegiatan): ?>
                <tr>
                    <td style="font-size: 1.5rem; text-align:center;"><?php echo htmlspecialchars($kegiatan['icon'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($kegiatan['nama_kegiatan'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string)($kegiatan['urutan_tampilan'] ?? '10'), ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <a href="kegiatan_rutin_form.php?id=<?php echo (int)$kegiatan['id']; ?>" class="btn-aksi edit">Edit</a>
                        <form action="kegiatan_rutin_hapus.php" method="POST" style="display:inline;" onsubmit="return confirm('Anda yakin ingin menghapus kegiatan ini?')">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="id" value="<?php echo (int)$kegiatan['id']; ?>">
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