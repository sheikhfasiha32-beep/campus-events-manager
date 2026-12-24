
<?php
declare(strict_types=1);

require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/storage.php";

$events = loadEvents();

$totalEvents = count($events);
$upcomingEvents = 0;
$pastEvents = 0;
$totalSeats = 0;
$categories = [];

$today = new DateTimeImmutable("today");

foreach ($events as $event) {
    $eventDate = new DateTimeImmutable($event["date"]);

    if ($eventDate >= $today) {
        $upcomingEvents++;
    } else {
        $pastEvents++;
    }

    $totalSeats += (int) $event["seats"];
    $categories[] = $event["category"];
}

$totalCategories = count(array_unique($categories));

$pageTitle = "Home";
require __DIR__ . "/includes/header.php";
?>

<h2>Campus Events Dashboard</h2>

<div class="card">
    <h3>Event Statistics</h3>

    <p>Total Events: <strong><?= $totalEvents ?></strong></p>
    <p>Upcoming Events: <strong><?= $upcomingEvents ?></strong></p>
    <p>Past Events: <strong><?= $pastEvents ?></strong></p>
    <p>Total Seats: <strong><?= $totalSeats ?></strong></p>
    <p>Categories: <strong><?= $totalCategories ?></strong></p>
</div>

<h2>Welcome</h2>

<div class="card">
    <p>Welcome to Campus Events Manager.</p>
    <p>This application helps manage university events using PHP, arrays, JSON storage and file handling.</p>

    <a href="events.php">View All Events</a>
    |
    <a href="arrays.php">Explore PHP Arrays</a>
    |
    <a href="add.php">Add New Event</a>
</div>

<h2>Upcoming Events</h2>

<?php foreach ($events as $event): ?>
    <?php if (new DateTimeImmutable($event["date"]) >= $today): ?>
        <div class="card">
            <h3><?= e($event["title"]) ?></h3>
            <p>Category: <?= e($event["category"]) ?></p>
            <p>Date: <?= e(formatDate($event["date"])) ?></p>
            <p>Location: <?= e($event["location"]) ?></p>
            <p>Seats: <?= (int) $event["seats"] ?></p>
        </div>
    <?php endif; ?>
<?php endforeach; ?>

<?php require __DIR__ . "/includes/footer.php"; ?>
