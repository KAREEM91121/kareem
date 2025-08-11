<?php
session_start();
if (!isset($_SESSION["logged_in"])) {
    header("Location: login.php");
    exit;
}
include 'header.php';
?>

<style>
.container {
  max-width: 700px;
  margin: 30px auto;
  background: white;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 0 10px rgb(0 0 0 / 0.1);
  font-family: 'Cairo', sans-serif;
}
input, textarea, select, button {
  width: 100%;
  padding: 12px 10px;
  margin: 10px 0;
  border-radius: 8px;
  border: 1px solid #ddd;
  font-size: 16px;
  box-sizing: border-box;
}
button {
  background: #ff6600;
  border: none;
  color: white;
  font-weight: 700;
  cursor: pointer;
  transition: background 0.3s ease;
}
button:hover {
  background: #e65500;
}
</style>

<div class="container">
  <h1 style="color:#ff6600; margin-bottom:20px;">إضافة منتج جديد</h1>
  <form action="save_product.php" method="POST">
      <input type="text" name="name" placeholder="اسم المنتج" required>
      <input type="text" name="price" placeholder="السعر (د.ع)" required>
      <input type="text" name="image" placeholder="رابط الصورة" required>
      <textarea name="specs" placeholder="المواصفات (كل سطر مواصفة)" rows="6" required></textarea>
      <select name="section" required>
          <option value="index.html">الصفحة الرئيسية</option>
          <option value="phones.html">الهواتف</option>
          <option value="accessories.html">الإكسسوارات</option>
          <option value="offers.html">العروض</option>
      </select>
      <button type="submit">إضافة المنتج</button>
  </form>
</div>

<?php include 'footer.php'; ?>
