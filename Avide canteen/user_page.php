<?php

session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

if (isset($_SESSION['order_success'])) {
    echo "<p style='color: green;'>" . $_SESSION['order_success'] . "</p>";
    unset($_SESSION['order_success']);
}

if (isset($_SESSION['order_error'])) {
    echo "<p style='color: red;'>" . $_SESSION['order_error'] . "</p>";
    unset($_SESSION['order_error']);
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>School Canteen</title>
  <link rel="stylesheet" href="home.css">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

</head>
<body>
  <header>
    <div class="avide-logo">
      <img src="img/Avide_logo.jpg" alt="logo"><h1 class="school-name">Africa Vision University</h1>
    </div>
    <nav>
      <ul class="nav-links">
        <li><a href="#menu"><i class="ri-menu-line"></i>Menu</a></li>
        <li><a href="#order"><i class="ri-restaurant-line"></i>Order</a></li>
        <li><a href="#"><i class="ri-account-circle-fill"></i>My Account</a></li>
        <li><a onclick="window.location.href='logout.php'"><i class="ri-login-circle-fill"></i>Logout</a></li>
      </ul>
    </nav>
  </header>

  <div id="header">
    <h1>Welcome to the School Canteen</h1>
    <p>Your one-stop solution for delicious meals!</p>
  </div>


  <div class="week-buttons">
    <button onclick="loadMenu('monday')">Monday</button>
    <button onclick="loadMenu('tuesday')">Tuesday</button>
    <button onclick="loadMenu('wednesday')">Wednesday</button>
    <button onclick="loadMenu('thursday')">Thursday</button>
    <button onclick="loadMenu('friday')">Friday</button>
  </div>
  
  <div id="week-menu">
  <div class="container">
    <main>
      <section id="menu">
        <h2>Today's Menu</h2>
        <div class="menu-items" id="menuItemsContainer">
          <!-- Menu items will be loaded here dynamically -->
        </div>
      </section>
    
        <section id="order">
          <h2>Place Your Order</h2>
          <button onclick="location.href='order.php'" class="order-btn">Order Now</button>
          <p>Click the button above to place your order.</p>

          <p id="confirmation" class="hidden">Thank you!.</p>
        </section>
      </main>
  </div>

  <div class="calendar">
    <div class="date-of-today"><h2><i class="ri-calendar-line"></i>Date of today</h2>
    </div>
    <div class="header">
      <button id="prev">&#10094;</button>
      <div id="monthYear"></div>
      <button id="next">&#10095;</button>
    </div>
    <div class="weekdays">
      <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div>
      <div>Thu</div><div>Fri</div><div>Sat</div>
    </div>
    <div class="days" id="days"></div>
  </div>
  

  <footer class="footer">
    <div class="footer-container">

        <div class="footer-column">
            <h3>Contact Us</h3>
            <p>Email: info@avide-edu.org</p>
            <p>Phone: +225 47966510 / +225 78649154</p>
            <p>Address: Riviera II, Abidjan, Cocody, Côte d’Ivoire</p>
        </div>

        <div class="footer-column">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Services</a></li>
                <li><a href="#">Blog</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h3>Follow Us</h3>
            <ul class="social-icons">
                <li><a href="#"><i class="ri-facebook-fill"></i> Facebook</a></li>
                <li><a href="#"><i class="ri-twitter-x-line"></i> Twitter</a></li>
                <li><a href="#"><i class="ri-instagram-line"></i> Instagram</a></li>
                <li><a href="#"><i class="ri-linkedin-fill"></i> LinkedIn</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h3>Newsletter</h3>
            <p>Subscribe for the latest updates and offers.</p>
            <a href="#" class="newsletter-button">Sign Up</a>
        </div>

        <div class="footer-column legal">
            <h3>Legal</h3>
            <ul>
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Terms of Service</a></li>
            </ul>
        </div>

    </div>
    <div class="footer-bottom">
        <p>© 2025 Africa Vision University. All rights reserved.</p>
    </div>
</footer>

  <script>
    const weeklyMenus = {
  monday: [
    { name: "Garba", desc: "Served with rice and salad", price: "$5.00", img: "img/Garba.jpg" },
    { name: "Attiéké Poisson Braisé", desc: "Seasonal fruits", price: "$2.50", img: "img/Attiek poisson braisé.jpg" },
    { name: "Attiéké Legume", desc: "Served with rice and salad", price: "$5.00", img: "img/Attike Leagume.jpg" },
  ],
  tuesday: [
    { name: "Veggie Pasta", desc: "With tomato sauce", price: "$4.50", img: "img/veggie-pasta-3-scaled.jpg" },
    { name: "Garlic Bread", desc: "Toasted with herbs", price: "$1.50", img: "img/as-garlic-bread-googleFourByThree-v2.jpg" },
    { name: "Grilled Chicken", desc: "Served with rice and salad", price: "$5.00", img: "img/Grilled-Chicken.webp" },
  ],
  wednesday: [
    { name: "Beef Burger", desc: "With cheese and fries", price: "$5.50", img: "img/Garba.jpg" },
    { name: "Apple Juice", desc: "Freshly pressed", price: "$1.20", img: "img/Apple Juice.webp" },
    { name: "Grilled Chicken", desc: "Served with rice and salad", price: "$5.00", img: "img/Grilled-Chicken.webp" },
  ],
  thursday: [
    { name: "Jollof Rice", desc: "Served with fried chicken", price: "$4.80", img: "img/Jollof_Rice_with_Stew.jpg" },
    { name: "Cucumber Salad", desc: "Light and fresh", price: "$1.80", img: "img/Thai-Cucumber-Salad-Square-1200-1.jpg" },
    { name: "Grilled Chicken", desc: "Served with rice and salad", price: "$5.00", img: "img/Grilled-Chicken.webp" },
  ],
  friday: [
    { name: "Tuna Sandwich", desc: "With lettuce and tomato", price: "$3.50", img: "img/Tuna Sandwich.jpeg" },
    { name: "Soft Drink", desc: "Chilled soda", price: "$1.00", img: "img/soft-drink-cans.jpg" },
    { name: "Grilled Chicken", desc: "Served with rice and salad", price: "$5.00", img: "img/Grilled-Chicken.webp" },
  ]
};

function loadMenu(day) {
  const container = document.getElementById("menuItemsContainer");
  container.innerHTML = ""; // Clear previous items

  weeklyMenus[day].forEach(item => {
    const div = document.createElement("div");
    div.classList.add("menu-item");

    div.innerHTML = `
      <div class="food-img">
        <img src="${item.img}" alt="${item.name}">
      </div>
      <h3>${item.name}</h3>
      <p>${item.desc}</p>
      <span>${item.price}</span>
    `;

    container.appendChild(div);
  });
}

// Load Monday by default
document.addEventListener("DOMContentLoaded", () => loadMenu("monday"));

  </script>

<script>
  const daysContainer = document.getElementById("days");
  const monthYear = document.getElementById("monthYear");
  const prevBtn = document.getElementById("prev");
  const nextBtn = document.getElementById("next");
  
  let date = new Date();
  
  function renderCalendar() {
    const year = date.getFullYear();
    const month = date.getMonth();
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    
    const prevLastDay = new Date(year, month, 0).getDate();
    const startDay = firstDay.getDay();
    const endDate = lastDay.getDate();
  
    const today = new Date();
    const todayDate = today.getDate();
    const todayMonth = today.getMonth();
    const todayYear = today.getFullYear();
  
    daysContainer.innerHTML = "";
  
    monthYear.textContent = `${firstDay.toLocaleString("default", { month: "long" })} ${year}`;
  
    // Previous month's padding days
    for (let x = startDay; x > 0; x--) {
      daysContainer.innerHTML += `<div class="padding">${prevLastDay - x + 1}</div>`;
    }
  
    // Current month days
    for (let i = 1; i <= endDate; i++) {
      const isToday = i === todayDate && month === todayMonth && year === todayYear;
      daysContainer.innerHTML += `<div class="${isToday ? "today" : ""}">${i}</div>`;
    }
  }
  
  prevBtn.addEventListener("click", () => {
    date.setMonth(date.getMonth() - 1);
    renderCalendar();
  });
  
  nextBtn.addEventListener("click", () => {
    date.setMonth(date.getMonth() + 1);
    renderCalendar();
  });
  
  renderCalendar();
  </script>
  
  <script src="home.js"></script>
</body>
</html>
