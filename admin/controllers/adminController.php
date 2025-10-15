<?php
session_start();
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
                        $_SESSION['success'] = "Menu muvafaqqiyatli qo'shildi";
                        header("Location:?acontroller=menu_index");
                        exit();
                    }
                }else{
                    $_SESSION['error'] = "Barcha inputlar to'ldirilishi shart";
                }
            }
            require_once __DIR__ . "/../views/menu/menu_form.php";
        break;
        case "menu_update":
            if (!isset($_GET['id']) || empty($_GET['id'])){
                require_once __DIR__ . "/../views/404.php";
            }
            $id = $_GET['id'];
            $menuItem = getMenuById($id);
            if (!$menuItem){
                require_once __DIR__ . "/../views/404.php";
            }

            if (!empty($_POST)){

                $name = $_POST['name'];
                $position = $_POST['position'];
                $url = $_POST['url'];
                $status = $_POST['status'];

                if (empty($name) || empty($position) || empty($url) || empty($status)){
                    $_SESSION['error'] = "Barcha inputlar to'ldirilishi shart";
                }

                if (menuUpdate($id, $name, $position, $url, $status)){
                    $_SESSION['success'] = "Menu muvafaqqiyatli tahrirlandi";
                    header("Location:?acontroller=menu_index");
                }
            }

            require_once __DIR__ . "/../views/menu/menu_form.php";
        break;
        case "menu_delete":
            if (isset($_GET['id']) && !empty($_GET['id'])){
                $id = $_GET['id'];
                if (deleteMenu($id)){
                    $_SESSION['success'] = "Menu muvafaqqiyatli o'chirildi";
                    header("Location:?acontroller=menu_index");
                }
            }
        break;
    }


}else{
    require_once 'views/index.php';
}

