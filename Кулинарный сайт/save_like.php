<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);


header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');


$input = json_decode(file_get_contents('php://input'), true);


file_put_contents('debug.txt', print_r($input, true), FILE_APPEND);

$recipeId = $input['recipeId'] ?? null;
$liked = $input['liked'] ?? null;


if ($recipeId === null || $liked === null) {
    echo json_encode(['error' => 'Нет данных']);
    exit;
}


$filename = 'likes.json';


$likes = [];
if (file_exists($filename)) {
    $likesData = file_get_contents($filename);
    $likes = json_decode($likesData, true) ?? [];
}


if ($liked) {
    $likes[$recipeId] = true;
} else {
    unset($likes[$recipeId]);
}

// Сохраняем
file_put_contents($filename, json_encode($likes, JSON_PRETTY_PRINT));

// Ответ
echo json_encode([
    'success' => true,
    'message' => 'Лайк сохранен',
    'recipeId' => $recipeId,
    'liked' => $liked
]);
?>