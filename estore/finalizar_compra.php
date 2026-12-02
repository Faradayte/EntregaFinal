<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['idUsuario'])) {
    header('Location: login.php');
    exit();
}

$idUsuario = (int)$_SESSION['idUsuario'];
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    mysqli_begin_transaction($con);

    // Lock the user's cart rows and read the current prices and stock.
    $stmt = mysqli_prepare($con, "SELECT c.IdProducto, c.Cantidad, p.Nombre, p.Precio, p.CantAlmacen
        FROM Carrito c
        INNER JOIN Productos p ON p.id = c.IdProducto
        WHERE c.idUsuario = ?
        FOR UPDATE");
    mysqli_stmt_bind_param($stmt, "i", $idUsuario);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $articulos = [];
    $total = 0;

    while ($fila = mysqli_fetch_assoc($resultado)) {
        if ((int)$fila['Cantidad'] <= 0 || (int)$fila['Cantidad'] > (int)$fila['CantAlmacen']) {
            throw new Exception('Not enough stock for: ' . $fila['Nombre']);
        }
        $fila['Precio'] = (float)$fila['Precio'];
        $total += $fila['Precio'] * (int)$fila['Cantidad'];
        $articulos[] = $fila;
    }
    mysqli_stmt_close($stmt);

    if (count($articulos) === 0) {
        throw new Exception('Your cart is empty.');
    }

    // Create the purchase header.
    $stmt = mysqli_prepare($con, "INSERT INTO Compras (idUsuario, FechaCompra, Total) VALUES (?, CURDATE(), ?)");
    mysqli_stmt_bind_param($stmt, "id", $idUsuario, $total);
    mysqli_stmt_execute($stmt);
    $idCompra = mysqli_insert_id($con);
    mysqli_stmt_close($stmt);

    // Save each purchased item and decrease its inventory.
    $insertDetalle = mysqli_prepare($con, "INSERT INTO Detalle_Compra (idCompra, idProducto, Cantidad, PrecioUnitario) VALUES (?, ?, ?, ?)");
    $updateStock = mysqli_prepare($con, "UPDATE Productos SET CantAlmacen = CantAlmacen - ? WHERE id = ? AND CantAlmacen >= ?");

    foreach ($articulos as $articulo) {
        $idProducto = (int)$articulo['IdProducto'];
        $cantidad = (int)$articulo['Cantidad'];
        $precio = (float)$articulo['Precio'];

        mysqli_stmt_bind_param($insertDetalle, "iiid", $idCompra, $idProducto, $cantidad, $precio);
        mysqli_stmt_execute($insertDetalle);

        mysqli_stmt_bind_param($updateStock, "iii", $cantidad, $idProducto, $cantidad);
        mysqli_stmt_execute($updateStock);
        if (mysqli_stmt_affected_rows($updateStock) !== 1) {
            throw new Exception('Inventory could not be updated for: ' . $articulo['Nombre']);
        }
    }
    mysqli_stmt_close($insertDetalle);
    mysqli_stmt_close($updateStock);

    // Empty only this user's cart after every purchase detail and stock update succeeds.
    $stmt = mysqli_prepare($con, "DELETE FROM Carrito WHERE idUsuario = ?");
    mysqli_stmt_bind_param($stmt, "i", $idUsuario);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    mysqli_commit($con);
    $_SESSION['mensaje_carrito'] = 'Purchase completed successfully. Your order number is #' . $idCompra . '.';
    header('Location: cart.php');
    exit();

} catch (Throwable $e) {
    mysqli_rollback($con);
    $_SESSION['mensaje_carrito'] = 'Purchase was not completed: ' . $e->getMessage();
    header('Location: cart.php');
    exit();
}
?>
