<?php
include_once 'autoloader.inc.php';
if (isset($_POST["send"])) {
    $fag1 = $_POST['fag1'];
    $SV = new SrpView();
    $SV->visOpgaveformuleringEtFagID($fag1);

}else if (isset($_POST["opg_send"])){
    $opgaveID = $_POST["opgaveID"];
    $SV = new SrpView();
    $SV->visOpgaveformuleringEfterOpgaveID($opgaveID);
}else{
?>
<h2>Søg opgaver</h2>
<div class="ramme">
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <div id="flex-container">
            <div>
                <?php
                    $SV = new SrpView();
                    $SV->visAlleFagDropdown('fag1');
                ?>
            </div>
            <div> 
                <input type="submit" name="send" value="Søg">
            </div>
        </div>
    </form>
</div>

<?php
}
?>