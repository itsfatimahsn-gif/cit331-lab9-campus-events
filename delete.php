
<?php

require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/storage.php";

// Only POST requests are allowed.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("Allow: POST");
    exit("405 Method Not Allowed: Use the delete form.");
}

// Validate the event ID.
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: events.php?msg=notfound", true, 303);
    exit;
}

$events = loadEvents();
$updated = [];
$found = false;

foreach ($events as $event) {
    if ((int) $event["id"] === $id) {
        $found = true;
        continue;
    }

    $updated[] = $event;
}

if (!$found) {
    header("Location: events.php?msg=notfound", true, 303);
    exit;
}

if (saveEvents($updated)) {
    header("Location: events.php?msg=deleted", true, 303);
    exit;
}

http_response_code(500);
exit("Could not delete the event. Please try again.");

