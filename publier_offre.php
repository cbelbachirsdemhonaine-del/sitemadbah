<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../demandes.php');
    exit;
}

function parseDecimal(string $val): float {
    $clean = str_replace([' ', ','], ['', '.'], trim($val));
    return is_numeric($clean) ? (float) $clean : 0.0;
}

$role     = isset($_POST['role']) ? $_POST['role'] : '';
$fullName = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
$phone    = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$location = isset($_POST['location']) ? trim($_POST['location']) : '';
$area     = isset($_POST['area']) ? trim($_POST['area']) : '';
$quantity = isset($_POST['quantity']) ? parseDecimal((string) $_POST['quantity']) : 0.0;
$weightKg = isset($_POST['weight_kg']) ? parseDecimal((string) $_POST['weight_kg']) : 0.0;
$priceDzd = isset($_POST['price_dzd']) ? parseDecimal((string) $_POST['price_dzd']) : 0.0;
$type     = isset($_POST['product_type']) ? trim($_POST['product_type']) : 'دجاج أبيض';

switch ($role) {
    case 'fellah':
        $roleAr = 'فلاح';
        break;
    case 'jawaj':
        $roleAr = 'جواج';
        break;
    default:
        $roleAr = '';
        break;
}

if ($roleAr === '' || $fullName === '' || $phone === '' || $quantity <= 0 || $weightKg <= 0 || $priceDzd <= 0) {
    exit('يرجى ملء جميع الحقول المطلوبة بشكل صحيح.');
}

$pdo->beginTransaction();

try {
    $stmtCheck = $pdo->prepare("SELECT `المعرف` FROM `المستخدمون` WHERE `رقم_الهاتف` = :phone LIMIT 1");
    $stmtCheck->execute([':phone' => $phone]);
    $existing = $stmtCheck->fetch();

    if ($existing) {
        $userId = (int) $existing['المعرف'];
        $stmtUpdate = $pdo->prepare("
            UPDATE `المستخدمون`
            SET `الاسم_الكامل` = :name, `الولاية` = :location, `المنطقة` = :area
            WHERE `المعرف` = :id
        ");
        $stmtUpdate->execute([
            ':name'     => $fullName,
            ':location' => $location !== '' ? $location : null,
            ':area'     => $area !== '' ? $area : null,
            ':id'       => $userId,
        ]);
    } else {
        $stmtUser = $pdo->prepare("
            INSERT INTO `المستخدمون` (`الاسم_الكامل`, `رقم_الهاتف`, `الولاية`, `المنطقة`, `الدور`)
            VALUES (:name, :phone, :location, :area, :role)
        ");
        $stmtUser->execute([
            ':name'     => $fullName,
            ':phone'    => $phone,
            ':location' => $location !== '' ? $location : null,
            ':area'     => $area !== '' ? $area : null,
            ':role'     => $roleAr,
        ]);
        $userId = (int) $pdo->lastInsertId();
    }

    if ($role === 'fellah') {
        $stmtOffer = $pdo->prepare("
            INSERT INTO `عروض_الفلاح` (`معرف_الفلاح`, `النوع`, `الكمية`, `الوزن_كغ`, `السعر_دج`, `الحالة`)
            VALUES (:user_id, :type, :qty, :weight, :price, 'متوفر')
        ");
        $stmtOffer->execute([
            ':user_id' => $userId,
            ':type'    => $type,
            ':qty'     => $quantity,
            ':weight'  => $weightKg,
            ':price'   => $priceDzd,
        ]);
    } else {
        $stmtOffer = $pdo->prepare("
            INSERT INTO `عروض_الجواج` (`معرف_الجواج`, `الكمية_المتوفرة`, `الوزن_كغ`, `السعر_دج`, `الحالة`)
            VALUES (:user_id, :qty, :weight, :price, 'متوفر')
        ");
        $stmtOffer->execute([
            ':user_id' => $userId,
            ':qty'     => $quantity,
            ':weight'  => $weightKg,
            ':price'   => $priceDzd,
        ]);
    }

    $pdo->commit();
    header('Location: ../offres.php?created=1');
    exit;
} catch (Throwable $e) {
    $pdo->rollBack();
    exit('حدث خطأ أثناء الحفظ: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
