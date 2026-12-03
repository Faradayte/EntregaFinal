<?php
require_once '../conexion.php';
$sql = "SELECT id, Nombre, Precio, CantAlmacen, Fabricante, Origen, Fotos FROM Productos ORDER BY Nombre";
$resultado = mysqli_query($con, $sql);
if (!$resultado) { die("Could not load inventory: " . htmlspecialchars(mysqli_error($con))); }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Inventory Report | Shopkeeper Spells Store</title><link rel="stylesheet" href="../assets/css/bootstrap.min.css"><link rel="stylesheet" href="../assets/css/style.css">
<style>.admin-wrap{padding:45px 0}.product-thumb{width:64px;height:64px;object-fit:contain;background:#f7f7f7;border-radius:5px}.table td{vertical-align:middle}</style></head><body>
<header><div class="header-area"><div class="main-header"><div class="header-bottom"><div class="container-fluid"><div class="row align-items-center"><div class="col-md-5"><div class="logo"><a href="index.php"><span class="brand-logo">Store Management</span></a></div></div><div class="col-md-7 text-right"><a class="btn header-btn" href="index.php">Dashboard</a> <a class="btn header-btn" href="purchases.php">Purchase History</a> <a class="btn header-btn" href="../add_product.php">Add a Spell</a></div></div></div></div></div></div></header>
<main class="admin-wrap"><div class="container"><div class="d-flex justify-content-between align-items-center flex-wrap mb-4"><div><h1>Inventory Report</h1><p class="text-muted">Current products and available stock.</p></div><a class="btn_3" href="edit_product.php">Manage Products</a></div>
<div class="table-responsive"><table class="table table-bordered table-hover"><thead class="thead-light"><tr><th>ID</th><th>Image</th><th>Spell</th><th>Price</th><th>Stock</th><th>Manufacturer</th><th>Origin</th><th>Action</th></tr></thead><tbody>
<?php if (mysqli_num_rows($resultado) === 0) { ?><tr><td colspan="8" class="text-center">No products found.</td></tr><?php } ?>
<?php while ($p = mysqli_fetch_assoc($resultado)) { ?>
<tr><td><?php echo (int)$p['id']; ?></td><td><?php if (!empty($p['Fotos'])) { ?><?php $imageInfo = (new finfo(FILEINFO_MIME_TYPE))->buffer($p['Fotos']); ?><img class="product-thumb" alt="<?php echo htmlspecialchars($p['Nombre']); ?>" src="data:<?php echo htmlspecialchars($imageInfo ?: 'image/jpeg'); ?>;base64,<?php echo base64_encode($p['Fotos']); ?>"><?php } else { ?><span class="text-muted">No image</span><?php } ?></td>
<td><strong><?php echo htmlspecialchars($p['Nombre']); ?></strong></td><td>$<?php echo number_format((float)$p['Precio'],2); ?></td>
<td><?php echo (int)$p['CantAlmacen']; ?><?php if ((int)$p['CantAlmacen'] === 0) { ?> <span class="badge badge-danger">Out of stock</span><?php } elseif ((int)$p['CantAlmacen'] <= 5) { ?> <span class="badge badge-warning">Low stock</span><?php } ?></td>
<td><?php echo htmlspecialchars($p['Fabricante']); ?></td><td><?php echo htmlspecialchars($p['Origen']); ?></td><td><a class="btn btn-sm btn-primary" href="edit_product.php?id=<?php echo (int)$p['id']; ?>">Edit</a></td></tr>
<?php } ?></tbody></table></div><a href="index.php">Back to dashboard</a></div></main></body></html>
<?php mysqli_free_result($resultado); mysqli_close($con); ?>
