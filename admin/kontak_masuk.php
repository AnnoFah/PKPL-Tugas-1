<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';
require_once 'templates/header.php';

$database = new Database();
$conn = $database->connect();

// TK-14: Logika untuk menandai pesan sebagai "sudah dibaca" (POST + CSRF atau GET)
$action = $_POST['action'] ?? ($_GET['action'] ?? '');
$id_act = filter_var($_POST['id'] ?? ($_GET['id'] ?? 0), FILTER_VALIDATE_INT);

if ($action === 'mark_read' && $id_act > 0) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_verify()) {
        header('Location: kontak_masuk.php?msg=csrf_error');
        exit;
    }
    $stmt = $conn->prepare("UPDATE kontak_masuk SET status_baca = 'sudah dibaca' WHERE id = ?");
    $stmt->execute([$id_act]);
    header('Location: kontak_masuk.php');
    exit;
}

// Ambil semua data pesan dari database, diurutkan dari yang terbaru (REQ-020, TCON-45)
try {
    $stmt = $conn->query("SELECT * FROM kontak_masuk ORDER BY waktu_kirim DESC");
    $pesan_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $pesan_list = [];
    echo '<div class="alert error">Gagal mengambil data pesan.</div>';
}
?>

<main class="content">
    <div class="content-header">
        <h1>Pesan Masuk</h1>
        <p>Berikut adalah semua pesan yang dikirim melalui formulir kontak di website.</p>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Waktu Kirim</th>
                        <th>Nama Pengirim</th>
                        <th>Email & Telepon</th>
                        <th>Subjek</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pesan_list)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">Belum ada pesan yang masuk.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pesan_list as $pesan): ?>
                            <tr class="<?php echo ($pesan['status_baca'] == 'belum dibaca') ? 'unread-message' : ''; ?>">
                                <td><?php echo format_date($pesan['waktu_kirim']); ?><br><small><?php echo date('H:i', strtotime($pesan['waktu_kirim'])); ?> WIB</small></td>
                                <td><strong><?php echo htmlspecialchars($pesan['nama'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td>
                                    <a href="mailto:<?php echo htmlspecialchars($pesan['email'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($pesan['email'], ENT_QUOTES, 'UTF-8'); ?></a>
                                    <?php if (!empty($pesan['telepon'])): ?>
                                        <br><small>Telp: <?php echo htmlspecialchars($pesan['telepon'], ENT_QUOTES, 'UTF-8'); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($pesan['subjek'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php if ($pesan['status_baca'] == 'belum dibaca'): ?>
                                        <span class="status-badge new">Baru</span>
                                    <?php else: ?>
                                        <span class="status-badge read">Dibaca</span>
                                    <?php endif; ?>
                                </td>
                                <td class="actions">
                                    <button class="btn-sm" onclick="showModal(<?php echo htmlspecialchars(json_encode($pesan), ENT_QUOTES, 'UTF-8'); ?>)">Lihat</button>
                                    <!-- TK-14: Form Hapus Pesan via POST + CSRF -->
                                    <form action="kontak_hapus.php" method="POST" style="display:inline;" onsubmit="return confirm('Anda yakin ingin menghapus pesan ini secara permanen?');">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="id" value="<?php echo (int)$pesan['id']; ?>">
                                        <button type="submit" class="btn-sm danger" style="border:none;cursor:pointer;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<div id="messageModal" class="modal">
    <div class="modal-content">
        <span class="close-button" onclick="closeModal()">&times;</span>
        <h2 id="modalSubject"></h2>
        <div class="modal-meta">
            <p><strong>Dari:</strong> <span id="modalName"></span> (<a id="modalEmail" href=""></a>)</p>
            <p><strong>Waktu:</strong> <span id="modalTime"></span></p>
        </div>
        <hr>
        <div class="modal-body">
            <p id="modalMessage"></p>
        </div>
        <div class="modal-footer">
            <!-- Form Tandai Dibaca via POST + CSRF (TK-14) -->
            <form id="markReadForm" action="kontak_masuk.php" method="POST" style="display:inline;">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="mark_read">
                <input type="hidden" id="markReadId" name="id" value="">
                <button type="submit" id="markAsReadButton" class="btn-sm" style="border:none;cursor:pointer;">Tandai Sudah Dibaca</button>
            </form>
            <button onclick="closeModal()" class="btn-sm default">Tutup</button>
        </div>
    </div>
</div>

<script>
// Fungsi untuk menampilkan modal
function showModal(pesan) {
    document.getElementById('modalSubject').innerText = pesan.subjek || '(Tanpa Subjek)';
    document.getElementById('modalName').innerText = pesan.nama;
    document.getElementById('modalEmail').innerText = pesan.email;
    document.getElementById('modalEmail').href = 'mailto:' + pesan.email;
    document.getElementById('modalTime').innerText = new Date(pesan.waktu_kirim).toLocaleString('id-ID');
    document.getElementById('modalMessage').innerText = pesan.pesan;

    // Tampilkan tombol "Tandai Dibaca" hanya jika statusnya 'belum dibaca'
    const markAsReadForm = document.getElementById('markReadForm');
    const markReadId = document.getElementById('markReadId');
    if (pesan.status_baca === 'belum dibaca') {
        markAsReadForm.style.display = 'inline-block';
        markReadId.value = pesan.id;
    } else {
        markAsReadForm.style.display = 'none';
        markReadId.value = '';
    }
    
    document.getElementById('messageModal').style.display = 'flex';
}

// Fungsi untuk menutup modal
function closeModal() {
    document.getElementById('messageModal').style.display = 'none';
}

// Menutup modal jika user mengklik di luar area konten modal
window.onclick = function(event) {
    const modal = document.getElementById('messageModal');
    if (event.target == modal) {
        modal.style.display = "none";
    }
}
</script>

<?php require_once 'templates/footer.php'; ?>