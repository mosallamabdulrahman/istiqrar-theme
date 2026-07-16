/**
 * Istiqrar Theme – Main JS
 * Clean, safe, readable, and highly performant.
 */
(() => {
  "use strict";

  /* ------------------------------------------------------------------ */
  /* Helpers                                                           */
  /* ------------------------------------------------------------------ */

  const $ = (sel, ctx = document) => ctx.querySelector(sel);
  const $$ = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];
  const reducedMotion = matchMedia("(prefers-reduced-motion: reduce)");

  const FOCUSABLE_ELEMENTS =
    'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

  /** Return visible focusable elements */
  const getFocusable = (el) =>
    $$(FOCUSABLE_ELEMENTS, el).filter(
      (n) => !n.hidden && n.offsetParent !== null,
    );

  /* ------------------------------------------------------------------ */
  /* 1. Mobile Menu (Includes Resize Auto-Close)                       */
  /* ------------------------------------------------------------------ */

  const initMobileMenu = () => {
    const toggle = $("#menuToggle");
    const closeBtn = $("#menuClose");
    const menu = $("#mobileMenu");
    const backdrop = $("#mobileMenuBackdrop");

    if (!toggle || !menu) return;

    let isOpen = false;

    const openMenu = () => {
      console.log("Opening mobile menu...");
      isOpen = true;
      if (backdrop) backdrop.hidden = false;
      document.body.classList.add("mobile-menu-open");
      toggle.setAttribute("aria-expanded", "true");
      menu.setAttribute("aria-hidden", "false");
    };

    const closeMenu = () => {
      console.log("Closing mobile menu...");
      isOpen = false;
      document.body.classList.remove("mobile-menu-open");
      toggle.setAttribute("aria-expanded", "false");
      menu.setAttribute("aria-hidden", "true");

      if (backdrop) {
        setTimeout(() => {
          if (!isOpen) backdrop.hidden = true;
        }, 300);
      }
    };

    // Events
    toggle.addEventListener("click", (e) => {
      e.stopPropagation();
      if (isOpen) {
        closeMenu();
      } else {
        openMenu();
      }
    });

    closeBtn?.addEventListener("click", (e) => {
      e.stopPropagation();
      closeMenu();
      toggle.focus();
    });

    backdrop?.addEventListener("click", (e) => {
      e.stopPropagation();
      closeMenu();
    });

    // Prevent closing when clicking inside the menu content panel itself
    menu.addEventListener("click", (e) => {
      e.stopPropagation();
    });

    $$("[data-mobile-link]").forEach((link) =>
      link.addEventListener("click", () => {
        closeMenu();
      }),
    );

    // Close on Escape key
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && isOpen) {
        closeMenu();
        toggle.focus();
      }
    });

    // Close menu on horizontal-only resize (e.g. rotating device or desktop resize)
    // This avoids closing menu on mobile scroll when address bar hides/shows (which triggers vertical resize)
    let lastWidth = window.innerWidth;
    window.addEventListener("resize", () => {
      const currentWidth = window.innerWidth;
      if (currentWidth !== lastWidth) {
        lastWidth = currentWidth;
        if (isOpen) {
          closeMenu();
        }
      }
    });
  };

  /* Mobile menu submenu accordion logic */
  const initMobileSubmenus = () => {
    const submenus = $$(".mobile-menu-item-with-children");
    submenus.forEach((item) => {
      const toggleBtn = $(".submenu-toggle", item);
      const parentLink = $(".parent-link", item);
      const submenuList = $(".submenu-list", item);
      const arrow = $(".submenu-toggle svg", item);

      if (!toggleBtn || !submenuList || !arrow) return;

      const toggleSubmenu = () => {
        const isHidden = submenuList.classList.contains("hidden");
        if (isHidden) {
          submenuList.classList.remove("hidden");
          arrow.classList.add("rotate-180");
          toggleBtn.setAttribute("aria-expanded", "true");
        } else {
          submenuList.classList.add("hidden");
          arrow.classList.remove("rotate-180");
          toggleBtn.setAttribute("aria-expanded", "false");
        }
      };

      toggleBtn.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();
        toggleSubmenu();
      });

      if (parentLink && (parentLink.getAttribute("href") === "#" || parentLink.getAttribute("href") === "")) {
        parentLink.addEventListener("click", (e) => {
          e.preventDefault();
          e.stopPropagation();
          toggleSubmenu();
        });
      }
    });
  };

  /* ------------------------------------------------------------------ */
  /* 2. Sticky Header (Zero-Lag Performance)                           */
  /* ------------------------------------------------------------------ */

  const initStickyHeader = () => {
    const header = $("#site-header");
    if (!header) return;

    // ✅ FIX: Instead of scroll event, use Intersection Observer for zero-lag
    const sentinel = document.createElement("div");
    sentinel.style.cssText =
      "position:absolute; top:10px; width:1px; height:1px; visibility:hidden;";
    document.body.prepend(sentinel);

    const observer = new IntersectionObserver(
      ([entry]) => {
        const isScrolled = !entry.isIntersecting;

        // If sentinel is out of view (scrolled down), add class
        header.classList.toggle("is-scrolled", isScrolled);
      },
      { rootMargin: "0px", threshold: 0 },
    );

    observer.observe(sentinel);
  };

  /* ------------------------------------------------------------------ */
  /* 3. Motion / Animations (AOS)                                      */
  /* ------------------------------------------------------------------ */

  const setupDynamicAos = () => {
    // 1. Hero Section animations
    const heroSection = $(".hero-section");
    if (heroSection) {
      const badge = $("span.mb-3, span.mb-6", heroSection);
      const title = $("h1", heroSection);
      const desc = $("p", heroSection);
      const buttons = $(
        ".flex.flex-col.justify-center, .mt-10.flex",
        heroSection,
      );
      const form = $("form", heroSection);

      if (badge) {
        badge.setAttribute("data-aos", "fade-down");
        badge.setAttribute("data-aos-duration", "500");
      }
      if (title) {
        title.setAttribute("data-aos", "fade-up");
        title.setAttribute("data-aos-delay", "150");
      }
      if (desc) {
        desc.setAttribute("data-aos", "fade-up");
        desc.setAttribute("data-aos-delay", "300");
      }
      if (buttons) {
        buttons.setAttribute("data-aos", "fade-up");
        buttons.setAttribute("data-aos-delay", "450");
      }
      if (form) {
        form.setAttribute("data-aos", "fade-left");
        form.setAttribute("data-aos-delay", "200");
      }
    }

    // 2. Global Section Headers
    $$("section").forEach((sec) => {
      const header = sec.querySelector(
        ".mx-auto.mb-12.max-w-2xl.text-center, .text-center.max-w-3xl.mx-auto.mb-16, .mx-auto.mb-16.max-w-3xl.text-center",
      );
      if (header) {
        header.setAttribute("data-aos", "fade-up");
      } else {
        const title = sec.querySelector(
          "h2.bs-section-title, .feasibility-widget-heading",
        );
        if (title) {
          title.setAttribute("data-aos", "fade-up");
        }
      }
    });

    // 3. Services Grid Staggered animation
    const servicesGrid = $("#services .grid");
    if (servicesGrid) {
      const cards = $$("article", servicesGrid);
      cards.forEach((card, index) => {
        card.setAttribute("data-aos", "fade-up");
        card.setAttribute("data-aos-delay", `${index * 100}`);
      });
    }

    // 4. Certificates Grid Staggered animation
    const certsSection = $("section.py-14, section.py-12");
    if (certsSection) {
      const certCards = $$(".grid > div", certsSection);
      certCards.forEach((card, index) => {
        card.setAttribute("data-aos", "fade-up");
        card.setAttribute("data-aos-delay", `${(index % 6) * 80}`);
      });
    }

    // 5. About Section
    const aboutSection = $("#about");
    if (aboutSection) {
      const textWrapper = aboutSection.querySelector(
        ".lg\\:col-span-6:first-child",
      );
      const featuresWrapper = aboutSection.querySelector(
        ".lg\\:col-span-6:last-child",
      );

      if (textWrapper) {
        const h3 = textWrapper.querySelector("h3");
        const p = textWrapper.querySelector("p");
        const imgWrap = textWrapper.querySelector(
          ".relative.mx-auto.max-w-full",
        );

        if (h3) h3.setAttribute("data-aos", "fade-up");
        if (p) {
          p.setAttribute("data-aos", "fade-up");
          p.setAttribute("data-aos-delay", "100");
        }
        if (imgWrap) {
          imgWrap.setAttribute("data-aos", "zoom-in");
          imgWrap.setAttribute("data-aos-delay", "200");
        }
      }

      if (featuresWrapper) {
        const featCards = $$("article", featuresWrapper);
        featCards.forEach((card, index) => {
          card.setAttribute("data-aos", "fade-up");
          card.setAttribute("data-aos-delay", `${index * 100}`);
        });
        const contactBtn = featuresWrapper.querySelector(".flex.justify-start");
        if (contactBtn) {
          contactBtn.setAttribute("data-aos", "fade-up");
          contactBtn.setAttribute("data-aos-delay", "300");
        }
      }
    }

    // 6. Vision and Mission Boxes
    const visionMissionSec = $("section.py-14");
    if (visionMissionSec) {
      const wrapper = visionMissionSec.querySelector(
        ".bg-white.rounded-2xl.shadow-lg",
      );
      if (wrapper) {
        const cols = $$(":scope > div", wrapper);
        if (cols.length >= 2) {
          cols[0].setAttribute("data-aos", "fade-left");
          cols[1].setAttribute("data-aos", "fade-right");
        }
      }
    }

    // 7. Why Us Section
    const whyUsSection = $("#why-us");
    if (whyUsSection) {
      const textCol = whyUsSection.querySelector(".lg\\:col-span-5");
      const cardsCol = whyUsSection.querySelector(".lg\\:col-span-7");

      if (textCol) {
        const listTitle = textCol.querySelector("h3");
        if (listTitle) listTitle.setAttribute("data-aos", "fade-up");

        const reasons = $$(
          ".space-y-6 > article, .space-y-8 > article",
          textCol,
        );
        reasons.forEach((r, index) => {
          r.setAttribute("data-aos", "fade-up");
          r.setAttribute("data-aos-delay", `${index * 100}`);
        });
      }

      if (cardsCol) {
        const borderWrap = cardsCol.querySelector(".border-dashed");
        if (borderWrap) {
          borderWrap.setAttribute("data-aos", "zoom-in");
        }
        const badgeStats = $$(".absolute.flex", cardsCol);
        badgeStats.forEach((badge, index) => {
          badge.setAttribute("data-aos", "zoom-in-up");
          badge.setAttribute("data-aos-delay", `${300 + index * 100}`);
        });
      }
    }

    // 8. Testimonials Section
    const testiSection = $("#testimonials");
    if (testiSection) {
      const testiCards = $$(".grid > div", testiSection);
      testiCards.forEach((card, index) => {
        card.setAttribute("data-aos", "fade-up");
        card.setAttribute("data-aos-delay", `${index * 100}`);
      });
    }

    // 9. General Blog & Feasibility Cards Stagger
    $$(".feasibility-card, .blog-card, .post-card").forEach((card, index) => {
      card.setAttribute("data-aos", "fade-up");
      card.setAttribute("data-aos-delay", `${(index % 3) * 100}`);
    });

    // 10. Contact Us Page Template dynamic animations
    const contactFormPage = $(
      'form[data-form-name="نموذج التواصل - صفحة تواصل معنا"]',
    );
    if (contactFormPage) {
      contactFormPage.setAttribute("data-aos", "fade-left");
      const contactCardsContainer = contactFormPage.previousElementSibling;
      if (contactCardsContainer) {
        const contactCards = $$("article", contactCardsContainer);
        contactCards.forEach((card, index) => {
          card.setAttribute("data-aos", "fade-up");
          card.setAttribute("data-aos-delay", `${index * 100}`);
        });
        const mapContainer = contactCardsContainer.firstElementChild;
        if (mapContainer) {
          mapContainer.setAttribute("data-aos", "zoom-in");
        }
      }
    }

    // 11. Our Services Page Template dynamic animations
    const servicesGridPage = $$(".bs-service-card");
    if (servicesGridPage.length > 0) {
      servicesGridPage.forEach((card, index) => {
        card.setAttribute("data-aos", "fade-up");
        card.setAttribute("data-aos-delay", `${index * 80}`);
      });
      const bottomPromoPage = $("main#main-content > section");
      if (bottomPromoPage) {
        bottomPromoPage.setAttribute("data-aos", "fade-up");
      }
    }

    // 12. Sidebars and widgets animations
    $$(
      "aside:not(#mobileMenu), .sidebar, .feasibility-widget, .widget",
    ).forEach((el, index) => {
      if (!el.hasAttribute("data-aos")) {
        el.setAttribute("data-aos", "fade-up");
        el.setAttribute("data-aos-delay", `${(index % 3) * 100}`);
      }
    });

    // 13. Generic site-wide containers/layouts
    $$(
      ".entry-content, .entry-content > *, .bs-container > section, .bs-card, main article",
    ).forEach((el) => {
      if (!el.hasAttribute("data-aos")) {
        el.setAttribute("data-aos", "fade-up");
      }
    });
  };

  const initMotion = () => {
    if (reducedMotion.matches || typeof window.AOS?.init !== "function") return;
    setupDynamicAos();
    window.AOS.init({
      once: true,
      offset: 60,
      duration: 650,
      easing: "ease-out-cubic",
    });
  };

  /* ------------------------------------------------------------------ */
  /* 4. AJAX Forms                                                     */
  /* ------------------------------------------------------------------ */

  const showFormMessage = (el, text, isError = false) => {
    if (!el) return;
    el.textContent = text;
    el.className = isError
      ? "mt-2 text-center text-sm font-bold text-red-600"
      : "mt-2 text-center text-sm font-bold text-green-600";
    el.hidden = false;
  };

  const initAjaxForms = () => {
    if (!window.istiqrar?.ajaxUrl) return;

    $$("[data-ajax-form]").forEach((form) => {
      const msgEl = form.querySelector("[data-form-message]");
      const submitBtn = form.querySelector('[type="submit"]');

      form.addEventListener("submit", async (e) => {
        e.preventDefault();
        if (form.dataset.submitting === "1") return;

        if (!form.checkValidity()) {
          form.reportValidity();
          return;
        }

        form.dataset.submitting = "1";
        if (submitBtn) submitBtn.disabled = true;
        if (msgEl) msgEl.hidden = true;

        const data = new FormData(form);
        data.append("nonce", istiqrar.nonce);
        data.append("page_url", window.location.href);
        data.append("page_title", document.title);
        if (!data.get("form_name") && form.dataset.formName) {
          data.set("form_name", form.dataset.formName);
        }

        const originalText = submitBtn?.textContent;
        if (submitBtn) submitBtn.textContent = istiqrar.i18n.sending;

        try {
          const res = await fetch(istiqrar.ajaxUrl, {
            method: "POST",
            body: data,
            credentials: "same-origin",
          });
          const json = await res.json();

          if (!res.ok || !json.success) {
            throw new Error(json.data?.message || istiqrar.i18n.error);
          }

          form.reset();
          showFormMessage(
            msgEl,
            json.data?.message || istiqrar.i18n.success,
            false,
          );
        } catch (err) {
          showFormMessage(msgEl, err.message || istiqrar.i18n.error, true);
        } finally {
          form.dataset.submitting = "0";
          if (submitBtn) {
            submitBtn.disabled = false;
            if (originalText) submitBtn.textContent = originalText;
          }
        }
      });
    });
  };

  /* ------------------------------------------------------------------ */
  /* 5. Contact Popup                                                  */
  /* ------------------------------------------------------------------ */

  const initContactPopup = () => {
    const popup = $("#contact-popup");
    const openBtn = $("#open-popup-btn");
    if (!popup) return;

    const panel = popup.firstElementChild;

    const close = () => {
      popup.classList.add("opacity-0");
      popup.setAttribute("aria-hidden", "true");
      panel?.classList.add("scale-95");
      document.body.style.overflow = "";
      window.setTimeout(() => {
        popup.classList.add("hidden");
        popup.classList.remove("flex");
      }, 300);
      openBtn?.focus();
    };

    const open = () => {
      popup.classList.remove("hidden");
      popup.classList.add("flex");
      popup.setAttribute("aria-hidden", "false");
      document.body.style.overflow = "hidden";
      requestAnimationFrame(() => {
        popup.classList.remove("opacity-0");
        panel?.classList.remove("scale-95");
      });
      getFocusable(popup)[0]?.focus();
    };

    openBtn?.addEventListener("click", open);
    $$(".close-popup-btn", popup).forEach((btn) =>
      btn.addEventListener("click", close),
    );
    popup.addEventListener("click", (e) => {
      if (e.target === popup) close();
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && popup.classList.contains("flex")) close();
    });
  };

  /* ------------------------------------------------------------------ */
  /* 6. Secure Chat Widget                                             */
  /* ------------------------------------------------------------------ */

  const initChat = () => {
    const chatBtn = $("#chatButton");
    const modal = $("#chatModal");
    const container = $("#messageContainer");
    const input = $("#userTextInput");
    const formWrap = $("#chatFormContainer");
    const inputWrap = $("#userInputWrapper");
    const closeBtn = $("#closeChatBtn");
    const promoBubble = $("#chatPromoBubble");
    const closePromoBtn = $("#closePromoBubble");
    const promoContent = $("#promoBubbleContent");

    if (!chatBtn || !modal || !container || !window.istiqrar?.ajaxUrl) return;

    let step = 0;
    let promoBubbleShown = false;
    let promoBubbleClosed = false;

    const playNotificationSound = () => {
      try {
        const AudioContext = window.AudioContext || window.webkitAudioContext;
        if (!AudioContext) return;
        const ctx = new AudioContext();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();

        osc.type = "sine";
        osc.frequency.setValueAtTime(600, ctx.currentTime);
        osc.frequency.setValueAtTime(900, ctx.currentTime + 0.08);

        gain.gain.setValueAtTime(0.08, ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.35);

        osc.connect(gain);
        gain.connect(ctx.destination);

        osc.start();
        osc.stop(ctx.currentTime + 0.35);
      } catch (e) {
        console.warn("Audio playback blocked or failed:", e);
      }
    };

    const showPromoBubble = () => {
      if (
        promoBubbleClosed ||
        promoBubbleShown ||
        !modal.classList.contains("opacity-0")
      )
        return;
      promoBubbleShown = true;
      if (promoBubble) {
        promoBubble.classList.remove(
          "opacity-0",
          "pointer-events-none",
          "translate-y-4",
        );
        promoBubble.classList.add(
          "opacity-100",
          "pointer-events-auto",
          "translate-y-0",
        );
        playNotificationSound();
      }
    };

    const hidePromoBubble = (permanently = false) => {
      if (permanently) {
        promoBubbleClosed = true;
      }
      if (promoBubble) {
        promoBubble.classList.remove(
          "opacity-100",
          "pointer-events-auto",
          "translate-y-0",
        );
        promoBubble.classList.add(
          "opacity-0",
          "pointer-events-none",
          "translate-y-4",
        );
      }
    };

    let introMessage = "";

    const addMessage = (text, isBot = true) => {
      const row = document.createElement("div");
      row.className = `flex ${isBot ? "justify-start" : "justify-end"} mb-2 chat-message-anim`;

      const bubble = document.createElement("div");
      bubble.className = `${isBot ? "bg-gray-100 text-gray-800" : "bg-blue-600 text-white"} p-3 rounded-xl text-sm max-w-[80%]`;
      bubble.textContent = text;

      row.appendChild(bubble);
      container.appendChild(row);
      container.scrollTop = container.scrollHeight;
    };

    const showChatBtn = () => {
      chatBtn.classList.remove("opacity-0", "pointer-events-none", "scale-95");
      chatBtn.classList.add("opacity-100", "pointer-events-auto", "scale-100");
    };

    const hideChatBtn = () => {
      chatBtn.classList.remove(
        "opacity-100",
        "pointer-events-auto",
        "scale-100",
      );
      chatBtn.classList.add("opacity-0", "pointer-events-none", "scale-95");
    };

    const openChat = () => {
      hidePromoBubble(false);
      hideChatBtn();
      modal.classList.remove(
        "opacity-0",
        "pointer-events-none",
        "translate-y-4",
        "scale-95",
      );
      modal.classList.add(
        "opacity-100",
        "pointer-events-auto",
        "translate-y-0",
        "scale-100",
      );
      modal.setAttribute("aria-hidden", "false");
      if (step === 0) {
        window.setTimeout(() => {
          addMessage("تواصل الان وأحصل علي خصم 15% بمناسبة طلبك الأول");
          step = 1;
        }, 500);
      }
    };

    const closeChat = () => {
      modal.classList.remove(
        "opacity-100",
        "pointer-events-auto",
        "translate-y-0",
        "scale-100",
      );
      modal.classList.add(
        "opacity-0",
        "pointer-events-none",
        "translate-y-4",
        "scale-95",
      );
      modal.setAttribute("aria-hidden", "true");
      hidePromoBubble(true);
      showChatBtn();
    };

    chatBtn.addEventListener("click", () => {
      if (modal.classList.contains("opacity-0")) {
        openChat();
      } else {
        closeChat();
      }
    });

    closeBtn?.addEventListener("click", closeChat);

    // Scroll trigger for promo bubble
    window.addEventListener("scroll", () => {
      if (window.scrollY > 200) {
        showPromoBubble();
      }
    });

    // Close button on promo bubble
    closePromoBtn?.addEventListener("click", (e) => {
      e.stopPropagation();
      hidePromoBubble(true);
    });

    // Clicking the promo bubble body opens the chat
    promoContent?.addEventListener("click", (e) => {
      e.stopPropagation();
      openChat();
    });

    const submitChatForm = async (formRoot) => {
      const nameEl = $("#chatName", formRoot);
      const phoneEl = $("#chatPhone", formRoot);
      const ideaEl = $("#chatProjectIdea", formRoot);
      const msgEl = $("#chatFormMessage", formRoot);
      const submitBtn = $("#chatSubmitBtn", formRoot);

      const name = nameEl?.value.trim() || "";
      const phone = phoneEl?.value.trim() || "";
      const projectIdea = ideaEl?.value.trim() || "";

      if (!name || !phone) {
        if (msgEl) {
          msgEl.textContent = "يرجى إدخال الاسم ورقم الهاتف";
          msgEl.className = "text-sm text-center text-red-600 font-bold";
          msgEl.hidden = false;
        }
        return;
      }

      if (submitBtn) submitBtn.disabled = true;

      const data = new FormData();
      data.append("action", "istiqrar_chat");
      data.append("nonce", istiqrar.nonce);
      data.append("form_name", "نموذج اتصل بنا - الدردشة السريعة");
      data.append("page_url", window.location.href);
      data.append("page_title", document.title);
      data.append("name", name);
      data.append("phone", phone);
      data.append("project_idea", projectIdea);
      if (introMessage) data.append("intro_message", introMessage);

      try {
        const res = await fetch(istiqrar.ajaxUrl, {
          method: "POST",
          body: data,
          credentials: "same-origin",
        });
        const json = await res.json();

        if (!res.ok || !json.success) {
          throw new Error(json.data?.message || istiqrar.i18n.error);
        }

        formWrap.classList.add("transition-all", "duration-300", "opacity-0");
        window.setTimeout(() => {
          formWrap.innerHTML =
            '<div class="bg-green-50 p-3 rounded text-sm text-center text-green-700 font-bold transition-all duration-300 opacity-0 scale-95" id="chatSuccessMsg">✅ تم استلام بياناتك، شكراً لك!</div>';
          const successEl = $("#chatSuccessMsg");
          requestAnimationFrame(() => {
            successEl.classList.remove("opacity-0", "scale-95");
            successEl.classList.add("opacity-100", "scale-100");
            formWrap.classList.remove("opacity-0");
          });
        }, 300);
        step = 3;
      } catch (err) {
        if (msgEl) {
          msgEl.textContent = err.message || istiqrar.i18n.error;
          msgEl.className = "text-sm text-center text-red-600 font-bold";
          msgEl.hidden = false;
        }
        if (submitBtn) submitBtn.disabled = false;
      }
    };

    const handleSend = () => {
      if (!input?.value.trim()) return;

      introMessage = input.value.trim();
      addMessage(introMessage, false);
      input.value = "";

      if (step === 1 && formWrap && inputWrap) {
        window.setTimeout(() => {
          addMessage("حياك الله ضع رقم جوالك ومعلومات مشروعك وراح نتواصل معك​");

          inputWrap.classList.add("opacity-0", "scale-95");
          window.setTimeout(() => {
            inputWrap.classList.add("hidden");
            formWrap.innerHTML = "";
            formWrap.insertAdjacentHTML(
              "beforeend",
              `<div class="space-y-2 mt-2 opacity-0 scale-95 transition-all duration-300" id="secureChatForm">
                <input type="text" id="chatName" maxlength="160" placeholder="الاسم" class="w-full border p-2 rounded text-sm outline-none" required>
                <input type="tel" id="chatPhone" maxlength="40" placeholder="الهاتف" class="w-full text-right border p-2 rounded text-sm outline-none" required>
                <textarea id="chatProjectIdea" maxlength="3000" rows="3" placeholder="فكره عن المشروع" class="w-full border p-2 rounded text-sm outline-none resize-none"></textarea>
                <button type="button" id="chatSubmitBtn" class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded text-sm font-bold transition">إرسال البيانات</button>
                <div id="chatFormMessage" class="text-sm text-center hidden" role="status" aria-live="polite"></div>
              </div>`,
            );

            const chatForm = $("#secureChatForm");
            if (chatForm) {
              requestAnimationFrame(() => {
                chatForm.classList.remove("opacity-0", "scale-95");
                chatForm.classList.add("opacity-100", "scale-100");
              });
            }

            $("#chatSubmitBtn", formWrap)?.addEventListener("click", () =>
              submitChatForm(formWrap),
            );
            step = 2;
          }, 300);
        }, 800);
      }
    };

    $("#chatSendBtn")?.addEventListener("click", handleSend);
    input?.addEventListener("keydown", (e) => {
      if (e.key === "Enter") handleSend();
    });
  };

  /* ------------------------------------------------------------------ */
  /* Boot (Initialize all modules)                                     */
  /* ------------------------------------------------------------------ */

  document.addEventListener("DOMContentLoaded", () => {
    initMobileMenu();
    initMobileSubmenus();
    initStickyHeader();
    initMotion();
    initAjaxForms();
    initContactPopup();
    initChat();
  });
})();
