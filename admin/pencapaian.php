<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once 'templates/header.php';

$database = new Database();
$conn = $database->connect();

try {
    // Ambil semua data pencapaian, diurutkan
    $stmt = $conn->prepare("SELECT * FROM pencapaian ORDER BY tahun DESC, urutan_tampilan ASC");
    $stmt->execute();
    $pencapaian_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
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
                    <td style="font-size: 1.5rem; text-align:center;"><?php echo htmlspecialchars($item['icon']); ?></td>
                    <td><?php echo htmlspecialchars($item['judul_pencapaian']); ?></td>
                    <td><?php echo htmlspecialchars($item['keterangan']); ?></td>
                    <td><?php echo htmlspecialchars($item['tahun']); ?></td>
                    <td>
                        <a href="pencapaian_form.php?id=<?php echo $item['id']; ?>" class="btn-aksi edit">Edit</a>
                        <a href="pencapaian_hapus.php?id=<?php echo $item['id']; ?>" class="btn-aksi delete" onclick="return confirm('Anda yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</main>

<?php require_once 'templates/footer.php'; ?>