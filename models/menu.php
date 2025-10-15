<?php

function getMenus(){
    global $pdo;
    $sql = "select * from menu where status=" . STATUS_ACTIVE;
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllMenus()
{
    global $pdo;
    $sql = "SELECT * FROM menu";
    $pre = $pdo->prepare($sql);
    try {
        $pre->execute();
        return $pre->fetchAll(PDO::FETCH_ASSOC);

    }catch (PDOException $e){
        dd($e->getMessage());
    }
}

function menuCreate($name,$position,$url,$status){
    global $pdo;
    $sql = "INSERT INTO `menu` (`name` , `position` , `url` , `status`) VALUES (:name,:position , :url, :status)";
    $pre = $pdo->prepare($sql);
    $pre->bindParam(":name" , $name , PDO::PARAM_STR);
    $pre->bindParam(":position" , $position , PDO::PARAM_INT);
    $pre->bindParam(":url" , $url , PDO::PARAM_STR);
    $pre->bindParam(":status" , $status , PDO::PARAM_INT);
    try {
       return $pre->execute();

    }catch (PDOException $e){
        dd($e->getMessage());
    }
}

function menuUpdate($id, $name, $position, $url, $status) {
    global $pdo;

    $sql = "UPDATE `menu` 
            SET `name` = :name, 
                `position` = :position, 
                `url` = :url, 
                `status` = :status
            WHERE `id` = :id";

    $pre = $pdo->prepare($sql);

    // Parametrlarni bog‘laymiz
    $pre->bindParam(":id", $id, PDO::PARAM_INT);
    $pre->bindParam(":name", $name, PDO::PARAM_STR);
    $pre->bindParam(":position", $position, PDO::PARAM_INT);
    $pre->bindParam(":url", $url, PDO::PARAM_STR);
    $pre->bindParam(":status", $status, PDO::PARAM_INT);

    try {
        return $pre->execute();
    } catch (PDOException $e) {
        die("Xatolik: " . $e->getMessage());
    }
}


function getMenuById($id){
    global $pdo;
    $sql = "SELECT 
                *
            FROM menu 
            where id = :id";
    $pre = $pdo->prepare($sql);
    $pre->bindParam(':id' , $id, PDO::PARAM_INT);

    try {
        $pre->execute();
        return $pre->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        die("Xatolik: " . $e->getMessage());
    }
}

function deleteMenu($id){
    global $pdo;
    $sql = "DELETE FROM menu
            where id = :id";
    $pre = $pdo->prepare($sql);
    $pre->bindParam(':id' , $id, PDO::PARAM_INT);
    try {
        return $pre->execute();

    } catch (PDOException $e) {
        die("Xatolik: " . $e->getMessage());
    }

}


