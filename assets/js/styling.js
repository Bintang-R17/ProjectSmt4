// Tambahkan class 'active' ke menu yang sedang dikunjungi
const links = document.querySelectorAll(".sidebar-link");
const currentPage = window.location.href;

links.forEach((link) => {
  if (currentPage.includes(link.getAttribute("href"))) {
    link.classList.add("active");
  }

  // Efek klik (scale kecil)
  link.addEventListener("mousedown", () => {
    link.style.transform = "scale(0.96)";
  });

  link.addEventListener("mouseup", () => {
    link.style.transform = "scale(1)";
  });

  link.addEventListener("mouseleave", () => {
    link.style.transform = "scale(1)";
  });
});
document.addEventListener("DOMContentLoaded", function () {
  const toggleBtn = document.getElementById("toggleSidebar");
  const sidebar = document.querySelector(".sidebar");
  const mainContent = document.querySelector(".main-content");

  toggleBtn.addEventListener("click", function () {
    sidebar.classList.toggle("active");
    mainContent.classList.toggle("shifted");
  });
});
