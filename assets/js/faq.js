/**
 * Istiqrar Theme - FAQ JS
 */
(() => {
  "use strict";

  const $$ = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];

  const initFaq = () => {
    const categoryButtons = $$("[data-faq-category-button]");
    const categoryPanels = $$("[data-faq-category-panel]");

    categoryButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        const targetId = btn.getAttribute("data-faq-category-button");

        categoryButtons.forEach((button) => {
          button.setAttribute(
            "aria-selected",
            button === btn ? "true" : "false",
          );
        });

        categoryPanels.forEach((panel) => {
          panel.hidden = panel.id !== targetId;
        });
      });
    });

    $$("[data-faq-item]").forEach((item) => {
      const btn = item.querySelector("[data-faq-button]");
      const panel = item.querySelector("[data-faq-panel]");
      // تعريف الأيقونات
      const iconMinus = item.querySelector(".icon-minus");
      const iconPlus = item.querySelector(".icon-plus");

      if (!btn || !panel) return;

      btn.addEventListener("click", () => {
        const isOpen = item.classList.contains("is-open");
        const parentCategory = item.closest("[data-faq-category-panel]");

        if (parentCategory) {
          $$("[data-faq-item].is-open", parentCategory).forEach(
            (activeItem) => {
              if (activeItem === item) return;

              activeItem.classList.remove("is-open");
              activeItem
                .querySelector("[data-faq-button]")
                ?.setAttribute("aria-expanded", "false");

              const activePlus = activeItem.querySelector(".icon-plus");
              const activeMinus = activeItem.querySelector(".icon-minus");
              if (activePlus) activePlus.classList.remove("hidden");
              if (activeMinus) activeMinus.classList.add("hidden");

              const activePanel = activeItem.querySelector("[data-faq-panel]");
              if (activePanel) activePanel.hidden = true;
            },
          );
        }

        item.classList.toggle("is-open", !isOpen);
        btn.setAttribute("aria-expanded", String(!isOpen));
        panel.hidden = isOpen;

        if (iconPlus && iconMinus) {
          iconPlus.classList.toggle("hidden", !isOpen);
          iconMinus.classList.toggle("hidden", isOpen);
        }
      });
    });
  };

  document.addEventListener("DOMContentLoaded", initFaq);
})();
