

<!DOCTYPE html>

<html dir="rtl" lang="ar">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>متجر كريم فون - الإكسسوارات</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&amp;display=swap" rel="stylesheet"/>
<style>
    /* نفس التنسيقات السابقة */
    body { font-family: 'Cairo', sans-serif; direction: rtl; margin: 0; background: #f5f5f5; color: #333; }
    header { background:#ff6f00; padding: 15px 20px; color: white; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; }
    header h1 { margin:0; }
    .nav-links a { color: white; margin-left: 15px; text-decoration: none; font-weight: 700; }
    .products { max-width: 1100px; margin: 30px auto; padding: 0 20px; display: flex; flex-wrap: wrap; gap: 20px; }
    .product { background: white; border-radius: 12px; padding: 15px; width: calc(25% - 20px); box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center; cursor: default; transition: transform 0.2s ease; }
    .product:hover { transform: translateY(-6px); box-shadow: 0 6px 18px rgba(0,0,0,0.12); }
    .product img { width: 100%; height: 160px; object-fit: contain; border-radius: 8px; margin-bottom: 10px; }
    .product h3 { font-size: 1.1rem; margin: 0 0 8px 0; height: 40px; overflow: hidden; }
    .product p { font-weight: 700; font-size: 1rem; margin: 0 0 12px 0; color: #ff6f00; }
    .product button { background-color: #ff6f00; border: none; color: white; font-weight: 700; padding: 10px 15px; border-radius: 8px; cursor: pointer; font-size: 1rem; width: 100%; transition: background-color 0.3s ease; }
    .product button:hover { background-color: #e65100; }
    @media (max-width: 900px) { .product { width: calc(33.33% - 20px); } }
    @media (max-width: 600px) { .product { width: calc(50% - 20px); } }
  </style>
</head>
<body>


<header>
<h1>كريم فون - الإكسسوارات</h1>
<div class="nav-links">
<a href="index.html">📞الهواتف</a>
<a href="offers.html">🔥العروض</a>
<a href="cart.html" target="_blank">🛒سلة المشتريات</a>
</div>
</header>
<div class="products" id="accessoriesList"></div>
<script>
  const accessories = [
    {name: "غطاء حماية سامسونج", price: 25000, image: "https://cdn-icons-png.flaticon.com/512/565/565134.png"},
    {name: "شاحن سريع آيفون", price: 40000, image: "https://cdn-icons-png.flaticon.com/512/2307/2307997.png"},
    {name: "سماعات بلوتوث", price: 70000, image: "https://cdn-icons-png.flaticon.com/512/727/727245.png"}
  ];

  function displayProducts(products, containerId) {
    const container = document.getElementById(containerId);
    container.innerHTML = "";
    products.forEach(product => {
      const div = document.createElement("div");
      div.className = "product";
      div.innerHTML = `
        <img src="${product.image}" alt="${product.name}" />
        <h3>${product.name}</h3>
        <p>${product.price.toLocaleString()} د.ع</p>
        <button onclick="addToCart('${product.name}', ${product.price}, '${product.image}')">إضافة إلى السلة</button>
      `;
      container.appendChild(div);
    });
  }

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

  displayProducts(accessories, "accessoriesList");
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
