<?php

function getLastNews() {
    global $pdo;

    $sql = "
        SELECT
            news.id,
            c.name as category_name,
            news.category_id as category_id,
            news.title,
            news.seen_count,
            news.create_at,
            news.description,
            news.image
        FROM news 
        left join category as c on news.category_id = c.id and c.status = " . STATUS_ACTIVE ."
        WHERE news.status = " . STATUS_ACTIVE . " 
        ORDER BY news.create_at DESC 
        LIMIT 3
    ";
    $pr = $pdo->prepare($sql);
    $pr->execute();

    return $pr->fetchAll(PDO::FETCH_ASSOC);
}

