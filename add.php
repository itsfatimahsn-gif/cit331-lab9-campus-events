
<?php

require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/storage.php";

const UPLOAD_DIR = __DIR__ . "/uploads/";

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
$poster = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    foreach ($old as $key => $unused) {
        $value = $_POST[$key] ?? "";
        $old[$key] = is_string($value) ? trim($value) : "";
    }

    $length = function_exists("mb_strlen")
        ? mb_strlen($old["title"]) : strlen($old["title"]);

    if ($length < 3 || $length > 80) {
        $errors[] = "Title must be between 3 and 80 characters.";
    }

    if (!in_array($old["category"], $categories, true)) {
        $errors[] = "Please select a valid category.";
    }

    $date = DateTimeImmutable::createFromFormat("!Y-m-d", $old["date"]);

    if (!$date || $date->format("Y-m-d") !== $old["date"]) {
        $errors[] = "Please enter a valid event date.";
    } elseif ($date < new DateTimeImmutable("today")) {
        $errors[] = "Event date cannot be in the past.";
    }

    $length = function_exists("mb_strlen")
        ? mb_strlen($old["place"]) : strlen($old["place"]);

    if ($length < 1 || $length > 60) {
        $errors[] = "Place is required and must be at most 60 characters.";
    }

    $seats = filter_var(
        $old["seats"],
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1, "max_range" => 500]]
    );

    if ($seats === false) {
        $errors[] = "Seats must be a whole number from 1 to 500.";
    }

    if (!filter_var($old["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    $length = function_exists("mb_strlen")
        ? mb_strlen($old["description"]) : strlen($old["description"]);

    if ($length > 300) {
        $errors[] = "Description must not exceed 300 characters.";
    }

    // Validate the optional poster upload.
    $file = $_FILES["poster"] ?? null;

    if ($file !== null && $file["error"] !== UPLOAD_ERR_NO_FILE) {

        if ($file["error"] !== UPLOAD_ERR_OK) {
            $errors[] = "The poster could not be uploaded (error code " . (int) $file["error"] . ").";

        } elseif ($file["size"] > 1000000) {
            $errors[] = "The poster must be smaller than 1 MB.";

        } else {

            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file["tmp_name"]);

            $allowed = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];

            if (!isset($allowed[$mime]) || getimagesize($file["tmp_name"]) === false) {
                $errors[] = "The poster must be a real JPG, PNG or WEBP image.";
            } else {
                $poster = bin2hex(random_bytes(8)) . "." . $allowed[$mime];
            }
        }
    }

    // Move the poster only after all validation has passed.
    if (
        count($errors) === 0 &&
        $poster !== null &&
        !move_uploaded_file($file["tmp_name"], UPLOAD_DIR . $poster)
    ) {
        $errors[] = "The poster could not be saved on the server.";
        $poster = null;
    }

    if (count($errors) === 0) {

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
            "poster" => $poster
        ];

        if (saveEvents($events)) {
            header("Location: events.php?msg=added", true, 303);
            exit;
        }

        // Remove the uploaded file if saving the event failed.
        if ($poster !== null) {
            @unlink(UPLOAD_DIR . $poster);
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

<form class="card" method="POST" action="add.php" enctype="multipart/form-data">

    <label for="title">Event Title</label>
    <input type="text" id="title" name="title" maxlength="80"
           value="<?= $h($old["title"]) ?>">

    <label for="category">Category</label>
    <select id="category" name="category">
        <option value="">Choose Category</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= $h($category) ?>"
                <?= $old["category"] === $category ? "selected" : "" ?>>
                <?= $h($category) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="date">Event Date</label>
    <input type="date" id="date" name="date"
           value="<?= $h($old["date"]) ?>">

    <label for="place">Place</label>
    <input type="text" id="place" name="place" maxlength="60"
           value="<?= $h($old["place"]) ?>">

    <label for="seats">Available Seats</label>
    <input type="number" id="seats" name="seats" min="1" max="500"
           value="<?= $h($old["seats"]) ?>">

    <label for="email">Organiser Email</label>
    <input type="email" id="email" name="email"
           value="<?= $h($old["email"]) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4" maxlength="300"><?= $h($old["description"]) ?></textarea>

    <label for="poster">Poster image (optional, JPG, PNG or WEBP, up to 1 MB)</label>
    <input
        id="poster"
        name="poster"
        type="file"
        accept="image/jpeg,image/png,image/webp"
    >

    <button type="submit">Save Event</button>

</form>

<?php require __DIR__ . "/includes/footer.php"; ?>
