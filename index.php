<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>مذبح الدواجن د.بلبشير — اكتشفونا</title>
  <style>
    :root {
      --green-dark: #0f4726;
      --yellow: #f4d03f;
      --yellow-hover: #e2be2b;
      --white: #ffffff;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: Tahoma, Arial, sans-serif;
      background: var(--green-dark);
      color: var(--white);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .topbar {
      background: var(--white);
      color: var(--green-dark);
      border-bottom: 3px solid var(--green-dark);
      padding: 14px 24px;
    }
    .topbar-inner {
      max-width: 1180px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
      font-weight: bold;
    }
    .tagline { color: #8c2323; font-size: 18px; }
    .hero-photo {
      flex: 1;
      min-height: calc(100vh - 70px);
      display: flex;
      align-items: flex-end;
      justify-content: center;
      text-align: center;
      padding: 60px 20px 80px;
      background-color: var(--green-dark);
      background-image:
        linear-gradient(to top, rgba(9, 44, 23, 0.88) 0%, rgba(9, 44, 23, 0.35) 55%, rgba(9, 44, 23, 0.55) 100%),
        url('assets/abattoir.jpg?v=1');
      background-position: center;
      background-size: cover;
      background-repeat: no-repeat;
    }
    .hero-bottom {
      max-width: 720px;
    }
    h1 {
      margin: 0 0 10px;
      font-size: 40px;
      text-shadow: 0 2px 8px rgba(0, 0, 0, 0.45);
    }
    p {
      margin: 0 0 26px;
      font-size: 20px;
      opacity: 0.95;
      text-shadow: 0 1px 4px rgba(0, 0, 0, 0.45);
    }
    .btn-discover {
      display: inline-block;
      background: var(--yellow);
      color: #1c2420;
      text-decoration: none;
      font-weight: bold;
      font-size: 22px;
      padding: 15px 46px;
      border-radius: 999px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.3);
      transition: transform 0.15s, background 0.2s;
    }
    .btn-discover:hover {
      background: var(--yellow-hover);
      transform: translateY(-2px);
    }
  </style>
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <div>🐓 مذبح الدواجن د.بلبشير</div>
      <div class="tagline">من المربي إلى المستهلك</div>
      <div>📍 ولاية تلمسان - الجزائر</div>
    </div>
  </header>

  <section class="hero-photo">
    <div class="hero-bottom">
      <h1>مذبح الدواجن د.بلبشير</h1>
      <p>من المربي إلى المستهلك — جودة، شفافية، وسرعة في التوزيع</p>
      <a href="accueil.php" class="btn-discover">اكتشفونا ←</a>
    </div>
  </section>
</body>
</html>
