<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $price = trim($_POST["price"]);
    $image = trim($_POST["image"]);
    $specs = explode("\n", trim($_POST["specs"]));
    $section = $_POST["section"];

    // بناء كود المنتج مع تصميم مطابق للمتجر
    $product_html = "<div class='product'>
        <img src='$image' alt='$name' style='max-width: 100%; border-radius: 8px;'>
        <h3>$name</h3>
        <p>السعر: $price د.ع</p>
        <div style='margin-top:10px;'>
            <a href='specs_" . urlencode($name) . ".html' style='display:inline-block; background:#ff6600; color:#fff; padding:8px 15px; border-radius:6px; text-decoration:none; margin-right:10px;'>عرض المواصفات</a>
            <button onclick="alert('تمت إضافة المنتج إلى السلة!')" style='background:#ff6600; color:#fff; border:none; padding:8px 15px; border-radius:6px; cursor:pointer;'>أضف إلى السلة</button>
        </div>
    </div>\n";

    // إضافة المنتج إلى ملف القسم
    file_put_contents($section, $product_html, FILE_APPEND);

    // إنشاء صفحة المواصفات
    $specs_html = "<!DOCTYPE html>
<html lang='ar' dir='rtl'>
<head>
<meta charset='UTF-8' />
<meta name='viewport' content='width=device-width, initial-scale=1' />
<title>$name - المواصفات</title>
<style>
  body {
    font-family: 'Cairo', sans-serif;
    background: #fff;
    color: #333;
    margin: 0;
    padding: 20px;
  }
  header {
    background: #ff6600;
    padding: 10px 20px;
    color: white;
  }
  header a.logo {
    font-weight: bold;
    font-size: 24px;
    text-decoration: none;
    color: white;
  }
  .container {
    max-width: 900px;
    margin: 20px auto;
    background: #f9f9f9;
    border-radius: 10px;
    padding: 20px;
  }
  h1 {
    color: #ff6600;
    margin-bottom: 20px;
  }
  .product-image {
    max-width: 300px;
    width: 100%;
    display: block;
    margin: 0 auto 20px auto;
    border-radius: 10px;
  }
  ul.specs-list {
    list-style: none;
    padding: 0;
    font-size: 18px;
  }
  ul.specs-list li {
    background: white;
    margin-bottom: 10px;
    padding: 12px 15px;
    border-radius: 8px;
    box-shadow: 0 0 6px rgba(0,0,0,0.1);
  }
  .buttons {
    margin-top: 30px;
    text-align: center;
  }
  .btn {
    background: #ff6600;
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    margin: 0 10px;
    text-decoration: none;
    display: inline-block;
    transition: background 0.3s ease;
  }
  .btn:hover {
    background: #e65500;
  }
</style>
</head>
<body>

<header>
  <a href='index.html' class='logo'>كريم فون</a>
</header>

<div class='container'>
  <h1>$name</h1>
  <img src='$image' alt='$name' class='product-image'>
  <h2>السعر: $price د.ع</h2>

  <ul class='specs-list'>";
    foreach ($specs as $spec) {
        $clean_spec = htmlspecialchars(trim($spec));
        if ($clean_spec !== "") {
            $specs_html .= "<li>$clean_spec</li>";
        }
    }
    $specs_html .= "</ul>

  <div class='buttons'>
    <a href='$section' class='btn'>🔙 العودة</a>
    <button class='btn' onclick="alert('تمت إضافة المنتج إلى السلة!');">🛒 أضف إلى السلة</button>
  </div>
</div>

</body>
</html>";

    file_put_contents("specs_" . urlencode($name) . ".html", $specs_html);

    header("Location: $section");
    exit;
}
?>
