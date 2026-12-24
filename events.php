<?php
declare(strict_types=1);

require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/storage.php";

$events = loadEvents();

$when = $_GET["when"] ?? "all";
$category = trim($_GET["category"] ?? "");
$search = trim($_GET["q"] ?? "");

$categories = array_unique(array_column($events, "category"));

$filteredEvents = array_filter($events, function ($event) use ($when, $category, $search) {
    $today = new DateTimeImmutable("today");
    $eventDate = new DateTimeImmutable($event["date"]);

    if ($when === "upcoming" && $eventDate < $today) return false;
    if ($when === "past" && $eventDate >= $today) return false;
    if ($category !== "" && $event["category"] !== $category) return false;

    if ($search !== "") {
        $text = $event["title"] . " " . $event["description"] . " " . $event["location"];
        if (stripos($text, $search) === false) return false;
    }

    return true;
});

$totalEvents = count($events);
$upcoming = 0;
$past = 0;
$totalSeats = 0;

foreach ($events as $event) {
    if (new DateTimeImmutable($event["date"]) >= new DateTimeImmutable("today")) {
        $upcoming++;
    } else {
        $past++;
    }

    $totalSeats += (int)$event["seats"];
}

$pageTitle = "Events";
require __DIR__ . "/includes/header.php";
?>

<h2>Campus Events</h2>

<p>
    <a class="btn" href="export.php">Export Events CSV</a>
    <a class="btn" href="add.php">Add New Event</a>
</p>

<div class="card">
    <p>Total Events: <strong><?= $totalEvents ?></strong></p>
    <p>Upcoming Events: <strong><?= $upcoming ?></strong></p>
    <p>Past Events: <strong><?= $past ?></strong></p>
    <p>Total Seats: <strong><?= $totalSeats ?></strong></p>
</div>

<h3>Search and Filter Events</h3>

<form method="GET">
    <input type="text" name="q"
           placeholder="Search events..."
           value="<?= e($search) ?>">

    <select name="category">
        <option value="">All Categories</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat) ?>" <?= $category === $cat ? "selected" : "" ?>>
                <?= e($cat) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="when">
        <option value="all" <?= $when === "all" ? "selected" : "" ?>>All Events</option>
        <option value="upcoming" <?= $when === "upcoming" ? "selected" : "" ?>>Upcoming</option>
        <option value="past" <?= $when === "past" ? "selected" : "" ?>>Past</option>
    </select>

    <button type="submit">Apply Filters</button>
    <a href="events.php">Reset</a>
</form>

<h3>Events List (<?= count($filteredEvents) ?> results)</h3>

<?php if ($filteredEvents === []): ?>
    <p>No events found.</p>
<?php else: ?>

<table>
    <tr>
        <th>Title</th>
        <th>Category</th>
        <th>Date</th>
        <th>Location</th>
        <th>Seats</th>
        <th>Action</th>
    </tr>

    <?php foreach ($filteredEvents as $event): ?>
        <tr>
            <td><?= e($event["title"]) ?></td>
            <td><?= e($event["category"]) ?></td>
            <td><?= e(formatDate($event["date"])) ?></td>
            <td><?= e($event["location"]) ?></td>
            <td><?= (int)$event["seats"] ?></td>
            <td>
                <form method="POST" action="delete.php"
                      onsubmit="return confirm('Are you sure you want to delete this event?');">
                    <input type="hidden" name="id" value="<?= (int)$event["id"] ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php endif; ?>

<?php require __DIR__ . "/includes/footer.php"; ?>
