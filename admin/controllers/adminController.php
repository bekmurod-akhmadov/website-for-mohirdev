<?php
session_start();
require_once __DIR__ . '/../../models/mainModel.php';

if (isset($_GET['acontroller']) && !empty($_GET['acontroller'])){
    $controller = $_GET['acontroller'];
    switch ($controller){
        // menu CRUD start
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
        // menu CRUD end
        // news CRUD start
        case 'news_index':
            $news = getAllNews();
            require_once __DIR__ . "/../views/news/news_index.php";
        break;
        case "news_create":
            $categories = getCategories();
            if (!empty($_POST)){
                $title = $_POST['title'];
                $category_id = $_POST['category_id'];
                $description = $_POST['description'];
                $body = $_POST['body'];
                $status = $_POST['status'];
                if (!empty($title) && !empty($category_id) && !empty($body) && !empty($status) && !empty($description)){
                    if (newsCreate($title ,$description ,$category_id, $body, $status)){
                        $_SESSION['success'] = "Yangilik muvafaqqiyatli yaratildi!";
                        header("Location:?acontroller=news_index");
                        exit();
                    }
                }else{
                    $_SESSION['error'] = "Barcha maydonlar to'ldirilishi shart!";
                }
            }
            require_once __DIR__ . "/../views/news/news_form.php";
        break;
        case "news_update":
            $categories = getCategories();
            if (!isset($_GET['id']) || empty($_GET['id'])){
                require_once __DIR__ . "/../views/404.php";
            }
            $id = $_GET['id'];
            $newsItem = getNewsById($id);
            if (!$newsItem){
                require_once __DIR__ . "/../views/404.php";
            }

            if (!empty($_POST)){
                $title = $_POST['title'];
                $category_id = $_POST['category_id'];
                $description = $_POST['description'];
                $body = $_POST['body'];
                $status = $_POST['status'];
                if (!empty($title) && !empty($category_id) && !empty($body) && !empty($status) && !empty($description)){
                    if (newsUpdate($id,$title ,$description ,$category_id, $body, $status)){
                        $_SESSION['success'] = "Yangilik muvafaqqiyatli tahrirlandi!";
                        header("Location:?acontroller=news_index");
                        exit();
                    }
                }else{
                    $_SESSION['error'] = "Barcha maydonlar to'ldirilishi shart!";
                }
            }

            require_once __DIR__ . "/../views/news/news_form.php";
        break;
        case "news_delete":
            $id = isCorrectId();
            if (!$id){
                require_once __DIR__ . "/../views/404.php";
            }
            if (deleteNews($id)){
                $_SESSION['success'] = "Yangilik muvafaqqiyatli o'chirildi!";
                header("Location:?acontroller=news_index");
                exit();
            }
        break;

    }


}else{
    require_once 'views/index.php';
}

