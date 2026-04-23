<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <center>
        <form action="lab.php" method="post">
            <input type="text" name="nombre" placeholder="Indique nombre">
            <br>
            <input type="text" name="nit" placeholder="Indique nit">
            <br>
            <input type="text" name="cantidad" placeholder="Indique cantidad">
            <br>
            <select name="menu" size="4">
                <option value="pan1">Pan 1 Q45</option>
                <option value="pan2">Pan 2 Q35</option>
                <option value="pan3">Pan 3 Q25</option>
            </select>
            <br>
            <select name="pago" size="2">
                <option value="Efectivo">Efectivo</option>
                <option value="Debito">Debito</option>
            </select>
            <select name="cupon" size="3">
                <option value="cupona">Cupon A</option>
                <option value="cuponb">Cupon B</option>
                <option value="cuponc">Cupon C</option>
            </select>
            <br>
            <input type="checkbox" name="bi" value="bi">Descuento tarjeta Bi 5%
            <br>
            <input type="radio" name="bebida" value="bebida">Bebida en el combo
            <br>
            <input type="radio" name="llevar" value="llevar">Para llevar
            <input type="submit" value="Calcular">
        </form>
    </center>
</body>

</html>
<?php
if ($_POST) {
    $nombre = $_POST['nombre'];
    $nit = $_POST['nit'];
    $cantidad = $_POST['cantidad'];
    $pago = $_POST['pago'];
    $bi = $_POST['bi'];
    $be = $_POST['bebida'];
    $cupon = $_POST['cupon'];
    $llevar = $_POST['llevar'];
    $d1 = 0;
    $d2 = 0;
    $d3 = 0;
    $d4 = 0;
    $bebida = 0;
    $parcial = 0;
    $total = 0;
    $menu = $_POST['menu'];
    if ($menu == "pan1") {
        $parcial = $cantidad * 45;
    } else if ($menu == "pan2") {
        $parcial = $cantidad * 35;
    } else if ($menu == "pan3") {
        $parcial = $cantidad * 25;
    }
    if ($be == "bebida") {
        $bebida = $cantidad * 5;
    }
    $parcial = $parcial + $bebida;
    if ($pago == "Efectivo") {
        $d1 = $parcial * 0.06;
    } else if ($pago == "Debito") {
        $d1 = $parcial * -0.04;
    }
    if ($cupon == "cupona") {
        $d3 = $parcial * 0.04;
    } else if ($cupon == "cuponb") {
        $d3 = $parcial * 0.06;
    } else if ($cupon == "cuponc") {
        $d3 = $parcial * 0.08;
    }
    if ($llevar == "llevar") {
        $d2 = $parcial * 0.05;
    }
    if ($bi == "bi") {
        $d4 = $parcial * 0.05;
    }
    $total = $parcial - ($d1 + $d2 + $d3 + $d4);
    echo "Parcial: " . $parcial . "<br>" . "Nombre: " . $nombre . "<br>" . "Nit: " . $nit . "<br>" . "Pago: " . $pago . "<br>" . "Descuento Bi: " . $d4 . "<br>" . "Descuento llevar: " . $d2 . "<br>" . "Descuento cupon: " . $d3 . "<br>" . "Descuento pago: " . $d1 . "<br>" . "Total a pagar: " . $total;
    
    }
?>