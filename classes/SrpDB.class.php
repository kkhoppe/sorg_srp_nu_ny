<?php

class SrpDB extends Dbh
{
    /**
     * Henter de opgaveformuleringer som indeholder et bestemt fag
     * @param int $fagID
     * @return array $data
     */
    
    public function getOpgaveformuleringEfterFag($fagID){
        $sql = "SELECT Opgavetitel, Opgavetekst FROM Opgaveformulering, Opgave_fag, Fag
            WHERE Opgave_fag.fagID = Fag.fagID
            AND Opgave_fag.opgaveID = Opgaveformulering.opgaveID
            AND Fag.fagID = ?";

        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$fagID]);
        $data = $stmt->fetchAll();
        return $data;
    }
    
    public function getAntalFormuleringer(){
        $sql = "SELECT COUNT(*) AS antal FROM `Opgaveformulering`;";
        
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute();
        $data = $stmt->fetchAll();
        return $data;
    }
    
    public function getOpgaveformuleringEfterOpgaveID($opgaveID){
       $sqlx = "SELECT GROUP_CONCAT(Noegleord.noegleTekst) as 'Nøgleord', 
            Opgaveformulering.Opgavetitel, Opgaveformulering.Opgavetekst
            FROM Opgaveformulering, Opgave_fag, Fag, Opgave_noegleOrd, Noegleord
            WHERE Opgaveformulering.opgaveID = Opgave_fag.opgaveID
            AND Opgave_fag.fagID = Fag.fagID
            AND Opgave_noegleOrd.opgaveID = Opgaveformulering.opgaveID
            AND Opgave_noegleOrd.noegleID = Noegleord.nogleordID
            AND Opgaveformulering.opgaveID = ?
            GROUP BY Opgaveformulering.opgaveID;"; 
            
        $sql = "SELECT opgaveID, skoleaar, Opgavetitel, Opgavetekst, Fag1, Fag2, DATE_FORMAT(indsatDato, '%d %m %Y') AS indsatDato 
                FROM `Opgaveformulering` WHERE `opgaveID` = ? ORDER BY `indsatDato` ASC";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$opgaveID]);
        $data = $stmt->fetchAll();
        return $data;
    }
    
    public function getAlleFagID(){
        $sql = "SELECT fagID, FagNavn FROM Fag ORDER BY Fag.FagNavn ASC;";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute();
        $data = $stmt->fetchAll();
        return $data;
    }
    
    public function getAntalForekomsterMedFagID($fagID){
        $sql = "SELECT count(*) AS antal FROM `Opgaveformulering` WHERE Fag1 = ? OR Fag2 = ?;";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$fagID,$fagID]);
        $data = $stmt->fetchAll();
        return $data;
    }
    
    public function getFagNavn($fagID){
        $sql= "SELECT Fag.FagNavn FROM Fag WHERE Fag.fagID = ?;";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$fagID]);
        $data = $stmt->fetchAll();
        return $data;
    }
    
    public function getTitelEfterID($opgaveID){
        $sql= "SELECT Opgavetitel FROM Opgaveformulering WHERE opgaveID = ?;";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$opgaveID]);
        $data = $stmt->fetchAll();
        return $data;
    }
    
    public function getOmraadeEfterToFag($fagID1, $fagID2){
        $sqlx = "SELECT * FROM Opgaveformulering WHERE Fag1 = ? AND Fag2 = ?";
        
        $sqlx2 ="SELECT opgaveID, Opgavetitel, Opgavetekst FROM Opgaveformulering
            WHERE (Opgaveformulering.Fag1 = $fagID1 AND Opgaveformulering.Fag2 = $fagID2)
            OR (Opgaveformulering.Fag2 = $fagID1 AND Opgaveformulering.Fag1 = $fagID2);";
            
        $sql ="SELECT hentFagNavn($fagID1) AS fagNavn1, hentFagNavn($fagID2) AS fagNavn2, opgaveID, Opgavetitel, Opgavetekst FROM Opgaveformulering
            WHERE (Opgaveformulering.Fag1 = $fagID1 AND Opgaveformulering.Fag2 = $fagID2)
            OR (Opgaveformulering.Fag2 = $fagID1 AND Opgaveformulering.Fag1 = $fagID2);";
            
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute();
        $data = $stmt->fetchAll();
        return $data;
    }
    
    //Der søges kun få et fag
    public function getOmraadeEfterEtFag($fagID){
        $sqlx = "SELECT * FROM `Opgaveformulering` WHERE Fag1 = ? OR Fag2 = ?;";
        $sql ="SELECT opgaveID, skoleaar, Opgavetitel, Opgavetekst, hentFagNavn(Fag1) AS fagNavn1, hentFagNavn(Fag2) AS fagNavn2 
            FROM `Opgaveformulering` WHERE Fag1 = ? OR Fag2 = ?
            ORDER BY hentFagNavn(Fag2) ASC;";
        
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$fagID, $fagID]);
        $data = $stmt->fetchAll();
        return $data;
    }
    
    public function getOmraadeEfterToFagOgAar($fagID1, $fagID2, $aar){
        $sql = "SELECT * FROM Opgaveformulering WHERE Fag1 = ? AND Fag2 = ? AND skoleaar > '?'";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$fagID1, $fagID2, $aar]);  //er det rigtigt indsat?
        $data = $stmt->fetchAll();
        return $data;
    }
    
    /*
    public function getOmraadeEfterEtFag($fagID1, $fagID2){
        $sql = "SELECT *  FROM Opgaveformulering WHERE Fag1 = ? OR Fag2 = ?;";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$fagID1, $fagID1]);  //er det rigtigt indsat?
        $data = $stmt->fetchAll();
        return $data;
    }
    */
    public function getOpgaveVedSimpelSoegning($soegeOrd){
        $sql="SELECT opgaveID, Fag1, Fag2 FROM `Opgaveformulering` WHERE `Opgavetekst` LIKE '%".$soegeOrd."%'";
        //SELECT opgaveID FROM `Opgaveformulering` WHERE `Opgavetekst` LIKE '%mars%';
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute();
        $data = $stmt->fetchAll();
        return $data;
    }

    public function searchTitle($name){
        if($name==""){
            $name = "x";
        }
        
        //$sql = "SELECT opgaveID, Opgavetitel FROM Opgaveformulering WHERE Opgavetekst LIKE '%". $name . "%' LIMIT 10;";
        //søger både i opgavetekst og opgavetitel
        $sql = "SELECT opgaveID, Opgavetitel FROM Opgaveformulering 
            WHERE Opgavetekst LIKE '%". $name . "%' 
            OR Opgavetitel LIKE '%". $name . "%';";
            
        $sqlNy = "SELECT opgaveID, hentFagNavn(Fag1) AS fag1, hentFagNavn(Fag2) AS fag2, Opgavetitel FROM Opgaveformulering 
            WHERE Opgavetekst LIKE '%". $name . "%' 
            OR Opgavetitel LIKE '%". $name . "%';";

            
        $stmt = $this->connect()->prepare($sqlNy);
        $stmt->execute();
        $data = $stmt->fetchAll();
        return $data;
    }
    
    public function getDagensIndsatteOpgaver(){
        //$sql='SELECT *  FROM `Opgaveformulering` WHERE `indsatDato` > CURRENT_DATE ORDER BY `indsatDato` ASC;';
        $sql="SELECT opgaveID, Opgavetitel, Opgavetekst, Fag1, Fag2, CONVERT_TZ(indsatDato, '+00:00', '+02:00')
AS indsatDato FROM `Opgaveformulering` WHERE `indsatDato` > CURRENT_DATE ORDER BY `indsatDato` DESC;";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute();
        $data = $stmt->fetchAll();
        return $data;
    }
    
    public function getAntalForekomsterFagkombination($fagID){
    $sql = "SELECT COUNT(Fag2) AS antal, hentFagNavn(Fag2) AS fagNavn
            FROM Opgaveformulering
            WHERE Fag1 = ?
            GROUP BY Fag2
            HAVING COUNT(Fag2) > 0
            ORDER BY Fag2 DESC;";
        
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([$fagID]);
        $data = $stmt->fetchAll();
        return $data;
    }
}