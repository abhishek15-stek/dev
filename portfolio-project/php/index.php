<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Fetch projects from the database
$projects = fetchProjects();

// Function to fetch projects from the database
function fetchProjects() {
    $db = new Database();
    return $db->query("SELECT * FROM projects");
}

// Render the HTML for the projects
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/main.css">
    <title>Portfolio Projects</title>
</head>
<body>
    <header>
        <h1>My Portfolio Projects</h1>
    </header>
    <main>
        <section id="projects">
            <?php foreach ($projects as $project): ?>
                <div class="project">
                    <h2><?php echo htmlspecialchars($project['title']); ?></h2>
                    <p><?php echo htmlspecialchars($project['description']); ?></p>
                </div>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>