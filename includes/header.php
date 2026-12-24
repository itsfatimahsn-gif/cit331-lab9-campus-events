
<?php
$pageTitle = $pageTitle ?? "Campus Events";
$currentPage = basename($_SERVER["PHP_SELF"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, "UTF-8") ?> | Campus Events Manager</title>
    <link rel="stylesheet" href="/CIT331/cit331-lab9-campus-events/css/style.css">
</head>
<body>

<header class="site-header">
    <h1>Campus Events Manager</h1>

    <nav>
        <a href="events.php">Events</a>
        <a href="add.php">Add Event</a>
        <a href="export.php">Export CSV</a>
    </nav>
</header>

<main class="page">
