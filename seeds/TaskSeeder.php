<?php
require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/models/Task.php';

use Models\Task;

$taskModel = new Task($pdo);

$sampleTasks = [
    ['title' => 'Buy groceries', 'description' => 'Milk, Bread, Eggs, Cheese'],
    ['title' => 'Finish project', 'description' => 'Complete the PHP Task Manager project'],
    ['title' => 'Workout', 'description' => '30 minutes cardio and strength training'],
];

foreach ($sampleTasks as $task) {
    $taskModel->addTask($task['title'], $task['description']);
    echo "Inserted task: " . $task['title'] . "\n";
}

echo "Seeding completed!\n";
