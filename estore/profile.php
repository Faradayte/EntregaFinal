<?php
session_start();
require_once 'conexion.php';
if (!isset($_SESSION['idUsuario'])) { header('Location: login.php'); exit(); }
$idUsuario = (int)$_SESSION['idUsuario'];
$stmt = mysqli_prepare($con, "SELECT id, Nombre, Correo, FechaNacimiento, NumTarjeta, DireccionPostal FROM Usuarios WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $idUsuario);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($resultado);
mysqli_stmt_close($stmt);
if (!$usuario) { session_destroy(); header('Location: login.php'); exit(); }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>My Account | Shopkeeper Spells Store</title><link rel="shortcut icon" href="assets/img/favicon.ico"><link rel="stylesheet" href="assets/css/bootstrap.min.css"><link rel="stylesheet" href="assets/css/style.css"></head><body>
<header><div class="header-area"><div class="main-header"><div class="header-bottom header-sticky"><div class="container-fluid"><div class="row align-items-center"><div class="col-lg-3"><div class="logo"><a href="index.php"><span class="brand-logo">Shopkeeper Spells Store</span></a></div></div><div class="col-lg-6"><nav><ul id="navigation"><li><a href="index.php">Home</a></li><li><a href="Catagori.php">Categories</a></li><li><a href="product_list.php">Products</a></li><li><a href="about.html">About</a></li><li><a href="contact.html">Contact</a></li></ul></nav></div><div class="col-lg-3 text-right"><a href="cart.php" class="btn header-btn">Cart</a><a href="cerrar_sesion.php" class="btn header-btn">Log Out</a></div></div></div></div></div></div></header>
<div class="slider-area"><div class="single-slider slider-height2 d-flex align-items-center" data-background="assets/img/hero/category.jpg"><div class="container"><div class="row"><div class="col-12"><div class="hero-cap text-center"><h2>My Account</h2></div></div></div></div></div></div>
<main class="section_padding"><div class="container"><div class="row justify-content-center"><div class="col-lg-8"><h3 class="mb-4">Account Information</h3><div class="table-responsive"><table class="table table-bordered"><tbody>
<tr><th>Customer ID</th><td><?php echo (int)$usuario['id']; ?></td></tr>
<tr><th>Full Name</th><td><?php echo htmlspecialchars($usuario['Nombre']); ?></td></tr>
<tr><th>Email Address</th><td><?php echo htmlspecialchars($usuario['Correo']); ?></td></tr>
<tr><th>Date of Birth</th><td><?php echo htmlspecialchars($usuario['FechaNacimiento']); ?></td></tr>
<tr><th>Card Number</th><td><?php echo htmlspecialchars($usuario['NumTarjeta']); ?></td></tr>
<tr><th>Postal Address</th><td><?php echo htmlspecialchars($usuario['DireccionPostal']); ?></td></tr>
</tbody></table></div><p class="text-muted">Your password is never displayed on this page.</p><a href="index.php" class="btn_3">Back to Store</a></div></div></div></main>
<footer><div class="footer-area footer-padding"><div class="container text-center"><p>© <?php echo date('Y'); ?> Shopkeeper Spells Store. All rights reserved.</p></div></div></footer></body></html>
<?php mysqli_close($con); ?>