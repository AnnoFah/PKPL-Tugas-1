<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once 'templates/header.php';

$database = new Database();
$conn = $database->connect();

// Logika untuk menandai pesan sebagai "sudah dibaca"
if (isset($_GET['action']) && $_GET['action'] == 'mark_read' && isset($_GET['id'])) {
    $id_pesan = intval($_GET['id']);
    $stmt = $conn->prepare("UPDATE kontak_masuk SET status_baca = 'sudah dibaca' WHERE id = ?");
    $stmt->execute([$id_pesan]);
    // Redirect kembali ke halaman utama pesan masuk untuk refresh
    header('Location: kontak_masuk.php');
    exit;
}


// Ambil semua data pesan dari database, diurutkan dari yang terbaru
try {
    $stmt = $conn->query("SELECT * FROM kontak_masuk ORDER BY waktu_kirim DESC");
    $pesan_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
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
                                <td><strong><?php echo htmlspecialchars($pesan['nama']); ?></strong></td>
                                <td>
                                    <a href="mailto:<?php echo htmlspecialchars($pesan['email']); ?>"><?php echo htmlspecialchars($pesan['email']); ?></a>
                                    <?php if (!empty($pesan['telepon'])): ?>
                                        <br><small>Telp: <?php echo htmlspecialchars($pesan['telepon']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($pesan['subjek']); ?></td>
                                <td>
                                    <?php if ($pesan['status_baca'] == 'belum dibaca'): ?>
                                        <span class="status-badge new">Baru</span>
                                    <?php else: ?>
                                        <span class="status-badge read">Dibaca</span>
                                    <?php endif; ?>
                                </td>
                                <td class="actions">
                                    <button class="btn-sm" onclick="showModal(<?php echo htmlspecialchars(json_encode($pesan)); ?>)">Lihat</button>
                                    <a href="kontak_hapus.php?id=<?php echo $pesan['id']; ?>" class="btn-sm danger" onclick="return confirm('Anda yakin ingin menghapus pesan ini secara permanen?');">Hapus</a>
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
            <a id="markAsReadButton" href="#" class="btn-sm">Tandai Sudah Dibaca</a>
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
    const markAsReadBtn = document.getElementById('markAsReadButton');
    if (pesan.status_baca === 'belum dibaca') {
        markAsReadBtn.style.display = 'inline-block';
        markAsReadBtn.href = `kontak_masuk.php?action=mark_read&id=${pesan.id}`;
    } else {
        markAsReadBtn.style.display = 'none';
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