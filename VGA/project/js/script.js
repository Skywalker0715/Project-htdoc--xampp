// Toggle Class Active
const navbarNav = document.querySelector(".navbar-nav");
// Hamburger Menu Clicked
document.querySelector("#hamburger-menu").onclick = () => {
  navbarNav.classList.toggle("active");
};

// Click Outsite Sidebar to Dismiss Nav On mobile
const hamburger = document.querySelector("#hamburger-menu");

document.addEventListener("click", function (e) {
  if (!hamburger.contains(e.target) && !navbarNav.contains(e.target)) {
    navbarNav.classList.remove("active");
  }
});

const register = document.querySelector(".login-inputBox1");

document.querySelector("#signup-link").onclick = () => {
  login.classList.toggle("active");
};

function goBack() {
  window.history.back();
}
