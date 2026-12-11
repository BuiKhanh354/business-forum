/**
 * Theme Pre-Initialization Script (theme-init.js)
 * Chạy ngay trong <head> để ngăn chặn hiện tượng nhấp nháy giao diện (FOUC)
 */
(function () {
  try {
    var m = localStorage.getItem("site-mode");
    var variantMap = {
      legacy_dark: { attr: "legacy", cls: "theme-legacy-dark" },
      vesper: { attr: "vesper", cls: "theme-vesper-dark" },
      oled_dark: { attr: "oled", cls: "theme-oled-dark" }
    };
    var allDarkClasses = ["theme-legacy-dark", "theme-vesper-dark", "theme-oled-dark"];

    if (m === "light") {
      document.documentElement.removeAttribute("data-theme");
      document.documentElement.removeAttribute("data-dark-variant");
      document.documentElement.classList.remove("theme-dark", "theme-legacy-dark", "theme-vesper-dark", "theme-oled-dark");
      if (document.body) document.body.classList.remove("theme-dark", "theme-legacy-dark", "theme-vesper-dark", "theme-oled-dark");
    } else if (m === "dark" || variantMap[m]) {
      document.documentElement.setAttribute("data-theme", "dark");
      document.documentElement.classList.add("theme-dark");
      allDarkClasses.forEach(function (c) {
        document.documentElement.classList.remove(c);
        if (document.body) document.body.classList.remove(c);
      });
      if (variantMap[m]) {
        document.documentElement.setAttribute("data-dark-variant", variantMap[m].attr);
        document.documentElement.classList.add(variantMap[m].cls);
        if (document.body) document.body.classList.add("theme-dark", variantMap[m].cls);
      } else {
        document.documentElement.removeAttribute("data-dark-variant");
        if (document.body) document.body.classList.add("theme-dark");
      }
    }
  } catch (e) {
    // LocalStorage không khả dụng (Private browsing)
  }
})();
