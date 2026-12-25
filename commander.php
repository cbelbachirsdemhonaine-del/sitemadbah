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

$fullName   = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
$clientType = isset($_POST['client_type']) ? trim($_POST['client_type']) : '';
$phone      = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$address    = isset($_POST['address']) ? trim($_POST['address']) : '';
$location   = isset($_POST['location']) ? trim($_POST['location']) : '';
$area       = isset($_POST['area']) ? trim($_POST['area']) : '';
$needDate   = isset($_POST['need_date']) ? trim($_POST['need_date']) : '';
$source     = isset($_POST['source_type']) ? $_POST['source_type'] : '';
$reqQty     = isset($_POST['requested_quantity']) ? parseDecimal((string) $_POST['requested_quantity']) : 0.0;

switch ($clientType) {
    case 'جزار':
    case 'مطعم':
    case 'فندق':
        break;
    default:
        $clientType = '';
        break;
}

switch ($source) {
    case 'fellah':
        $sourceAr = 'فلاح';
        break;
    case 'jawaj':
        $sourceAr = 'جواج';
        break;
    default:
        $sourceAr = '';
        break;
}

if (
    $fullName === '' ||
    $clientType === '' ||
    $phone === '' ||
    $address === '' ||
    $needDate === '' ||
    $sourceAr === '' ||
    $reqQty <= 0
) {
    exit('يرجى ملء جميع بيانات الزبون (الاسم واللقب، النوع، الهاتف، العنوان، تاريخ الحاجة، الكمية).');
}

$pdo->beginTransaction();

try {
    $stmtCheck = $pdo->prepare("SELECT `المعرف` FROM `المستخدمون` WHERE `رقم_الهاتف` = :phone LIMIT 1");
    $stmtCheck->execute([':phone' => $phone]);
    $existing = $stmtCheck->fetch();

    if ($existing) {
        $clientId = (int) $existing['المعرف'];
        $stmtUpdate = $pdo->prepare("
            UPDATE `المستخدمون`
            SET `الاسم_الكامل` = :name, `الولاية` = :location, `المنطقة` = :area
            WHERE `المعرف` = :id
        ");
        $stmtUpdate->execute([
            ':name'     => $fullName,
            ':location' => $location !== '' ? $location : $address,
            ':area'     => $area !== '' ? $area : $address,
            ':id'       => $clientId,
        ]);
    } else {
        $stmtUser = $pdo->prepare("
            INSERT INTO `المستخدمون` (`الاسم_الكامل`, `رقم_الهاتف`, `الولاية`, `المنطقة`, `الدور`)
            VALUES (:name, :phone, :location, :area, 'زبون')
        ");
        $stmtUser->execute([
            ':name'     => $fullName,
            ':phone'    => $phone,
            ':location' => $location !== '' ? $location : $address,
            ':area'     => $area !== '' ? $area : $address,
        ]);
        $clientId = (int) $pdo->lastInsertId();
    }

    $stmtOrder = $pdo->prepare("
        INSERT INTO `طلبات_الزبون`
            (`معرف_الزبون`, `نوع_الزبون`, `مصدر_العرض`, `معرف_العرض`, `الكمية_المطلوبة`, `تاريخ_الحاجة`, `الحالة`)
        VALUES
            (:client_id, :client_type, :source, NULL, :qty, :need_date, 'قيد_الانتظار')
    ");
    $stmtOrder->execute([
        ':client_id'   => $clientId,
        ':client_type' => $clientType,
        ':source'      => $sourceAr,
        ':qty'         => $reqQty,
        ':need_date'   => $needDate,
    ]);

    $pdo->commit();
    header('Location: ../offres.php?ordered=1');
    exit;
} catch (Throwable $e) {
    $pdo->rollBack();
    exit('حدث خطأ أثناء تسجيل الطلب: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
