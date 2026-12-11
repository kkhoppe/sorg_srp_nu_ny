<?php
include_once 'autoloader.inc.php';
if (isset($_POST["ind_send"])) {
    //$fag1 = $_POST['opgaveID'];
    $fag1 = $_POST['fag1'];
    $fag2 = $_POST['fag2'];
    $omraade = $_POST['omraade'];
    $skoleaar = $_POST['skoleaar'];
    $opgaveformulering = $_POST['opgaveformulering'];
    include_once 'autoloader.inc.php';
    $SC = new SrpCtr();
    try{
        $SC->opretOpgave($skoleaar,$omraade,$opgaveformulering,$fag1,$fag2); 
        echo "Opgaven blev indsat.<br><br>";
        echo "<button class='knap' onclick='window.location.href = window.location.href;'>Indtast en ny</button>";  //virker ikke i chrome
    }catch (PDOException $e){
        echo "<script>alert('Opgaveformuleringen kunne ikke indsættes.');</script>";
    }

}else{
?>
<h2>Indsæt ny SRP</h2>
<p>I tilfælde af at der skal indsættes en enkeltfags-SRP, sættes Fag1 og Fag2 til det samme fag.</p>
<div class="ramme">
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <table>
            <tr>
            <th><label>Fag 1</label><br><br>
                <?php
                    $SV = new SrpView();
                    $SV->visAlleFagDropdown('fag1');
                ?>
            </th>
            <th><label>Fag 2</label><br><br>
                <?php
                    $SV->visAlleFagDropdown('fag2');
                ?>
            </th>
            </tr>
        </table>
        
        <br>
        <select name="skoleaar" id="skoleaarTextInput" required>
            <option value="">Vælg årstal</option>
        <?php
            for($i=0;$i<15;$i++){
               echo "<option value='". 2024-$i ."'>". 2024-$i."</option>"; 
            }
        ?>
        </select>
        <br><br>
        <label>Område</label>
        <input type="text" name="omraade" id="omraadeTextInput"  required>
        <br><br>
        <label>Opgaveformulering</label>
        <br><br>
        <textarea name="opgaveformulering" rows="4" cols="50" required></textarea>
        <br>
        <input type="submit" name="ind_send" value="Indsend">
        <input type="reset" value="Nulstil">
    </form>
</div>
<?php
}
?>
