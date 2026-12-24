
<?php

require_once __DIR__ . "/includes/storage.php";

$events = loadEvents();

// Prepare CSV download.
$filename = "campus-events-" . date("Y-m-d") . ".csv";

header("Content-Type: text/csv; charset=UTF-8");
header('Content-Disposition: attachment; filename="' . $filename . '"');
header("Pragma: no-cache");
header("Expires: 0");

$output = fopen("php://output", "w");

// UTF-8 BOM helps spreadsheet applications display characters correctly.
fwrite($output, "\xEF\xBB\xBF");

fputcsv($output, [
    "ID",
    "Title",
    "Category",
    "Date",
    "Place",
    "Seats",
    "Email",
    "Description"
]);

foreach ($events as $event) {
    fputcsv($output, [
        $event["id"] ?? "",
        $event["title"] ?? "",
        $event["category"] ?? "",
        $event["date"] ?? "",
        $event["place"] ?? "",
        $event["seats"] ?? "",
        $event["email"] ?? "",
        $event["description"] ?? ""
    ]);
}

fclose($output);
exit;

