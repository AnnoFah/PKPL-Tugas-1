<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';
require_once 'templates/header.php';

$database = new Database();
$conn = $database->connect();

try {
    // Ambil semua data keunggulan, diurutkan
    $stmt = $conn->prepare("SELECT * FROM keunggulan ORDER BY urutan_tampilan ASC, id ASC");
    $stmt->execute();
    $keunggulan_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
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
                    <td style="font-size: 1.5rem; text-align:center;"><?php echo htmlspecialchars($item['icon'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($item['judul'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars(get_excerpt($item['deskripsi'] ?? '', 50), ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string)($item['urutan_tampilan'] ?? 0), ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <a href="keunggulan_form.php?id=<?php echo (int)$item['id']; ?>" class="btn-aksi edit">Edit</a>
                        <form action="keunggulan_hapus.php" method="POST" style="display:inline;" onsubmit="return confirm('Anda yakin ingin menghapus data ini?')">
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