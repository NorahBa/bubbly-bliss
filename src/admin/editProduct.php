<?php
$title = 'Edit Product';
require_once('header.php');

$product_id = isset($_GET['id']) ? intval($_GET['id']) : null;

// Default empty values
$name = '';
$stock = '';
$price = '';
$image = '';
$collection_name = '';
$ingredients = '';
$weight = '';

// If an ID is provided, fetch the product data
if ($product_id) {
    $query = "SELECT * FROM products WHERE id = $product_id";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $name = $row['name'];
        $stock = $row['stock'];
        $price = $row['price'];
        $image = $row['image'];
        $collection_name = $row['collection_name'];
        $ingredients = $row['ingredients'];
        $weight = $row['weight'];
    }
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && $product_id) {
    $name = $_POST['name'];
    $stock = $_POST['stock'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $collection_name = $_POST['collection_name_select'] ?? '';
    $ingredients = $_POST['ingredients'];
    $weight = $_POST['weight_select'] ?? '';

    $query = "UPDATE products SET 
                name='$name', 
                stock='$stock', 
                price='$price', 
                image='$image',
                collection_name='$collection_name',
                ingredients='$ingredients',
                weight='$weight'
              WHERE id=$product_id";

    $result = mysqli_query($conn, $query);

    if ($result) {
        echo '<div class="alert alert-success" role="alert">Product updated successfully!</div>';
    } else {
        echo '<div class="alert alert-danger" role="alert">Error updating product: ' . mysqli_error($conn) . '</div>';
    }
}
?>


<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?php echo $title; ?></h1>
    <div class="card shadow col-12">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Edit Product</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $product_id; ?>">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
                </div>

                <div class="form-group">
                    <label for="stock">Stock:</label>
                    <input type="text" class="form-control" id="stock" name="stock" value="<?php echo htmlspecialchars($stock); ?>" placeholder="0-50" required pattern="^([0-9]|[1-9]\d|50)$">
                    <small id="stockError" class="form-text text-danger" style="display:none;">Please enter a number between 0 and 50.</small>
                </div>

                <div class="form-group">
                    <label for="price">Price:</label>
                    <input type="text" class="form-control" id="price" name="price" value="<?php echo htmlspecialchars($price); ?>" placeholder="00.00" required>
                    <small id="priceError" class="form-text text-danger" style="display:none;">Please enter the price in 00.00 format.</small>
                </div>

                <div class="form-group">
                    <label for="image">Image link:</label>
                    <input type="text" class="form-control" id="image" name="image" value="<?php echo htmlspecialchars($image); ?>" required>
                </div>

                <div class="form-group">
                    <label for="collection_name">Collection Name:</label>
					<!-- Dropdown -->
					<select name="collection_name_select" id="collection_name_select" class="form-control" onchange="toggleCustomInput(this)">
					<option value="" disabled selected>Select</option>
						<?php
						$options = ['Lavender', 'Honey & Oats', 'Green Tea', 'Rose', 'Pumpkin', 'Lemon & Curcuma'];
						$found = false;
						foreach ($options as $opt) {
							$selected = (isset($collection_name) && $collection_name == $opt) ? 'selected' : '';
							if ($selected) $found = true;
							echo "<option value=\"" . htmlspecialchars($opt) . "\" $selected>" . htmlspecialchars($opt) . "</option>";
						}
						?>
					</select>
				</div>
                <div class="form-group">
                    <label for="ingredients">Ingredients:</label>
                    <textarea class="form-control" id="ingredients" name="ingredients" required><?php echo htmlspecialchars($ingredients); ?></textarea>
                </div>

                <div class="form-group">
					<label for="weight">Weight:</label>

					<!-- Dropdown -->
					<select name="weight_select" id="weight_select" class="form-control" onchange="toggleWeightInput(this)" required>
					<option value="" disabled selected>Select</option>
						<?php
						$weights = ['100g', '120g', '160g'];
						$foundWeight = false;
						foreach ($weights as $w) {
							$selected = (isset($weight) && $weight == $w) ? 'selected' : '';
							if ($selected) $foundWeight = true;
							echo "<option value=\"" . htmlspecialchars($w) . "\" $selected>" . htmlspecialchars($w) . "</option>";
						}
						?>
					</select>
				</div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Product</button>
                    <a href="admin_products.php" class="btn btn-primary ml-auto">Back to products</a>
                </div>
            </form>
        </div>
    </div>

<script>
const stockInput = document.getElementById('stock');
const stockError = document.getElementById('stockError');
const priceInput = document.getElementById('price');
const priceError = document.getElementById('priceError');

stockInput.addEventListener('input', function () {
    let val = this.value.replace(/\D/g, '');
    if (val.length > 2) val = val.slice(0, 2);
    let num = parseInt(val, 10);
    if (isNaN(num)) val = '';
    else if (num > 50) val = '50';
    this.value = val;
});

stockInput.addEventListener('blur', function () {
    const num = parseInt(this.value, 10);
    stockError.style.display = (isNaN(num) || num < 0 || num > 50) ? 'block' : 'none';
});

stockInput.form.addEventListener('submit', function (e) {
    if (!stockInput.checkValidity()) {
        e.preventDefault();
        stockError.style.display = 'block';
        stockInput.focus();
    }
});

priceInput.addEventListener('input', function () {
    let val = this.value.replace(/[^0-9.]/g, '');
    const parts = val.split('.');
    if (parts.length > 2) val = parts[0] + '.' + parts[1];
    if (parts[1] && parts[1].length > 2) val = parts[0] + '.' + parts[1].slice(0, 2);
    this.value = val;
});

priceInput.addEventListener('blur', function () {
    const value = this.value.trim();
    const pricePattern = /^\d{1,2}(\.\d{2})$/;
    priceError.style.display = pricePattern.test(value) ? 'none' : 'block';
});

priceInput.form.addEventListener('submit', function (e) {
    if (!priceInput.checkValidity()) {
        e.preventDefault();
        priceError.style.display = 'block';
        priceInput.focus();
    }
});

//Collection Name
	function toggleCustomInput(select) {
		const input = document.getElementById('collection_name');
			input.style.display = 'none';
			input.required = false;
			input.value = select.value;
	}

//Weight
	function toggleWeightInput(select) {
		const input = document.getElementById('weight');
			input.style.display = 'none';
			input.required = false;
			input.value = select.value;
	}

</script>
</div>
