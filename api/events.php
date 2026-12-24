
<?php

require_once __DIR__ . "/../includes/storage.php";

header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store");

function sendJson($data, int $status = 200): void
{
    http_response_code($status);
    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    header("Allow: GET");
    sendJson(["error" => "Method not allowed"], 405);
}

$events = loadEvents();

// Return one event by ID.
if (isset($_GET["id"])) {

    $id = filter_var($_GET["id"], FILTER_VALIDATE_INT);

    $event = $id === false ? null : findEvent($events, $id);

    if ($event === null) {
        sendJson(["error" => "Event not found"], 404);
    }

    sendJson($event);
}

// Optional category and date filters.
$category = isset($_GET["category"]) && is_string($_GET["category"])
    ? $_GET["category"] : "";

$when = isset($_GET["when"]) && is_string($_GET["when"])
    ? $_GET["when"] : "all";

$today = date("Y-m-d");

$list = array_filter(
    $events,
    function ($event) use ($category, $when, $today) {

        if ($category !== "" && $event["category"] !== $category) {
            return false;
        }

        if ($when === "upcoming" && $event["date"] < $today) {
            return false;
        }

        return true;
    }
);

$list = array_values($list);

usort($list, function ($a, $b) {
    return strcmp($a["date"], $b["date"]);
});

sendJson([
    "count" => count($list),
    "events" => $list
]);
