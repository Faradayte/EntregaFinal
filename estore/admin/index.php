<?php
require_once '../conexion.php';

$totalProductos = 0;
$unidades = 0;
$sinStock = 0;
$totalCompras = 0;
$ventas = 0.0;

$r = mysqli_query($con, "SELECT COUNT(*) AS total, COALESCE(SUM(CantAlmacen),0) AS unidades, COALESCE(SUM(CASE WHEN CantAlmacen = 0 THEN 1 ELSE 0 END),0) AS sin_stock FROM Productos");
if ($r) {
    $row = mysqli_fetch_assoc($r);
    $totalProductos = (int)$row['total'];
    $unidades = (int)$row['unidades'];
    $sinStock = (int)$row['sin_stock'];
}
$r = mysqli_query($con, "SELECT COUNT(*) AS total, COALESCE(SUM(Total),0) AS ventas FROM Compras");
if ($r) {
    $row = mysqli_fetch_assoc($r);
    $totalCompras = (int)$row['total'];
    $ventas = (float)$row['ventas'];
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Store Management | Shopkeeper Spells Store</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.admin-wrap{padding:55px 0}.admin-card{height:100%;padding:26px;border:1px solid #eee;border-radius:8px;background:#fff;box-shadow:0 5px 20px rgba(0,0,0,.04)}
.admin-card h3{font-size:20px;margin:12px 0}.admin-number{font-size:30px;font-weight:700;color:#2577fd}.admin-actions a{display:block;margin:10px 0}
</style>
</head>
<body>
<header><div class="header-area"><div class="main-header"><div class="header-bottom header-sticky"><div class="container-fluid"><div class="row align-items-center">
<div class="col-lg-4"><div class="logo"><a href="../index.php"><span class="brand-logo">Shopkeeper Spells Store</span></a></div></div>
<div class="col-lg-8 text-right"><a class="btn header-btn" href="inventory.php">Inventory</a> <a class="btn header-btn" href="purchases.php">Purchase History</a> <a class="btn header-btn" href="../add_product.php">Add a Spell</a></div>
</div></div></div></div></div></header>
<main class="admin-wrap"><div class="container">
<div class="mb-4"><h1>Store Management</h1><p class="text-muted">Inventory overview and purchase activity.</p></div>
<div class="row">
<div class="col-md-3 mb-4"><div class="admin-card"><p class="text-muted mb-1">Products</p><div class="admin-number"><?php echo $totalProductos; ?></div></div></div>
<div class="col-md-3 mb-4"><div class="admin-card"><p class="text-muted mb-1">Units in stock</p><div class="admin-number"><?php echo $unidades; ?></div></div></div>
<div class="col-md-3 mb-4"><div class="admin-card"><p class="text-muted mb-1">Out of stock</p><div class="admin-number"><?php echo $sinStock; ?></div></div></div>
<div class="col-md-3 mb-4"><div class="admin-card"><p class="text-muted mb-1">Purchases</p><div class="admin-number"><?php echo $totalCompras; ?></div></div></div>
</div>
<div class="row">
<div class="col-md-6 mb-4"><div class="admin-card"><h3>Inventory Report</h3><p>Review every spell, its price, manufacturer, origin and available stock.</p><a class="btn_3" href="inventory.php">View Inventory</a></div></div>
<div class="col-md-6 mb-4"><div class="admin-card"><h3>Purchase History</h3><p>Review orders, customers, purchased spells and totals.</p><a class="btn_3" href="purchases.php">View Purchases</a></div></div>
<div class="col-md-6 mb-4"><div class="admin-card"><h3>Add a New Spell</h3><p>Register a new product in the store catalog.</p><a class="btn_3" href="../add_product.php">Add Product</a></div></div>
<div class="col-md-6 mb-4"><div class="admin-card"><h3>Storefront</h3><p>Return to the public store.</p><a class="btn_3" href="../index.php">Open Store</a></div></div>
</div>
<div class="mt-2"><strong>Sales recorded:</strong> $<?php echo number_format($ventas, 2); ?></div>
</div></main>
</body></html>
<?php mysqli_close($con); ?>
