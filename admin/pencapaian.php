<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';
require_once 'templates/header.php';

$database = new Database();
$conn = $database->connect();

try {
    $stmt = $conn->prepare("SELECT * FROM pencapaian ORDER BY tahun DESC, urutan_tampilan ASC");
    $stmt->execute();
    $pencapaian_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $pencapaian_list = [];
}
?>

<main class="content">
    <div class="content-header">
        <h1>Manajemen Pencapaian</h1>
        <a href="pencapaian_form.php" class="btn">Tambah Pencapaian Baru</a>
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%">Ikon</th>
                <th>Judul Pencapaian</th>
                <th>Keterangan</th>
                <th width="10%">Tahun</th>
                <th width="15%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($pencapaian_list)): ?>
                <tr>
                    <td colspan="5" style="text-align:center;">Belum ada data pencapaian.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($pencapaian_list as $item): ?>
                <tr>
                    <td style="font-size: 1.5rem; text-align:center;"><?php echo htmlspecialchars($item['icon'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($item['judul_pencapaian'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($item['keterangan'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string)($item['tahun'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <a href="pencapaian_form.php?id=<?php echo (int)$item['id']; ?>" class="btn-aksi edit">Edit</a>
                        <form action="pencapaian_hapus.php" method="POST" style="display:inline;" onsubmit="return confirm('Anda yakin ingin menghapus data ini?')">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="id" value="<?php echo (int)$item['id']; ?>">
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