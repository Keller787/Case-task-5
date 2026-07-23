<?php
require_once 'config.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$travel_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$travel_id) {
    header('Location: index.php');
    exit;
}

$travel_query = "SELECT t.*, u.login FROM travels t 
                 JOIN users u ON t.user_id = u.id 
                 WHERE t.id = $travel_id";
$travel_res = mysqli_query($link, $travel_query);
$travel = mysqli_fetch_assoc($travel_res);

if (!$travel) {
    header('Location: index.php');
    exit;
}

$is_owner = ($travel['user_id'] == $user_id);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $travel['title']; ?> - Дневник путешествий</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <a href="index.php" class="logo"><span>Дневник путешествий</span></a>
            <nav>
                <a href="index.php">Все путешествия</a>
                <a href="profile.php">Мои путешествия</a>
                <a href="add_travel.php">Добавить</a>
                <a href="logout.php">Выход</a>
            </nav>
        </div>
    </header>
    
    <div class="container mb-20">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap;">
                <div>
                    <h2><?php echo $travel['title']; ?></h2>
                    <p style="color: #7f8c8d;"><?php echo $travel['location']; ?></p>
                    <p style="color: #7f8c8d; font-size: 14px;"><?php echo $travel['login']; ?> | <?php echo date('d.m.Y', strtotime($travel['created_at'])); ?></p>
                </div>
                <?php if ($is_owner): ?>
                    <div>
                        <a href="edit_travel.php?id=<?php echo $travel['id']; ?>" class="btn btn-sm btn-warning">Редактировать</a>
                        <a href="delete_travel.php?id=<?php echo $travel['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Удалить путешествие?')">Удалить</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card">
            <h3>Описание</h3>
            <p style="line-height: 1.8;"><?php echo nl2br($travel['description']); ?></p>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <?php if ($travel['latitude'] && $travel['longitude']): ?>
                <div class="card">
                    <h3>Местоположение</h3>
                    <div class="map-container">
                        <div style="text-align: center;">
                            <div style="font-size: 48px;"></div>
                            <p><strong>Широта:</strong> <?php echo $travel['latitude']; ?></p>
                            <p><strong>Долгота:</strong> <?php echo $travel['longitude']; ?></p>
                            <p style="font-size: 12px; color: #7f8c8d;">
                                <a href="https://www.google.com/maps?q=<?php echo $travel['latitude']; ?>,<?php echo $travel['longitude']; ?>" 
                                   target="_blank" class="btn btn-sm btn-info">
                                    Открыть в Google Maps
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <h3>Детали</h3>
                <?php if ($travel['cost']): ?>
                    <p><strong>Стоимость:</strong> <?php echo number_format($travel['cost'], 0, '', ' '); ?> ₽</p>
                <?php endif; ?>
                
                <?php if ($travel['heritage_site']): ?>
                    <p><strong>Место культурного наследия</strong></p>
                <?php endif; ?>
                
                <?php if ($travel['places_to_visit']): ?>
                    <p><strong>Места для посещения:</strong></p>
                    <p><?php echo $travel['places_to_visit']; ?></p>
                <?php endif; ?>
                
                <h4 style="margin: 15px 0 10px 0;">Оценки (1-5)</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <?php if ($travel['safety_rating']): ?>
                        <div><strong>Безопасность:</strong> <?php echo $travel['safety_rating']; ?></div>
                    <?php endif; ?>
                    <?php if ($travel['crowd_rating']): ?>
                        <div><strong>Населенность:</strong> <?php echo $travel['crowd_rating']; ?></div>
                    <?php endif; ?>
                    <?php if ($travel['vegetation_rating']): ?>
                        <div><strong>Растительность:</strong> <?php echo $travel['vegetation_rating']; ?></div>
                    <?php endif; ?>
                    <?php if ($travel['transport_rating']): ?>
                        <div><strong>Транспорт:</strong> <?php echo $travel['transport_rating']; ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <p style="margin-top: 20px;">
            <a href="index.php" class="btn">← Назад к списку</a>
        </p>
    </div>
</body>
</html>