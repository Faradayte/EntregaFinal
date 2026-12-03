<?php
require_once '../conexion.php';
$message = '';
$messageType = 'danger';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $name = trim($_POST['nombre'] ?? '');
    $description = trim($_POST['descripcion'] ?? '');
    $price = filter_var($_POST['precio'] ?? '', FILTER_VALIDATE_FLOAT);
    $stock = filter_var($_POST['existencias'] ?? '', FILTER_VALIDATE_INT);
    $manufacturer = trim($_POST['fabricante'] ?? '');
    $origin = trim($_POST['origen'] ?? '');
    if (!$id || $name === '' || $description === '' || $price === false || $price < 0 || $stock === false || $stock < 0 || $manufacturer === '' || $origin === '') {
        $message = 'Please complete every field with valid values.';
    } else {
        $hasImage = isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE;
        if ($hasImage) {
            if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK || $_FILES['foto']['size'] > 5 * 1024 * 1024) {
                $message = 'The new image must be valid and 5 MB or smaller.';
            } else {
                $tmp = $_FILES['foto']['tmp_name'];
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($tmp);
                if (!in_array($mime, ['image/jpeg','image/png','image/webp','image/gif'], true)) {
                    $message = 'Use a JPG, PNG, WEBP, or GIF image.';
                } else {
                    $imageData = file_get_contents($tmp);
                    $stmt = mysqli_prepare($con, "UPDATE Productos SET Nombre=?, Descripcion=?, Fotos=?, Precio=?, CantAlmacen=?, Fabricante=?, Origen=? WHERE id=?");
                    mysqli_stmt_bind_param($stmt, 'ssbdissi', $name, $description, $imageData, $price, $stock, $manufacturer, $origin, $id);
                    mysqli_stmt_send_long_data($stmt, 2, $imageData);
                    if (mysqli_stmt_execute($stmt)) { $message = 'Product updated successfully.'; $messageType = 'success'; }
                    else { $message = 'Could not update the product.'; }
                    mysqli_stmt_close($stmt);
                }
            }
        } else {
            $stmt = mysqli_prepare($con, "UPDATE Productos SET Nombre=?, Descripcion=?, Precio=?, CantAlmacen=?, Fabricante=?, Origen=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, 'ssdissi', $name, $description, $price, $stock, $manufacturer, $origin, $id);
            if (mysqli_stmt_execute($stmt)) { $message = 'Product updated successfully.'; $messageType = 'success'; }
            else { $message = 'Could not update the product.'; }
            mysqli_stmt_close($stmt);
        }
    }
}
if (!$id) { $id = 0; }
$stmt = mysqli_prepare($con, "SELECT id, Nombre, Descripcion, Precio, CantAlmacen, Fabricante, Origen, Fotos FROM Productos WHERE id=?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($resultado);
mysqli_stmt_close($stmt);
if (!$product) {
    $products = mysqli_query($con, "SELECT id, Nombre FROM Productos ORDER BY Nombre");
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit Product | Shopkeeper Spells Store</title><link rel="stylesheet" href="../assets/css/bootstrap.min.css"><link rel="stylesheet" href="../assets/css/style.css"><style>.admin-wrap{padding:45px 0}.form-control{height:auto;min-height:42px}</style></head><body>
<header><div class="header-area"><div class="main-header"><div class="header-bottom"><div class="container-fluid"><div class="row align-items-center"><div class="col-md-5"><div class="logo"><a href="index.php"><span class="brand-logo">Store Management</span></a></div></div><div class="col-md-7 text-right"><a class="btn header-btn" href="index.php">Dashboard</a> <a class="btn header-btn" href="inventory.php">Inventory</a></div></div></div></div></div></div></header>
<main class="admin-wrap"><div class="container"><h1>Manage Products</h1><p class="text-muted">Choose a product to edit its information.</p>
<?php if ($message !== '') { ?><div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div><?php } ?>
<?php if (!$product) { ?>
<div class="card card-body"><h4>Select a product</h4><?php if (isset($products) && mysqli_num_rows($products)>0) { ?><ul class="list-group"><?php while($item=mysqli_fetch_assoc($products)) { ?><li class="list-group-item d-flex justify-content-between align-items-center"><?php echo htmlspecialchars($item['Nombre']); ?><a class="btn btn-sm btn-primary" href="edit_product.php?id=<?php echo (int)$item['id']; ?>">Edit</a></li><?php } ?></ul><?php } else { ?><p>No products available.</p><?php } ?></div>
<?php } else { ?>
<form method="post" enctype="multipart/form-data" class="card card-body"><input type="hidden" name="id" value="<?php echo (int)$product['id']; ?>">
<div class="form-group"><label>Product ID</label><input class="form-control" value="<?php echo (int)$product['id']; ?>" disabled></div>
<div class="form-group"><label for="nombre">Spell Name</label><input class="form-control" id="nombre" name="nombre" maxlength="100" required value="<?php echo htmlspecialchars($product['Nombre']); ?>"></div>
<div class="form-group"><label for="descripcion">Description</label><textarea class="form-control" id="descripcion" name="descripcion" maxlength="1000" rows="4" required><?php echo htmlspecialchars($product['Descripcion']); ?></textarea></div>
<?php if (!empty($product['Fotos'])) { ?><div class="form-group"><label>Current image</label><br><?php $imageInfo = (new finfo(FILEINFO_MIME_TYPE))->buffer($product['Fotos']); ?><img src="data:<?php echo htmlspecialchars($imageInfo ?: 'image/jpeg'); ?>;base64,<?php echo base64_encode($product['Fotos']); ?>" alt="Current product image" style="max-width:180px;max-height:150px;object-fit:contain"></div><?php } ?>
<div class="form-group"><label for="foto">Replace image (optional, max 5 MB)</label><input class="form-control" type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp,image/gif"></div>
<div class="form-row"><div class="form-group col-md-6"><label for="precio">Price</label><input class="form-control" type="number" id="precio" name="precio" min="0" step="0.01" required value="<?php echo htmlspecialchars($product['Precio']); ?>"></div><div class="form-group col-md-6"><label for="existencias">Stock Quantity</label><input class="form-control" type="number" id="existencias" name="existencias" min="0" required value="<?php echo (int)$product['CantAlmacen']; ?>"></div></div>
<div class="form-group"><label for="fabricante">Manufacturer</label><input class="form-control" id="fabricante" name="fabricante" maxlength="100" required value="<?php echo htmlspecialchars($product['Fabricante']); ?>"></div>
<div class="form-group"><label for="origen">Origin</label><input class="form-control" id="origen" name="origen" maxlength="100" required value="<?php echo htmlspecialchars($product['Origen']); ?>"></div>
<button class="btn_3" type="submit">Save Changes</button> <a class="btn btn-secondary" href="inventory.php">Cancel</a></form>
<?php } ?><p class="mt-4"><a href="index.php">Back to dashboard</a></p></div></main></body></html>
<?php mysqli_close($con); ?>
