
<?php

require __DIR__ . "/includes/functions.php";
require __DIR__ . "/includes/storage.php";

$pageTitle = "Storage Test";

$before = loadEvents();
$id = nextId($before);

$test = $before;

$test[] = [
    "id" => $id,
    "title" => "Temporary",
    "category" => "Talk",
    "date" => "2030-01-01",
    "place" => "Nowhere",
    "seats" => 1,
    "email" => "t@example.edu",
    "description" => "Test event",
    "poster" => null
];

$savedOk = saveEvents($test);
$during = loadEvents();

$restoreOk = saveEvents($before);
$after = loadEvents();

require __DIR__ . "/includes/header.php";
?>

<h2>Storage Test</h2>

<table>
    <tr>
        <th>Step</th>
        <th>Result</th>
    </tr>

    <tr>
        <td>Events before</td>
        <td><?= count($before) ?></td>
    </tr>

    <tr>
        <td>Next ID</td>
        <td><?= $id ?></td>
    </tr>

    <tr>
        <td>Saved with temporary event</td>
        <td><?= $savedOk ? "Yes" : "NO" ?></td>
    </tr>

    <tr>
        <td>Events during test</td>
        <td><?= count($during) ?></td>
    </tr>

    <tr>
        <td>Temporary event found</td>
        <td><?= findEvent($during, $id) !== null ? "Yes" : "NO" ?></td>
    </tr>

    <tr>
        <td>Restored original events</td>
        <td><?= $restoreOk ? "Yes" : "NO" ?></td>
    </tr>

    <tr>
        <td>Events after restoring</td>
        <td><?= count($after) ?></td>
    </tr>
</table>

<?php require __DIR__ . "/includes/footer.php"; ?>
