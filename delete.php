
<?php
require_once __DIR__ . "/includes/storage.php";
require_once __DIR__ . "/includes/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("events.php");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
    redirect("events.php");
}

$events = loadEvents();
$remainingEvents = [];

foreach ($events as $event) {
    if ((int)$event["id"] !== $id) {
        $remainingEvents[] = $event;
    }
}

saveEvents($remainingEvents);

redirect("events.php");
