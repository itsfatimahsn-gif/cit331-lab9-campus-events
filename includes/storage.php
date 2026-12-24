
<?php

const DATA_FILE = __DIR__ . "/../data/events.json";

/**
 * Read all events from the JSON file.
 */
function loadEvents(): array
{
    if (!is_file(DATA_FILE)) {
        return [];
    }

    $json = file_get_contents(DATA_FILE);

    if ($json === false || trim($json) === "") {
        return [];
    }

    try {
        $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $error) {
        return [];
    }

    return is_array($data) ? $data : [];
}

/**
 * Save events to the JSON file.
 */
function saveEvents(array $events): bool
{
    $json = json_encode(
        array_values($events),
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    if ($json === false) {
        return false;
    }

    return file_put_contents(DATA_FILE, $json . PHP_EOL, LOCK_EX) !== false;
}

/**
 * Get the next available event ID.
 */
function nextId(array $events): int
{
    if (empty($events)) {
        return 1;
    }

    return max(array_column($events, "id")) + 1;
}

/**
 * Find an event using its ID.
 */
function findEvent(array $events, int $id): ?array
{
    foreach ($events as $event) {
        if ((int) $event["id"] === $id) {
            return $event;
        }
    }

    return null;
}
