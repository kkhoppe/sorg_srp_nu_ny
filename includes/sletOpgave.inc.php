<?php
    include 'autoloader.inc.php';
    
    $opgaveID = $_POST['opgaveID'];
    
    $SC = new SrpCtr();
    $data = $SC->sletOpgave($opgaveID);
    //LogFil::gemTilLog($data[0]['Opgavetitel']);
    //echo json_encode($data);
    echo $data;
?>