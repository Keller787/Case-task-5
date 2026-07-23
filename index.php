<?php
require_once 'config.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Получаем все путешествия
$travels_query = "SELECT t.*, u.login FROM travels t 
                  JOIN users u ON t.user_id = u.id 
                  ORDER BY t.created_at DESC";
$travels_res = mysqli_query($link, $travels_query);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Дневник путешествий</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <a href="index.php" class="logo"><span>Дневник путешествий</span></a>
            <nav>
                <a href="index.php" class="active">Все путешествия</a>
                <a href="profile.php">Мои путешествия</a>
                <a href="add_travel.php">Добавить</a>
                <a href="logout.php">Выход</a>
            </nav>
        </div>
    </header>
    
    <div class="container mb-20">
        <h1>Путешествия других путешественников</h1>
        
        <div class="travel-grid">
            <?php if (mysqli_num_rows($travels_res) > 0): ?>
                <?php while ($travel = mysqli_fetch_assoc($travels_res)): ?>
                    <div class="travel-card">
                        <div class="image">
                            <?php if ($travel['heritage_site']): ?>
                            <?php else: ?>
                            <?php endif; ?>
                        </div>
                        <div class="body">
                            <h3><?php echo $travel['title']; ?></h3>
                            <div class="location"><?php echo $travel['location']; ?></div>
                            <div class="desc"><?php echo mb_substr($travel['description'], 0, 100); ?>...</div>
                            
                            <div class="meta">
                                <?php if ($travel['cost']): ?>
                                    <span title="Стоимость путешествия"><?php echo number_format($travel['cost'], 0, '', ' '); ?> ₽</span>
                                <?php endif; ?>
                                <?php if ($travel['heritage_site']): ?>
                                    <span class="heritage">Наследие</span>
                                <?php endif; ?>
                                <?php if ($travel['safety_rating']): ?>
                                    <span title="Оценка безопасности"><?php echo $travel['safety_rating']; ?>/5</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="cost"><?php echo $travel['login']; ?></div>
                            <div style="margin-top: 10px;">
                                <a href="view_travel.php?id=<?php echo $travel['id']; ?>" class="btn btn-sm">Подробнее</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="grid-column: 1 / -1; text-align: center; padding: 50px; color: #7f8c8d;">
                    Пока нет путешествий. <a href="add_travel.php">Добавьте первое!</a>
                </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>