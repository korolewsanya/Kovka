<?php
require_once '../security.php';
security_headers();

// Подключение к БД
include '../db_connection.php';

$categories = [
    'mangal'   => ['table' => 'mangal',   'folder' => 'Мангалы'],
    'lavo4ki'  => ['table' => 'lavo4ki',  'folder' => 'Лавочки'],
    'kozirek'  => ['table' => 'kozirek',  'folder' => 'Навесы'],
    'ogradki'  => ['table' => 'ogradki',  'folder' => 'Оградки'],
    'zabor'    => ['table' => 'zabor',    'folder' => 'Заборы'],
    'vorota'   => ['table' => 'vorota',   'folder' => 'Ворота'],
    'mebel'    => ['table' => 'mebel',    'folder' => 'Мебель'],
    'reshetki' => ['table' => 'reshetki', 'folder' => 'Решетки'],
    'melo4i'   => ['table' => 'melo4i',   'folder' => 'Мелочи']
];

$category = $_GET['category'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if (!isset($categories[$category]) || $id <= 0) {
    die('Некорректные параметры');
}

$cat = $categories[$category];
$table = $cat['table'];
$folder = $cat['folder'];

if (!preg_match('/^[a-z0-9_]+$/', $table)) {
    die('Неверное имя таблицы');
}

$stmt = $conn->prepare("SELECT izdelie, image, Dlina, Shirina, Visota, Prise FROM `$table` WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die('Товар не найден');
}
$row = $result->fetch_assoc();

$izdelie = $row['izdelie'];
$image = $row['image'];

// Только basename() без удаления русских букв
$image = basename($image);

$dlina = $row['Dlina'];
$shirina = $row['Shirina'];
$visota = $row['Visota'];
$prise = $row['Prise'];

$imageSrc = "../img/" . $image;

date_default_timezone_set('Europe/Moscow');
$data = date("Y-m-d H:i:s");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="zakaz.css">
    <title>Заказ | <?= htmlspecialchars($izdelie) ?></title>
</head>
<body>
<div class="container">
    <div class="order-grid">
        <div class="product-info">
            <div class="product-image">
                <img src="<?= htmlspecialchars($imageSrc) ?>" alt="<?= htmlspecialchars($izdelie) ?>">
            </div>
            <div class="product-title"><?= htmlspecialchars($izdelie ?? '') ?></div>
            <div class="specs">
                <div class="spec-item">
                    <span class="spec-label">Длина</span>
                    <span class="spec-value"><?= htmlspecialchars($dlina ?? '') ?></span>
                </div>
                <div class="spec-item">
                    <span class="spec-label">Ширина</span>
                    <span class="spec-value"><?= htmlspecialchars($shirina ?? '') ?></span>
                </div>
                <div class="spec-item">
                    <span class="spec-label">Высота</span>
                    <span class="spec-value"><?= htmlspecialchars($visota ?? '') ?></span>
                </div>
            </div>
            <div class="price"><?= number_format($prise, 0, '.', ' ') ?> ₽</div>
        </div>

        <div class="order-form">
            <h2 style="margin-bottom: 25px; color: #2c3e50;">Оформить заказ</h2>
            <form action="finish.php" method="POST">
                <?php echo csrf_token_field(); ?>
                <div class="form-group">
                    <label>Ваше имя *</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Телефон *</label>
                    <input type="tel" name="tel" placeholder="+7 (993) 445-64-18" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email">
                </div>
                <div class="form-group">
                    <label>Комментарий к заказу</label>
                    <textarea name="coment" rows="4"></textarea>
                </div>
                <!-- Чекбокс согласия с политикой конфиденциальности.
                  - name="agree" нужен для серверной проверки в finish.php.
                  - required заставляет браузер блокировать отправку без галочки.
                  - Ссылка ведет на страницу политики (privacy.php). -->
                <div class="form-group" style="margin-top: 15px; margin-bottom: 20px;">
                    <label style="display: flex; align-items: flex-start; gap: 10px; font-weight: normal; cursor: pointer; margin-bottom: 0;">
                        <input type="checkbox" name="agree" required style="width: 18px; height: 18px; min-width: 18px; margin-top: 3px; cursor: pointer; flex-shrink: 0;">
                        <span style="line-height: 1.4;">
                            Cогласие с 
                            <a href="privacy.php" target="_blank" style="color: #667eea; text-decoration: underline;">
                                политикой конфиденциальности
                            </a> *
                        </span>
                     </label>
                </div>
                <input type="hidden" name="data" value="<?= htmlspecialchars($data ?? '') ?>">
                <input type="hidden" name="izdelie" value="<?= htmlspecialchars($izdelie ?? '') ?>">
                <input type="hidden" name="image" value="<?= htmlspecialchars($image ?? '') ?>">
                <input type="hidden" name="dlina" value="<?= htmlspecialchars($dlina ?? '') ?>">
                <input type="hidden" name="shirina" value="<?= htmlspecialchars($shirina ?? '') ?>">
                <input type="hidden" name="visota" value="<?= htmlspecialchars($visota ?? '') ?>">
                <input type="hidden" name="prise" value="<?= htmlspecialchars($prise ?? '') ?>">
                <button type="submit">Отправить заказ</button>
                <div style="text-align: center;">
                    <a href="javascript:history.back()" class="back-link">← Вернуться к выбору</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include "footer.html"; ?>
</body>
</html>