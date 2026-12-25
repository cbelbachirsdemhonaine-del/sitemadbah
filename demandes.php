<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>مذبح الدواجن د.بلبشير — من تكون؟</title>
  <style>
    :root {
      --green-dark: #0f4726;
      --yellow: #f4d03f;
      --yellow-hover: #e2be2b;
      --text: #1c2420;
      --muted: #5f6f65;
      --white: #ffffff;
      --bg: #f6f8f6;
    }
    * { box-sizing: border-box; }
    body { margin: 0; font-family: Tahoma, Arial, sans-serif; background: var(--bg); color: var(--text); }
    .topbar { background: var(--white); border-bottom: 3px solid var(--green-dark); padding: 14px 24px; }
    .topbar-inner { max-width: 1180px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .brand { color: var(--green-dark); font-weight: bold; font-size: 20px; text-decoration: none; }
    .nav-back { color: var(--green-dark); text-decoration: none; font-weight: bold; border: 1px solid var(--green-dark); padding: 7px 14px; border-radius: 8px; }
    .container { max-width: 980px; margin: 0 auto; padding: 30px 20px; }
    .who-section { background: var(--white); border-radius: 14px; padding: 26px 24px; box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06); }
    .who-title { text-align: center; margin: 0 0 6px; font-size: 26px; color: var(--green-dark); }
    .who-sub { text-align: center; margin: 0 0 22px; color: var(--muted); font-size: 15px; }
    .role-tabs { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 22px; }
    .tab-btn { padding: 16px 12px; border-radius: 10px; border: 2px solid #d5ddd7; background: var(--white); color: var(--text); font-size: 16px; font-weight: bold; cursor: pointer; text-align: center; }
    .tab-btn.active { background: var(--green-dark); color: var(--white); border-color: var(--green-dark); }
    .tab-btn small { display: block; font-weight: normal; font-size: 12px; margin-top: 4px; opacity: 0.85; }
    .role-form { display: none; background: #fbfdfb; border: 1px solid #e1e8e2; border-radius: 12px; padding: 20px; }
    .role-form.active { display: block; }
    .form-heading { text-align: center; margin: 0 0 18px; color: var(--green-dark); font-size: 19px; }
    .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px 18px; }
    .field label { display: block; font-size: 13px; font-weight: bold; color: var(--green-dark); margin-bottom: 5px; }
    .field input, .field select { width: 100%; padding: 10px 12px; border: 1px solid #ccd6ce; border-radius: 8px; font-size: 14px; background: var(--white); }
    .submit-wrap { text-align: center; margin-top: 20px; }
    .btn-yellow { background: var(--yellow); color: #1c2420; border: none; border-radius: 999px; padding: 13px 34px; font-size: 16px; font-weight: bold; cursor: pointer; }
    .btn-yellow:hover { background: var(--yellow-hover); }
    @media (max-width: 720px) { .role-tabs, .form-grid { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <a class="brand" href="index.php">🐓 مذبح الدواجن د.بلبشير</a>
      <a class="nav-back" href="accueil.php">→ العودة إلى الصفحة الرئيسية</a>
    </div>
  </header>

  <main class="container">
    <section class="who-section">
      <h2 class="who-title">من تكون؟</h2>
      <p class="who-sub">اختر صفتك لإدخال بياناتك وعرضها في منصة العروض</p>

      <div class="role-tabs">
        <button type="button" class="tab-btn active" onclick="showRole('fellah', this)">
          مربي دواجن (فلاح)
          <small>إضافة عرض جديد</small>
        </button>
        <button type="button" class="tab-btn" onclick="showRole('jawaj', this)">
          جواج
          <small>تاجر / موزع دواجن</small>
        </button>
        <button type="button" class="tab-btn" onclick="showRole('client', this)">
          زبون
          <small>جزار • مطعم • فندق</small>
        </button>
      </div>

      <form id="form-fellah" class="role-form active" method="post" action="actions/publier_offre.php">
        <input type="hidden" name="role" value="fellah">
        <h3 class="form-heading">بيانات مربي الدواجن</h3>
        <div class="form-grid">
          <div class="field"><label>الاسم واللقب</label><input type="text" name="full_name" required></div>
          <div class="field"><label>الولاية</label><input type="text" name="location" placeholder="مثال: تلمسان" required></div>
          <div class="field"><label>المنطقة / البلدية</label><input type="text" name="area" placeholder="مثال: سبدو"></div>
          <div class="field"><label>النوع</label><input type="text" name="product_type" value="دجاج أبيض" required></div>
          <div class="field"><label>الكمية (عدد الطيور)</label><input type="text" inputmode="decimal" name="quantity" placeholder="مثال: 5000 أو 12,5" required></div>
          <div class="field"><label>متوسط الوزن (كغ)</label><input type="text" inputmode="decimal" name="weight_kg" placeholder="مثال: 2 أو 1,8" required></div>
          <div class="field"><label>السعر المقترح (دج)</label><input type="text" inputmode="decimal" name="price_dzd" placeholder="مثال: 350" required></div>
          <div class="field"><label>رقم الهاتف</label><input type="text" name="phone" placeholder="مثال: 0770000000" required></div>
        </div>
        <div class="submit-wrap">
          <button type="submit" class="btn-yellow">حفظ وإرسال إلى العروض المتوفرة ←</button>
        </div>
      </form>

      <form id="form-jawaj" class="role-form" method="post" action="actions/publier_offre.php">
        <input type="hidden" name="role" value="jawaj">
        <h3 class="form-heading">بيانات الجواج (تاجر / موزع دواجن)</h3>
        <div class="form-grid">
          <div class="field"><label>الاسم واللقب</label><input type="text" name="full_name" required></div>
          <div class="field"><label>الولاية</label><input type="text" name="location" placeholder="مثال: تلمسان" required></div>
          <div class="field"><label>المنطقة / البلدية</label><input type="text" name="area" placeholder="مثال: منصورة"></div>
          <div class="field"><label>الكمية المتوفرة (رأس/طير)</label><input type="text" inputmode="decimal" name="quantity" placeholder="مثال: 1000" required></div>
          <div class="field"><label>الوزن (كغ)</label><input type="text" inputmode="decimal" name="weight_kg" placeholder="مثال: 2,0" required></div>
          <div class="field"><label>السعر (دج)</label><input type="text" inputmode="decimal" name="price_dzd" placeholder="مثال: 365" required></div>
          <div class="field"><label>رقم الهاتف</label><input type="text" name="phone" placeholder="مثال: 0550000000" required></div>
        </div>
        <div class="submit-wrap">
          <button type="submit" class="btn-yellow">حفظ وإرسال إلى العروض المتوفرة ←</button>
        </div>
      </form>

      <form id="form-client" class="role-form" method="post" action="actions/commander.php">
        <h3 class="form-heading">بيانات الزبون (جزار • مطعم • فندق)</h3>
        <div class="form-grid">
          <div class="field"><label>الاسم واللقب</label><input type="text" name="full_name" placeholder="مثال: بن علي كريم" required></div>
          <div class="field">
            <label>نوع الزبون</label>
            <select name="client_type" required>
              <option value="جزار">جزار</option>
              <option value="مطعم">مطعم</option>
              <option value="فندق">فندق</option>
            </select>
          </div>
          <div class="field"><label>رقم الهاتف</label><input type="text" name="phone" placeholder="مثال: 0660000000" required></div>
          <div class="field"><label>العنوان</label><input type="text" name="address" placeholder="الشارع / الحي / البلدية" required></div>
          <div class="field"><label>الولاية</label><input type="text" name="location" placeholder="مثال: تلمسان"></div>
          <div class="field"><label>المنطقة</label><input type="text" name="area" placeholder="مثال: وسط المدينة"></div>
          <div class="field">
            <label>مصدر العرض</label>
            <select name="source_type" required>
              <option value="fellah">مربي دواجن (فلاح)</option>
              <option value="jawaj">جواج</option>
            </select>
          </div>
          <div class="field"><label>الكمية المطلوبة</label><input type="text" inputmode="decimal" name="requested_quantity" placeholder="مثال: 100 أو 50,5" required></div>
          <div class="field"><label>تاريخ الحاجة</label><input type="date" name="need_date" required></div>
        </div>
        <div class="submit-wrap">
          <button type="submit" class="btn-yellow">حفظ وإرسال طلب الزبون ←</button>
        </div>
      </form>
    </section>
  </main>

  <script>
    function showRole(role, btn) {
      document.querySelectorAll('.role-form').forEach(function (f) {
        f.classList.remove('active');
      });
      document.querySelectorAll('.role-tabs .tab-btn').forEach(function (b) {
        b.classList.remove('active');
      });
      document.getElementById('form-' + role).classList.add('active');
      btn.classList.add('active');
    }
  </script>
</body>
</html>
