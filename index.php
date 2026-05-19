<?php
// Подключаем файл с БД
require 'config.php';

// Сначала считаем, что пользователь на первой странице.
// На пагинации с какой страницы начинаем
$page = 1;


// Потом проверяем, передали ли номер страницы в URL.
// если убираю этот кусок - то при нажатии на пагинацию всегда будет первая страница!!!!!!!
if (isset($_GET['page'])) {
    $page = (int) $_GET['page'];

    if ($page < 1) {
        $page = 1;
    }
}
// Считаем, с какой новости начинать вывод.
$limit = 4;
// высчитывает с какой новости начинать на какой странице
$start = ($page - 1) * $limit;

$countQuery = $pdo->query("SELECT COUNT(*) FROM news");

// вызываем метод у обьекта (Это метод, который: берёт первое значение из первой строки результата)
$totalNews = $countQuery->fetchColumn();

$totalPages = ceil($totalNews / $limit);

$latestQuery = $pdo->query("SELECT * FROM news ORDER BY date DESC LIMIT 1");
$latest = $latestQuery->fetch(PDO::FETCH_ASSOC);

// Берём 4 новости для текущей страницы.
$newsQuery = $pdo->query("SELECT * FROM news ORDER BY date DESC LIMIT $limit OFFSET $start");
$news = $newsQuery->fetchAll(PDO::FETCH_ASSOC);


// Функция переводит дату из базы в красивый вид
function formatDate($date)
{
    $time = strtotime($date);
    return date('d.m.Y', $time);
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Галактический вестник!</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <div class="page">

        <header class="header">
            <div class="logo">
                <div class="logo-icon"></div>
                <div class="logo-text">Галактический<br>вестник!</div>
            </div>
        </header>

        <section class="hero" style="background-image: url('images/<?= htmlspecialchars($latest['image']) ?>')">
            <div class="hero-content">
                <h1><?= htmlspecialchars($latest['title']) ?></h1>
                <div><?= $latest['announce'] ?></div>
            </div>
        </section>


        <main class="content">
            <h1 class="main_text">Новости</h1>

            <div class="news-grid">
                <?php foreach ($news as $item): ?>
                    <article class="news-card">
                        <div class="date"><?php echo formatDate($item['date']); ?></div>
                        <h3><?php echo $item['title']; ?></h3>
                        <div class="announce"><?php echo $item['announce']; ?></div>
                        <a href="news.php?id=<?php echo $item['id']; ?>" class="btn">Подробнее →</a>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a class="<?= $i === $page ? 'active' : '' ?>" href="?page=<?= $i ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= $page + 1 ?>" class="next">→</a>
                <?php endif; ?>
            </div>
        </main>

        <footer class="footer">
            © 2023 — 2412 «Галактический вестник»
        </footer>

    </div>

</body>

</html>