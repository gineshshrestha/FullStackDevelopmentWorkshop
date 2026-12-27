<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/auth_check.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT course_id, level_id, title, description, duration_weeks, course_image
     FROM courses WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$levels = $pdo->query('SELECT level_id, level_name FROM levels ORDER BY level_id')->fetchAll();
$title = $record['title'];
$description = $record['description'] ?? '';
$durationWeeks = (string) $record['duration_weeks'];
$levelId = (string) $record['level_id'];
$errors = [];

$maxSize = 2 * 1024 * 1024; // 2 MB
$allowed = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $durationWeeks = trim($_POST['duration_weeks'] ?? '');
    $levelId = trim($_POST['level_id'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }
    $weeksInt = filter_var($durationWeeks, FILTER_VALIDATE_INT);
    if ($weeksInt === false || $weeksInt < 1) {
        $errors[] = 'Duration must be a whole number of at least 1.';
    }
    $levelInt = filter_var($levelId, FILTER_VALIDATE_INT);
    if ($levelInt === false || $levelInt < 1) {
        $errors[] = 'Please select a valid level.';
    }

    $imageFile = null;
    $imagePath = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG, or WEBP images are allowed.';
            } else {
                $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
                $imagePath = __DIR__ . '/uploads/' . $imageFile;

                if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
                    $errors[] = 'The image could not be saved.';
                    $imageFile = null;
                    $imagePath = null;
                }
            }
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE courses
                 SET level_id = :level_id,
                     title = :title,
                     description = :description,
                     duration_weeks = :duration_weeks,
                     course_image = COALESCE(:course_image, course_image)
                 WHERE course_id = :id'
            );
            $stmt->execute([
                'level_id'       => $levelInt,
                'title'          => $title,
                'description'    => $description,
                'duration_weeks' => $weeksInt,
                'course_image'   => $imageFile,
                'id'             => $id,
            ]);

            if ($imageFile !== null && !empty($record['course_image'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['course_image']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The course could not be updated. Please try again.';
        }
    }
}
?>

<?php if ($errors): ?>
    <ul class="errors">
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <label for="title">Title</label>
    <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>

    <label for="duration_weeks">Duration (weeks)</label>
    <input type="number" id="duration_weeks" name="duration_weeks" min="1" value="<?= htmlspecialchars($durationWeeks) ?>">

    <label for="level_id">Level</label>
    <select id="level_id" name="level_id">
        <option value="">Select a level</option>
        <?php foreach ($levels as $lvl): ?>
            <option value="<?= (int) $lvl['level_id'] ?>" <?= $levelId === (string) $lvl['level_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($lvl['level_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <?php if (!empty($record['course_image'])): ?>
        <p>Current image:</p>
        <img src="uploads/<?= rawurlencode($record['course_image']) ?>" alt="" width="160">
    <?php endif; ?>

    <label for="file">Replace Image (JPG, PNG, or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

    <button type="submit">Save changes</button>
</form>