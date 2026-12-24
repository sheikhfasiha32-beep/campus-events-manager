<?php
declare(strict_types=1);

require __DIR__ . "/includes/functions.php";

$pageTitle = "Arrays";
require __DIR__ . "/includes/header.php";
?>

<h2>PHP Arrays Practice</h2>

<?php
// 1. Indexed arrays
$days = ["Mon", "Tue", "Wed"];
$days[] = "Thu";
array_push($days, "Fri");
array_unshift($days, "Sun");
$last = array_pop($days);
?>

<h3>1. Indexed Arrays</h3>
<p>
    Items: <?= implode(", ", $days) ?>
    | Count: <?= count($days) ?>
    | First: <?= $days[0] ?>
    | Popped: <?= $last ?>
</p>

<p>
    Position of Wed: <?= array_search("Wed", $days) ?>
    | Contains Sat? <?= in_array("Sat", $days, true) ? "Yes" : "No" ?>
</p>

<p>Slice: <?= implode(", ", array_slice($days, 1, 3)) ?></p>

<?php
// 2. Associative arrays
$event = [
    "title" => "HTML Bootcamp",
    "seats" => 40,
    "tags" => ["web", "html", "css"]
];

$event["place"] = "Lab 2";
unset($event["tags"][1]);
?>

<h3>2. Associative Arrays</h3>

<?php foreach ($event as $key => $value): ?>
    <p>
        <strong><?= e($key) ?>:</strong>
        <?= is_array($value) ? e(implode(", ", $value)) : e((string) $value) ?>
    </p>
<?php endforeach; ?>

<p>
    Has seats? <?= array_key_exists("seats", $event) ? "Yes" : "No" ?>
    | Missing key: <?= e($event["room"] ?? "none") ?>
</p>

<?php
// 3. Array of records
$events = [
    ["id" => 1, "title" => "HTML and CSS Bootcamp", "category" => "Workshop", "seats" => 40],
    ["id" => 2, "title" => "JavaScript in the Browser", "category" => "Workshop", "seats" => 30],
    ["id" => 3, "title" => "Careers in Web Development", "category" => "Talk", "seats" => 120],
    ["id" => 4, "title" => "Hack the Campus", "category" => "Competition", "seats" => 60],
    ["id" => 5, "title" => "Portfolio Showdown", "category" => "Competition", "seats" => 50],
];
?>

<h3>3. Array of Records</h3>

<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Category</th>
        <th>Seats</th>
    </tr>

    <?php foreach ($events as $ev): ?>
        <tr>
            <td><?= $ev["id"] ?></td>
            <td><?= e($ev["title"]) ?></td>
            <td><?= e($ev["category"]) ?></td>
            <td><?= $ev["seats"] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php
// 4. Array functions
$titles = array_column($events, "title");
$seatList = array_column($events, "seats");
$totalSeats = array_sum($seatList);

$big = array_filter($events, fn(array $ev) => $ev["seats"] >= 50);

$short = array_map(
    fn(array $ev) => strtoupper(substr($ev["title"], 0, 10)),
    $events
);

$perCategory = array_count_values(array_column($events, "category"));

$reduced = array_reduce(
    $events,
    fn(int $carry, array $ev) => $carry + $ev["seats"],
    0
);

$sorted = $events;
usort($sorted, fn(array $a, array $b) => $b["seats"] <=> $a["seats"]);

$grouped = [];
foreach ($events as $ev) {
    $grouped[$ev["category"]][] = $ev["title"];
}
?>

<h3>4. Array Functions</h3>

<ul>
    <li>array_column: <?= e(implode(" | ", $titles)) ?></li>
    <li>array_sum of seats: <?= $totalSeats ?> | array_reduce: <?= $reduced ?></li>
    <li>array_filter (50 seats or more): <?= count($big) ?> events</li>
    <li>array_map: <?= e(implode(" | ", $short)) ?></li>
    <li>array_count_values:
        <?php foreach ($perCategory as $cat => $n): ?>
            <?= e($cat) ?> = <?= $n ?> |
        <?php endforeach; ?>
    </li>
    <li>usort (most seats first):
        <?= e(implode(", ", array_column($sorted, "id"))) ?>
    </li>
</ul>

<h3>Grouped by Category</h3>

<ul>
    <?php foreach ($grouped as $cat => $list): ?>
        <li><?= e($cat) ?>: <?= e(implode(", ", $list)) ?></li>
    <?php endforeach; ?>
</ul>

<?php
// 5. Strings and arrays
$csvLine = "web, html ,css,web,php";
$tags = array_map("trim", explode(",", $csvLine));
$unique = array_values(array_unique($tags));
$more = ["js", "sql"];
$all = [...$unique, ...$more];
sort($all);
?>

<h3>5. Strings and Arrays</h3>

<ul>
    <li>explode and trim: <?= e(implode(" | ", $tags)) ?></li>
    <li>array_unique: <?= e(implode(" | ", $unique)) ?></li>
    <li>spread and sort: <?= e(implode(" | ", $all)) ?></li>
    <li>Words in sentence: <?= str_word_count("PHP arrays are very useful") ?></li>
</ul>

<?php require __DIR__ . "/includes/footer.php"; ?>
