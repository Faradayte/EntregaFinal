<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['idUsuario'])) {
    $_SESSION['mensaje_carrito'] = 'Please log in before adding spells to your cart.';
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: product_list.php');
    exit();
}

$idUsuario = (int) $_SESSION['idUsuario'];
$accion = $_POST['accion'] ?? '';
$idProducto = isset($_POST['idProducto']) ? (int) $_POST['idProducto'] : 0;
$cantidad = isset($_POST['cantidad']) ? (int) $_POST['cantidad'] : 1;

if ($accion === 'agregar' && $idProducto > 0 && $cantidad > 0) {
    mysqli_begin_transaction($con);
    try {
        $stmt = mysqli_prepare($con, "SELECT CantAlmacen FROM Productos WHERE id = ? FOR UPDATE");
        mysqli_stmt_bind_param($stmt, "i", $idProducto);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $producto = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);

        if (!$producto) {
            throw new Exception('Spell not found.');
        }
        if ($producto['CantAlmacen'] < $cantidad) {
            throw new Exception('There is not enough stock for the requested quantity.');
        }

        $stmt = mysqli_prepare($con, "SELECT id, Cantidad FROM Carrito WHERE idUsuario = ? AND IdProducto = ? FOR UPDATE");
        mysqli_stmt_bind_param($stmt, "ii", $idUsuario, $idProducto);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $existente = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);

        if ($existente) {
            $nuevaCantidad = (int)$existente['Cantidad'] + $cantidad;
            if ($nuevaCantidad > (int)$producto['CantAlmacen']) {
                throw new Exception('The cart quantity exceeds the available stock.');
            }
            $stmt = mysqli_prepare($con, "UPDATE Carrito SET Cantidad = ? WHERE id = ? AND idUsuario = ?");
            mysqli_stmt_bind_param($stmt, "iii", $nuevaCantidad, $existente['id'], $idUsuario);
        } else {
            $stmt = mysqli_prepare($con, "INSERT INTO Carrito (IdProducto, idUsuario, Cantidad) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "iii", $idProducto, $idUsuario, $cantidad);
        }
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception('Could not add the spell to the cart.');
        }
        mysqli_stmt_close($stmt);
        mysqli_commit($con);
        $_SESSION['mensaje_carrito'] = 'Spell added to your cart.';
    } catch (Throwable $e) {
        mysqli_rollback($con);
        $_SESSION['mensaje_carrito'] = $e->getMessage();
    }
} elseif ($accion === 'actualizar' && $idProducto > 0) {
    if ($cantidad <= 0) {
        $stmt = mysqli_prepare($con, "DELETE FROM Carrito WHERE idUsuario = ? AND IdProducto = ?");
        mysqli_stmt_bind_param($stmt, "ii", $idUsuario, $idProducto);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $_SESSION['mensaje_carrito'] = 'Spell removed from your cart.';
    } else {
        $consultaStock = mysqli_prepare($con, "SELECT p.CantAlmacen FROM Productos p INNER JOIN Carrito c ON c.IdProducto = p.id WHERE c.idUsuario = ? AND c.IdProducto = ?");
        mysqli_stmt_bind_param($consultaStock, "ii", $idUsuario, $idProducto);
        mysqli_stmt_execute($consultaStock);
        $resStock = mysqli_stmt_get_result($consultaStock);
        $filaStock = mysqli_fetch_assoc($resStock);
        mysqli_stmt_close($consultaStock);

        if (!$filaStock) {
            $_SESSION['mensaje_carrito'] = 'This spell is not in your cart.';
        } elseif ($cantidad > (int)$filaStock['CantAlmacen']) {
            $_SESSION['mensaje_carrito'] = 'The requested quantity exceeds the available stock.';
        } else {
            $stmt = mysqli_prepare($con, "UPDATE Carrito SET Cantidad = ? WHERE idUsuario = ? AND IdProducto = ?");
            mysqli_stmt_bind_param($stmt, "iii", $cantidad, $idUsuario, $idProducto);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $_SESSION['mensaje_carrito'] = 'Cart quantity updated.';
        }
    }
} elseif ($accion === 'eliminar' && $idProducto > 0) {
    $stmt = mysqli_prepare($con, "DELETE FROM Carrito WHERE idUsuario = ? AND IdProducto = ?");
    mysqli_stmt_bind_param($stmt, "ii", $idUsuario, $idProducto);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    $_SESSION['mensaje_carrito'] = 'Spell removed from your cart.';
} else {
    $_SESSION['mensaje_carrito'] = 'Invalid cart request.';
}

header('Location: cart.php');
exit();
?>
