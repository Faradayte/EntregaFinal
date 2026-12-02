<?php
session_start();
require_once 'conexion.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$producto = null;
if ($id > 0) {
    $stmt = mysqli_prepare($con, "SELECT id, Nombre, Descripcion, Fotos, Precio, CantAlmacen, Fabricante, Origen FROM Productos WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $producto = mysqli_fetch_assoc($resultado);
    mysqli_stmt_close($stmt);
}
?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $producto ? htmlspecialchars($producto['Nombre']) : 'Spell Not Found'; ?> | Shopkeeper Spells Store</title>
<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
<link rel="stylesheet" href="assets/css/bootstrap.min.css"><link rel="stylesheet" href="assets/css/fontawesome-all.min.css"><link rel="stylesheet" href="assets/css/style.css">
</head><body>
<header><div class="header-area"><div class="main-header"><div class="header-bottom header-sticky"><div class="container-fluid"><div class="row align-items-center">
<div class="col-xl-2 col-lg-2 col-md-3 col-sm-4"><div class="logo"><a href="index.php"><span class="brand-logo">Shopkeeper Spells Store</span></a></div></div>
<div class="col-xl-7 col-lg-7 col-md-6 col-sm-5"><div class="main-menu f-right d-none d-lg-block"><nav><ul id="navigation"><li><a href="index.php">Home</a></li><li><a href="Catagori.php">Categories</a></li><li><a href="product_list.php">Products</a></li><li><a href="about.html">About</a></li><li><a href="contact.html">Contact</a></li></ul></nav></div></div>
<div class="col-xl-3 col-lg-3 col-md-3 col-sm-3"><ul class="header-right f-right d-none d-lg-block"><li><a href="cart.php">Cart</a></li><?php if (isset($_SESSION['idUsuario'])) { ?><li><a class="btn header-btn" href="profile.php"><?php echo htmlspecialchars($_SESSION['nombreUsuario']); ?></a></li><li><a class="btn header-btn" href="cerrar_sesion.php">Log Out</a></li><?php } else { ?><li><a class="btn header-btn" href="login.php">Log In</a></li><?php } ?></ul></div>
<div class="col-12"><div class="mobile_menu d-block d-lg-none"></div></div>
</div></div></div></div></div></header>
<div class="slider-area"><div class="single-slider slider-height2 d-flex align-items-center" data-background="assets/img/hero/category.jpg"><div class="container"><div class="row"><div class="col-12"><div class="hero-cap text-center"><h2>Spell Details</h2></div></div></div></div></div></div>
<main><section class="section_padding"><div class="container">
<?php if ($producto) { ?>
<div class="row align-items-center"><div class="col-lg-6 mb-4"><div class="single_product_img"><?php if (!empty($producto['Fotos'])) { $imageInfo = @getimagesizefromstring($producto['Fotos']); if ($imageInfo !== false) { $mime = image_type_to_mime_type($imageInfo[2]); echo '<img class="img-fluid" src="data:' . $mime . ';base64,' . base64_encode($producto['Fotos']) . '" alt="' . htmlspecialchars($producto['Nombre'], ENT_QUOTES, 'UTF-8') . '">'; } else { ?><div class="alert alert-secondary">Image could not be displayed.</div><?php } } else { ?><div class="alert alert-secondary">No image available.</div><?php } ?></div></div>
<div class="col-lg-6"><div class="single_product_text"><h2><?php echo htmlspecialchars($producto['Nombre']); ?></h2><h3>$<?php echo number_format((float)$producto['Precio'], 2); ?></h3><p><?php echo nl2br(htmlspecialchars($producto['Descripcion'])); ?></p>
<ul class="list-unstyled"><li><strong>In Stock:</strong> <?php echo (int)$producto['CantAlmacen']; ?></li><li><strong>Manufacturer:</strong> <?php echo htmlspecialchars($producto['Fabricante']); ?></li><li><strong>Origin:</strong> <?php echo htmlspecialchars($producto['Origen']); ?></li><li><strong>Product ID:</strong> <?php echo (int)$producto['id']; ?></li></ul>
<form action="carrito_accion.php" method="POST" class="mb-3"><input type="hidden" name="accion" value="agregar"><input type="hidden" name="idProducto" value="<?php echo (int)$producto['id']; ?>"><div class="form-group"><label for="cantidad">Quantity</label><input class="form-control" style="max-width:120px" type="number" id="cantidad" name="cantidad" min="1" max="<?php echo (int)$producto['CantAlmacen']; ?>" value="1" required <?php echo ((int)$producto['CantAlmacen'] < 1) ? 'disabled' : ''; ?>></div><button type="submit" class="btn_3" <?php echo ((int)$producto['CantAlmacen'] < 1) ? 'disabled' : ''; ?>>Add to Cart</button></form>
<a href="product_list.php" class="btn_3">Back to Products</a></div></div></div>
<?php } else { ?><div class="row"><div class="col-12 text-center"><h3>Spell Not Found</h3><p>The requested spell does not exist or the link is invalid.</p><a href="product_list.php" class="btn_3">Browse Products</a></div></div><?php } ?>
</div></section></main>
<footer><div class="footer-area footer-padding"><div class="container"><div class="row"><div class="col-lg-6"><div class="footer-logo"><a href="index.php"><span class="brand-logo">Shopkeeper Spells Store</span></a></div><p>Discover and shop magical spells.</p></div><div class="col-lg-6"><h4>Quick Links</h4><ul><li><a href="index.php">Home</a></li><li><a href="Catagori.php">Categories</a></li><li><a href="product_list.php">Products</a></li><li><a href="about.html">About</a></li><li><a href="contact.html">Contact</a></li></ul></div></div><div class="row"><div class="col-12 text-center"><p>© <?php echo date('Y'); ?> Shopkeeper Spells Store. All rights reserved.</p></div></div></div></div></footer>
<script src="assets/js/vendor/jquery-1.12.4.min.js"></script><script src="assets/js/bootstrap.min.js"></script><script src="assets/js/jquery.slicknav.min.js"></script><script src="assets/js/main.js"></script>
</body></html>
<?php mysqli_close($con); ?>