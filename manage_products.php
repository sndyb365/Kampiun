<?php 
require_once __DIR__ . '/admin_header.php';

$mode = 'list'; // Mode default: 'list' atau 'form'
$page_title = 'Kelola Produk';
$product_to_edit = null;
$message = '';

// ===================================================================
// PROSES FORM (CREATE & UPDATE)
// ===================================================================
// Proses Tambah Produk Baru
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $desc = $_POST['description'];
    $category_id = $_POST['category_id']; // Ambil category_id dari form
    $image_name = '';

    // Logika Upload Gambar
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "product_images/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        $image_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    }

    // PERBAIKAN: Tambahkan category_id ke query INSERT
    $sql_insert = "INSERT INTO products (name, price, stock, description, image, category_id) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt_insert = mysqli_prepare($db, $sql_insert);

    if ($stmt_insert) {
        // PERBAIKAN: Tambahkan 'i' untuk category_id dan variabelnya
        mysqli_stmt_bind_param($stmt_insert, "sdisss", $name, $price, $stock, $desc, $image_name, $category_id);
        if (mysqli_stmt_execute($stmt_insert)) {
            $message = "<div class='alert alert-success'>Produk baru berhasil ditambahkan.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Gagal menambahkan produk: " . mysqli_error($db) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Gagal menyiapkan statement SQL: " . mysqli_error($db) . "</div>";
    }
}

// Proses Edit Produk
if (isset($_POST['edit_product'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $desc = $_POST['description'];
    $category_id = $_POST['category_id']; // Ambil category_id dari form
    $image_name = $_POST['existing_image']; 

    // Logika Upload Gambar Baru (jika ada)
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "product_images/";
        $image_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            if (!empty($_POST['existing_image']) && file_exists($target_dir . $_POST['existing_image'])) {
                unlink($target_dir . $_POST['existing_image']);
            }
        }
    }

    // PERBAIKAN: Tambahkan category_id ke query UPDATE
    $sql_update = "UPDATE products SET name=?, price=?, stock=?, description=?, image=?, category_id=? WHERE id=?";
    $stmt_update = mysqli_prepare($db, $sql_update);

    if ($stmt_update) {
        // PERBAIKAN: Tambahkan 'i' untuk category_id dan variabelnya
        mysqli_stmt_bind_param($stmt_update, "sdissii", $name, $price, $stock, $desc, $image_name, $category_id, $id);
        if (mysqli_stmt_execute($stmt_update)) {
            $message = "<div class='alert alert-success'>Produk berhasil diperbarui.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Gagal memperbarui produk: " . mysqli_error($db) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Gagal menyiapkan statement SQL: " . mysqli_error($db) . "</div>";
    }
}


// ===================================================================
// LOGIKA TAMPILAN (DELETE, EDIT FORM, LIST)
// ===================================================================
// Logika Hapus Produk
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    $sql_delete = "DELETE FROM products WHERE id = ?";
    $stmt_delete = mysqli_prepare($db, $sql_delete);
    mysqli_stmt_bind_param($stmt_delete, "i", $id_to_delete);
    mysqli_stmt_execute($stmt_delete);
    $message = "<div class='alert alert-success'>Produk berhasil dihapus.</div>";
}

// Cek apakah mode 'form' (untuk tambah atau edit)
if (isset($_GET['action']) && ($_GET['action'] == 'add' || $_GET['action'] == 'edit')) {
    $mode = 'form';
    if ($_GET['action'] == 'edit' && isset($_GET['id'])) {
        $page_title = 'Edit Produk';
        $id_to_edit = $_GET['id'];
        $sql_edit = "SELECT * FROM products WHERE id = ?";
        $stmt_edit = mysqli_prepare($db, $sql_edit);
        mysqli_stmt_bind_param($stmt_edit, "i", $id_to_edit);
        mysqli_stmt_execute($stmt_edit);
        $result_edit = mysqli_stmt_get_result($stmt_edit);
        $product_to_edit = mysqli_fetch_assoc($result_edit);
    } else {
        $page_title = 'Tambah Produk Baru';
    }
}

// PERBAIKAN: Ambil data kategori untuk dropdown
$categories_result = mysqli_query($db, "SELECT * FROM categories ORDER BY name ASC");

// Ambil semua data produk untuk mode 'list'
$result_products = mysqli_query($db, "SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
if ($result_products === false) {
    die("<div class='container main-content'><div class='alert alert-danger'>Error query produk: " . mysqli_error($db) . "</div></div>");
}
?>

<div class="container main-content">
    <?= $message ?>

    <?php if ($mode == 'form'): ?>
        <!-- ================== TAMPILAN FORM ================== -->
        <h2 class="mt-4"><?= $page_title ?></h2>
        <form method="POST" action="manage_products.php" enctype="multipart/form-data">
            
            <?php if ($product_to_edit): ?>
                <input type="hidden" name="id" value="<?= $product_to_edit['id'] ?>">
                <input type="hidden" name="existing_image" value="<?= htmlspecialchars($product_to_edit['image']) ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label for="name" class="form-label">Nama Produk</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($product_to_edit['name'] ?? '') ?>" required>
            </div>
            
            <!-- PERBAIKAN: Tambahkan dropdown kategori -->
            <div class="mb-3">
                <label for="category_id" class="form-label">Kategori</label>
                <select class="form-select" id="category_id" name="category_id" required>
                    <option value="">Pilih Kategori...</option>
                    <?php while ($category = mysqli_fetch_assoc($categories_result)): ?>
                        <option value="<?= $category['id'] ?>" <?= (isset($product_to_edit) && $product_to_edit['category_id'] == $category['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label">Harga</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?= $product_to_edit['price'] ?? '' ?>" required>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="stock" class="form-label">Stok</label>
                    <input type="number" class="form-control" id="stock" name="stock" value="<?= $product_to_edit['stock'] ?? '0' ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars($product_to_edit['description'] ?? '') ?></textarea>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Gambar Produk</label>
                <input class="form-control" type="file" id="image" name="image">
                <?php if (!empty($product_to_edit['image'])): ?>
                    <small class="form-text text-muted">Gambar saat ini: <?= htmlspecialchars($product_to_edit['image']) ?>. Biarkan kosong jika tidak ingin mengganti.</small>
                <?php endif; ?>
            </div>

            <button type="submit" name="<?= $product_to_edit ? 'edit_product' : 'add_product' ?>" class="btn btn-primary">Simpan</button>
            <a href="manage_products.php" class="btn btn-secondary">Batal</a>
        </form>

    <?php else: ?>
        <!-- ================== TAMPILAN DAFTAR ================== -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <h2>📦 Kelola Produk</h2>
            <a href="manage_products.php?action=add" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Produk Baru</a>
        </div>
        <table class="table table-striped table-bordered">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th> <!-- Tambah kolom Kategori -->
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result_products) > 0): ?>
                    <?php while ($product = mysqli_fetch_assoc($result_products)): ?>
                    <tr>
                        <td><?= $product['id'] ?></td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td><?= htmlspecialchars($product['category_name'] ?? 'N/A') ?></td> <!-- Tampilkan nama kategori -->
                        <td>Rp <?= number_format($product['price'], 0, ',', '.') ?></td>
                        <td><?= $product['stock'] ?></td>
                        <td>
                            <a href="manage_products.php?action=edit&id=<?= $product['id'] ?>" class="btn btn-sm btn-warning">
                                <i class="fa-solid fa-pen"></i> Edit
                            </a>
                            <a href="manage_products.php?action=delete&id=<?= $product['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Anda yakin ingin menghapus produk ini?');">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center">Belum ada produk untuk ditampilkan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>

