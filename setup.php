<?php
echo "Starting project setup...\n";

// فولدرهای پایه
$folders = [
    'public',
    'src',
    'src/config',
    'src/models',
    'src/controllers',
    'migrations',
    'seeds',
    'assets',
    'assets/css',
    'assets/js'
];

foreach ($folders as $folder) {
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
        echo "Folder created: $folder\n";
    } else {
        echo "Folder already exists: $folder\n";
    }
}

// فایل database.php پایه
$dbFile = 'src/config/database.php';
if (!file_exists($dbFile)) {
    $dbContent = <<<PHP
<?php
\$host = 'localhost';
\$db   = 'task_manager_db';
\$user = 'root';
\$pass = '';
\$charset = 'utf8mb4';

\$dsn = "mysql:host=\$host;dbname=\$db;charset=\$charset";
\$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    \$pdo = new PDO(\$dsn, \$user, \$pass, \$options);
} catch (\PDOException \$e) {
    die("Database connection failed: " . \$e->getMessage());
}
PHP;
    file_put_contents($dbFile, $dbContent);
    echo "File created: $dbFile\n";
} else {
    echo "File already exists: $dbFile\n";
}

// فایل index.php پایه
$indexFile = 'public/index.php';
if (!file_exists($indexFile)) {
    $indexContent = <<<PHP
<?php
echo "Hello Task Manager!";
PHP;
    file_put_contents($indexFile, $indexContent);
    echo "File created: $indexFile\n";
} else {
    echo "File already exists: $indexFile\n";
}

// ایجاد فایل .gitignore
$gitignoreFile = '.gitignore';
if (!file_exists($gitignoreFile)) {
    $gitignoreContent = <<<TXT
/vendor/
/node_modules/
/.env
*.log
TXT;
    file_put_contents($gitignoreFile, $gitignoreContent);
    echo "File created: $gitignoreFile\n";
} else {
    echo "File already exists: $gitignoreFile\n";
}

echo "Project setup completed!\n";
