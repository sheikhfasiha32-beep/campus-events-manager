
<?php
require_once __DIR__ . "/includes/storage.php";

$events = loadEvents();

header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=campus-events.csv");

$output = fopen("php://output", "w");

fputcsv($output, [
    "ID",
    "Title",
    "Category",
    "Date",
    "Location",
    "Seats",
    "Organizer",
    "Email",
    "Description"
]);

foreach ($events as $event) {
    fputcsv($output, [
        $event["id"],
        $event["title"],
        $event["category"],
        $event["date"],
        $event["location"],
        $event["seats"],
        $event["organizer"],
        $event["email"],
        $event["description"]
    ]);
}

fclose($output);
exit;
