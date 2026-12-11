<?php
class SrpView extends SrpDB{
    
    public function visAntalFormuleringer(){
       $data = $this->getAntalFormuleringer();
       
       if (count($data) > 0) {
            return $data[0]['antal'];
        }else{
            return 0;
        } 
    }
    
    private function visOpgaveValgForm($data,$fagNavn1,$fagNavn2){
        if (count($data) > 0) {
            echo "<table>";
            echo "<tr><th>Fag1</th><th>Fag2</th><th>Område</th></tr>";
            foreach ($data as $d) {
                echo "<tr>";
                echo "<td>". $d['fagNavn1'] ."</td><td>". $d['fagNavn2'] ."</td><td onclick=fetchOpgaveFormulering('".$d['opgaveID']."')>". $d['Opgavetitel'] ."</td>";
                echo "</tr>";
            }
            echo "</table>";
        }else{
            echo "Ingen opgaver med disse fag.";
        }
    }
    
    //ved visning af opgaveformuleringer med kun et fag
    private function visOpgaveValgFormEtFag($data,$fagNavn){
        if (count($data) > 0) {
            echo "<table>";
            echo "<tr><th>Fag1</th><th>Fag2</th><th>Område</th></tr>";
            foreach ($data as $d) {
                echo "<tr>";
                echo "<td>$fagNavn1</td><td> $fagNavn2</td><td onclick=fetchOpgaveFormulering('".$d['opgaveID']."')>". $d['Opgavetitel'] ."</td>";
                echo "</tr>";
            }
            echo "</table>";
        }else{
            echo "Ingen opgaver med dette fag.";
        }
    }
    
    private function visOpgaveValgFormMedRetur($data,$fagNavn1,$fagNavn2){
        if (count($data) > 0) {
            //echo "<form method='post' action='".$_SERVER['PHP_SELF']."'>";
            $retur = "<table>";
            $retur .= "<tr><th>Fag1</th><th>Fag2</th><th>Titel</th></tr>";
            foreach ($data as $d) {
                $retur.= "<tr>";
                //echo "<td>$fagNavn1</td><td> $fagNavn2</td><td>". $d['Opgavetitel'] ."</td>";//<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<
                //Under udbygning!!!!!!!!!!!
                $retur .= "<td>$fagNavn1</td><td> $fagNavn2</td><td onclick=fetchOpgaveFormulering(".$d['opgaveID'].")>". $d['Opgavetitel'] ."</td>";
                //echo "<td><input type='radio' name='opgaveID' value='".$d['opgaveID']."'></td>";
                $retur .= "</tr>";
            }
            $retur .= "</table>";
            echo "<script>visResultOpgaveformuleringer('yyy');</script>";
            //echo "<input type='submit' value='Send' name='opg_send'>";
            //echo "</form>";
        }else{
            return "Ingen opgaver med dette fag.";
        }
    }
    
    public function getFagNavnTekst($fagID){
        $data = $this->getFagNavn($fagID);
        if(count($data) >0){
            return $data[0]['FagNavn'];
        }else{
            return "";
        }
    }
    
    public function getTitelTekst($opgaveID){
        $data = $this->getTitelEfterID($opgaveID);
        if(count($data) >0){
            return $data[0]['Opgavetitel'];
        }else{
            return "";
        }
    }
    
    public function visOpgaveformuleringFagID($fagID1,$fagID2){
        //Hent fagenes navne fra DB først
        $data1 = $this->getFagNavn($fagID1);
        $data2 = $this->getFagNavn($fagID2);
        $fagNavn1 = $data1[0]['FagNavn'];
        $fagNavn2 = $data2[0]['FagNavn'];
        $data = $this->getOmraadeEfterToFag($fagID1, $fagID2);
        $this->visOpgaveValgForm($data, $fagNavn1, $fagNavn2);
        //$this->visOpgaveValgFormMedRetur($data, $fagNavn1, $fagNavn2);
    }
    /*
    public function visOpgaveformuleringEtFagID($fagID1){
        //Hent fagenes navne fra DB først
        $data1 = $this->getFagNavn($fagID1);
        $data2 = $this->getFagNavn($fagID2);
        $fagNavn1 = $data1[0]['FagNavn'];
        $fagNavn2 = $data2[0]['FagNavn'];
        $data = $this->getOmraadeEfterEtFag($fagID1);
        $this->visOpgaveValgForm($data, $fagNavn1, $fagNavn1);
    }
    */
    
    
    public function visOpgaveformuleringEtFagID($fagID){
        $data = $this->getFagNavn($fagID);
        $fagNavn = $data[0]['FagNavn'];
        $data = $this->getOmraadeEfterEtFag($fagID);
        $this->visOpgaveValgForm($data, $fagNavn, "");
    }
    
    
    public function visOpgaveformuleringEfterOpgaveID($opgaveID){ //<<<<<<<<<<<<<<<<
        $data = $this->getOpgaveformuleringEfterOpgaveID($opgaveID);
        if (count($data) > 0) {
            echo "<h2>Vis opgaveformulering</h2>";
            echo "<table>";
            
            foreach ($data as $d) {
                $fagID1 = $d['Fag1'];
                $fagID2 = $d['Fag2'];
                $skoleaar = $d['skoleaar'];
                $fag1 = $this->getFagNavn($fagID1);
                $fag2 = $this->getFagNavn($fagID2);
                $fagNavn1 = $fag1[0]['FagNavn'];
                $fagNavn2 = $fag2[0]['FagNavn'];
                echo "<tr><td>Eksamensår: $skoleaar </td><td>Indsat i databasen:". $d['indsatDato']."</td></tr>"; 
                echo "<tr><td>$fagNavn1, $fagNavn2<td></tr>";
                echo "<tr><td colspan='2'>Området: ". $d['Opgavetitel'] ."</td></tr>";
                echo "<tr><td colspan='2'></td></tr>";
                echo "<tr><td colspan='2'>". nl2br($d['Opgavetekst'])."</td></tr>"; //laver new line om til <br>
            }
            echo "</table>";
        }else{
            echo "Ingen opgaver med dette fag.";
        }
    }
    
    public function visAlleFagDropdown($fagNavn){
        $data = $this->getAlleFagID();
        if (count($data) > 0) {
            echo "<select name = '$fagNavn' required>";
            echo '<option value="" disabled selected hidden>Vælg fag</option>';
            foreach ($data as $d) {
                $data2 = $this->getAntalForekomsterMedFagID($d['fagID']);
                $antal = $data2[0]['antal'];
                echo "<option value = '".$d['fagID']."'>".$d['FagNavn']." (".$antal.") </option>";  //////////// vis også antal opgaver med dette fag
            }
            echo "</select>";
        }else{
            echo "Ingen opgaver.";
        }
    }
    
    public function visOpgaveVedSimpelSoegning($soegeOrd){
        $data = $this->getOpgaveVedSimpelSoegning($soegeOrd);
        if (count($data) > 0) {
            echo "<form method='post' action='".$_SERVER['PHP_SELF']."'>";
            echo "<table>";
            echo "<tr><th>Fag1</th><th>Fag2</th><th>Titel</th><th>Vælg</th></tr>";
            foreach ($data as $d) {
                echo "<tr>";
                //echo "<td>$fagNavn1</td><td> $fagNavn2</td><td>". $d['Opgavetitel'] ."</td>
                echo "<td>".$this->getFagNavnTekst($d['Fag1'])."</td><td>".$this->getFagNavnTekst($d['Fag2'])."</td><td>".$this->getTitelTekst($d['opgaveID'])."</td>
                    <td><input type='radio' name='opgaveID' value='".$d['opgaveID']."'></td>";
                echo "</tr>";
            }
            echo "</table>";
            echo "<input type='submit' value='Send' name='opg_send'>";
            echo "</form>";
        }else{
            echo "Ingen opgaver med dette fag.";
        }
        
        
    }
    
    public function visDagensIndsatteOpgaver(){
        $data = $this->getDagensIndsatteOpgaver();
        if (count($data) > 0) {
            echo "<table>";
            echo "<tr><th>Fag1</th><th>Fag2</th><th>Område</th><th>Dato</th><th>Slet</th></tr>";
            foreach ($data as $d) {
                $fagID1 = $d['Fag1'];
                $fagID2 = $d['Fag2'];
                $fag1 = $this->getFagNavn($fagID1);
                $fag2 = $this->getFagNavn($fagID2);
                $fagNavn1 = $fag1[0]['FagNavn'];
                $fagNavn2 = $fag2[0]['FagNavn'];
                echo "<tr>";
                echo "<td>$fagNavn1</td><td> $fagNavn2</td><td>". $d['Opgavetitel'] ."</td>
                    <td>". $d['indsatDato'] ."</td><td><button onclick='sletOpgave(`".$d['opgaveID']."`);';>Slet</button></td></tr>";
            }
            echo "</table>";
        }else{
            echo "Ingen opgaver er indtastet i dag.";
        }
        
    }
}