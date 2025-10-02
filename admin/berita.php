<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once 'templates/header.php';

$database = new Database();
$conn = $database->connect();

try {
    $stmt = $conn->prepare("SELECT id, judul, kategori, penulis, status, created_at FROM berita ORDER BY created_at DESC");
    $stmt->execute();
    $berita_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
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
                    <td><?php echo htmlspecialchars($berita['judul']); ?></td>
                    <td><?php echo htmlspecialchars($berita['kategori']); ?></td>
                    <td><?php echo htmlspecialchars($berita['penulis']); ?></td>
                    <td><?php echo date('d M Y', strtotime($berita['created_at'])); ?></td>
                    <td><span class="status <?php echo strtolower($berita['status']); ?>"><?php echo ucfirst($berita['status']); ?></span></td>
                    <td>
                        <a href="berita_form.php?id=<?php echo $berita['id']; ?>" class="btn-aksi edit">Edit</a>
                        <a href="berita_hapus.php?id=<?php echo $berita['id']; ?>" class="btn-aksi delete" onclick="return confirm('Anda yakin ingin menghapus berita ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</main>

<?php require_once 'templates/footer.php'; ?>