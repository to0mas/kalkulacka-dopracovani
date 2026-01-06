<?php


session_start();

$cislo1 = $_GET['cislo1'] ?? '';
$cislo2 = $_GET['cislo2'] ?? '';
$operace = $_GET['operace'] ?? '';

$_SESSION['cislo1_get' ] = $cislo1;
$_SESSION['cislo2_get' ] = $cislo2;
$_SESSION['operace_get' ] = $operace;



if(!is_numeric($cislo1)|| !is_numeric($cislo2)){
    $_SESSION['chyba_get'] = "Hodnoty musí být čísla.";
    header("Location: index.php");
    exit;
}

$cislo1 = floatval($cislo1);
$cislo2 = floatval($cislo2);

if($operace == '+'){
   $vysledek= $cislo1 + $cislo2;
}
else if($operace == '-'){
   $vysledek= $cislo1-$cislo2;
}
else if($operace == '*'){
   $vysledek= $cislo1*$cislo2;
}
else if($operace == '/')
{
    
    if($cislo2 == 0){
        $_SESSION['chyba_get'] = "nelze dělit nulou";
        header("Location: index.php");
        exit;
    }
    $vysledek =$cislo1 / $cislo2;

}



?>