(() => {
  "use strict";

  const reducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
  ).matches;

  const initLoadMore = () => {
    const button = document.getElementById("feasibilityLoadMore");
    const grid = document.getElementById("feasibilityStudiesGrid");

    if (!button || !grid || !window.istiqrarFeasibility) return;

    button.addEventListener("click", async () => {
      if (button.disabled) return;

      const label = button.querySelector("[data-load-more-label]");
      const originalLabel = label?.textContent || istiqrarFeasibility.i18n.more;
      const data = new FormData();

      data.append("action", "istiqrar_load_feasibility");
      data.append("nonce", istiqrarFeasibility.nonce);
      data.append("offset", button.dataset.offset || "14");
      data.append("termId", button.dataset.term || "0");

      button.disabled = true;
      if (label) label.textContent = istiqrarFeasibility.i18n.loading;

      try {
        const response = await fetch(istiqrarFeasibility.ajaxUrl, {
          method: "POST",
          body: data,
          credentials: "same-origin",
        });
        const payload = await response.json();

        if (!response.ok || !payload.success) {
          throw new Error("Load more request failed");
        }

        const template = document.createElement("template");
        template.innerHTML = payload.data.html.trim();
        const cards = [...template.content.children];

        cards.forEach((card, index) => {
          card.classList.add("motion-card");
          if (!reducedMotion) {
            card.classList.add("feasibility-card-enter");
            card.style.setProperty("--card-delay", `${index * 55}ms`);
          }
          grid.appendChild(card);
          if (!reducedMotion) {
            requestAnimationFrame(() => card.classList.add("is-visible"));
          }
        });

        button.dataset.offset = String(payload.data.nextOffset);
        if (!payload.data.hasMore) {
          button.closest("div")?.remove();
        }
      } catch {
        if (label) label.textContent = istiqrarFeasibility.i18n.error;
        window.setTimeout(() => {
          if (label) label.textContent = originalLabel;
        }, 2200);
      } finally {
        if (document.body.contains(button)) {
          button.disabled = false;
          if (label?.textContent !== istiqrarFeasibility.i18n.error) {
            label.textContent = originalLabel;
          }
        }
      }
    });
  };

  const initTestimonials = () => {
    document.querySelectorAll("[data-testimonials]").forEach((widget) => {
      const slides = [...widget.querySelectorAll("[data-review-slide]")];
      const previous = widget.querySelector("[data-review-prev]");
      const next = widget.querySelector("[data-review-next]");
      let activeIndex = 0;
      let switching = false;

      if (slides.length < 2 || !previous || !next) return;

      const showSlide = (nextIndex, direction) => {
        if (switching || nextIndex === activeIndex) return;
        switching = true;

        const currentSlide = slides[activeIndex];
        const nextSlide = slides[nextIndex];
        currentSlide.classList.add(
          direction > 0 ? "is-leaving-left" : "is-leaving-right",
        );

        window.setTimeout(
          () => {
            currentSlide.hidden = true;
            currentSlide.classList.add("hidden");
            currentSlide.classList.remove(
              "is-leaving-left",
              "is-leaving-right",
            );
            currentSlide.setAttribute("aria-hidden", "true");

            nextSlide.hidden = false;
            nextSlide.classList.remove("hidden");
            nextSlide.classList.add(
              direction > 0 ? "is-entering-right" : "is-entering-left",
            );
            nextSlide.setAttribute("aria-hidden", "false");

            requestAnimationFrame(() => {
              nextSlide.classList.remove(
                "is-entering-right",
                "is-entering-left",
              );
            });

            activeIndex = nextIndex;
            window.setTimeout(
              () => {
                switching = false;
              },
              reducedMotion ? 0 : 260,
            );
          },
          reducedMotion ? 0 : 180,
        );
      };

      previous.addEventListener("click", () => {
        const nextIndex = (activeIndex - 1 + slides.length) % slides.length;
        showSlide(nextIndex, -1);
      });

      next.addEventListener("click", () => {
        const nextIndex = (activeIndex + 1) % slides.length;
        showSlide(nextIndex, 1);
      });
    });
  };

  const initStudyToc = () => {
    const widget = document.querySelector("[data-study-toc]");
    if (!widget) return;

    const toggle = widget.querySelector("[data-toc-toggle]");
    const panel = widget.querySelector("[data-toc-panel]");
    const chevron = widget.querySelector("[data-toc-chevron]");
    const links = [...widget.querySelectorAll("[data-toc-link]")];
    const scrollToTarget = (target, behavior = "smooth") => {
      const headerOffset = 132;
      const targetTop =
        target.getBoundingClientRect().top + window.scrollY - headerOffset;

      window.scrollTo({
        top: Math.max(0, targetTop),
        behavior: reducedMotion ? "auto" : behavior,
      });
    };

    toggle?.addEventListener("click", () => {
      const isOpen = toggle.getAttribute("aria-expanded") === "true";
      toggle.setAttribute("aria-expanded", String(!isOpen));
      panel?.classList.toggle("[grid-template-rows:0fr]", isOpen);
      panel?.classList.toggle("[grid-template-rows:1fr]", !isOpen);
      panel?.classList.toggle("opacity-70", isOpen);
      chevron?.classList.toggle("rotate-180", isOpen);
    });

    links.forEach((link) => {
      link.addEventListener("click", (event) => {
        const targetId = link.getAttribute("href")?.slice(0);
        const target = targetId ? document.getElementById(targetId) : null;
        if (!target) return;

        event.preventDefault();
        scrollToTarget(target);
        window.history.replaceState(null, "", `#${targetId}`);
      });
    });

    const initialTargetId = window.location.hash.slice(1);
    const initialTarget = initialTargetId
      ? document.getElementById(initialTargetId)
      : null;
    if (initialTarget) {
      window.setTimeout(() => scrollToTarget(initialTarget, "auto"), 120);
    }
  };

  document.addEventListener("DOMContentLoaded", () => {
    initLoadMore();
    initTestimonials();
    initStudyToc();
  });
})();
