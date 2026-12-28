<?php

$resultado = '-';
if(!empty($_GET)){
    if($_GET["operacao"] == 'somar'){
        $resultado = $_GET["numero1"] + $_GET["numero2"];
    } elseif ($_GET["operacao"] == 'subtrair') {
        $resultado = $_GET["numero1"] - $_GET["numero2"];
    } elseif ($_GET["operacao"] == 'multiplicar') {
        $resultado = $_GET["numero1"] * $_GET["numero2"];
    } elseif ($_GET["operacao"] == 'dividir') {
        $resultado = $_GET["numero1"] / $_GET["numero2"];
    }elseif ($_GET["operacao"] == 'elevar') {
        $resultado = $_GET["numero1"] ** $_GET["numero2"];
    }
}
?>

<div id="resultado">
    Resultado: <?php echo $resultado; ?> 
</div>