<?php
include_once 'includes/autoloader.inc.php';
$title = "Fagsøgning - et fag";
$overskrift = "Fagsøgning - et fag";
include_once 'includes/admHeader.inc.php';
?>
        <div class="row">
            <div class="leftcolumn">
                <div class="card">
                    <?php
                       include 'includes/soegOpgaveTitlerEtFag.inc.php'; 
                    ?>
                    <div class="result">
                        <div id="dataViewerOpgavetekst"> </div>
                    </div>
                </div>
            </div>
            <div class="rightcolumn">
                <div class="card">
                    <div class="result">
                        <div id="dataViewer"> </div>
                        <br>
                    </div>
                    <div class="result">
                        <div id="dataViewerOpgavetekst2"> </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>

