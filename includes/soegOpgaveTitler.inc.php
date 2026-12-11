<?php
include_once 'autoloader.inc.php';
if (isset($_POST["send"])) {
    //$fag1 = $_POST['fag1'];
    if(!isset($_POST['fag2'])){
        echo "<script>alert('Der skal vælges to fag! Fag 2 er ikke valgt.');</script>";
        $fag2 = 33;
    }else{
        $fag2 = $_POST['fag2'];
    }
    if(!isset($_POST['fag1'])){
        echo "<script>alert('Der skal vælges to fag. Fag 1 er ikke valgt.');</script>";
        $fag1 = 33;
    }else{
        $fag1 = $_POST['fag1'];
    }
    
    $SV = new SrpView();
    $SV->visOpgaveformuleringFagID($fag1,$fag2);

}else if (isset($_POST["opg_send"])){ //<<<<<<<<<<<<<<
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
                <?php
                    $SV->visAlleFagDropdown('fag2');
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