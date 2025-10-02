<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once 'templates/header.php';

$database = new Database();
$conn = $database->connect();

try {
    // Ambil semua data kegiatan, diurutkan
    $stmt = $conn->prepare("SELECT * FROM kegiatan_rutin ORDER BY urutan_tampilan ASC, id ASC");
    $stmt->execute();
    $kegiatan_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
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
                    <td style="font-size: 1.5rem; text-align:center;"><?php echo htmlspecialchars($kegiatan['icon']); ?></td>
                    <td><?php echo htmlspecialchars($kegiatan['nama_kegiatan']); ?></td>
                    <td><?php echo htmlspecialchars($kegiatan['urutan_tampilan']); ?></td>
                    <td>
                        <a href="kegiatan_rutin_form.php?id=<?php echo $kegiatan['id']; ?>" class="btn-aksi edit">Edit</a>
                        <a href="kegiatan_rutin_hapus.php?id=<?php echo $kegiatan['id']; ?>" class="btn-aksi delete" onclick="return confirm('Anda yakin ingin menghapus kegiatan ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</main>

<?php require_once 'templates/footer.php'; ?>