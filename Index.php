<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = htmlspecialchars($_POST['nombre']);
    $apellido = htmlspecialchars($_POST['apellido']);
    $monto = $_POST['Monto'];

    echo "<h2>Bienvenido, $nombre $apellido</h2>";

    echo "<p>Monto ingresado: Q$monto</p>";

    // Validación de descuentos
    if ($monto > 300 && $monto < 500) {
        $descuento = $monto * 0.42;
        $mensaje = "Descuento del 42% aplicado";
    } elseif ($monto > 80 && $monto < 200) {
        $descuento = $monto * 0.25;
        $mensaje = "Descuento del 25% aplicado";
    } elseif ($monto > 30) {
        $descuento = $monto * 0.10;
        $mensaje = "Descuento del 10% aplicado";
    } else {
        $descuento = 0;
        $mensaje = "No aplica descuento";
    }

    $total = $monto - $descuento;

    echo "<p>$mensaje</p>";
    echo "<p>Descuento: Q$descuento</p>";
    echo "<p><strong>Total a pagar: Q$total</strong></p>";

} else {
    echo "Acceso no permitido";
}
?>


<?php
$pizzas = [
    ["nombre" => "Pepperoni", "precio" => 45, "imagen" => "../Visual2/img/img3.jpg.png"],
    ["nombre" => "Queso", "precio" => 40, "imagen" => "../Visual2/img/img2.jpg.png"],
    ["nombre" => "Hawaiana", "precio" => 50, "imagen" => "../Visual2/img/img1.png"]
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pizzería</title>
    <link rel="stylesheet" href="../Visual2/style.css">
</head>
<body>

<h1>Nuestras Pizzas</h1>

<div class="contenedor">
    <?php foreach($pizzas as $pizza): ?>
        <div class="card">
            <img src="<?php echo $pizza['imagen']; ?>" alt="">
            <h2><?php echo $pizza['nombre']; ?></h2>
            <p>Q<?php echo $pizza['precio']; ?></p>
            <button>Ordenar</button>
        </div>
    <?php endforeach; ?>
</div>
<!-- Formulario de datos -->
<form id="Formulario" action="welcome.php" method="post">

    <label for="nombre">Nombre :</label>
    <input type="text" id="nombre" name="nombre" placeholder="Ingrese su nombre" ><br><br>

    <label for="apellido">Apellido :</label>
    <input type="text" id="apellido" name="apellido">

    <label for="email">Correo electronico :</label>
    <input type="email" id="email" name="email" ><br><br>

    <label for="password">Contraseña :</label>
    <input type="password" id="password" name="password"><br><br>

    <input type="submit" value="Enviar">


</form>
</div>

<?php
if (empty($_POST['nombre']) || empty($_POST['apellido'])) {
    echo "<script>alert('Por favor, complete todos los campos');</script>";
} else {
    echo "<script>alert('Bienvenido, " . $_POST['nombre'] . " " . $_POST['apellido'] . "');</script>";
}

// Verificar si se envió el monto
if (isset($_POST['Monto'])) {
    $monto = $_POST['Monto'];

    echo "Sí hay monto a cobrar <br>";

    // Validar si el monto es mayor o igual a 30
    if ($monto >= 30) {
        $descuento = $monto * 0.10;
        $total = $monto - $descuento;

        echo "El monto original es: $" . $monto . "<br>";
        echo "Descuento (10%): $" . $descuento . "<br>";
        echo "Total a pagar con descuento: $" . $total;
    } else {
        echo "No aplica descuento del 10%";
    }
}
?>
<script src = "../Visual2/script.js/script.js"></script>


</body>
</html>