<?php
//Christian Javier Rosales Palacios Rosales RP241102

//Funcion: calcularPromedioNotas
function calcularPromedioNotas($notas) {

    //verifica si el arreglo esta vacio
    if (empty($notas)) {
        return 0;
    }

    $suma = 0;

    //Lo que hace es recorrer el arreglo de notas y sumar cada nota a la variable $suma
    foreach ($notas as $nota) {
        $suma += $nota;
    }
    //Calcula el promedio dividiendo la suma total de las notas entre la cantidad de notas, y redondea el resultado a 2 decimales
    return round($suma / count($notas), 2);
}

//Recibe las notas enviadas desde el formulario a través del método POST y las almacena en un arreglo llamado $notas
$notas = [
    $_POST['nota1'],
    $_POST['nota2'],
    $_POST['nota3'],
    $_POST['nota4']
];

//Llama a la función calcularPromedioNotas pasando el arreglo de notas y almacena el resultado en la variable $resultado
$resultado = calcularPromedioNotas($notas);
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
        Promedio: <?php echo $resultado; ?>
    </div>

    <a href="promedio.html" class="boton">Volver</a>
    <a href="../menu.html" class="boton">Menu Principal</a>

</div>

</body>
</html>