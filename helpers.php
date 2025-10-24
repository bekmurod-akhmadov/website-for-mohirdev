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

// rasmni proyektimizdagi uploads papkasiga save qilish uchun funksiya
function saveImage($table_name, $id, $filename){
    if (!isset($_FILES['image']) && $_FILES['image']['error'] !== 0)
       return false;

    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];

    $file = $_FILES['image'];

    if (!in_array($file['type'] , $allowed_types)){
       return false;
    }

    $folderPath = $_SERVER['DOCUMENT_ROOT'] . "/uploads/{$table_name}/{$id}";
    if (!is_dir($folderPath)){
        mkdir($folderPath , 0777, true);
    }

    $filePath = $folderPath . '/' . $filename;
    if (move_uploaded_file($file['tmp_name'] , $filePath)){
        return true;
    }

    return false;
}

function deleteImage($table_name, $id, $filename){
    $filePath = $_SERVER['DOCUMENT_ROOT'] . "/uploads/{$table_name}/{$id}/{$filename}";
    if (file_exists($filePath)){
        if (unlink($filePath)){
            return true;
        }
    }

    return false;
}

function deleteFolder($table_name, $id)
{
    $filePath = $_SERVER['DOCUMENT_ROOT'] . "/uploads/{$table_name}/{$id}";
    if (file_exists($filePath)){
        if (rmdir($filePath)){
            return true;
        }
    }

    return false;
}

function isCorrectId(){
    if (!isset($_GET['id']) || empty($_GET['id'])){
        return false;
    }
    return $_GET['id'];
}

function getImageName(){
    if (!empty($_FILES)){
        $file = $_FILES['image'];
        $fileArray = explode('.' , $file['name']);
        $fileType = end($fileArray);
        $image = md5($fileArray[0]).'.' . $fileType;

        return $image;
    }

    return  null;
}
