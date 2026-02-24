<?php
//Christian Javier Rosales Palacios Rosales RP241102

//funcion: calcularSalarioNeto
//descripción: Esta función calcula el salario neto a partir del salario base, aplicando las deducciones correspondientes (ISSS, AFP y un extra si el salario base es mayor a 1000).
function calcularSalarioNeto($salarioBase) {

    //calculo del descuento ISSS (3%)
    $isss = $salarioBase * 0.03;

    //calculo del descuento AFP (7.5%)
    $afp = $salarioBase * 0.075;

    //inicializa la variable de descuento extra en 0
    $extra = 0;
    
    //si el salario es mayor a 1000 se aplica un descuento adicional del 10%
    if ($salarioBase > 1000) {
        $extra = $salarioBase * 0.10;
    }
    
    //retorna los valores en un arreglo
    return [
        "isss" => $isss,
        "afp" => $afp,
        "extra" => $extra,
        "neto" => $salarioBase - ($isss + $afp + $extra)
    ];
}
//se obtiene el salario enviado desde el formulario
$salario = $_POST['salario'];

//se ejecuta la funcion
$resultado = calcularSalarioNeto($salario);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Resultado</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="contenedor">

    <h2>Desglose del Salario</h2>

    <div class="resultado">
        <p>Salario Base: $<?php echo number_format($salario,2); ?></p>
        <p>ISSS (3%): $<?php echo number_format($resultado['isss'],2); ?></p>
        <p>AFP (7.5%): $<?php echo number_format($resultado['afp'],2); ?></p>
        <p>Extra (10% si aplica): $<?php echo number_format($resultado['extra'],2); ?></p>

        <hr>

        <p><strong>Salario Neto: $<?php echo number_format($resultado['neto'],2); ?></strong></p>
    </div>

    <a href="salario.html" class="boton">Volver</a>
    <a href="../menu.html" class="boton">Menu Principal</a>

</div>

</body>
</html>