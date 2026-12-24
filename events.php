
<?php

require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/storage.php";

$events = loadEvents();
$today = date("Y-m-d");

$categories = ["Workshop", "Talk", "Competition", "Social"];

$q = isset($_GET["q"]) && is_string($_GET["q"])
    ? trim($_GET["q"]) : "";

$category = isset($_GET["category"]) && is_string($_GET["category"])
    ? $_GET["category"] : "";

$when = isset($_GET["when"]) && is_string($_GET["when"])
    ? $_GET["when"] : "all";

if (!in_array($category, $categories, true)) {
    $category = "";
}

if (!in_array($when, ["all", "upcoming", "past"], true)) {
    $when = "all";
}

$shown = [];

foreach ($events as $event) {

    if ($category !== "" && $event["category"] !== $category) {
        continue;
    }

    if ($when === "upcoming" && $event["date"] < $today) {
        continue;
    }

    if ($when === "past" && $event["date"] >= $today) {
        continue;
    }

    $searchText = $event["title"] . " " . $event["place"];

    if ($q !== "" && stripos($searchText, $q) === false) {
        continue;
    }

    $shown[] = $event;
}

usort($shown, function ($a, $b) {
    return strcmp($a["date"], $b["date"]);
});

$upcoming = 0;
$totalSeats = 0;
$categoryCounts = [];

foreach ($events as $event) {

    if ($event["date"] >= $today) {
        $upcoming++;
    }

    $totalSeats += (int) $event["seats"];

    $categoryCounts[$event["category"]] =
        ($categoryCounts[$event["category"]] ?? 0) + 1;
}

$messages = [
    "added" => "The event was added successfully.",
    "deleted" => "The event was deleted successfully.",
    "notfound" => "The requested event was not found."
];

$messageKey = $_GET["msg"] ?? "";
$flash = is_string($messageKey)
    ? ($messages[$messageKey] ?? "")
    : "";

$pageTitle = "Campus Events";

require __DIR__ . "/includes/header.php";

?>

<h2>Campus Events</h2>

<?php if ($flash !== ""): ?>
    <div class="flash">
        <?= htmlspecialchars($flash, ENT_QUOTES, "UTF-8") ?>
    </div>
<?php endif; ?>

<div class="stats">

    <div class="stat">
        <strong><?= count($events) ?></strong>
        Total Events
    </div>

    <div class="stat">
        <strong><?= $upcoming ?></strong>
        Upcoming Events
    </div>

    <div class="stat">
        <strong><?= $totalSeats ?></strong>
        Total Seats
    </div>

    <div class="stat">
        <strong><?= count($categoryCounts) ?></strong>
        Categories
    </div>

</div>

<div class="card">

    <h3>Search and Filter Events</h3>

    <form method="GET" action="events.php" class="toolbar">

        <div>
            <label for="q">Search by title or place</label>
            <input
                type="text"
                id="q"
                name="q"
                placeholder="Enter search word"
                value="<?= htmlspecialchars($q, ENT_QUOTES, "UTF-8") ?>"
            >
        </div>

        <div>
            <label for="category">Select Category</label>

            <select name="category" id="category">
                <option value="">All Categories</option>

                <?php foreach ($categories as $cat): ?>
                    <option
                        value="<?= htmlspecialchars($cat, ENT_QUOTES, "UTF-8") ?>"
                        <?= $category === $cat ? "selected" : "" ?>
                    >
                        <?= htmlspecialchars($cat, ENT_QUOTES, "UTF-8") ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div>
            <label for="when">Event Date</label>

            <select name="when" id="when">
                <option value="all" <?= $when === "all" ? "selected" : "" ?>>
                    All Events
                </option>

                <option value="upcoming" <?= $when === "upcoming" ? "selected" : "" ?>>
                    Upcoming
                </option>

                <option value="past" <?= $when === "past" ? "selected" : "" ?>>
                    Past
                </option>
            </select>
        </div>

        <div>
            <button type="submit">Search / Filter</button>
        </div>

    </form>

</div>

<p>
    Showing <?= count($shown) ?> of <?= count($events) ?> events.
    <a href="events.php">Clear Filters</a> |
    <a href="add.php">Add New Event</a> |
    <a href="export.php">Export CSV</a>
</p>

<h3>All Events</h3>

<table>

    <thead>
        <tr>
            <th>Poster</th>
            <th>Event Title</th>
            <th>Category</th>
            <th>Date</th>
            <th>Place</th>
            <th>Seats</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

        <?php if (count($shown) > 0): ?>

            <?php foreach ($shown as $event): ?>

                <tr class="<?= $event["date"] < $today ? "past" : "" ?>">

                    <td>
                        <?php if (!empty($event["poster"])): ?>
                            <img
                                src="uploads/<?= htmlspecialchars(basename($event["poster"]), ENT_QUOTES, "UTF-8") ?>"
                                alt="Event poster"
                                class="thumb"
                            >
                        <?php else: ?>
                            No poster
                        <?php endif; ?>
                    </td>

                    <td>
                        <strong>
                            <?= htmlspecialchars($event["title"], ENT_QUOTES, "UTF-8") ?>
                        </strong>
                        <br>
                        <small>
                            <?= htmlspecialchars($event["description"], ENT_QUOTES, "UTF-8") ?>
                        </small>
                    </td>

                    <td>
                        <span class="tag">
                            <?= htmlspecialchars($event["category"], ENT_QUOTES, "UTF-8") ?>
                        </span>
                    </td>

                    <td>
                        <?= date("d M Y", strtotime($event["date"])) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($event["place"], ENT_QUOTES, "UTF-8") ?>
                    </td>

                    <td><?= (int) $event["seats"] ?></td>

                    <td>
                        <form
                            method="POST"
                            action="delete.php"
                            onsubmit="return confirm('Are you sure you want to delete this event?');"
                        >
                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int) $event["id"] ?>"
                            >
                            <button type="submit">Delete</button>
                        </form>
                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="7">No events found. Try different filters.</td>
            </tr>

        <?php endif; ?>

    </tbody>

</table>

<?php require __DIR__ . "/includes/footer.php"; ?>
