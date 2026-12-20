<?php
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

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();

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
?>

<form method="get" action="index.php">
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

<section class="resource-grid">
<?php if (!$rows): ?>
    <p>No records found.</p>
<?php endif; ?>
<?php foreach ($rows as $row): ?>
    <article class="card">
        <?php if (!empty($row['course_image'])): ?>
            <img src="uploads/<?= rawurlencode($row['course_image']) ?>" alt="">
        <?php endif; ?>
        <h3><?= htmlspecialchars($row['title']) ?></h3>
        <p><?= htmlspecialchars($row['description'] ?? '') ?></p>
        <p><?= htmlspecialchars($row['level_name'] ?? '') ?> · <?= (int) $row['duration_weeks'] ?> weeks</p>
        <a href="edit.php?id=<?= (int) $row['course_id'] ?>">Edit</a>
        <a href="delete.php?id=<?= (int) $row['course_id'] ?>">Delete</a>
    </article>
<?php endforeach; ?>
</section>

<nav class="pagination">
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