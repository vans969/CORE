// sidebar and navbar script

const hamBurger = document.querySelector(".toggle-btn");
const sidebar = document.querySelector("#sidebar");
const navbar = document.querySelector(".navbar");
const openIcon = hamBurger.querySelector(".default-icon");
const closeIcon = hamBurger.querySelector(".active-icon");
const openIconSidebar = sidebar.querySelector(
  ".development-sidebar .default-icon"
);
const closeIconSidebar = sidebar.querySelector(
  ".development-sidebar .active-icon"
);
hamBurger.addEventListener("click", function () {
  sidebar.classList.toggle("expand");
  navbar.classList.toggle("expand");
  openIcon.style.display = sidebar.classList.contains("expand")
    ? "none"
    : "inline-block";
  closeIcon.style.display = sidebar.classList.contains("expand")
    ? "inline-block"
    : "none";
  openIconSidebar.style.display = sidebar.classList.contains("expand")
    ? "none"
    : "inline-block";
  closeIconSidebar.style.display = sidebar.classList.contains("expand")
    ? "inline-block"
    : "none";
});

document
  .querySelectorAll(".sidebar-item.has-submenu > .sidebar-link")
  .forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();

      const item = this.closest(".sidebar-item");
      const submenu = item.querySelector(".submenu");
      const icon = this.querySelector(".submenu-toggle");

      // auto expand sidebar
      if (!sidebar.classList.contains("expand")) {
        sidebar.classList.add("expand");
        navbar.classList.add("expand");
      }

      // tutup submenu lain (tapi jangan hapus active PHP sebelum klik)
      document.querySelectorAll(".submenu.show").forEach((sm) => {
        if (!item.contains(sm)) {
          sm.classList.remove("show");
        }
      });

      document.querySelectorAll(".submenu-toggle").forEach((ic) => {
        if (ic !== icon) ic.style.transform = "rotate(90deg)";
      });

      // toggle submenu current
      const isOpen = submenu.classList.contains("show");

      submenu.classList.toggle("show", !isOpen);

      if (icon) {
        icon.style.transform = !isOpen ? "rotate(270deg)" : "rotate(90deg)";
      }

      // set active via UI (OR with PHP)
      if (!this.classList.contains("active")) {
        document.querySelectorAll(".sidebar-link.active").forEach((l) => {
          if (l !== this && !l.dataset.fromPhp) {
            l.classList.remove("active");
          }
        });
        this.classList.add("active");
      }
    });
  });

// Active state toggle (jika ingin klik menu ganti active)
// document.querySelectorAll(".sidebar-link").forEach(link => {
//     link.addEventListener("click", function(e) {
//         e.preventDefault();

//         document.querySelectorAll(".sidebar-link").forEach(el => el.classList.remove("active"));
//         this.classList.add("active");
//     });
// });
