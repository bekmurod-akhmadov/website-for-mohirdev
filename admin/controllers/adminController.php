<?php
require_once __DIR__ . '/../../models/mainModel.php';

if (isset($_GET['acontroller']) && !empty($_GET['acontroller'])){
    $controller = $_GET['acontroller'];
    switch ($controller){
        case "menu_index":
            $menus = getAllMenus();
            require_once __DIR__ . "/../views/menu/menu_index.php";
        break;
        case "menu_create":
            if (!empty($_POST)){
                $name = $_POST['name'];
                $position = $_POST['position'];
                $url = $_POST['url'];
                $status = $_POST['status'];

                if (!empty($name) && !empty($position) && !empty($url) && !empty($status)){
                    if (menuCreate($name,$position,$url,$status)){
                        header("Location:?acontroller=menu_index");
                        exit;
                    }
                }else{
                    $_SESSION['error'] = "Hamma maydonlar to'ldirilishi kerak";
                }
            }
            require_once __DIR__ . "/../views/menu/menu_form.php";
        break;
        case "menu_update":
            if (isset($_GET['id']) && !empty($_GET['id'])){
                $id = $_GET['id'];
                $menuItem = getMenuById($id);
                if (!$menuItem){
                    require_once 'views/404.php';
                }
                if (!empty($_POST)){
                    $name = $_POST['name'];
                    $position = $_POST['position'];
                    $url = $_POST['url'];
                    $status = $_POST['status'];

                    if (!empty($name) && !empty($position) && !empty($url) && !empty($status)){
                        if (menuUpdate($id, $name, $position, $url, $status)){
                            header("Location:?acontroller=menu_index");
                            exit;
                        }
                    }else{
                        $_SESSION['error'] = "Hamma maydonlar to'ldirilishi kerak";
                    }
                }
                require_once __DIR__ . "/../views/menu/menu_form.php";
            }else{
                require_once 'views/404.php';
            }
        break;
        case "menu_delete":

        break;
//        case "menu_view":
//        break;
    }
}else{
    require_once 'views/index.php';
}

