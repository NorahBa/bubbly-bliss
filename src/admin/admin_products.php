<?php
require __DIR__ . '/../includes/connection.php';

$title = 'Products';
require_once('header.php');

// TEMP FIX: session save path issue
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['delete_id']) &&
    is_numeric($_POST['delete_id'])
) {
    $delete_id = intval($_POST['delete_id']);
    if ($delete_id > 0) {
        $query = "DELETE FROM products WHERE id = $delete_id";
        if (!mysqli_query($conn, $query)) {
            echo "Error deleting product: " . mysqli_error($conn);
        }else{
			echo '<div class="alert alert-success" role="alert">Product deleted successfully!</div>';
		}
    }
}

$searchQuery = isset($_GET['query']) ? mysqli_real_escape_string($conn, $_GET['query']) : '';
$query = "SELECT * FROM products WHERE name LIKE '%$searchQuery%' ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!-- Begin Page Content -->
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Products</h1>

    <div class="card shadow col-12">
        <div class="card-header py-3">
            <div class="row">
                <div class="col-10">
                    <h6 class="m-0 font-weight-bold text-primary">Products</h6>
                </div>
                <div class="col-2 text-right">
                    <a href='addProducts.php' class='btn btn-success btn-sm'>Add</a>
                </div>
            </div>
        </div>

        <div class="card-body">
            <!-- Search Bar -->
            <div class="search-container col-10 mb-3">
                <input type="text" id="search" placeholder="Search products..." value="<?php echo htmlspecialchars($searchQuery); ?>">
                <button onclick="searchProducts()">
                    <img src="https://cdn-icons-png.flaticon.com/512/149/149852.png" width="20" alt="Search">
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Stock</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo $row['stock']; ?></td>
                                    <td>$<?php echo htmlspecialchars($row['price']); ?></td>
                                    <td>
                                        <a href="editProduct.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <form method="POST" action="" style="display:inline-block;">
                                            <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this product?');">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">No products found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script>
        function searchProducts() {
            var searchQuery = document.getElementById('search').value;
            window.location.href = 'admin_products.php?query=' + encodeURIComponent(searchQuery);
        }
        </script>
    </div>
</div>

<!-- Bootstrap and script includes -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>
<script src="vendor/datatables/jquery.dataTables.min.js"></script>
<script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable();
    });
</script>

</body>
</html>
