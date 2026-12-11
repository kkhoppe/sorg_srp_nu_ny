<!DOCTYPE html>
<html>
    <head>
        <title><?php echo $title; ?></title>
        <?php
            include_once 'includes/autoloader.inc.php';
            $SV = new SrpView();
            $antalFormuleringer = $SV->visAntalFormuleringer();
        ?>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" type="image/x-icon" href="favicon.ico">
        <script src="js/main.js"></script>
        <link rel="stylesheet" href="/css/style.css">
    </head>
    <body id="body">
        <div class="header">
          <h1 onclick="window.location.href = window.location.href;"><?php echo $overskrift;  ?></h1>
        </div>
        <div class="topnav">
          <a href="../soegSrp.php">Fritekstsøgning</a>
          <a href="../soegSrpFag.php">Søg efter to fag</a>
          <a href="../soegSrpEtFag.php">Søg efter et fag</a>
          <a href="../indsaetSrp.php">Indsæt SRP-formulering</a>
          <?php echo "<a style='float:right'>Antal opgaveformuleringer i databasen: $antalFormuleringer </a>";?>
        </div>