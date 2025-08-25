const form = document.getElementById("orderForm");
const confirmation = document.getElementById("confirmation");

form.addEventListener("submit", function (e) {
  e.preventDefault();
  confirmation.classList.remove("hidden");
  form.reset();
});

document.querySelectorAll(".week-buttons button").forEach(btn => {
  btn.classList.remove("active");
});
document.querySelector(`.week-buttons button[onclick="loadMenu('${day}')"]`).classList.add("active");
