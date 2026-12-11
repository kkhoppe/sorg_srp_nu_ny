<?php
class SrpCtr extends Dbh{
    public function opretOpgave($skoleaar,$Opgavetitel,$Opgavetekst,$Fag1,$Fag2){
        $sql = "INSERT INTO `Opgaveformulering` (`opgaveID`, `skoleaar`, `Opgavetitel`, `Opgavetekst`, `Fag1`, `Fag2`, `indsatDato`) 
            VALUES (NULL, ?, ?, ?, ?, ?, current_timestamp());";
        $stmt = $this->connect()->prepare($sql);
        try {
            $stmt->execute([$skoleaar,$Opgavetitel,$Opgavetekst,$Fag1,$Fag2]);
        } catch (PDOException $e){
            throw new Exception("Opgaven kunne ikke oprettes");
        }
    }
    
    public function sletOpgave($opgaveID){
        $sql = "DELETE FROM Opgaveformulering WHERE opgaveID = ?";
        
        $stmt = $this->connect()->prepare($sql);
        try {
            $stmt->execute([$opgaveID]);
            echo "1";
        } catch (PDOException $e){
            throw new Exception("Opgaven kunne ikke slettes.");
            echo "0";
        }
    }
}