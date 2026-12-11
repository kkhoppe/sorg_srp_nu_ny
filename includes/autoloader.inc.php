<?php

    spl_autoload_register('autoloader');

    function autoloader($className){
        $url = $_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
        if(strpos($url, 'includes')!==false){
            $path = '../classes/';
        }else{
            $path = 'classes/';
        }
        $extension = ".class.php";
        $fullPath = $path . $className . $extension;
        include_once $fullPath;

    }
    
    function autoloaderGml($className){
        $path = "classes/";
        $extension = ".class.php";
        $fullPath = $path . $className . $extension;
        //echo $fullPath;
/*
        if(!file_exists($fullPath)){
            return false;
        }
*/      
        
        //echo $fulPath;
        include_once $fullPath;

    }