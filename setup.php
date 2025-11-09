<?php
/*
Project: Task Manager
Description: A simple PHP + MySQL + Bootstrap project following standard structure and development practices.
Author: Mehdi Fathollahi
Date: 2025-11-08
*/

// setup.php: Run this file once to create all folders and initial empty files for the project

$folders = [
    'public',
    'public/assets',
    'public/assets/css',
    'public/assets/js',
    'src',
    'src/config',
    'src/models',
    'src/controllers'
];

foreach ($folders as $folder) {
    if(!is_dir($folder)) mkdir($folder, 0777, true);
}

$files = [
    'public/index.php',
    'public/add_task.php',
    'public/delete_task.php',
    'src/config/database.php',
    'src/models/Task.php',
    'src/controllers/TaskController.php',
    '.gitignore',
    'README.md'
];

foreach ($files as $file) {
    if(!file_exists($file)) file_put_contents($file, "<?php\n\n// placeholder\n");
}

echo "Project folders and files created successfully!";
