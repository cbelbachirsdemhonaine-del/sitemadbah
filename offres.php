<?php
declare(strict_types=1);

require_once __DIR__ . '/config/db.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$like = '%' . $q . '%';

$sqlFellah = "
    SELECT f.*, u.`الاسم_الكامل`, u.`رقم_الهاتف`, u.`الولاية`, u.`المنطقة`
    FROM `عروض_الفلاح` f
    INNER JOIN `المستخدمون` u ON u.`المعرف` = f.`معرف_الفلاح`
    WHERE f.`الحالة` = 'متوفر'
";
if ($q !== '') {
    $sqlFellah .= " AND (u.`الاسم_الكامل` LIKE :q1 OR f.`النوع` LIKE :q2 OR u.`الولاية` LIKE :q3 OR u.`المنطقة` LIKE :q4)";
}
$sqlFellah .= " ORDER BY f.`تاريخ_النشر` DESC";
$stmtF = $pdo->prepare($sqlFellah);
$stmtF->execute($q !== '' ? [':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like] : []);
$fellahOffers = $stmtF->fetchAll();

$sqlJawaj = "
    SELECT j.*, u.`الاسم_الكامل`, u.`رقم_الهاتف`, u.`الولاية`, u.`المنطقة`
    FROM `عروض_الجواج` j
    INNER JOIN `المستخدمون` u ON u.`المعرف` = j.`معرف_الجواج`
    WHERE j.`الحالة` = 'متوفر'
";
if ($q !== '') {
    $sqlJawaj .= " AND (u.`الاسم_الكامل` LIKE :q1 OR u.`الولاية` LIKE :q2 OR u.`المنطقة` LIKE :q3)";
}
$sqlJawaj .= " ORDER BY j.`تاريخ_النشر` DESC";
$stmtJ = $pdo->prepare($sqlJawaj);
$stmtJ->execute($q !== '' ? [':q1' => $like, ':q2' => $like, ':q3' => $like] : []);
$jawajOffers = $stmtJ->fetchAll();

$orders = $pdo->query("
    SELECT o.*, u.`الاسم_الكامل`, u.`رقم_الهاتف`, u.`الولاية`, u.`المنطقة`
    FROM `طلبات_الزبون` o
    INNER JOIN `المستخدمون` u ON u.`المعرف` = o.`معرف_الزبون`
    ORDER BY o.`تاريخ_الطلب` DESC
")->fetchAll();

function e(?string $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function fmtNum($val): string {
    $n = (float) $val;
    return floor($n) == $n
        ? (string) (int) $n
        : str_replace('.', ',', rtrim(rtrim(number_format($n, 2, '.', ''), '0'), ','));
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>مذبح الدواجن د.بلبشير — العروض المتوفرة</title>
  <style>
    :root {
      --green-dark: #0f4726;
      --green-light: #e9f2ea;
      --green-border: #8eb378;
      --yellow: #f4d03f;
      --text: #1c2420;
      --muted: #5f6f65;
      --white: #ffffff;
      --bg: #f6f8f6;
    }
    * { box-sizing: border-box; }
    body { margin: 0; font-family: Tahoma, Arial, sans-serif; background: var(--bg); color: var(--text); }
    .topbar { background: var(--white); border-bottom: 3px solid var(--green-dark); padding: 14px 24px; position: sticky; top: 0; z-index: 10; }
    .topbar-inner { max-width: 1180px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .brand { color: var(--green-dark); font-weight: bold; font-size: 20px; text-decoration: none; }
    .nav-links { display: flex; gap: 10px; flex-wrap: wrap; }
    .nav-btn { color: var(--green-dark); text-decoration: none; font-weight: bold; border: 1px solid var(--green-dark); padding: 7px 14px; border-radius: 8px; }
    .nav-btn.yellow { background: var(--yellow); border-color: var(--yellow); color: #1c2420; }
    .container { max-width: 1180px; margin: 0 auto; padding: 28px 20px; }
    .alert { background: #d4edda; color: #155724; border: 1px solid #b8dfbf; padding: 12px 18px; border-radius: 8px; margin-bottom: 22px; font-weight: bold; text-align: center; }
    .search-bar { display: flex; gap: 10px; max-width: 720px; margin: 0 auto 28px; }
    .search-bar input { flex: 1; padding: 11px 14px; border: 1px solid #c5d1c7; border-radius: 8px; font-size: 15px; }
    .btn-green { background: var(--green-dark); color: var(--white); border: none; padding: 11px 22px; border-radius: 8px; font-size: 15px; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; }
    .offers-band { background: var(--green-dark); border-radius: 16px; padding: 26px 22px; margin-bottom: 26px; }
    .offers-band h2 { color: var(--white); text-align: center; margin: 0 0 20px; font-size: 24px; }
    .cards-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 18px; }
    .offer-card { background: var(--white); border: 3px solid var(--green-border); border-radius: 14px; padding: 16px 18px; }
    .offer-card-head { display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e5ece6; padding-bottom: 10px; margin-bottom: 10px; }
    .offer-name { font-weight: bold; font-size: 16px; color: var(--green-dark); }
    .offer-id { background: var(--green-light); color: var(--green-dark); padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: bold; }
    .offer-row { display: flex; justify-content: space-between; padding: 5px 0; font-size: 14px; border-bottom: 1px dashed #eef3ef; }
    .offer-row:last-child { border-bottom: none; }
    .offer-row span:first-child { color: var(--muted); }
    .offer-row span:last-child { font-weight: bold; color: var(--text); }
    .empty-msg { color: #dce6df; text-align: center; font-style: italic; margin: 8px 0; }
  </style>
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <a class="brand" href="index.php">🐓 مذبح الدواجن د.بلبشير</a>
      <nav class="nav-links">
        <a class="nav-btn" href="accueil.php">الرئيسية</a>
        <a class="nav-btn yellow" href="demandes.php">+ من تكون؟</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <?php if (isset($_GET['created'])): ?>
      <div class="alert">✅ تم حفظ ونشر العرض بنجاح!</div>
    <?php endif; ?>
    <?php if (isset($_GET['ordered'])): ?>
      <div class="alert">✅ تم تسجيل طلب الزبون بنجاح!</div>
    <?php endif; ?>

    <form class="search-bar" method="get" action="offres.php">
      <input type="text" name="q" value="<?= e($q) ?>" placeholder="ابحث بالاسم أو الولاية أو المنطقة...">
      <button type="submit" class="btn-green">بحث</button>
      <?php if ($q !== ''): ?>
        <a href="offres.php" class="btn-green" style="background:#5a6b60;">إلغاء</a>
      <?php endif; ?>
    </form>

    <section class="offers-band">
      <h2>عروض المربين (<?= count($fellahOffers) ?>)</h2>
      <?php if (empty($fellahOffers)): ?>
        <p class="empty-msg">لا توجد عروض متوفرة حالياً.</p>
      <?php else: ?>
        <div class="cards-grid">
          <?php foreach ($fellahOffers as $o): ?>
            <article class="offer-card">
              <div class="offer-card-head">
                <span class="offer-name">المربي: <?= e($o['الاسم_الكامل']) ?></span>
                <span class="offer-id">#<?= (int) $o['المعرف'] ?></span>
              </div>
              <div class="offer-row"><span>المنطقة:</span><span><?= e(trim(($o['المنطقة'] ?? '') . ' - ' . ($o['الولاية'] ?? ''), ' -')) ?></span></div>
              <div class="offer-row"><span>النوع:</span><span><?= e($o['النوع']) ?></span></div>
              <div class="offer-row"><span>الكمية:</span><span><?= e(fmtNum($o['الكمية'])) ?> دجاجة</span></div>
              <div class="offer-row"><span>متوسط الوزن:</span><span><?= e(fmtNum($o['الوزن_كغ'])) ?> كغ</span></div>
              <div class="offer-row"><span>السعر:</span><span><?= e(fmtNum($o['السعر_دج'])) ?> دج</span></div>
              <div class="offer-row"><span>الهاتف:</span><span dir="ltr"><?= e($o['رقم_الهاتف']) ?></span></div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <section class="offers-band">
      <h2>عروض الجواج (<?= count($jawajOffers) ?>)</h2>
      <?php if (empty($jawajOffers)): ?>
        <p class="empty-msg">لا توجد عروض جواج حالياً.</p>
      <?php else: ?>
        <div class="cards-grid">
          <?php foreach ($jawajOffers as $o): ?>
            <article class="offer-card">
              <div class="offer-card-head">
                <span class="offer-name">الجواج: <?= e($o['الاسم_الكامل']) ?></span>
                <span class="offer-id">#<?= (int) $o['المعرف'] ?></span>
              </div>
              <div class="offer-row"><span>المنطقة:</span><span><?= e(trim(($o['المنطقة'] ?? '') . ' - ' . ($o['الولاية'] ?? ''), ' -')) ?></span></div>
              <div class="offer-row"><span>الكمية المتوفرة:</span><span><?= e(fmtNum($o['الكمية_المتوفرة'])) ?> طير</span></div>
              <div class="offer-row"><span>الوزن:</span><span><?= e(fmtNum($o['الوزن_كغ'])) ?> كغ</span></div>
              <div class="offer-row"><span>السعر:</span><span><?= e(fmtNum($o['السعر_دج'])) ?> دج</span></div>
              <div class="offer-row"><span>الهاتف:</span><span dir="ltr"><?= e($o['رقم_الهاتف']) ?></span></div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <section class="offers-band">
      <h2>طلبات الزبون (<?= count($orders) ?>)</h2>
      <?php if (empty($orders)): ?>
        <p class="empty-msg">لا توجد طلبات مسجلة حالياً.</p>
      <?php else: ?>
        <div class="cards-grid">
          <?php foreach ($orders as $ord): ?>
            <article class="offer-card">
              <div class="offer-card-head">
                <span class="offer-name">الزبون: <?= e($ord['الاسم_الكامل']) ?></span>
                <span class="offer-id">طلب #<?= (int) $ord['المعرف'] ?></span>
              </div>
              <div class="offer-row"><span>نوع الزبون:</span><span><?= e(isset($ord['نوع_الزبون']) ? $ord['نوع_الزبون'] : '') ?></span></div>
              <div class="offer-row"><span>العنوان:</span><span><?= e(trim(($ord['المنطقة'] ?? '') . ' - ' . ($ord['الولاية'] ?? ''), ' -')) ?></span></div>
              <div class="offer-row"><span>مصدر العرض:</span><span><?= e($ord['مصدر_العرض']) ?></span></div>
              <div class="offer-row"><span>الكمية المطلوبة:</span><span><?= e(fmtNum($ord['الكمية_المطلوبة'])) ?></span></div>
              <div class="offer-row"><span>تاريخ الحاجة:</span><span><?= e(isset($ord['تاريخ_الحاجة']) ? $ord['تاريخ_الحاجة'] : '') ?></span></div>
              <div class="offer-row"><span>الحالة:</span><span><?= e($ord['الحالة']) ?></span></div>
              <div class="offer-row"><span>الهاتف:</span><span dir="ltr"><?= e($ord['رقم_الهاتف']) ?></span></div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </main>
</body>
</html>
