(() => {
  const STORAGE_KEY = "lang";

  function applyLanguage(lang) {
    const activeLang = lang === "en" ? "en" : "fr";
    localStorage.setItem(STORAGE_KEY, activeLang);
    document.documentElement.lang = activeLang;

    const langBtn = document.getElementById("lang-btn");
    if (langBtn) {
      langBtn.textContent = activeLang === "fr" ? "GB EN" : "FR FR";
    }

    document.querySelectorAll("[data-fr][data-en]").forEach((el) => {
      const value = el.getAttribute(`data-${activeLang}`);
      if (value !== null) {
        el.textContent = value;
      }
    });

    const submitBtn = document.getElementById("submit-btn");
    if (submitBtn) {
      submitBtn.value = activeLang === "fr" ? "ENVOYER" : "SEND";
    }
  }

  window.toggleLanguage = function toggleLanguage() {
    const current = localStorage.getItem(STORAGE_KEY) === "en" ? "en" : "fr";
    applyLanguage(current === "fr" ? "en" : "fr");
  };

  document.addEventListener("DOMContentLoaded", () => {
    const saved = localStorage.getItem(STORAGE_KEY) || "fr";
    applyLanguage(saved);
  });
})();
