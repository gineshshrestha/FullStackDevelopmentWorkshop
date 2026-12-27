<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$search  = trim($_GET['q'] ?? '');
$filter  = trim($_GET['filter'] ?? '');
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where  = [];
$params = [];

if ($search !== '') {
    $where[] = '(c.title LIKE :search OR c.description LIKE :search)';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '' && ctype_digit($filter)) {
    $where[] = 'c.level_id = :filter';
    $params['filter'] = (int) $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM courses c LEFT JOIN levels l ON c.level_id = l.level_id';

$countStmt = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$countStmt->execute($params);
$totalRecords = (int) $countStmt->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page       = min($page, $totalPages);
$offset     = ($page - 1) * $perPage;

$sql = 'SELECT c.course_id, c.title, c.description, c.duration_weeks, c.course_image, l.level_name'
     . $fromSql . $whereSql
     . ' ORDER BY c.course_id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$levels = $pdo->query('SELECT level_id, level_name FROM levels ORDER BY level_id')->fetchAll();

$allCourses = $pdo->query(
    'SELECT c.title, c.description, c.duration_weeks, c.course_image, l.level_name
     FROM courses c
     LEFT JOIN levels l ON c.level_id = l.level_id
     ORDER BY c.course_id DESC'
)->fetchAll();

$totalWeeks = 0;
$beginnerCourses = [];
foreach ($allCourses as $c) {
    $totalWeeks += (int) ($c['duration_weeks'] ?? 0);
    if (($c['level_name'] ?? '') === 'Beginner') {
        $beginnerCourses[] = $c;
    }
}

$deadlines = $pdo->query(
    'SELECT title, due_date FROM deadlines ORDER BY due_date ASC LIMIT 5'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Learning Resource Platform</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <nav>
            <h1 id="mainTitle">BitBase</h1>
            <ul class="navLinks">
                <li><a href="#about">About Us</a></li>
                <li><a href="#course">Enrolled Courses</a></li>
                <li><a href="#multimedia">Lectures</a></li>
                <li><a href="#footer">Contact</a></li>
                <li><a href="add.php">Add Course</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <h2 id="about">
            BitBase is an open-access Computer Science learning platform created for students.
            Instead of digging through scattered lecture slides and dense textbooks, you get structured study guides,
            interactive architecture diagrams, and bite-sized multimedia breakdowns in one place.
        </h2>
    </header>

    <main>
        <div class="layout">
            <div class="course-column">
                <section id="course">
                    <form class="search-form" method="get" action="index.php">
                        <input type="search" name="q" placeholder="Search courses" value="<?= htmlspecialchars($search) ?>">
                        <select name="filter">
                            <option value="">All Levels</option>
                            <?php foreach ($levels as $lvl): ?>
                                <option value="<?= (int) $lvl['level_id'] ?>" <?= $filter === (string) $lvl['level_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($lvl['level_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit">Search</button>
                        <a href="index.php">Reset</a>
                    </form>

                    <?php if (!$rows): ?>
                        <p>No records found.</p>
                    <?php endif; ?>

                    <?php foreach ($rows as $row): ?>
                        <article class="content">
                            <h3><?= htmlspecialchars($row['title']) ?></h3>
                            <p>
                                <strong>Level:</strong> <?= htmlspecialchars($row['level_name'] ?? 'Unassigned') ?> |
                                <strong>Duration:</strong> <?= (int) $row['duration_weeks'] ?> weeks
                            </p>
                            <p><?= htmlspecialchars($row['description'] ?? '') ?></p>

                            <?php if (!empty($row['course_image'])): ?>
                                <figure>
                                    <img src="uploads/<?= rawurlencode($row['course_image']) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
                                    <figcaption><?= htmlspecialchars($row['title']) ?></figcaption>
                                </figure>
                            <?php endif; ?>

                            <div class="card-actions">
                                <a href="edit.php?id=<?= (int) $row['course_id'] ?>">Edit</a>
                                <a href="delete.php?id=<?= (int) $row['course_id'] ?>">Delete</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </section>

                <nav class="pagination" aria-label="Pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php
                        $linkParams = ['page' => $i];
                        if ($search !== '') {
                            $linkParams['q'] = $search;
                        }
                        if ($filter !== '' && ctype_digit($filter)) {
                            $linkParams['filter'] = (int) $filter;
                        }
                        $url = 'index.php?' . http_build_query($linkParams);
                        ?>
                        <a href="<?= htmlspecialchars($url) ?>"<?= $i === $page ? ' aria-current="page"' : '' ?>><?= $i ?></a>
                    <?php endfor; ?>
                </nav>

                <div class="ClassSummaries">
                    <h2>Course Summary</h2>
                    <ul>
                        <?php foreach ($allCourses as $c): ?>
                            <li>
                                <?= htmlspecialchars($c['title']) ?>
                                (<?= htmlspecialchars($c['level_name'] ?? 'Unassigned') ?> — <?= (int) $c['duration_weeks'] ?> weeks)
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <p>Total study time: <?= $totalWeeks ?> weeks</p>
                </div>
            </div>

            <aside class="side">
                <div class="BeginnerClass">
                    <h2>Beginner Courses</h2>
                    <?php if (!$beginnerCourses): ?>
                        <p>No beginner courses found.</p>
                    <?php endif; ?>
                    <?php foreach ($beginnerCourses as $course): ?>
                        <h3><?= htmlspecialchars($course['title']) ?></h3>
                        <p>
                            <strong>Level:</strong> <?= htmlspecialchars($course['level_name']) ?> |
                            <strong>Duration:</strong> <?= (int) $course['duration_weeks'] ?> weeks
                        </p>
                        <p><?= htmlspecialchars($course['description'] ?? '') ?></p>
                        <?php if (!empty($course['course_image'])): ?>
                            <figure>
                                <img src="uploads/<?= rawurlencode($course['course_image']) ?>" alt="<?= htmlspecialchars($course['title']) ?>">
                                <figcaption><?= htmlspecialchars($course['title']) ?></figcaption>
                            </figure>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <div class="deadlines">
                    <h3>Upcoming Deadlines</h3>
                    <ul>
                        <?php if (!$deadlines): ?>
                            <li>No upcoming deadlines.</li>
                        <?php endif; ?>
                        <?php foreach ($deadlines as $dl): ?>
                            <li>
                                <strong><?= htmlspecialchars(date('M d', strtotime($dl['due_date']))) ?>:</strong>
                                <?= htmlspecialchars($dl['title']) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="notice">
                    <h3>Notice</h3>
                    <ul>
                        <li><strong>Peer Study Group:</strong> Meets every Friday at 4:00 PM in Lab 204.</li>
                        <li><strong>New Notes Uploaded:</strong> OSI 7-Layer Cheat Sheet is now live.</li>
                        <li><strong>Exam Prep:</strong> Practice problem sets release next Monday.</li>
                    </ul>
                </div>
            </aside>
        </div>

        <section id="multimedia">
            <h2>Recorded Lectures &amp; Study Audio</h2>
            <article class="content">
                <h3>Lecture: AI &amp; Machine Learning</h3>
                <video controls width="100%" preload="metadata">
                    <source src="assets/AI_learning.mp4" type="video/mp4">
                    Your browser does not support HTML5 video.
                </video>
                <h3>Audio Summary: TCP vs. UDP Networking</h3>
                <audio controls style="width: 100%;">
                    <source src="assets/audio.mp3" type="audio/mpeg">
                    Your browser does not support HTML5 audio.
                </audio>
            </article>
        </section>
    </main>

    <footer id="footer">
        <p>&copy; 2026 Bit. All rights reserved</p>
        <h4>Contacts</h4>
        <p>9840217686</p>
        <p>herald@gmail.com</p>
    </footer>
</body>
</html>