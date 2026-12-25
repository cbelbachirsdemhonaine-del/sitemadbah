<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>مذبح الدواجن د.بلبشير — AL-MADBAH</title>
  <style>
    :root {
      --green-dark: #0f4726;
      --green-border: #8eb378;
      --yellow: #f4d03f;
      --text: #1c2420;
      --muted: #5f6f65;
      --white: #ffffff;
      --bg: #f6f8f6;
    }
    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body { margin: 0; font-family: Tahoma, Arial, sans-serif; background: var(--bg); color: var(--text); }
    .topbar {
      background: var(--white);
      border-bottom: 3px solid var(--green-dark);
      padding: 14px 24px;
      position: sticky;
      top: 0;
      z-index: 10;
    }
    .topbar-inner {
      max-width: 1180px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
    }
    .brand { display: flex; align-items: center; gap: 10px; color: var(--green-dark); font-weight: bold; font-size: 20px; text-decoration: none; }
    .brand-badge { background: var(--green-dark); color: var(--yellow); width: 42px; height: 42px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 20px; }
    .tagline { color: #8c2323; font-weight: bold; font-size: 18px; }
    .location-pill { color: var(--green-dark); font-size: 14px; font-weight: bold; }

    .hero {
      background: linear-gradient(135deg, #0b391e 0%, #16522e 100%);
      color: var(--white);
      padding: 52px 24px;
    }
    .hero-inner {
      max-width: 1180px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 30px;
      flex-wrap: wrap;
    }
    .hero-brand { flex: 1; min-width: 260px; }
    .hero-brand h1 { margin: 0 0 10px; font-size: 38px; }
    .hero-brand p { margin: 0; font-size: 20px; opacity: 0.92; }
    .hero-actions { display: flex; flex-direction: column; gap: 12px; min-width: 250px; }
    .hero-btn {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 22px;
      border: 1.5px solid var(--yellow);
      border-radius: 10px;
      color: var(--white);
      text-decoration: none;
      font-size: 18px;
      font-weight: bold;
      background: rgba(255, 255, 255, 0.06);
      transition: background 0.2s;
    }
    .hero-btn:hover { background: rgba(244, 208, 63, 0.18); }

    .container { max-width: 1180px; margin: 0 auto; padding: 34px 20px; }
    .history-card {
      background: var(--white);
      border-right: 6px solid var(--green-dark);
      border-radius: 14px;
      padding: 28px 30px;
      box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
    }
    .history-card h2 {
      margin: 0 0 14px;
      color: var(--green-dark);
      font-size: 26px;
    }
    .history-card p {
      margin: 0 0 14px;
      line-height: 1.9;
      font-size: 16px;
      color: var(--text);
    }
    .history-card p:last-child { margin-bottom: 0; }

    footer {
      background: #092c17;
      color: #dce6df;
      text-align: center;
      padding: 22px;
      margin-top: 36px;
      font-size: 14px;
      line-height: 1.8;
    }
  </style>
</head>
<body>

  <header class="topbar">
    <div class="topbar-inner">
      <a class="brand" href="index.php">
        <span class="brand-badge">🐓</span>
        <span>مذبح الدواجن د.بلبشير</span>
      </a>
      <div class="tagline">من المربي إلى المستهلك</div>
      <div class="location-pill">📍 ولاية تلمسان - الجزائر</div>
    </div>
  </header>

  <section class="hero">
    <div class="hero-inner">
      <div class="hero-brand">
        <h1>مذبح الدواجن د.بلبشير — AL-MADBAH</h1>
        <p>منصة عرض وطلب الدواجن (مربي الدواجن • الجواج • الزبون)</p>
      </div>
      <div class="hero-actions">
        <a href="demandes.php" class="hero-btn"><span>من تكون؟</span><span>‹</span></a>
        <a href="offres.php" class="hero-btn"><span>العروض المتوفرة</span><span>‹</span></a>
        <a href="#contact-footer" class="hero-btn"><span>اتصل بنا</span><span>‹</span></a>
      </div>
    </div>
  </section>

  <main class="container">
    <section class="history-card">
      <h2>نبذة تاريخية</h2>
      <p>
        تأسس <strong>مذبح الدواجن د.بلبشير</strong> ليكون حلقة وصل موثوقة ومباشرة بين مربي الدواجن (الفلاحين)، وتجار التوزيع (الجواج)، والمهنيين من جزارين ومطاعم وفنادق، وفق معايير صارمة للنظافة والسلامة الصحية.
      </p>
      <p>
        عبر هذه المنصة الرقمية، نسعى إلى تسهيل نشر العروض اليومية، وتنظيم الطلبات حسب الكمية وتاريخ الحاجة، وضمان شفافية الأسعار وجودة التموين من المربي إلى المستهلك.
      </p>
    </section>
  </main>

  <footer id="contact-footer">
    <div>مذبح الدواجن د.بلبشير — ولاية تلمسان، الجزائر</div>
    <div>للتواصل والاستفسار: يُرجى ترك عرضك أو طلبك عبر صفحة «من تكون؟»</div>
  </footer>
</body>
</html>
