<?php
require_once 'config.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$user_query = "SELECT * FROM users WHERE id = $user_id";
$user_res = mysqli_query($link, $user_query);
$user = mysqli_fetch_assoc($user_res);

$travels_query = "SELECT * FROM travels WHERE user_id = $user_id ORDER BY created_at DESC";
$travels_res = mysqli_query($link, $travels_query);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Мои путешествия</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <a href="index.php" class="logo"><span>Дневник путешествий</span></a>
            <nav>
                <a href="index.php">Все путешествия</a>
                <a href="profile.php" class="active">Мои путешествия</a>
                <a href="add_travel.php">Добавить</a>
                <a href="logout.php">Выход</a>
            </nav>
        </div>
    </header>
    
    <div class="container mb-20">
        <div class="card">
            <h2><?php echo $user['login']; ?></h2>
            <p><?php echo $user['email']; ?></p>
            <p>Зарегистрирован: <?php echo date('d.m.Y', strtotime($user['created_at'])); ?></p>
            <p>Путешествий: <?php echo mysqli_num_rows($travels_res); ?></p>
        </div>
        
        <h2>Мои путешествия</h2>
        
        <?php if (mysqli_num_rows($travels_res) > 0): ?>
            <div class="travel-grid">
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
                            </div>
                            
                            <div style="margin-top: 10px;">
                                <a href="view_travel.php?id=<?php echo $travel['id']; ?>" class="btn btn-sm">Подробнее</a>
                                <a href="edit_travel.php?id=<?php echo $travel['id']; ?>" class="btn btn-sm btn-warning" title="Редактировать"></a>
                                <a href="delete_travel.php?id=<?php echo $travel['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')" title="Удалить"></a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p style="text-align: center; padding: 50px; color: #7f8c8d;">
                У вас пока нет путешествий. <a href="add_travel.php">Добавить первое!</a>
            </p>
        <?php endif; ?>
    </div>
</body>
</html>