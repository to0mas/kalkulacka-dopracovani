<?php
session_start();

$cislo1 = $_POST['cislo1'] ?? '';
$cislo2 = $_POST['cislo2'] ?? '';
$operace = $_POST['operace'] ?? '';

$_SESSION['cislo1_switch' ] = $cislo1;
$_SESSION['cislo2_switch' ] = $cislo2;
$_SESSION['operace_switch' ] = $operace;

if(!is_numeric($cislo1)|| !is_numeric($cislo2)){
    $_SESSION['chyba_switch'] = "Hodnoty musí být čísla.";
    header("Location: index.php");
    exit;
}

$cislo1 = floatval($cislo1);
$cislo2 = floatval($cislo2);

switch($operace){
    case '+':
        $vysledek= $cislo1 + $cislo2;
        break;
    case '-':
        $vysledek = $cislo1 - $cislo2;
        break;
    case '*':
        $vysledek = $cislo1 * $cislo2;
        break;       
    case '/':
        $vysledek  = $cislo1 / $cislo2;
        if($cislo2 ==0){
            $_SESSION['chyba_switch'] =  "nelze dělit nulou";
            header("Location: index.php");
            exit;
        }    
        break;

}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1>Výsledek: <?= $vysledek ?></h1>
</body>
</html>