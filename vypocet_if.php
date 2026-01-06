<?php
session_start();


//načtení dat 
$cislo1 = $_POST['cislo1'] ?? '';
$cislo2 = $_POST['cislo2'] ?? '';
$operace = $_POST['operace'] ?? '';


//uložení dat
$_SESSION['cislo1_if' ] = $cislo1;
$_SESSION['cislo2_if' ] = $cislo2;
$_SESSION['operace_if' ] = $operace;


if(!is_numeric($cislo1)|| !is_numeric($cislo2)){
    $_SESSION['chyba_if'] = "Hodnoty musí být čísla.";
    header("Location: index.php");
    exit;
}

$cislo1 = floatval($cislo1);
$cislo2 = floatval($cislo2);

if($operace == '+'){
   $vysledek= $cislo1 + $cislo2;
}
else if($operace == '-'){
   $vysledek= $cislo1-$silo2;
}
else if($operace == '*'){
   $vysledek= $cislo1*$cislo2;
}
else if($operace == '/'){
if($cislo2 == 0){
    $_SESSION['chyba_if'] = "nelze dělit nulou";
}
$vysledek =$cislo1 / $cislo2;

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