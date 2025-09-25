<?php

require_once 'models/mainModel.php';
$menus = getMenus();
$news = getLastNews();
if (!empty($_GET) && !empty($_GET['controller'])){
    $controller = $_GET['controller'];
    switch ($controller){
        case 'news_view':
            if (isset($_GET['id']) && !empty($_GET)){
                $id = $_GET['id'];
                if (!is_numeric($id)){
                    require_once 'views/error.php';
                }
                $newsItem = getNewsById($id);
                if (!updateCount($id)){
                    $_SESSION['error'] = "Update qilishda muammo bo'ldi";
                }
                require_once 'views/view.php';
            }else{
                require_once 'views/error.php';
            }

        break;
        case 'news_category':

        break;

        case 'news_all':

        break;
    }
}else{
    require_once 'views/index.php';
}



