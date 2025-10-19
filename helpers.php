<?php

function dd($arr,$die = false){
    if ($die){
        echo "<pre>";
        print_r($arr);die();
    }else{
        echo "<pre>";
        print_r($arr);
        echo "</pre>";
    }
}

function getImage($table_name, $id, $filename) {

    if (empty($filename)) {
        return 'assets/images/default.jpg';
    }

    $filePath = $_SERVER['DOCUMENT_ROOT'] . "/uploads/{$table_name}/{$id}/{$filename}";
    if (file_exists($filePath)) {
        return "/uploads/{$table_name}/{$id}/{$filename}";
    }

    return 'assets/images/default.jpg';
}

function isCorrectId(){
    if (!isset($_GET['id']) || empty($_GET['id'])){
        return false;
    }
    return $_GET['id'];
}
