// 🌐 Mobilmenü toggle
const toggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");

toggle.addEventListener("click", () => {
  navLinks.classList.toggle("show");
});

document.querySelectorAll('.nav-links a').forEach(link => {
  link.addEventListener('click', () => {
    navLinks.classList.remove('show');
  });
});

// 🔄 Form váltás Login ↔ Register
function showForm(formId) {
  document.querySelectorAll(".form-box").forEach(form => {
    form.classList.remove("active");
  });
  document.getElementById(formId).classList.add("active");
}

// ✅ Linkek kezelése formváltáshoz
document.addEventListener("DOMContentLoaded", () => {
  const registerLink = document.getElementById("show-register");
  const loginLink = document.getElementById("show-login");

  if (registerLink) {
    registerLink.addEventListener("click", (e) => {
      e.preventDefault();
      showForm("register-form");
    });
  }

  if (loginLink) {
    loginLink.addEventListener("click", (e) => {
      e.preventDefault();
      showForm("login-form");
    });
  }
});
