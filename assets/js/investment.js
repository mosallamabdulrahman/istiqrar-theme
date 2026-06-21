/**
 * Investment Opportunities — Page Template JS
 * Only loaded on template: templates/page/investment.php
 * @package istiqrar
 */
(() => {
  "use strict";

  /* ─── Guards ─── */
  if (!window.istiqrarInvestment?.ajaxUrl) return;

  const cfg = window.istiqrarInvestment;
  const i18n = cfg.i18n;

  /* ─── Helpers ─── */
  const $ = (sel, ctx = document) => ctx.querySelector(sel);
  const $$ = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];

  /* ─── Elements ─── */
  const form = $("#iv-filter-form");
  const searchBtn = $("#iv-search-btn");
  const btnText = $(".iv-btn-text", searchBtn);
  const btnLoader = $(".iv-btn-loader", searchBtn);
  const btnIcon = $(".iv-btn-icon", searchBtn);
  const sectorSel = $("#iv-sector");
  const budgetSel = $("#iv-budget");
  const resultsMeta = $("#iv-results-meta");
  const resultsSection = $("#iv-results-section");
  const resultsGrid = $("#iv-results-grid");
  const resultsHeader = $("#iv-results-header");
  const noResults = $("#iv-no-results");
  const resetBtn = $("#iv-reset-btn");

  if (!form || !searchBtn || !resultsGrid) return;

  /* ─── State ─── */
  let isLoading = false;
  let activeCardId = null;

  /* ─── Utility: format SAR ─── */
  function formatSAR(numStr) {
    if (!numStr) return "";
    return numStr;
  }

  /* ─── Set loading state ─── */
  function setLoading(loading) {
    isLoading = loading;
    searchBtn.disabled = loading;
    searchBtn.setAttribute("aria-busy", String(loading));

    if (loading) {
      btnText.textContent = i18n.loading;
      btnIcon.hidden = true;
      btnLoader.hidden = false;
    } else {
      btnText.textContent = "اكتشف";
      btnIcon.hidden = false;
      btnLoader.hidden = true;
    }
  }

  /* ─── Build a single card HTML ─── */
  function buildCard(item) {
    const thumbHtml = item.thumb
      ? `<img
           class="iv-card-img"
           src="${item.thumb}"
           ${item.thumbSrcset ? `srcset="${item.thumbSrcset}" sizes="(max-width:640px) 100vw, 400px"` : ""}
           alt="${item.title}"
           loading="lazy"
           decoding="async"
         >`
      : `<div class="iv-card-img-placeholder" aria-hidden="true">
           <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="8" y="12" width="48" height="36" rx="4"/><path d="M8 38l12-10 10 8 8-6 18 14"/><circle cx="26" cy="24" r="5"/></svg>
         </div>`;

    const sectorBadge = item.sector
      ? `<span class="iv-card-sector-badge">${item.sector}</span>`
      : "";

    const priceBadge = item.price
      ? `<div class="iv-card-price">
           <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
           ${item.price}
         </div>`
      : "";

    return `
      <article
        class="iv-card"
        role="listitem"
        data-card-id="${item.id}"
        data-wa-url="${item.waUrl}"
      >
        <div class="iv-card-media">
          ${thumbHtml}
          ${sectorBadge}
        </div>
        <div class="iv-card-body">
          <h3 class="iv-card-title">${item.title}</h3>
          ${item.desc ? `<p class="iv-card-desc">${item.desc}</p>` : ""}
          <div class="iv-card-footer">
            ${priceBadge}
            <button
              type="button"
              class="iv-card-details-btn"
              aria-expanded="false"
              aria-controls="iv-card-cta-${item.id}"
            >
              عرض التفاصيل
              <svg class="iv-card-arrow h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
            </button>
          </div>
          <div
            id="iv-card-cta-${item.id}"
            class="iv-card-cta"
            hidden
            role="region"
            aria-label="خيارات التواصل"
          >
            <a
              href="${item.waUrl}"
              class="iv-wa-btn"
              target="_blank"
              rel="noopener noreferrer"
              aria-label="تواصل معنا عبر واتساب بشأن ${item.title}"
            >
              <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2a9.86 9.86 0 0 0-8.43 14.98L2.43 22l5.16-1.14A9.9 9.9 0 1 0 12.04 2Zm5.76 14.01c-.24.67-1.4 1.25-1.95 1.33-.5.08-1.12.11-1.8-.11-.42-.13-.95-.31-1.64-.61-2.88-1.24-4.76-4.13-4.9-4.32-.15-.19-1.17-1.55-1.17-2.96 0-1.41.74-2.1 1-2.39.26-.29.57-.36.76-.36h.55c.17.01.42-.06.65.5.24.58.82 2 .89 2.14.07.15.12.32.02.51-.1.2-.15.32-.29.49-.15.17-.31.38-.44.51-.15.14-.3.3-.13.59.17.29.74 1.22 1.59 1.97 1.09.97 2.01 1.28 2.3 1.43.29.14.46.12.63-.08.17-.19.72-.84.91-1.13.19-.29.39-.24.65-.14.27.1 1.7.8 1.99.94.29.15.48.22.55.34.07.12.07.68-.17 1.35Z"/></svg>
              ${i18n.contact_wa}
            </a>
          </div>
        </div>
      </article>
    `;
  }

  /* ─── Toggle card CTA ─── */
  function toggleCardCta(btn) {
    const article = btn.closest("[data-card-id]");
    if (!article) return;

    const cardId = article.dataset.cardId;
    const cta = $(`#iv-card-cta-${cardId}`);
    const isOpen = btn.getAttribute("aria-expanded") === "true";

    // Close previously-open card
    if (activeCardId && activeCardId !== cardId) {
      const prevArticle = $(`[data-card-id="${activeCardId}"]`);
      if (prevArticle) {
        const prevCta = $(`#iv-card-cta-${activeCardId}`);
        const prevBtn = $(".iv-card-details-btn", prevArticle);
        if (prevCta) {
          prevCta.hidden = true;
          prevCta.classList.remove("is-open");
        }
        if (prevBtn) {
          prevBtn.setAttribute("aria-expanded", "false");
          prevBtn.classList.remove("is-active");
        }
        prevArticle.classList.remove("is-selected");
      }
    }

    if (isOpen) {
      // Close current
      cta.hidden = true;
      cta.classList.remove("is-open");
      btn.setAttribute("aria-expanded", "false");
      btn.classList.remove("is-active");
      article.classList.remove("is-selected");
      activeCardId = null;
    } else {
      // Open current
      cta.hidden = false;
      requestAnimationFrame(() => cta.classList.add("is-open"));
      btn.setAttribute("aria-expanded", "true");
      btn.classList.add("is-active");
      article.classList.add("is-selected");
      activeCardId = cardId;

      // Scroll card into view gently
      setTimeout(() => {
        article.scrollIntoView({ behavior: "smooth", block: "nearest" });
      }, 150);
    }
  }

  /* ─── Animate cards in ─── */
  function animateCards() {
    const cards = $$(".iv-card", resultsGrid);
    cards.forEach((card, i) => {
      card.style.opacity = "0";
      card.style.transform = "translateY(28px)";
      card.style.transition = "none";
      requestAnimationFrame(() => {
        setTimeout(() => {
          card.style.transition = `opacity 0.42s ease ${i * 70}ms, transform 0.42s ease ${i * 70}ms`;
          card.style.opacity = "1";
          card.style.transform = "translateY(0)";
        }, 20);
      });
    });
  }

  /* ─── Render results ─── */
  function renderResults(data) {
    const { results, count } = data;

    // Show section
    resultsSection.hidden = false;
    noResults.hidden = true;
    resultsGrid.hidden = false;

    if (!count || !results?.length) {
      resultsGrid.innerHTML = "";
      resultsGrid.hidden = true;
      noResults.hidden = false;
      resultsHeader.innerHTML = "";
      resultsMeta.hidden = true;
      return;
    }

    // Header
    resultsHeader.innerHTML = `
      <div class="iv-results-heading">
        <span class="iv-results-count-badge">${count}</span>
        <h2 class="iv-results-title">فرصة استثمارية متاحة لك</h2>
        <div class="bs-title-line mx-auto mt-3"></div>
      </div>
    `;

    // Meta text
    resultsMeta.textContent = `تم العثور على ${count} ${i18n.results_found}`;
    resultsMeta.hidden = false;

    // Cards
    resultsGrid.innerHTML = results.map(buildCard).join("");
    animateCards();

    // Attach toggle listeners
    $$(".iv-card-details-btn", resultsGrid).forEach((btn) => {
      btn.addEventListener("click", () => toggleCardCta(btn));
    });

    // Smooth scroll to results with offset for header
    setTimeout(() => {
      const yOffset = -160;
      const y =
        resultsSection.getBoundingClientRect().top +
        window.pageYOffset +
        yOffset;
      window.scrollTo({ top: y, behavior: "smooth" });
    }, 200);
  }

  /* ─── AJAX Search ─── */
  async function doSearch() {
    if (isLoading) return;

    const sector = sectorSel.value || "all";
    const budget = budgetSel.value || "all";

    setLoading(true);
    activeCardId = null;

    try {
      const formData = new FormData();
      formData.append("action", "istiqrar_investment_search");
      formData.append("nonce", cfg.nonce);
      formData.append("sector", sector);
      formData.append("budget", budget);

      const res = await fetch(cfg.ajaxUrl, {
        method: "POST",
        body: formData,
        credentials: "same-origin",
      });

      if (!res.ok) throw new Error(`HTTP ${res.status}`);

      const json = await res.json();
      if (!json.success) throw new Error(json.data?.message || i18n.error);

      renderResults(json.data);
    } catch (err) {
      console.error("[Investment] Search error:", err);
      resultsSection.hidden = false;
      resultsGrid.innerHTML = `<p class="col-span-full text-center text-red-600 font-bold py-10">${i18n.error}</p>`;
      resultsGrid.hidden = false;
      noResults.hidden = true;
    } finally {
      setLoading(false);
    }
  }

  /* ─── Reset ─── */
  function resetFilters() {
    sectorSel.value = "all";
    budgetSel.value = "all";
    resultsSection.hidden = true;
    resultsMeta.hidden = true;
    resultsGrid.innerHTML = "";
    activeCardId = null;
    // Scroll back to form
    form.scrollIntoView({ behavior: "smooth", block: "center" });
  }

  /* ─── Event Listeners ─── */
  form.addEventListener("submit", (e) => {
    e.preventDefault();
    doSearch();
  });

  resetBtn?.addEventListener("click", resetFilters);
})();
