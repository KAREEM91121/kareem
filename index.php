<?php
include('file/header.php');
?>
<!DOCTYPE html>

<html dir="rtl" lang="ar">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>متجر كريم فون - الهواتف</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&amp;display=swap" rel="stylesheet"/>
<style>
    body { font-family: 'Cairo', sans-serif; direction: rtl; margin: 0; background: #f5f5f5; color: #333; }
    header {
      background:#ff6f00; padding: 15px 20px; color: white;
      display: flex; justify-content: space-between; align-items: center;
      position: sticky; top: 0;
      z-index: 100;
    }
    header h1 { margin:0; }
    .nav-links a {
      color: white; margin-left: 15px; text-decoration: none; font-weight: 700;
      font-size: 1.1rem; display: inline-flex; align-items: center; gap: 6px;
      transition: color 0.3s ease;
    }
    .nav-links a:hover { color: #ffe0b2; }

    /* حقل البحث */
    .search-container {
      max-width: 1100px;
      margin: 20px auto 10px;
      padding: 0 20px;
      text-align: center;
    }
    .search-box {
      width: 100%;
      max-width: 400px;
      padding: 10px 40px 10px 15px;
      font-size: 1rem;
      border-radius: 30px;
      border: 2px solid #ff6f00;
      outline: none;
      background: white url('data:image/svg+xml;utf8,<svg fill="%23ff6f00" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M15.5 14h-.79l-.28-.27a6.471 6.471 0 001.48-5.34C15.33 5.59 12.28 3 8.5 3S1.67 5.59 1.67 8.39c0 2.78 2.56 5.25 5.5 5.25 1.5 0 2.88-.6 3.85-1.57l.27.28v.79l4.25 4.24 1.27-1.27-4.24-4.25zM8.5 13c-2.12 0-3.83-1.69-3.83-3.75S6.38 5.5 8.5 5.5 12.33 7.2 12.33 9.25 10.62 13 8.5 13z"/></svg>') no-repeat right 12px center;
      background-size: 20px 20px;
      box-shadow: 0 2px 8px rgba(255,111,0,0.25);
      transition: border-color 0.3s ease;
    }
    .search-box:focus {
      border-color: #e65100;
      box-shadow: 0 2px 12px rgba(230,81,0,0.5);
    }

    .products {
      max-width: 1100px; margin: 10px auto 40px; padding: 0 20px;
      display: flex; flex-wrap: wrap; gap: 20px;
    }
    .product {
      background: white; border-radius: 12px; padding: 15px;
      width: calc(25% - 20px); box-shadow: 0 4px 15px rgba(0,0,0,0.05);
      text-align: center; cursor: default;
      transition: transform 0.2s ease;
      display: flex; flex-direction: column;
    }
    .product:hover { transform: translateY(-6px); box-shadow: 0 6px 18px rgba(0,0,0,0.12); }
    .product img {
      width: 100%; height: 160px; object-fit: contain; border-radius: 8px; margin-bottom: 10px;
    }
    .product h3 {
      font-size: 1.1rem; margin: 0 0 8px 0; height: 40px; overflow: hidden;
      flex-grow: 1;
    }
    .product p {
      font-weight: 700; font-size: 1rem; margin: 0 0 12px 0; color: #ff6f00;
    }
    button {
      background-color: #ff6f00; border: none; color: white;
      font-weight: 700; padding: 10px 15px; border-radius: 8px;
      cursor: pointer; font-size: 1rem; width: 100%; margin-bottom: 8px;
      transition: background-color 0.3s ease;
    }
    button:hover { background-color: #e65100; }
    .spec-btn {
      background-color: #0277bd;
      margin-bottom: 0;
    }
    .spec-btn:hover {
      background-color: #01579b;
    }
    @media (max-width: 900px) { .product { width: calc(33.33% - 20px); } }
    @media (max-width: 600px) { .product { width: calc(50% - 20px); } }
  </style>
</head>
<body>

<header>
<div style="display: flex; align-items: center; gap: 12px;">
<img alt="شعار كريم فون" src="https://www2.0zz0.com/2025/08/02/13/788516909.jpg" style="height: 40px; border-radius: 8px;"/>
<h1 style="margin: 0;"> كريم فون</h1>
</div>
<div class="nav-links">
<a href="index.html">📞 الهواتف</a>
<a href="offers.html">🔥 العروض</a>
<a href="accessories.html">🎧 الإكسسوارات</a>
<a href="cart.html" target="_blank">🛒 سلة المشتريات</a>
<a href="login.html" target="_blank">🛒</a>
</div>
</header>
<div class="search-container">
<input class="search-box" id="searchInput" placeholder="🔍 ابحث عن هاتف..." type="text"/>
</div>
<div class="products" id="phonesList"></div>
<script>
  const phones = [
    {name: "سامسونج A55", price: 450000, image: "https://fdn2.gsmarena.com/vv/pics/samsung/samsung-galaxy-a55-1.jpg"},
    {name: "آيفون 14 برو ماكس", price: 1250000, image: "https://fdn2.gsmarena.com/vv/pics/apple/apple-iphone-14-pro-max-1.jpg"},
    {name: "شاومي ريدمي نوت 12", price: 350000, image: "https://fdn2.gsmarena.com/vv/pics/xiaomi/xiaomi-redmi-note-12-pro-5g.jpg"},
    {name: "هواوي P50", price: 700000, image: "https://fdn2.gsmarena.com/vv/pics/huawei/huawei-p50-pro-1.jpg"}
  ];

  const container = document.getElementById("phonesList");
  const searchInput = document.getElementById("searchInput");

  function displayProducts(products) {
    container.innerHTML = "";
    if(products.length === 0) {
      container.innerHTML = `<p style="text-align:center; width: 100%; color: #999; font-weight:700;">😞 لا توجد نتائج بحث</p>`;
      return;
    }
    products.forEach(product => {
      const div = document.createElement("div");
      div.className = "product";
      div.innerHTML = `
        <img src="${product.image}" alt="${product.name}" />
        <h3>${product.name}</h3>
        <p>${product.price.toLocaleString()} د.ع</p>
        <button onclick="addToCart('${product.name}', ${product.price}, '${product.image}')">إضافة إلى السلة</button>
        <button class="spec-btn" onclick="viewSpecs('${product.name}')">عرض المواصفات</button>
      `;
      container.appendChild(div);
    });
  }

  searchInput.addEventListener("input", () => {
    const searchTerm = searchInput.value.trim().toLowerCase();
    const filtered = phones.filter(phone => phone.name.toLowerCase().includes(searchTerm));
    displayProducts(filtered);
  });

  function addToCart(name, price, image) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const existingIndex = cart.findIndex(item => item.name === name);
    if (existingIndex !== -1) {
      cart[existingIndex].quantity++;
    } else {
      cart.push({ name, price, image, quantity: 1 });
    }
    localStorage.setItem('cart', JSON.stringify(cart));
    alert(name + " تم إضافته إلى السلة!");
  }

  function viewSpecs(productName) {
    const encodedName = encodeURIComponent(productName);
    window.open(`specs.html?product=${encodedName}`, '_blank');
  }

  displayProducts(phones);
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const toggle = document.getElementById("darkModeToggle");
    toggle.addEventListener("click", () => {
        document.body.classList.toggle("dark-mode");
    });
});
</script>
</body>
</html>

<?php
include('file/header.php');
?>