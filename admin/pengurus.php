<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';
require_once 'templates/header.php';

$database = new Database();
$conn = $database->connect();

try {
    $stmt = $conn->prepare("SELECT id, nama, jabatan, foto FROM pengurus ORDER BY urutan_tampilan ASC, nama ASC");
    $stmt->execute();
    $pengurus_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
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
                        <img src="../assets/images/leaders/<?php echo !empty($pengurus['foto']) ? htmlspecialchars($pengurus['foto'], ENT_QUOTES, 'UTF-8') : 'default-person.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($pengurus['nama'], ENT_QUOTES, 'UTF-8'); ?>" 
                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                    </td>
                    <td><?php echo htmlspecialchars($pengurus['nama'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($pengurus['jabatan'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <a href="pengurus_form.php?id=<?php echo (int)$pengurus['id']; ?>" class="btn-aksi edit">Edit</a>
                        <form action="pengurus_hapus.php" method="POST" style="display:inline;" onsubmit="return confirm('Anda yakin ingin menghapus data pengurus ini?')">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="id" value="<?php echo (int)$pengurus['id']; ?>">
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