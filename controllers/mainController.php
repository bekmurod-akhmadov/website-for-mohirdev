<?php

require_once 'models/mainModel.php';
$menus = getMenus();
if (!empty($_GET) && !empty($_GET['controller'])){
    $controller = $_GET['controller'];
    switch ($controller){
        case 'news_view' :
                require_once 'views/view.php';
        break;
        case 'category':
//            require_once 'categ'
        break;
    }
}else{
    $news = getLastNews();

    require_once 'views/index.php';
}


