<?php
// index.php - Halaman utama CRUD Karyawan
require_once 'db.php';
require_once 'functions.php';

// Ambil data karyawan
$result = $mysqli->query("SELECT id, nama, jabatan, email, telepon, created_at FROM karyawan ORDER BY id DESC");
$rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

// Ambil notifikasi (jika ada)
$type = isset($_GET['type']) ? $_GET['type'] : '';
$msg  = isset($_GET['msg']) ? $_GET['msg'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CRUD Karyawan - PT Swabina Gatra Tuban</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="topbar">
    <h1>PT Swabina Gatra Tuban</h1>
    <p class="subtitle">Aplikasi CRUD Data Karyawan</p>
  </header>

  <main class="container">
    <?php if ($msg): ?>
      <div class="alert <?= $type === 'success' ? 'alert-success' : 'alert-error' ?>" id="alertBox">
        <?= sanitize(urldecode($msg)) ?>
        <button class="alert-close" onclick="this.parentElement.style.display='none'">&times;</button>
      </div>
    <?php endif; ?>

    <section class="toolbar">
      <div class="left">
        <button id="btnAdd" class="btn btn-primary">+ Tambah Karyawan</button>
      </div>
      <div class="right">
        <input type="text" id="searchInput" placeholder="Cari nama, jabatan, email..." autocomplete="off">
      </div>
    </section>

    <section class="table-wrapper">
      <table id="karyawanTable">
        <thead>
          <tr>
            <th data-key="id" class="sortable">ID</th>
            <th data-key="nama" class="sortable">Nama</th>
            <th data-key="jabatan" class="sortable">Jabatan</th>
            <th data-key="email" class="sortable">Email</th>
            <th data-key="telepon" class="sortable">No. Telepon</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
          <tr data-id="<?= (int)$r['id'] ?>">
            <td><?= (int)$r['id'] ?></td>
            <td><?= sanitize($r['nama']) ?></td>
            <td><?= sanitize($r['jabatan']) ?></td>
            <td><?= sanitize($r['email']) ?></td>
            <td><?= sanitize($r['telepon']) ?></td>
            <td class="actions">
              <button class="btn btn-sm btn-secondary btn-edit"
                data-id="<?= (int)$r['id'] ?>"
                data-nama="<?= sanitize($r['nama']) ?>"
                data-jabatan="<?= sanitize($r['jabatan']) ?>"
                data-email="<?= sanitize($r['email']) ?>"
                data-telepon="<?= sanitize($r['telepon']) ?>"
              >Edit</button>
              <button class="btn btn-sm btn-danger btn-delete" data-id="<?= (int)$r['id'] ?>">Hapus</button>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </section>

    <div class="pagination" id="pagination"></div>
  </main>

  <!-- Modal Tambah -->
  <div class="modal" id="addModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Tambah Karyawan</h3>
        <button class="modal-close" data-close>&times;</button>
      </div>
      <form action="add.php" method="POST" class="form" id="addForm" novalidate>
        <div class="form-grid">
          <label>
            <span>Nama</span>
            <input type="text" name="nama" required maxlength="100" placeholder="Nama lengkap">
            <small class="error"></small>
          </label>
          <label>
            <span>Jabatan</span>
            <input type="text" name="jabatan" required maxlength="100" placeholder="Contoh: Staff HR">
            <small class="error"></small>
          </label>
          <label>
            <span>Email</span>
            <input type="email" name="email" required maxlength="100" placeholder="nama@perusahaan.com">
            <small class="error"></small>
          </label>
          <label>
            <span>No. Telepon</span>
            <input type="text" name="telepon" required maxlength="20" placeholder="0812xxxxxxx">
            <small class="error"></small>
          </label>
        </div>
        <div class="modal-actions">
          <button type="button" class="btn" data-close>Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Edit -->
  <div class="modal" id="editModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Edit Karyawan</h3>
        <button class="modal-close" data-close>&times;</button>
      </div>
      <form action="edit.php" method="POST" class="form" id="editForm" novalidate>
        <input type="hidden" name="id" id="edit_id">
        <div class="form-grid">
          <label>
            <span>Nama</span>
            <input type="text" name="nama" id="edit_nama" required maxlength="100">
            <small class="error"></small>
          </label>
          <label>
            <span>Jabatan</span>
            <input type="text" name="jabatan" id="edit_jabatan" required maxlength="100">
            <small class="error"></small>
          </label>
          <label>
            <span>Email</span>
            <input type="email" name="email" id="edit_email" required maxlength="100">
            <small class="error"></small>
          </label>
          <label>
            <span>No. Telepon</span>
            <input type="text" name="telepon" id="edit_telepon" required maxlength="20">
            <small class="error"></small>
          </label>
        </div>
        <div class="modal-actions">
          <button type="button" class="btn" data-close>Batal</button>
          <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Konfirmasi Hapus -->
  <div class="modal" id="deleteModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Hapus Data</h3>
        <button class="modal-close" data-close>&times;</button>
      </div>
      <p>Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
      <form action="delete.php" method="POST" id="deleteForm">
        <input type="hidden" name="id" id="delete_id">
        <div class="modal-actions">
          <button type="button" class="btn" data-close>Batal</button>
          <button type="submit" class="btn btn-danger">Hapus</button>
        </div>
      </form>
    </div>
  </div>

  <footer class="footer">
    <p>&copy; <?= date('Y') ?> PT Swabina Gatra Tuban &middot; Dibuat untuk portofolio magang</p>
  </footer>

  <script>
    // Kirim data tabel dari PHP ke JS
    window.__DATA__ = <?php echo json_encode($rows, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); ?>;
  </script>
  <script src="assets/js/app.js"></script>
</body>
</html>
