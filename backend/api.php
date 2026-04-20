<?php
// api.php - максимально простой обработчик
require_once 'db.php';

$pdo = getConnection();

// Получаем действие из POST или GET
$action = $_POST['action'] ?? $_GET['action'] ?? '';

// ========== ADD ==========
if ($action === 'add') {
    $text = $_POST['text'] ?? '';
    
    if ($text !== '') {
        $stmt = $pdo->prepare("INSERT INTO notes (note_body) VALUES (?)");
        $stmt->execute([$text]);
    }
    

    header('Location: ../frontend/index.php');
}

// ========== TOGGLE ==========
elseif ($action === 'toggle') {
    $id = $_POST['id'] ?? 0;
    
    $stmt = $pdo->prepare("UPDATE notes SET note_status = NOT note_status WHERE note_id = ?");
    $stmt->execute([$id]);
    
    header('Location: ../frontend/index.php');
}

// ========== DELETE ==========
elseif ($action === 'delete') {
    $id = $_POST['id'] ?? 0;
    
    $stmt = $pdo->prepare("DELETE FROM notes WHERE note_id = ?");
    $stmt->execute([$id]);
    
    header('Location: ../frontend/index.php');
}
// ========== НОВОЕ: ГЕНЕРАЦИЯ ЗАДАЧИ ==========
elseif ($action === 'generate') {
 
    $generatedText = generateRandomTask();  
    
    if ($generatedText !== '') {
        $stmt = $pdo->prepare("INSERT INTO notes (note_body) VALUES (?)");
        $stmt->execute([$generatedText]);
    }
    
    header('Location: ../frontend/index.php');
}

// ========== Если действие не распознано ==========
else {
    header('Location: ../frontend/index.php');
}

function generateRandomTask(): string {
    $tasks = [
        "Купить продукты",
        "Позвонить маме",
        "Сделать зарядку",
        "Почитать книгу",
        "Выучить PHP",
        "Помыть посуду",
        "Полить цветы",
        "Сходить на прогулку",
        "Убраться в комнате",
        "Написать план на неделю",
        "Выпить стакан воды",
        "Сделать доброе дело",
        "Посмотреть полезное видео",
        "Написать кому-то приятное сообщение",
        "Помедитировать 5 минут"
    ];
    return $tasks[array_rand($tasks)];
}
?>