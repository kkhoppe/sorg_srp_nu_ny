<?php
include_once 'includes/autoloader.inc.php';
$title = "Fritekstsøgning";
$overskrift = "Fritekstsøgning";
include_once 'includes/admHeader.inc.php';
?>
        <div class="row">
            <div class="leftcolumn">
                <div class="card">
                    <div class="soegForm">
                        <h2>Fritekst søgning</h2>
                        <form>
                            <input id="soegInput" type="text" name="name" placeholder="Søg ..." id="searchBox" 
                                oninput="soegTitel(this.value,hentSearchData,viewSearchResultTekstSoegningNy);">
                        </form>
                    </div>
                    <div class="result">
                        <div id="dataViewer"> </div>
                        <br>
                    </div>
                    <div class="result">
                        <div id="dataViewerOpgavetekst"> </div>
                    </div>
                    <br>
                </div>
            </div>
            <div class="rightcolumn">
                <div class="card">
                    <div class="result">
                        <div id="dataViewerOpgavetekst2"> </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>

