<?php
require_once '../conexion.php';
$sql = "SELECT c.id AS compra_id, c.FechaCompra, c.Total, u.Nombre AS Cliente, u.Correo,
               d.id AS detalle_id, d.Cantidad, d.PrecioUnitario, p.Nombre AS Producto
        FROM Compras c
        LEFT JOIN Usuarios u ON u.id = c.idUsuario
        LEFT JOIN Detalle_Compra d ON d.idCompra = c.id
        LEFT JOIN Productos p ON p.id = d.idProducto
        ORDER BY c.FechaCompra DESC, c.id DESC, d.id ASC";
$resultado = mysqli_query($con, $sql);
if (!$resultado) { die("Could not load purchase history: " . htmlspecialchars(mysqli_error($con))); }
$compras = [];
while ($row = mysqli_fetch_assoc($resultado)) {
    $id = (int)$row['compra_id'];
    if (!isset($compras[$id])) {
        $compras[$id] = ['fecha'=>$row['FechaCompra'], 'total'=>$row['Total'], 'cliente'=>$row['Cliente'], 'correo'=>$row['Correo'], 'items'=>[]];
    }
    if ($row['detalle_id'] !== null) {
        $compras[$id]['items'][] = ['producto'=>$row['Producto'] ?? 'Product unavailable', 'cantidad'=>$row['Cantidad'], 'precio'=>$row['PrecioUnitario']];
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Purchase History | Shopkeeper Spells Store</title><link rel="stylesheet" href="../assets/css/bootstrap.min.css"><link rel="stylesheet" href="../assets/css/style.css"><style>.admin-wrap{padding:45px 0}.purchase-card{border:1px solid #e8e8e8;border-radius:7px;padding:22px;margin-bottom:20px}.purchase-head{display:flex;justify-content:space-between;gap:15px;flex-wrap:wrap}</style></head><body>
<header><div class="header-area"><div class="main-header"><div class="header-bottom"><div class="container-fluid"><div class="row align-items-center"><div class="col-md-5"><div class="logo"><a href="index.php"><span class="brand-logo">Store Management</span></a></div></div><div class="col-md-7 text-right"><a class="btn header-btn" href="index.php">Dashboard</a> <a class="btn header-btn" href="inventory.php">Inventory</a></div></div></div></div></div></div></header>
<main class="admin-wrap"><div class="container"><h1>Purchase History</h1><p class="text-muted">Orders placed by customers, including purchased items and totals.</p>
<?php if (count($compras) === 0) { ?><div class="alert alert-info">No purchases have been recorded yet.</div><?php } ?>
<?php foreach ($compras as $id => $compra) { ?>
<section class="purchase-card"><div class="purchase-head"><div><h4>Order #<?php echo $id; ?></h4><div><strong>Customer:</strong> <?php echo htmlspecialchars($compra['cliente'] ?? 'Unknown'); ?><?php if (!empty($compra['correo'])) { ?> (<?php echo htmlspecialchars($compra['correo']); ?>)<?php } ?></div><div><strong>Date:</strong> <?php echo htmlspecialchars($compra['fecha']); ?></div></div><h4>Total: $<?php echo number_format((float)$compra['total'],2); ?></h4></div>
<div class="table-responsive mt-3"><table class="table table-sm"><thead><tr><th>Spell</th><th>Quantity</th><th>Unit Price</th><th>Subtotal</th></tr></thead><tbody>
<?php foreach ($compra['items'] as $item) { ?><tr><td><?php echo htmlspecialchars($item['producto']); ?></td><td><?php echo (int)$item['cantidad']; ?></td><td>$<?php echo number_format((float)$item['precio'],2); ?></td><td>$<?php echo number_format((float)$item['precio']*(int)$item['cantidad'],2); ?></td></tr><?php } ?>
<?php if (count($compra['items'])===0) { ?><tr><td colspan="4" class="text-muted">No item details available.</td></tr><?php } ?></tbody></table></div></section>
<?php } ?><a href="index.php">Back to dashboard</a></div></main></body></html>
<?php mysqli_free_result($resultado); mysqli_close($con); ?>
