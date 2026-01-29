<?php
session_start();

// Check if the admin is logged in
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_username'])) {
    header("Location: admin-login.php");
    exit();
}

require_once('../includes/connection.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="BubblyBliss Admin dashboard">
    <meta name="author" content="BubblyBliss">

    <title><?php echo htmlspecialchars($title); ?></title>

    <!-- Fonts & CSS -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,700,900" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a384ff8c9b.js" crossorigin="anonymous"></script>
</head>

<body id="page-top">
<div id="wrapper">

<style>
    .sidebar {
        background-color: #b494dd !important;
    }

    .topbar {
        background-color: #b494dd !important;
    }

    #content {
        background-color: #E8F9FF !important;
    }
</style>

<!-- Sidebar -->
<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
        <img src="img/Logo.png" alt="Logo" style="width: 200px; height: auto;">
    </a>

    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item <?php echo ($title == 'Dashboard') ? 'active' : ''; ?>">
        <a class="nav-link" href="index.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Products -->
    <li class="nav-item <?php echo ($title == 'Products') ? 'active' : ''; ?>">
        <a class="nav-link" href="admin_products.php">
            <i class="fas fa-fw fa-box"></i>
            <span>Products</span>
        </a>
    </li>

    <!-- Add Products -->
    <li class="nav-item <?php echo ($title == 'Add Products') ? 'active' : ''; ?>">
        <a class="nav-link" href="addProducts.php">
            <i class="fas fa-fw fa-plus"></i>
            <span>Add Products</span>
        </a>
    </li>

    <!-- Edit Products (Static Link) -->
	<?php $activePage = basename($_SERVER['PHP_SELF']); ?>
	<li class="nav-item <?php echo ($activePage == 'editProduct.php') ? 'active' : ''; ?>">
		<a class="nav-link" href="editProduct.php">
			<i class="fas fa-fw fa-pen"></i>
			<span>Edit Products</span>
		</a>
	</li>

    <!-- Website -->
    <li class="nav-item <?php echo ($title == 'Website') ? 'active' : ''; ?>">
        <a class="nav-link" href="../user/index.php">
            <i class="fas fa-window-maximize"></i>
            <span>Website</span>
        </a>
    </li>

    <!-- Sign Out -->
    <li class="nav-item">
        <a class="nav-link" href="logout.php">
            <i class="fas fa-sign-out-alt"></i>
            <span>Sign Out</span>
        </a>
    </li>

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End Sidebar -->

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
            <ul class="navbar-nav ml-auto">
                <div class="topbar-divider d-none d-sm-block"></div>

                <!-- User Dropdown -->
                <li class="nav-item dropdown no-arrow">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                       data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img class="img-profile rounded-circle"
                             src="img/undraw_profile.svg" alt="User">
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                         aria-labelledby="userDropdown">
                        <a class="dropdown-item" href="logout.php">
                            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                            Logout
                        </a>
                    </div>
                </li>
            </ul>
        </nav>
        <!-- End Topbar -->
