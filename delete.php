
<?php

require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/storage.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("Allow: POST");
    exit("405 Method Not Allowed: Use the delete form.");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: events.php?msg=notfound", true, 303);
    exit;
}

$events = loadEvents();
$updated = [];
$found = false;
$posterToDelete = null;

foreach ($events as $event) {

    if ((int) $event["id"] === $id) {
        $found = true;

        if (!empty($event["poster"])) {
            $posterToDelete = basename((string) $event["poster"]);
        }

        continue;
    }

    $updated[] = $event;
}

if (!$found) {
    header("Location: events.php?msg=notfound", true, 303);
    exit;
}

if (saveEvents($updated)) {

    if ($posterToDelete !== null) {
        $posterPath = __DIR__ . "/uploads/" . $posterToDelete;

        if (is_file($posterPath)) {
            unlink($posterPath);
        }
    }

    header("Location: events.php?msg=deleted", true, 303);
    exit;
}

http_response_code(500);
exit("Could not delete the event. Please try again.");
