<?php
require_once 'config.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$travel_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$travel_id) {
    header('Location: profile.php');
    exit;
}

// Проверяем, что путешествие принадлежит пользователю
$check_query = "SELECT * FROM travels WHERE id = $travel_id AND user_id = $user_id";
$check_res = mysqli_query($link, $check_query);
$travel = mysqli_fetch_assoc($check_res);

if (!$travel) {
    header('Location: profile.php');
    exit;
}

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
    
    $query = "UPDATE travels SET 
              title='$title', description='$description', location='$location',
              latitude=$latitude, longitude=$longitude, cost=$cost,
              heritage_site=$heritage, places_to_visit='$places',
              safety_rating=$safety, crowd_rating=$crowd,
              vegetation_rating=$vegetation, transport_rating=$transport
              WHERE id = $travel_id AND user_id = $user_id";
    
    if (mysqli_query($link, $query)) {
        $success = 'Путешествие обновлено!';
    } else {
        $error = 'Ошибка при обновлении';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Редактировать путешествие</title>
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
        <div class="card" style="max-width: 700px; margin: 0 auto;">
            <h2>Редактировать путешествие</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
                <p><a href="view_travel.php?id=<?php echo $travel_id; ?>" class="btn">Посмотреть</a></p>
            <?php else: ?>
                <form method="POST">
                    <input type="text" name="title" value="<?php echo $travel['title']; ?>" required>
                    <textarea name="description" required><?php echo $travel['description']; ?></textarea>
                    <input type="text" name="location" value="<?php echo $travel['location']; ?>" required>
                    
                    <div class="form-row">
                        <input type="text" name="latitude" placeholder="Широта" value="<?php echo $travel['latitude']; ?>">
                        <input type="text" name="longitude" placeholder="Долгота" value="<?php echo $travel['longitude']; ?>">
                    </div>
                    
                    <input type="text" name="cost" placeholder="Стоимость" value="<?php echo $travel['cost']; ?>">
                    <input type="text" name="places" placeholder="Места для посещения" value="<?php echo $travel['places_to_visit']; ?>">
                    
                    <label>
                        <input type="checkbox" name="heritage" value="1" <?php echo $travel['heritage_site'] ? 'checked' : ''; ?>>
                        Место культурного наследия
                    </label>
                    
                    <h3 style="margin: 15px 0 10px 0;">Оценки (1-5)</h3>
                    <div class="form-row">
                        <div>
                            <label>Безопасность</label>
                            <select name="safety">
                                <option value="">Не указано</option>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <option value="<?php echo $i; ?>" <?php echo ($travel['safety_rating'] == $i) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div>
                            <label>Населенность</label>
                            <select name="crowd">
                                <option value="">Не указано</option>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <option value="<?php echo $i; ?>" <?php echo ($travel['crowd_rating'] == $i) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div>
                            <label>Растительность</label>
                            <select name="vegetation">
                                <option value="">Не указано</option>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <option value="<?php echo $i; ?>" <?php echo ($travel['vegetation_rating'] == $i) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div>
                            <label>Транспорт</label>
                            <select name="transport">
                                <option value="">Не указано</option>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <option value="<?php echo $i; ?>" <?php echo ($travel['transport_rating'] == $i) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn" style="width: 100%;">Сохранить изменения</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>