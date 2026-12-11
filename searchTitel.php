<?php
    include 'includes/autoloader.inc.php';
    
    $name = $_POST['name'];
    
    $SD = new SrpDB();
    
    $data = $SD->searchTitle($name);
    //LogFil::gemTilLog("u");
    echo json_encode($data);
?>