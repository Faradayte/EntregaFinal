<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['idUsuario'])) {
    header('Location: login.php');
    exit();
}

$idUsuario = (int)$_SESSION['idUsuario'];
$mensaje = $_SESSION['mensaje_carrito'] ?? '';
unset($_SESSION['mensaje_carrito']);

$stmt = mysqli_prepare($con, "SELECT c.IdProducto, c.Cantidad, p.Nombre, p.Descripcion, p.Fotos, p.Precio, p.CantAlmacen
    FROM Carrito c
    INNER JOIN Productos p ON p.id = c.IdProducto
    WHERE c.idUsuario = ?
    ORDER BY p.Nombre");
mysqli_stmt_bind_param($stmt, "i", $idUsuario);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$articulos = [];
$total = 0;
while ($fila = mysqli_fetch_assoc($resultado)) {
    $articulos[] = $fila;
    $total += (float)$fila['Precio'] * (int)$fila['Cantidad'];
}
mysqli_stmt_close($stmt);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shopping Cart | Shopkeeper Spells Store</title>
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/themify-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header>
    <div class="header-area">
        <div class="main-header">
            <div class="header-bottom header-sticky">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-xl-2 col-lg-2 col-md-3 col-6">
                            <div class="logo"><a href="index.php"><span class="brand-logo">Shopkeeper Spells Store</span></a></div>
                        </div>
                        <div class="col-xl-7 col-lg-7 col-md-6 d-none d-md-block">
                            <nav><ul id="navigation" class="d-flex flex-wrap list-unstyled mb-0">
                                <li class="mr-4"><a href="index.php">Home</a></li>
                                <li class="mr-4"><a href="Catagori.php">Categories</a></li>
                                <li class="mr-4"><a href="product_list.php">Products</a></li>
                                <li class="mr-4"><a href="about.html">About</a></li>
                                <li class="mr-4"><a href="contact.html">Contact</a></li>
                            </ul></nav>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-3 col-6 text-right">
                            <a href="cart.php" class="btn header-btn"><i class="fas fa-shopping-cart"></i> Cart</a>
                            <a href="profile.php" class="btn header-btn"><?php echo htmlspecialchars($_SESSION['nombreUsuario']); ?></a>
                            <a href="cerrar_sesion.php" class="btn header-btn">Log Out</a>
                        </div>
                        <div class="col-12 d-md-none mt-2">
                            <a href="index.php">Home</a> |
                            <a href="Catagori.php">Categories</a> |
                            <a href="product_list.php">Products</a> |
                            <a href="about.html">About</a> |
                            <a href="contact.html">Contact</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<main>
    <div class="slider-area">
        <div class="single-slider slider-height2 d-flex align-items-center" data-background="assets/img/hero/category.jpg">
            <div class="container"><div class="row"><div class="col-12"><div class="hero-cap text-center"><h2>Shopping Cart</h2></div></div></div></div>
        </div>
    </div>
    <section class="cart_area section_padding">
        <div class="container">
            <?php if ($mensaje !== '') { ?>
                <div class="alert alert-info"><?php echo htmlspecialchars($mensaje); ?></div>
            <?php } ?>
            <?php if (count($articulos) > 0) { ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>Spell</th><th>Unit price</th><th>Quantity</th><th>Subtotal</th><th>Action</th></tr></thead>
                        <tbody>
                        <?php foreach ($articulos as $articulo) {
                            $subtotal = (float)$articulo['Precio'] * (int)$articulo['Cantidad'];
                        ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($articulo['Nombre']); ?></strong>
                                    <div class="small text-muted"><?php echo htmlspecialchars($articulo['Descripcion']); ?></div>
                                </td>
                                <td>$<?php echo number_format((float)$articulo['Precio'], 2); ?></td>
                                <td>
                                    <form action="carrito_accion.php" method="POST" class="d-flex align-items-center">
                                        <input type="hidden" name="accion" value="actualizar">
                                        <input type="hidden" name="idProducto" value="<?php echo (int)$articulo['IdProducto']; ?>">
                                        <input class="form-control" style="max-width:90px" type="number" name="cantidad" min="0" max="<?php echo (int)$articulo['CantAlmacen']; ?>" value="<?php echo (int)$articulo['Cantidad']; ?>" required>
                                        <button class="btn btn-sm btn-primary ml-2" type="submit">Update</button>
                                    </form>
                                    <small class="text-muted">In stock: <?php echo (int)$articulo['CantAlmacen']; ?> (set 0 to remove)</small>
                                </td>
                                <td>$<?php echo number_format($subtotal, 2); ?></td>
                                <td>
                                    <form action="carrito_accion.php" method="POST">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="idProducto" value="<?php echo (int)$articulo['IdProducto']; ?>">
                                        <button class="btn btn-sm btn-danger" type="submit">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="row justify-content-end">
                    <div class="col-lg-4 col-md-6">
                        <div class="border p-4">
                            <h4>Cart total: $<?php echo number_format($total, 2); ?></h4>
                            <form action="finalizar_compra.php" method="POST" onsubmit="return confirm('Complete this purchase?');">
                                <button type="submit" class="btn_3 btn-block">Complete Purchase</button>
                            </form>
                            <a href="product_list.php" class="btn btn-outline-secondary btn-block mt-2">Continue Shopping</a>
                        </div>
                    </div>
                </div>
            <?php } else { ?>
                <div class="text-center py-5">
                    <h3>Your cart is empty</h3>
                    <p>Browse the catalog and add spells to your cart.</p>
                    <a href="product_list.php" class="btn_3">Browse Spells</a>
                </div>
            <?php } ?>
        </div>
    </section>
</main>

<footer>
    <div class="footer-area footer-padding"><div class="container"><div class="row">
        <div class="col-lg-4 col-md-6"><div class="single-footer-caption mb-50"><div class="footer-logo"><a href="index.php"><span class="brand-logo">Shopkeeper Spells Store</span></a></div></div></div>
        <div class="col-lg-4 col-md-6"><div class="single-footer-caption mb-50"><div class="footer-tittle"><h4>Links</h4><ul><li><a href="index.php">Home</a></li><li><a href="Catagori.php">Categories</a></li><li><a href="product_list.php">Products</a></li><li><a href="about.html">About</a></li><li><a href="contact.html">Contact</a></li></ul></div></div></div>
        <div class="col-lg-4 col-md-6"><div class="single-footer-caption mb-50"><div class="footer-tittle"><h4>Account</h4><ul><li><a href="cerrar_sesion.php">Log Out</a></li></ul></div></div></div>
    </div><div class="row"><div class="col-12"><div class="footer-copy-right text-center"><p>© <?php echo date('Y'); ?> Shopkeeper Spells Store. All rights reserved.</p></div></div></div></div></div>
</footer>
<script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/jquery.slicknav.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
<?php mysqli_close($con); ?>
