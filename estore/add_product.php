<?php
session_start();
require_once 'conexion.php';
if (!isset($_SESSION['idUsuario'])) { header('Location: login.php'); exit(); }
$message = '';
$messageType = 'danger';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['nombre'] ?? '');
    $description = trim($_POST['descripcion'] ?? '');
    $price = filter_var($_POST['precio'] ?? '', FILTER_VALIDATE_FLOAT);
    $stock = filter_var($_POST['existencias'] ?? '', FILTER_VALIDATE_INT);
    $manufacturer = trim($_POST['fabricante'] ?? '');
    $origin = trim($_POST['origen'] ?? '');
    $imageData = '';
    if ($name === '' || $description === '' || $price === false || $price < 0 || $stock === false || $stock < 0 || $manufacturer === '' || $origin === '') {
        $message = 'Please complete every field with valid values.';
    } elseif (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        $message = 'Please select a product image.';
    } elseif ($_FILES['foto']['size'] > 5 * 1024 * 1024) {
        $message = 'The image must be 5 MB or smaller.';
    } else {
        $tmp = $_FILES['foto']['tmp_name'];
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmp);
        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        if (!in_array($mime, $allowed, true)) {
            $message = 'Use a JPG, PNG, WEBP, or GIF image.';
        } else {
            $imageData = file_get_contents($tmp);
            $stmt = mysqli_prepare($con, "INSERT INTO Productos (Nombre, Descripcion, Fotos, Precio, CantAlmacen, Fabricante, Origen) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'ssbdiss', $name, $description, $imageData, $price, $stock, $manufacturer, $origin);
                mysqli_stmt_send_long_data($stmt, 2, $imageData);
                if (mysqli_stmt_execute($stmt)) {
                    $newId = mysqli_insert_id($con);
                    $message = 'Spell added successfully. Product ID: ' . $newId;
                    $messageType = 'success';
                    $_POST = [];
                } else { $message = 'Could not save the spell. Please try again.'; }
                mysqli_stmt_close($stmt);
            } else { $message = 'Could not prepare the product record.'; }
        }
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Add a Spell | Shopkeeper Spells Store</title><link rel="shortcut icon" href="assets/img/favicon.ico"><link rel="stylesheet" href="assets/css/bootstrap.min.css"><link rel="stylesheet" href="assets/css/style.css"></head><body>
<header><div class="header-area"><div class="main-header"><div class="header-bottom header-sticky"><div class="container-fluid"><div class="row align-items-center"><div class="col-lg-3"><div class="logo"><a href="index.php"><span class="brand-logo">Shopkeeper Spells Store</span></a></div></div><div class="col-lg-6"><nav><ul id="navigation"><li><a href="index.php">Home</a></li><li><a href="Catagori.php">Categories</a></li><li><a href="product_list.php">Products</a></li><li><a href="about.html">About</a></li><li><a href="contact.html">Contact</a></li></ul></nav></div><div class="col-lg-3 text-right"><a href="profile.php" class="btn header-btn"><?php echo htmlspecialchars($_SESSION['nombreUsuario']); ?></a><a href="cerrar_sesion.php" class="btn header-btn">Log Out</a></div></div></div></div></div></div></header>
<div class="slider-area"><div class="single-slider slider-height2 d-flex align-items-center" data-background="assets/img/hero/category.jpg"><div class="container"><div class="row"><div class="col-12"><div class="hero-cap text-center"><h2>Add a Spell</h2></div></div></div></div></div></div>
<main class="section_padding"><div class="container"><div class="row justify-content-center"><div class="col-lg-8"><h3 class="mb-4">New Product Information</h3><?php if ($message !== '') { ?><div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div><?php } ?>
<form method="post" action="add_product.php" enctype="multipart/form-data"><div class="form-group"><label for="nombre">Spell Name</label><input class="form-control" id="nombre" name="nombre" maxlength="100" required value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>"></div>
<div class="form-group"><label for="descripcion">Description</label><textarea class="form-control" id="descripcion" name="descripcion" maxlength="1000" rows="4" required><?php echo htmlspecialchars($_POST['descripcion'] ?? ''); ?></textarea></div>
<div class="form-group"><label for="foto">Product Image (JPG, PNG, WEBP, GIF; max 5 MB)</label><input class="form-control" type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp,image/gif" required></div>
<div class="form-row"><div class="form-group col-md-6"><label for="precio">Price</label><input class="form-control" type="number" id="precio" name="precio" min="0" step="0.01" required value="<?php echo htmlspecialchars($_POST['precio'] ?? ''); ?>"></div><div class="form-group col-md-6"><label for="existencias">Stock Quantity</label><input class="form-control" type="number" id="existencias" name="existencias" min="0" step="1" required value="<?php echo htmlspecialchars($_POST['existencias'] ?? ''); ?>"></div></div>
<div class="form-group"><label for="fabricante">Manufacturer</label><input class="form-control" id="fabricante" name="fabricante" maxlength="100" required value="<?php echo htmlspecialchars($_POST['fabricante'] ?? ''); ?>"></div>
<div class="form-group"><label for="origen">Origin</label><input class="form-control" id="origen" name="origen" maxlength="100" required value="<?php echo htmlspecialchars($_POST['origen'] ?? ''); ?>"></div>
<button class="btn_3" type="submit">Save Spell</button> <a class="btn_3" href="product_list.php">Cancel</a></form></div></div></div></main>
<footer><div class="footer-area footer-padding"><div class="container text-center"><p>© <?php echo date('Y'); ?> Shopkeeper Spells Store. All rights reserved.</p></div></div></footer></body></html>
<?php mysqli_close($con); ?>