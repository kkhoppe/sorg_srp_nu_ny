<?php
    include 'autoloader.inc.php';
    
    $opgaveID = $_POST['opgaveID'];
    $SD = new SrpDB();
    $data = $SD->getOpgaveformuleringEfterOpgaveID($opgaveID);
    //LogFil::gemTilLog($data[0]['Opgavetitel']);
    echo json_decode($data);
?>