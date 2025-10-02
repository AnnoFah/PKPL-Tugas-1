<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once 'templates/header.php';

$database = new Database();
$conn = $database->connect();

try {
    // Ambil semua data keunggulan, diurutkan
    $stmt = $conn->prepare("SELECT * FROM keunggulan ORDER BY urutan_tampilan ASC, id ASC");
    $stmt->execute();
    $keunggulan_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    $keunggulan_list = [];
}
?>

<main class="content">
    <div class="content-header">
        <h1>Manajemen Keunggulan</h1>
        <a href="keunggulan_form.php" class="btn">Tambah Keunggulan Baru</a>
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%">Ikon</th>
                <th>Judul Keunggulan</th>
                <th>Deskripsi</th>
                <th width="10%">Urutan</th>
                <th width="15%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($keunggulan_list)): ?>
                <tr>
                    <td colspan="5" style="text-align:center;">Belum ada data keunggulan.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($keunggulan_list as $item): ?>
                <tr>
                    <td style="font-size: 1.5rem; text-align:center;"><?php echo htmlspecialchars($item['icon']); ?></td>
                    <td><?php echo htmlspecialchars($item['judul']); ?></td>
                    <td><?php echo htmlspecialchars(get_excerpt($item['deskripsi'], 50)); ?></td>
                    <td><?php echo htmlspecialchars($item['urutan_tampilan']); ?></td>
                    <td>
                        <a href="keunggulan_form.php?id=<?php echo $item['id']; ?>" class="btn-aksi edit">Edit</a>
                        <a href="keunggulan_hapus.php?id=<?php echo $item['id']; ?>" class="btn-aksi delete" onclick="return confirm('Anda yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</main>

<?php require_once 'templates/footer.php'; ?>