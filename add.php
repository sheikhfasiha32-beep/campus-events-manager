
<?php
declare(strict_types=1);

require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/storage.php";

$errors = [];
$title = "";
$category = "";
$date = "";
$location = "";
$seats = "";
$organizer = "";
$email = "";
$description = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $date = trim($_POST["date"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $seats = trim($_POST["seats"] ?? "");
    $organizer = trim($_POST["organizer"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($title === "") $errors[] = "Event title is required.";
    if ($category === "") $errors[] = "Please select a category.";
    if ($date === "") $errors[] = "Event date is required.";
    if ($location === "") $errors[] = "Location is required.";

    if ($seats === "" || filter_var($seats, FILTER_VALIDATE_INT) === false || (int)$seats < 1) {
        $errors[] = "Seats must be a positive whole number.";
    }

    if ($organizer === "") $errors[] = "Organizer name is required.";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    if ($description === "") $errors[] = "Description is required.";

    $posterName = null;

    if (isset($_FILES["poster"]) && $_FILES["poster"]["error"] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES["poster"]["error"] !== UPLOAD_ERR_OK) {
            $errors[] = "Image upload failed.";
        } elseif ($_FILES["poster"]["size"] > 2 * 1024 * 1024) {
            $errors[] = "Image size must be less than 2 MB.";
        } else {
            $allowedTypes = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];

            $fileInfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $fileInfo->file($_FILES["poster"]["tmp_name"]);

            if (!isset($allowedTypes[$mimeType])) {
                $errors[] = "Only JPG, PNG and WEBP images are allowed.";
            } else {
                $posterName = bin2hex(random_bytes(16)) . "." . $allowedTypes[$mimeType];
            }
        }
    }

    if ($errors === []) {
        $events = loadEvents();

        if ($posterName !== null) {
            $uploadDirectory = __DIR__ . "/uploads/";

            if (!is_dir($uploadDirectory)) {
                mkdir($uploadDirectory, 0755, true);
            }

            if (!move_uploaded_file(
                $_FILES["poster"]["tmp_name"],
                $uploadDirectory . $posterName
            )) {
                $errors[] = "Could not save uploaded image.";
            }
        }

        if ($errors === []) {
            $events[] = [
                "id" => nextId($events),
                "title" => $title,
                "category" => $category,
                "date" => $date,
                "location" => $location,
                "seats" => (int)$seats,
                "organizer" => $organizer,
                "email" => $email,
                "description" => $description,
                "poster" => $posterName
            ];

            if (saveEvents($events)) {
                redirect("events.php");
            }

            $errors[] = "Could not save the event.";
        }
    }
}

$pageTitle = "Add Event";
require __DIR__ . "/includes/header.php";
?>

<h2>Add New Campus Event</h2>

<?php if ($errors): ?>
    <div class="card error">
        <strong>Please fix these errors:</strong>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" class="card" enctype="multipart/form-data">

    <p>
        <label>Event Title</label><br>
        <input type="text" name="title" value="<?= e($title) ?>">
    </p>

    <p>
        <label>Category</label><br>
        <select name="category">
            <option value="">Select Category</option>
            <?php foreach (["Workshop", "Talk", "Social", "Competition", "Seminar"] as $item): ?>
                <option value="<?= e($item) ?>" <?= $category === $item ? "selected" : "" ?>>
                    <?= e($item) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        <label>Date</label><br>
        <input type="date" name="date" value="<?= e($date) ?>">
    </p>

    <p>
        <label>Location</label><br>
        <input type="text" name="location" value="<?= e($location) ?>">
    </p>

    <p>
        <label>Available Seats</label><br>
        <input type="number" name="seats" min="1" value="<?= e($seats) ?>">
    </p>

    <p>
        <label>Organizer</label><br>
        <input type="text" name="organizer" value="<?= e($organizer) ?>">
    </p>

    <p>
        <label>Organizer Email</label><br>
        <input type="email" name="email" value="<?= e($email) ?>">
    </p>

    <p>
        <label>Description</label><br>
        <textarea name="description" rows="4"><?= e($description) ?></textarea>
    </p>

    <p>
        <label>Event Poster (JPG, PNG, WEBP - Max 2 MB)</label><br>
        <input type="file" name="poster" accept="image/jpeg,image/png,image/webp">
    </p>

    <button type="submit">Add Event</button>
    <a href="events.php">Cancel</a>

</form>

<?php require __DIR__ . "/includes/footer.php"; ?>
