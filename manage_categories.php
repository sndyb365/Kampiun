<?php 
require_once __DIR__ . '/admin_header.php';

$mode = 'list'; // Mode default: 'list' atau 'form'
$page_title = 'Kelola Kategori';
$category_to_edit = null;
$message = '';

// ===================================================================
// PROSES FORM (CREATE & UPDATE)
// ===================================================================
// Proses Tambah Kategori Baru
if (isset($_POST['add_category'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];

    $sql_insert = "INSERT INTO categories (name, description) VALUES (?, ?)";
    $stmt_insert = mysqli_prepare($db, $sql_insert);

    if ($stmt_insert) {
        mysqli_stmt_bind_param($stmt_insert, "ss", $name, $description);
        if (mysqli_stmt_execute($stmt_insert)) {
            $message = "<div class='alert alert-success'>Kategori baru berhasil ditambahkan.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Gagal menambahkan kategori: " . mysqli_error($db) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Gagal menyiapkan statement SQL: " . mysqli_error($db) . "</div>";
    }
}

// Proses Edit Kategori
if (isset($_POST['edit_category'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];

    $sql_update = "UPDATE categories SET name=?, description=? WHERE id=?";
    $stmt_update = mysqli_prepare($db, $sql_update);

    if ($stmt_update) {
        mysqli_stmt_bind_param($stmt_update, "ssi", $name, $description, $id);
        if (mysqli_stmt_execute($stmt_update)) {
            $message = "<div class='alert alert-success'>Kategori berhasil diperbarui.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Gagal memperbarui kategori: " . mysqli_error($db) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Gagal menyiapkan statement SQL: " . mysqli_error($db) . "</div>";
    }
}

// ===================================================================
// LOGIKA TAMPILAN (DELETE, EDIT FORM, LIST)
// ===================================================================
// Logika Hapus Kategori
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    $sql_delete = "DELETE FROM categories WHERE id = ?";
    $stmt_delete = mysqli_prepare($db, $sql_delete);
    mysqli_stmt_bind_param($stmt_delete, "i", $id_to_delete);
    mysqli_stmt_execute($stmt_delete);
    $message = "<div class='alert alert-success'>Kategori berhasil dihapus.</div>";
}

// Cek apakah mode 'form' (untuk tambah atau edit)
if (isset($_GET['action']) && ($_GET['action'] == 'add' || $_GET['action'] == 'edit')) {
    $mode = 'form';
    if ($_GET['action'] == 'edit' && isset($_GET['id'])) {
        $page_title = 'Edit Kategori';
        $id_to_edit = $_GET['id'];
        $sql_edit = "SELECT * FROM categories WHERE id = ?";
        $stmt_edit = mysqli_prepare($db, $sql_edit);
        mysqli_stmt_bind_param($stmt_edit, "i", $id_to_edit);
        mysqli_stmt_execute($stmt_edit);
        $result_edit = mysqli_stmt_get_result($stmt_edit);
        $category_to_edit = mysqli_fetch_assoc($result_edit);
    } else {
        $page_title = 'Tambah Kategori Baru';
    }
}

// Ambil semua data kategori untuk mode 'list'
$result_categories = mysqli_query($db, "SELECT * FROM categories ORDER BY id DESC");
if ($result_categories === false) {
    die("<div class='container main-content'><div class='alert alert-danger'>Error query kategori: " . mysqli_error($db) . "</div></div>");
}
?>

<div class="container main-content">
    <?= $message ?>

    <?php if ($mode == 'form'): ?>
        <!-- ================== TAMPILAN FORM ================== -->
        <h2 class="mt-4"><?= $page_title ?></h2>
        <form method="POST" action="manage_categories.php">
            
            <?php if ($category_to_edit): ?>
                <input type="hidden" name="id" value="<?= $category_to_edit['id'] ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label for="name" class="form-label">Nama Kategori</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($category_to_edit['name'] ?? '') ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars($category_to_edit['description'] ?? '') ?></textarea>
            </div>

            <button type="submit" name="<?= $category_to_edit ? 'edit_category' : 'add_category' ?>" class="btn btn-primary">Simpan</button>
            <a href="manage_categories.php" class="btn btn-secondary">Batal</a>
        </form>

    <?php else: ?>
        <!-- ================== TAMPILAN DAFTAR ================== -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <h2>🏷️ Kelola Kategori</h2>
            <a href="manage_categories.php?action=add" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Kategori Baru</a>
        </div>
        <table class="table table-striped table-bordered">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result_categories) > 0): ?>
                    <?php while ($category = mysqli_fetch_assoc($result_categories)): ?>
                    <tr>
                        <td><?= $category['id'] ?></td>
                        <td><?= htmlspecialchars($category['name']) ?></td>
                        <td><?= htmlspecialchars($category['description']) ?></td>
                        <td>
                            <a href="manage_categories.php?action=edit&id=<?= $category['id'] ?>" class="btn btn-sm btn-warning">
                                <i class="fa-solid fa-pen"></i> Edit
                            </a>
                            <a href="manage_categories.php?action=delete&id=<?= $category['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Anda yakin ingin menghapus kategori ini? Menghapus kategori tidak akan menghapus produk di dalamnya.');">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center">Belum ada kategori untuk ditampilkan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>

