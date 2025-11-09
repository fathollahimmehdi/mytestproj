<?php
namespace Controllers;

require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../config/database.php';

use Models\Task;

class TaskController {
    private $taskModel;

    public function __construct($pdo) {
        $this->taskModel = new Task($pdo);
    }

    // گرفتن همه تسک‌ها
    public function index() {
        return $this->taskModel->getAllTasks();
    }

    // اضافه کردن تسک جدید
    public function add($title, $description) {
        return $this->taskModel->addTask($title, $description);
    }

    // حذف تسک
    public function delete($id) {
        return $this->taskModel->deleteTask($id);
    }
}
