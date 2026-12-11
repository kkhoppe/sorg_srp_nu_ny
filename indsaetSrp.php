<?php

//skal stå i starten af alle tilhørende sider
include 'includes/autoloader.inc.php';
$title = "Indsæt SRP-formulering";
$overskrift = "Indsæt SRP-formulering";
include 'includes/admHeader.inc.php';
?>
        <div class="row">
            <div class="leftcolumn">
                <div class="card">
                    <?php
                        include 'includes/indsaetOpgaveForm.inc.php';
                    ?>
                </div>
            </div>
            <div class="rightcolumn">
                <div class="card">
                  <h2>Dagens registrede SRP'ere</h2>
                    <?php
                    include 'includes/visDagensIndsatteOpgaver.inc.php';
                    ?>
                    <br><br>
                </div>

            </div>
        </div>
    </body>
</html>

