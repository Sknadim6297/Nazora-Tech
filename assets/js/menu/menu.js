
const menu = document.querySelector(".menu-block");
const menuMain = menu ? menu.querySelector(".site-menu-main") : null;
const submenuAll = menu ? menu.querySelectorAll(".sub-menu") : [];
const goBack = menu ? menu.querySelector(".go-back") : null;
const menuTrigger = document.querySelector(".mobile-menu-trigger");
const closeMenu = menu ? menu.querySelector(".mobile-menu-close") : null;
const menuOverlay = document.querySelector(".menu-overlay");
let subMenu;
let subMenuArray = [];
let subMenuTextArray = [];

function last(array) {
  return array[array.length - 1];
}
function last2(array) {
  return array[array.length - 2];
}

function resetSubMenus() {
  subMenuArray = [];
  subMenuTextArray = [];
  submenuAll.forEach(function (el) {
    el.classList.remove("active");
    el.style.animation = "";
  });
  if (menu) {
    const head = menu.querySelector(".mobile-menu-head");
    const title = menu.querySelector(".current-menu-title");
    if (head) head.classList.remove("active");
    if (title) title.innerHTML = "";
  }
}

if (menu && menuMain && menuTrigger && closeMenu && menuOverlay && goBack) {
  menuMain.addEventListener("click", (e) => {
    if (!menu.classList.contains("active")) {
      return;
    }
    if (e.target.closest(".nav-item-has-children")) {
      const hasChildren = e.target.closest(".nav-item-has-children");
      showSubMenu(hasChildren);
    }
  });

  goBack.addEventListener("click", () => {
    const lastItem = last(subMenuArray);
    const lastItemText = last2(subMenuTextArray);
    subMenuArray.pop();
    subMenuTextArray.pop();
    if (subMenuArray.length >= 0 && lastItem) {
      const panel = document.getElementById(lastItem);
      if (panel) {
        panel.style.animation = "slideRight 0.5s ease forwards";
        menu.querySelector(".current-menu-title").innerHTML = lastItemText || "";
        setTimeout(() => {
          panel.classList.remove("active");
        }, 300);
      }
    }
    if (subMenuArray.length == 0) {
      menu.querySelector(".mobile-menu-head").classList.remove("active");
    }
  });

  menuTrigger.addEventListener("click", () => {
    toggleMenu();
  });
  closeMenu.addEventListener("click", () => {
    toggleMenu();
  });
  menuOverlay.addEventListener("click", () => {
    toggleMenu();
  });

  // Close drawer after tapping a real destination link
  menu.addEventListener("click", (e) => {
    const link = e.target.closest("a[href]");
    if (!link || !menu.classList.contains("active")) return;
    const href = link.getAttribute("href") || "";
    if (!href || href === "#" || href.startsWith("#")) return;
    if (link.classList.contains("drop-trigger")) return;
    toggleMenu();
  });
}

function toggleMenu() {
  if (!menu || !menuOverlay) return;
  const willOpen = !menu.classList.contains("active");
  menu.classList.toggle("active");
  menuOverlay.classList.toggle("active");
  if (!willOpen) resetSubMenus();
}

function showSubMenu(hasChildren) {
  for (let i = 0; i < submenuAll.length; i++) {
    submenuAll[i].classList.remove("active");
  }
  subMenu = hasChildren.querySelector(".sub-menu");
  if (!subMenu) return;
  subMenuArray.push(subMenu.id);
  subMenu.classList.add("active");
  subMenu.style.animation = "slideLeft 0.5s ease forwards";
  const trigger = hasChildren.querySelector(".drop-trigger");
  const label = trigger ? (trigger.querySelector("span") || trigger).textContent.trim() : "";
  subMenuTextArray.push(label);

  menu.querySelector(".current-menu-title").innerHTML = label;
  menu.querySelector(".mobile-menu-head").classList.add("active");
  if (trigger) trigger.setAttribute("aria-expanded", "true");
}

window.addEventListener("resize", function () {
  if (window.innerWidth > 991) {
    if (menu && menu.classList.contains("active")) {
      toggleMenu();
    }
  }
});
