<?php
class LogFil{
    public static function gemTilLog($data){
        $filNavn = "fejlLog.txt";
        $myfile = fopen($filNavn, "a") or die("Unable to open file!");
        $txt = $data."\n";
        fwrite($myfile, $txt);
        fclose($myfile);
        // 

    }

    public static function gemTilLogUdvidet($data,$filNavn){
        $myfile = fopen($filNavn, "a") or die("Unable to open file!");
        $dato = date("Y/m/d h:i:s");
        $file = __FILE__;
        $line = __LINE__;
        $function = __FUNCTION__;
        $txt = $dato. ", ". $file . ", ". $line . ", ". $function . ", " . $data."\n";
        fwrite($myfile, $txt);
        fclose($myfile);
    }

    public static function gemTilLogMorgenfravaer($data){
        $myfile = fopen("morgenmadLog", "a") or die("Unable to open file!");
        $dato = date("Y/m/d h:i:s");
        $txt = $dato. " " . $data ."\n";
        fwrite($myfile, $txt);
        fclose($myfile);
    }
}
?>