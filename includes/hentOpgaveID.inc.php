<?php
    include 'autoloader.inc.php';
    
    $opgaveID = $_POST['opgaveID'];
    $SD = new SrpDB();
    $data = $SD->getOpgaveformuleringEfterOpgaveID($opgaveID);
    //LogFil::gemTilLog($data[0]['Opgavetitel']);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_THROW_ON_ERROR);
?>