<?php
require 'config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM news WHERE id = :id");
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();

$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    http_response_code(404);
    die('Новость не найдена');
}

function formatDate($date)
{
    return date('d.m.Y', strtotime($date));
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($item['title']) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div class="page">

        <header class="header">
            <a href="index.php" class="logo">
                <div class="logo-icon"></div>
                <div class="logo-text">Галактический<br>вестник</div>
            </a>
        </header>

        <main class="detail">

            <div class="breadcrumbs">
                <a href="index.php">Главная /</a>
                <?= htmlspecialchars($item['title']) ?>
            </div>

            <h1><?= htmlspecialchars($item['title']) ?></h1>

            <div class="date">
                <?= formatDate($item['date']) ?>
            </div>

            <div class="detail-grid">

                <div class="detail-left">

                    <div class="lead">
                        <?= $item['announce'] ?>
                    </div>

                    <div class="content-text">
                        <?= $item['content'] ?>
                    </div>

                    <a href="index.php" class="btn back">
                        ← Назад к новостям
                    </a>

                </div>

                <div class="detail-right">
                    <img src="images/<?= htmlspecialchars($item['image']) ?>"
                        alt="<?= htmlspecialchars($item['title']) ?>">
                </div>

            </div>

        </main>

        <footer class="footer">
            © 2023 — 2412 «Галактический вестник»
        </footer>

    </div>

</body>

</html>