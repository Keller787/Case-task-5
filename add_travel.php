<?php
require_once 'config.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

if (!empty($_POST['title']) && !empty($_POST['description']) && !empty($_POST['location'])) {
    $title = mysqli_real_escape_string($link, $_POST['title']);
    $description = mysqli_real_escape_string($link, $_POST['description']);
    $location = mysqli_real_escape_string($link, $_POST['location']);
    $latitude = !empty($_POST['latitude']) ? (float)$_POST['latitude'] : 'NULL';
    $longitude = !empty($_POST['longitude']) ? (float)$_POST['longitude'] : 'NULL';
    $cost = !empty($_POST['cost']) ? (float)$_POST['cost'] : 'NULL';
    $heritage = isset($_POST['heritage']) ? 1 : 0;
    $places = mysqli_real_escape_string($link, $_POST['places']);
    $safety = !empty($_POST['safety']) ? (int)$_POST['safety'] : 'NULL';
    $crowd = !empty($_POST['crowd']) ? (int)$_POST['crowd'] : 'NULL';
    $vegetation = !empty($_POST['vegetation']) ? (int)$_POST['vegetation'] : 'NULL';
    $transport = !empty($_POST['transport']) ? (int)$_POST['transport'] : 'NULL';
    
    $query = "INSERT INTO travels (user_id, title, description, location, latitude, longitude, 
              cost, heritage_site, places_to_visit, safety_rating, crowd_rating, 
              vegetation_rating, transport_rating) 
              VALUES ($user_id, '$title', '$description', '$location', $latitude, $longitude, 
              $cost, $heritage, '$places', $safety, $crowd, $vegetation, $transport)";
    
    if (mysqli_query($link, $query)) {
        $success = 'Путешествие добавлено!';
    } else {
        $error = 'Ошибка при добавлении: ' . mysqli_error($link);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Добавить путешествие</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <a href="index.php" class="logo"><span>Дневник путешествий</span></a>
            <nav>
                <a href="index.php">Все путешествия</a>
                <a href="profile.php">Мои путешествия</a>
                <a href="add_travel.php" class="active">Добавить</a>
                <a href="logout.php">Выход</a>
            </nav>
        </div>
    </header>
    
    <div class="container mb-20">
        <div class="card" style="max-width: 700px; margin: 0 auto;">
            <h2>Добавить путешествие</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
                <p><a href="index.php" class="btn">Смотреть все путешествия</a></p>
            <?php else: ?>
                <form method="POST">
                    <input type="text" name="title" placeholder="Название путешествия" required>
                    <textarea name="description" placeholder="Описание путешествия" required></textarea>
                    <input type="text" name="location" placeholder="Местоположение (например: Санкт-Петербург, Россия)" required>
                    
                    <div class="form-row">
                        <input type="text" name="latitude" placeholder="Широта (например: 59.9343)">
                        <input type="text" name="longitude" placeholder="Долгота (например: 30.3351)">
                    </div>
                    
                    <input type="text" name="cost" placeholder="Стоимость путешествия (в рублях)">
                    <input type="text" name="places" placeholder="Места для посещения (через запятую)">
                    
                    <label>
                        <input type="checkbox" name="heritage" value="1">
                        Место культурного наследия
                    </label>
                    
                    <h3 style="margin: 15px 0 10px 0;">Оценки (1-5)</h3>
                    <div class="form-row">
                        <div>
                            <label>Безопасность</label>
                            <select name="safety">
                                <option value="">Не указано</option>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div>
                            <label>Населенность</label>
                            <select name="crowd">
                                <option value="">Не указано</option>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div>
                            <label>Растительность</label>
                            <select name="vegetation">
                                <option value="">Не указано</option>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div>
                            <label>Транспорт</label>
                            <select name="transport">
                                <option value="">Не указано</option>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn" style="width: 100%;">Добавить путешествие</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>