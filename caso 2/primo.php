<?php
//Christian Javier Rosales Palacios Rosales RP241102

//Funcion: esNumeroPrimo
//descripción: Esta función verifica si un número es primo o no.
function esNumeroPrimo($numero) {

    //Los numeros menores o iguales a 1 no son primos
    if ($numero <= 1) {
        return false;
    }
    //Se verifica si el numero tiene divisores
    for ($i = 2; $i < $numero; $i++) {

        //si el residuo es 0, tiene divisor y no es primo
        if ($numero % $i == 0) {
            return false;
        }
    }

    //si no tiene divisores, es primo
    return true;
}

//se obtiene el numero enviado desde el formulario
$numero = $_POST['numero'];

//se ejecuta la funcion
$resultado = esNumeroPrimo($numero);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Resultado</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="contenedor">

    <h2>Resultado</h2>

    <div class="resultado">
        <?php
        if ($resultado) {
            echo "Es número primo";
        } else {
            echo "No es número primo";
        }
        ?>
    </div>

    <a href="numprimo.html" class="boton">Volver</a>
    <a href="../menu.html" class="boton">Menu Principal</a>

</div>

</body>
</html>