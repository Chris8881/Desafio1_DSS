<?php
//Christian Javier Rosales Palacios Rosales RP241102

//funcion: contarVocales
//descripción: Esta función cuenta las vocales en un texto dado

function contarVocales($texto) {

    //convierte el texto a minusculas
    $texto = strtolower($texto);
    $contador = 0;

    //recore cada caracter del texto y verifica si es una vocal y si es asi el contador incrementa
    for ($i = 0; $i < strlen($texto); $i++) {

        //aqui se verifica si el caracter es una vocal
        if (
            $texto[$i] == 'a' ||
            $texto[$i] == 'e' ||
            $texto[$i] == 'i' ||
            $texto[$i] == 'o' ||
            $texto[$i] == 'u'
        ) {
            $contador++;
        }
    }

    //retorna el total de las vocales
    return $contador;
}

//se obtiene el texto enviado desde el formulario
$texto = $_POST['texto'];

//se ejecuta la funcion
$resultado = contarVocales($texto);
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
        Total de vocales: <?php echo $resultado; ?>
    </div>

    <a href="vocales.html" class="boton">Volver</a>
    <a href="../menu.html" class="boton">Menu Principal</a>

</div>

</body>
</html>