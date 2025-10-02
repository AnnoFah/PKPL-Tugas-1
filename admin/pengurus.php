<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once 'templates/header.php';

$database = new Database();
$conn = $database->connect();

try {
    // Ambil semua data pengurus, diurutkan berdasarkan kolom 'urutan_tampilan'
    $stmt = $conn->prepare("SELECT id, nama, jabatan, foto FROM pengurus ORDER BY urutan_tampilan ASC, nama ASC");
    $stmt->execute();
    $pengurus_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    $pengurus_list = [];
}
?>

<main class="content">
    <div class="content-header">
        <h1>Manajemen Struktur Pengurus</h1>
        <a href="pengurus_form.php" class="btn">Tambah Pengurus Baru</a>
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%">Foto</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th width="15%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($pengurus_list)): ?>
                <tr>
                    <td colspan="4" style="text-align:center;">Belum ada data pengurus. Silakan tambahkan.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($pengurus_list as $pengurus): ?>
                <tr>
                    <td>
                        <img src="../assets/images/leaders/<?php echo !empty($pengurus['foto']) ? htmlspecialchars($pengurus['foto']) : 'default-person.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($pengurus['nama']); ?>" 
                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                    </td>
                    <td><?php echo htmlspecialchars($pengurus['nama']); ?></td>
                    <td><?php echo htmlspecialchars($pengurus['jabatan']); ?></td>
                    <td>
                        <a href="pengurus_form.php?id=<?php echo $pengurus['id']; ?>" class="btn-aksi edit">Edit</a>
                        <a href="pengurus_hapus.php?id=<?php echo $pengurus['id']; ?>" class="btn-aksi delete" onclick="return confirm('Anda yakin ingin menghapus data pengurus ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</main>

<?php require_once 'templates/footer.php'; ?>