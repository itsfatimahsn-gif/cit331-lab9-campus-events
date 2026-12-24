
<?php

require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/storage.php";

// Safe HTML output helper, defined locally for this page.
$h = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
};

$categories = ["Workshop", "Talk", "Competition", "Social"];

$old = [
    "title" => "",
    "category" => "",
    "date" => "",
    "place" => "",
    "seats" => "",
    "email" => "",
    "description" => ""
];

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    foreach ($old as $key => $unused) {
        $value = $_POST[$key] ?? "";
        $old[$key] = is_string($value) ? trim($value) : "";
    }

    // Title validation
    $length = function_exists("mb_strlen")
        ? mb_strlen($old["title"])
        : strlen($old["title"]);

    if ($length < 3 || $length > 80) {
        $errors[] = "Title must be between 3 and 80 characters.";
    }

    // Category validation
    if (!in_array($old["category"], $categories, true)) {
        $errors[] = "Please select a valid category.";
    }

    // Date validation
    $date = DateTimeImmutable::createFromFormat("!Y-m-d", $old["date"]);

    if (!$date || $date->format("Y-m-d") !== $old["date"]) {
        $errors[] = "Please enter a valid event date.";
    } elseif ($date < new DateTimeImmutable("today")) {
        $errors[] = "Event date cannot be in the past.";
    }

    // Place validation
    $length = function_exists("mb_strlen")
        ? mb_strlen($old["place"])
        : strlen($old["place"]);

    if ($length < 1 || $length > 60) {
        $errors[] = "Place is required and must be at most 60 characters.";
    }

    // Seats validation
    $seats = filter_var(
        $old["seats"],
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1, "max_range" => 500]]
    );

    if ($seats === false) {
        $errors[] = "Seats must be a whole number from 1 to 500.";
    }

    // Email validation
    if (!filter_var($old["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // Description validation
    $length = function_exists("mb_strlen")
        ? mb_strlen($old["description"])
        : strlen($old["description"]);

    if ($length > 300) {
        $errors[] = "Description must not exceed 300 characters.";
    }

    if (empty($errors)) {

        $events = loadEvents();

        $events[] = [
            "id" => nextId($events),
            "title" => $old["title"],
            "category" => $old["category"],
            "date" => $old["date"],
            "place" => $old["place"],
            "seats" => $seats,
            "email" => $old["email"],
            "description" => $old["description"],
            "poster" => null
        ];

        if (saveEvents($events)) {
            header("Location: events.php?msg=added", true, 303);
            exit;
        }

        $errors[] = "Could not save the event. Please try again.";
    }
}

$pageTitle = "Add Event";

require __DIR__ . "/includes/header.php";

?>

<h2>Add a Campus Event</h2>

<?php if (!empty($errors)): ?>

    <div class="errors">
        <strong>Please correct the following errors:</strong>

        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= $h($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

<?php endif; ?>

<form class="card" method="POST" action="add.php">

    <label for="title">Event Title</label>
    <input
        type="text"
        id="title"
        name="title"
        maxlength="80"
        value="<?= $h($old["title"]) ?>"
    >

    <label for="category">Category</label>
    <select id="category" name="category">
        <option value="">Choose Category</option>

        <?php foreach ($categories as $category): ?>
            <option
                value="<?= $h($category) ?>"
                <?= $old["category"] === $category ? "selected" : "" ?>
            >
                <?= $h($category) ?>
            </option>
        <?php endforeach; ?>

    </select>

    <label for="date">Event Date</label>
    <input
        type="date"
        id="date"
        name="date"
        value="<?= $h($old["date"]) ?>"
    >

    <label for="place">Place</label>
    <input
        type="text"
        id="place"
        name="place"
        maxlength="60"
        value="<?= $h($old["place"]) ?>"
    >

    <label for="seats">Available Seats</label>
    <input
        type="number"
        id="seats"
        name="seats"
        min="1"
        max="500"
        value="<?= $h($old["seats"]) ?>"
    >

    <label for="email">Organiser Email</label>
    <input
        type="email"
        id="email"
        name="email"
        value="<?= $h($old["email"]) ?>"
    >

    <label for="description">Description</label>
    <textarea
        id="description"
        name="description"
        rows="4"
        maxlength="300"
    ><?= $h($old["description"]) ?></textarea>

    <button type="submit">Save Event</button>

</form>

<?php require __DIR__ . "/includes/footer.php"; ?>
