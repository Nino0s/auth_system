<?php
if (php_sapi_name() !== 'cli') {
    die("This tool can only be run via the command line terminal.\n");
}

require 'vendor/autoload.php';

$action = $argv[1] ?? null;
$name   = $argv[2] ?? null;

if (!$action) {
    echo "Available Commands:\n";
    echo "  php make.php make:controller [Name]\n";
    echo "  php make.php make:migration [name]\n";
    echo "  php make.php migrate\n";
    exit(1);
}

switch ($action) {
    case 'make:controller':
        if (!$name) die("Error: Please specify a controller name.\n");
        createController($name);
        break;
    case 'make:migration':
        if (!$name) die("Error: Please specify a migration name.\n");
        createMigration($name);
        break;
    case 'migrate':
        runMigrations();
        break;
    default:
        echo "Unknown command: $action\n";
        break;
}

function createController($name) {
    $filename = "app/{$name}.php";
    if (file_exists($filename)) {
        die("Error: Controller already exists at $filename\n");
    }
    
    $template = "<?php\n\nclass {$name} {\n    public function index() {\n        // Your logic goes here\n    }\n}\n";
    
    file_put_contents($filename, $template);
    echo "Successfully generated Controller at: $filename\n";
}

function createMigration($name) {
    $timestamp = date('Y_m_d_His');
    $filename = "database/migration_{$timestamp}_{$name}.sql";
    $template = "-- New Migration: " . ucfirst($name) . "\n\n";
    
    file_put_contents($filename, $template);
    echo "Successfully generated Migration script at: $filename\n";
}

function runMigrations() {
    // Load .env variables dynamically
    if (file_exists('.env')) {
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
        $dotenv->load();
    } else {
        die("Error: .env file missing. Cannot migrate.\n");
    }

    $host = $_ENV['DB_HOST'] ?? 'localhost';
    $db   = $_ENV['DB_NAME'] ?? 'user_db';
    $user = $_ENV['DB_USER'] ?? 'root';
    $pass = $_ENV['DB_PASS'] ?? '';

    echo "Running migrations into database '{$db}'...\n";

    // Scan the database directory for SQL files
    $files = glob("database/*.sql");
    sort($files); // Run them in chronological order

    try {
        // Connect directly to MySQL server
        $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        foreach ($files as $file) {
            echo "Migrating: " . basename($file) . "\n";
            $sql = file_get_contents($file);
            
            // Execute the raw SQL structural strings
            $pdo->exec($sql);
        }
        echo "✨ All migrations executed successfully!\n";
    } catch (PDOException $e) {
        die("Migration failed: " . $e->getMessage() . "\n");
    }
}