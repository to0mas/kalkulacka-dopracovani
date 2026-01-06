<?php
session_start();
$cislo1_if=$_SESSION['cislo1_if'] ??'';
$cislo2_if=$_SESSION['cislo2_if'] ??'';
$operace_if=$_SESSION['operace_if'] ??'';

$cislo1_switch=$_SESSION['cislo1_switch'] ??'';
$cislo2_switch=$_SESSION['cislo2_switch'] ??'';
$operace_switch=$_SESSION['operace_switch'] ??'';

$cislo1_POST=$_SESSION['cislo1_POST'] ??'';
$cislo2_POST=$_SESSION['cislo2_POST'] ??'';
$operace_POST=$_SESSION['operace_POST'] ??'';

$cislo1_GET=$_SESSION['cislo1_GET'] ??'';
$cislo2_GET=$_SESSION['cislo2_GET'] ??'';
$operace_GET=$_SESSION['operace_GET'] ??'';

$chyba_if=$_SESSION['chyba_switch'] ??'';
unset($_SESSION['chyba_if']);
unset($_SESSION['chyba_switch']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulačka a větvení</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Kalkulačka - ukázky větvení a předávání dat</h1>
    <section id="elseif">
        <h2>
            Větvení pomocí IF/ELSE (předávání přes SESION)
        </h2>
   <div class="kalkulacka-1">


   <?php if($chyba_if): ?>
        <p class="chyba"><?= $chyba_if ?></p>
        <?php endif; ?>
        <form action="vypocet_if.php" method="post">
            <input type="text" name="cislo1" placeholder="Číslo 1" value="<?= htmlspecialchars($cislo1_if) ?>">
            <input type="text" name="cislo2" placeholder="Číslo 2" value="<?= htmlspecialchars($cislo2_if) ?>">
            <div class="operace">
                <label><input type="radio" name="operace" value="+" <?= $operace_if=="+"?"checkend":"" ?>>Sčítání</label>
                <label><input type="radio" name="operace" value="-" <?= $operace_if=="-"?"checkend":"" ?>>Odčítání</label>
                <label><input type="radio" name="operace" value="*" <?= $operace_if=="*"?"checkend":"" ?>>Násobení</label>
                <label><input type="radio" name="operace" value="/" <?= $operace_if=="/"?"checkend":"" ?>>Dělení</label>
            </div>
            <button type="submit">Vypočítat (IF/ELSE)</button>
        </form>

   </div>
   
        </section>



  
<div id="elseif">
<section >
  <h2>Větvení pomocí SWITCH (předávání přes SESSION)</h2>
  <form action="vypocet_switch.php" method="post">
    <input type="text" name="cislo1" placeholder="Číslo 1" value=""><br>
    <input type="text" name="cislo2" placeholder="Číslo 2" value="">
    <div class="operace">
      <label><input type="radio" name="operace" value="+">Sčítání</label>
      <label><input type="radio" name="operace" value="-">Odčítání</label>
      <label><input type="radio" name="operace" value="*">Násobení</label>
      <label><input type="radio" name="operace" value="/">Dělení</label>
    </div>
    <button type="submit">Vypočítat (SWITCH)</button>
  </form>
</section>
</div>


<section>
    <h2>post větvení</h2>

    <form action="vypocet_post.php" method="post">
        <input type="text" name="cislo1" placeholder="Číslo 1" value="<?= htmlspecialchars($cislo1_POST) ?>">
        <input type="text" name="cislo2" placeholder="Číslo 2" value="<?= htmlspecialchars($cislo2_POST) ?>">
        <div class="operace">
            <label><input type="radio" name="operace" value="+" <?= $operace_POST=="+"?"checkend":"" ?>>Sčítání</label>
            <label><input type="radio" name="operace" value="-" <?= $operace_POST=="-"?"checkend":"" ?>>Odčítání</label>
            <label><input type="radio" name="operace" value="*" <?= $operace_POST=="*"?"checkend":"" ?>>Násobení</label>
            <label><input type="radio" name="operace" value="/" <?= $operace_POST=="/"?"checkend":"" ?>>Dělení</label>
        </div>
        <button type="submit">Vypočítat (POST)</button>
</section>


</body>
</html>