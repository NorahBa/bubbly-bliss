<?php
require __DIR__ . '/../includes/connection.php';

$title = 'Add Products';
require_once('header.php');

$success_message = '';
$error_message = '';

$upload_dir = __DIR__ . '/../images/NewPicture/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}
if (!is_writable($upload_dir)) {
    chmod($upload_dir, 0755);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $stock = (int) $_POST['stock'];
    $collection_name = trim($_POST['collection_name']);
    $ingredients = trim($_POST['ingredients']);
    $weight = trim($_POST['weight']);
    $image_name = '';

    if (!preg_match('/^\d{1,2}\.\d{2}$/', $price)) {
        $error_message = 'Price must be in the format 0.00 or 00.00.';
    } else {
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $file_type = mime_content_type($_FILES['image']['tmp_name']);

            if (!in_array($file_type, $allowed_types)) {
                $error_message = 'Only JPG, PNG, or GIF images are allowed.';
            } else {
                $image_name = time() . '_' . basename($_FILES['image']['name']);
                $dest = $upload_dir . $image_name;

                if (!move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                    $error_message = 'Failed to move uploaded file.';
                }
            }
        } else {
            $error_message = 'No image was selected or upload error occurred.';
        }

        if (empty($error_message)) {
            $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, image, collection_name, ingredients, weight) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("ssdissss", $name, $description, $price, $stock, $image_name, $collection_name, $ingredients, $weight);
                if ($stmt->execute()) {
                    $success_message = 'Product added successfully!';
                    $_POST = [];
                } else {
                    $error_message = 'Database error: ' . $stmt->error;
                }
                $stmt->close();
            } else {
                $error_message = 'Database error: ' . $conn->error;
            }
        }
    }
}
?>

<!-- Begin Page Content -->
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Add Products</h1>

    <?php if (!empty($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $success_message; ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php endif; ?>

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $error_message; ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php endif; ?>

    <div class="card shadow col-12">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Add Product</h6>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group"><label>Name:</label>
                    <input type="text" name="name" class="form-control" required value="<?php echo $_POST['name'] ?? ''; ?>">
                </div>
                <div class="form-group"><label>Description:</label>
                    <textarea name="description" class="form-control" required><?php echo $_POST['description'] ?? ''; ?></textarea>
                </div>
                <div class="form-group"><label>Stock:</label>
                    <input type="number" name="stock" class="form-control" min="0" max="50" required value="<?php echo $_POST['stock'] ?? ''; ?>">
                </div>
                <div class="form-group"><label>Price:</label>
                    <input type="text" name="price" class="form-control" placeholder="0.00" required value="<?php echo $_POST['price'] ?? ''; ?>">
                </div>
                <div class="form-group"><label>Image:</label>
                    <input type="file" name="image" class="form-control" required>
                </div>
                <div class="form-group"><label>Collection:</label>
                    <select name="collection_name" class="form-control" required>
                        <option value="">Select</option>
                        <?php
                        $options = ['Lavender', 'Honey & Oats', 'Green Tea', 'Rose', 'Pumpkin', 'Lemon & Curcuma'];
                        foreach ($options as $opt) {
                            $selected = (isset($_POST['collection_name']) && $_POST['collection_name'] == $opt) ? 'selected' : '';
                            echo "<option value=\"$opt\" $selected>$opt</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group"><label>Ingredients:</label>
                    <textarea name="ingredients" class="form-control" required><?php echo $_POST['ingredients'] ?? ''; ?></textarea>
                </div>
                <div class="form-group"><label>Weight:</label>
                    <select name="weight" class="form-control" required>
                        <option value="">Select</option>
                        <?php
                        $weights = ['100g', '120g', '160g'];
                        foreach ($weights as $w) {
                            $selected = (isset($_POST['weight']) && $_POST['weight'] == $w) ? 'selected' : '';
                            echo "<option value=\"$w\" $selected>$w</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="d-flex gap-2">
					<button type="submit" class="btn btn-primary">Add Product</button>
					<a href="admin_products.php" class="btn btn-primary ml-auto">Back to products</a>
		    	</div>
            </form>
        </div>
    </div>
</div>
