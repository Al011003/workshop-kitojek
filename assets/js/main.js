document.addEventListener("DOMContentLoaded", () => {
  // ─── 1. THEME TOGGLE ───────────────────────────────────
  const themeToggle = document.getElementById("themeToggle");
  const html = document.documentElement;
  const savedTheme = localStorage.getItem("theme") || "dark";
  html.setAttribute("data-theme", savedTheme);

  themeToggle?.addEventListener("click", () => {
    const current = html.getAttribute("data-theme");
    const next = current === "dark" ? "light" : "dark";
    html.setAttribute("data-theme", next);
    localStorage.setItem("theme", next);
  });

  // ─── 2. NAVBAR SCROLL EFFECT ───────────────────────────
  const navbar = document.getElementById("navbar");
  const onScroll = () => {
    if (window.scrollY > 30) {
      navbar?.classList.add("scrolled");
    } else {
      navbar?.classList.remove("scrolled");
    }
  };
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  // ─── 3. HAMBURGER MOBILE MENU ──────────────────────────
  const hamburger = document.getElementById("hamburger");
  const mobileMenu = document.getElementById("mobileMenu");

  hamburger?.addEventListener("click", () => {
    hamburger.classList.toggle("open");
    mobileMenu?.classList.toggle("open");
  });

  // Close menu on mobile link click
  document.querySelectorAll(".mobile-nav-link").forEach((link) => {
    link.addEventListener("click", () => {
      hamburger?.classList.remove("open");
      mobileMenu?.classList.remove("open");
    });
  });

  // ─── 4. DYNAMIC TEXT ROTATOR ───────────────────────────
  const items = document.querySelectorAll(".dynamic-item");
  let currentIndex = 0;

  if (items.length > 0) {
    const rotateDynamic = () => {
      const current = items[currentIndex];
      const next = items[(currentIndex + 1) % items.length];

      current.classList.add("exit");
      setTimeout(() => {
        current.classList.remove("active", "exit");
        currentIndex = (currentIndex + 1) % items.length;
        next.classList.add("active");
      }, 450);
    };

    setInterval(rotateDynamic, 2800);
  }

  // ─── 5. PARTICLES BACKGROUND ───────────────────────────
  const particleContainer = document.getElementById("particles");
  if (particleContainer) {
    const createParticle = () => {
      const p = document.createElement("div");
      p.className = "particle";
      const x = Math.random() * 100;
      const duration = 6 + Math.random() * 10;
      const delay = Math.random() * 8;
      const size = 1 + Math.random() * 3;
      p.style.cssText = `
        left: ${x}%;
        width: ${size}px;
        height: ${size}px;
        animation-duration: ${duration}s;
        animation-delay: ${delay}s;
      `;
      particleContainer.appendChild(p);
      setTimeout(() => p.remove(), (duration + delay) * 1000);
    };
    // Initial burst
    for (let i = 0; i < 20; i++) createParticle();
    // Ongoing
    setInterval(createParticle, 600);
  }

  // ─── 6. SCROLL REVEAL ANIMATIONS ──────────────────────
  const animateElements = document.querySelectorAll("[data-animate]");
  const revealObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const delay = parseInt(entry.target.getAttribute("data-delay")) || 0;
          setTimeout(() => {
            entry.target.classList.add("animated");
          }, delay);
          revealObserver.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.1, rootMargin: "0px 0px -60px 0px" },
  );

  animateElements.forEach((el) => revealObserver.observe(el));

  // ─── 7. COUNT-UP ANIMATION ─────────────────────────────
  const countUps = document.querySelectorAll(".count-up");
  const countObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const el = entry.target;
          const parent = el.closest(".hero-stat");
          const target = parseInt(parent?.getAttribute("data-count") || "0");
          let start = 0;
          const duration = 1800;
          const step = (timestamp) => {
            if (!start) start = timestamp;
            const progress = Math.min((timestamp - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.floor(eased * target);
            if (progress < 1) requestAnimationFrame(step);
            else el.textContent = target;
          };
          requestAnimationFrame(step);
          countObserver.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.5 },
  );

  countUps.forEach((el) => countObserver.observe(el));

  // ─── 8. COUNTDOWN TIMER ─────────────────────────────────
  const earlyBirdEnd = new Date();
  earlyBirdEnd.setDate(earlyBirdEnd.getDate() + 7); // 7 days from now
  earlyBirdEnd.setHours(23, 59, 59, 0);

  const updateCountdown = () => {
    const now = new Date();
    const diff = Math.max(earlyBirdEnd - now, 0);
    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
    const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const mins = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
    const secs = Math.floor((diff % (1000 * 60)) / 1000);

    const pad = (n) => String(n).padStart(2, "0");

    // Hero countdown
    const cdDays = document.getElementById("cdDays");
    const cdHours = document.getElementById("cdHours");
    const cdMins = document.getElementById("cdMins");
    const cdSecs = document.getElementById("cdSecs");
    if (cdDays) cdDays.textContent = pad(days);
    if (cdHours) cdHours.textContent = pad(hours);
    if (cdMins) cdMins.textContent = pad(mins);
    if (cdSecs) cdSecs.textContent = pad(secs);

    // Pricing mini countdown
    const pcdDays = document.getElementById("pcdDays");
    const pcdHours = document.getElementById("pcdHours");
    const pcdMins = document.getElementById("pcdMins");
    if (pcdDays) pcdDays.textContent = pad(days);
    if (pcdHours) pcdHours.textContent = pad(hours);
    if (pcdMins) pcdMins.textContent = pad(mins);
  };
  updateCountdown();
  setInterval(updateCountdown, 1000);

  // ─── 9. CURRICULUM TABS ─────────────────────────────────
  const tabBtns = document.querySelectorAll(".tab-btn");
  const tabPanels = document.querySelectorAll(".tab-panel");

  tabBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      const tab = parseInt(btn.getAttribute("data-tab"));

      tabBtns.forEach((b) => b.classList.remove("active"));
      tabPanels.forEach((p) => p.classList.remove("active"));

      btn.classList.add("active");
      const panel = document.querySelector(`.tab-panel[data-panel="${tab}"]`);
      if (panel) {
        panel.classList.add("active");
        // Re-trigger topic animations
        panel.querySelectorAll(".panel-topic").forEach((el) => {
          el.style.animation = "none";
          el.offsetHeight; // reflow
          el.style.animation = "";
        });
      }
    });
  });

  // ─── 10. TESTIMONIAL SLIDER ─────────────────────────────
  const track = document.getElementById("testimonialTrack");
  const cards = track
    ? Array.from(track.querySelectorAll(".testimonial-card"))
    : [];
  const dotsContainer = document.getElementById("testiDots");
  const prevBtn = document.getElementById("testiPrev");
  const nextBtn = document.getElementById("testiNext");

  if (cards.length > 0 && dotsContainer) {
    let currentSlide = 0;
    const visibleCount =
      window.innerWidth >= 1024 ? 3 : window.innerWidth >= 768 ? 2 : 1;
    const totalSlides = Math.max(1, cards.length - visibleCount + 1);

    // Create dots
    for (let i = 0; i < totalSlides; i++) {
      const dot = document.createElement("button");
      dot.className = `testi-dot${i === 0 ? " active" : ""}`;
      dot.setAttribute("aria-label", `Slide ${i + 1}`);
      dot.addEventListener("click", () => goToSlide(i));
      dotsContainer.appendChild(dot);
    }

    const goToSlide = (index) => {
      currentSlide = Math.max(0, Math.min(index, totalSlides - 1));
      const offset = currentSlide * (100 / visibleCount);
      track.style.transform = `translateX(-${offset}%)`;
      track.style.transition = "transform 0.5s cubic-bezier(0.4, 0, 0.2, 1)";
      dotsContainer.querySelectorAll(".testi-dot").forEach((d, i) => {
        d.classList.toggle("active", i === currentSlide);
      });
    };

    // Make track a flex container
    track.style.cssText = `
      display: flex;
      gap: 1.5rem;
    `;
    cards.forEach((card) => {
      card.style.minWidth = `calc(${100 / visibleCount}% - 1rem)`;
      card.style.flexShrink = "0";
    });

    prevBtn?.addEventListener("click", () => goToSlide(currentSlide - 1));
    nextBtn?.addEventListener("click", () => goToSlide(currentSlide + 1));

    // Auto-advance
    let autoPlay = setInterval(
      () => goToSlide((currentSlide + 1) % totalSlides),
      4000,
    );
    track?.addEventListener("mouseenter", () => clearInterval(autoPlay));
    track?.addEventListener("mouseleave", () => {
      autoPlay = setInterval(
        () => goToSlide((currentSlide + 1) % totalSlides),
        4000,
      );
    });

    // Touch/swipe support
    let touchStartX = 0;
    track?.addEventListener(
      "touchstart",
      (e) => {
        touchStartX = e.touches[0].clientX;
      },
      { passive: true },
    );
    track?.addEventListener(
      "touchend",
      (e) => {
        const diff = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 50) {
          if (diff > 0) goToSlide(currentSlide + 1);
          else goToSlide(currentSlide - 1);
        }
      },
      { passive: true },
    );
  }

  // ─── 11. FAQ ACCORDION ──────────────────────────────────
  document.querySelectorAll(".faq-question").forEach((btn) => {
    btn.addEventListener("click", () => {
      const item = btn.closest(".faq-item");
      const answer = item.querySelector(".faq-answer");
      const isOpen = btn.getAttribute("aria-expanded") === "true";

      // Close all others
      document.querySelectorAll(".faq-question").forEach((other) => {
        if (other !== btn) {
          other.setAttribute("aria-expanded", "false");
          other
            .closest(".faq-item")
            .querySelector(".faq-answer")
            ?.classList.remove("open");
        }
      });

      btn.setAttribute("aria-expanded", String(!isOpen));
      answer?.classList.toggle("open", !isOpen);
    });
  });

  // ─── 12. STICKY CTA (mobile) ────────────────────────────
  const stickyCta = document.getElementById("stickyCta");
  if (stickyCta && window.innerWidth <= 768) {
    const heroSection = document.getElementById("hero");
    const footerSection = document.getElementById("footer");

    const stickyObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) {
            stickyCta.classList.add("visible");
          } else {
            stickyCta.classList.remove("visible");
          }
        });
      },
      { threshold: 0.1 },
    );

    if (heroSection) stickyObserver.observe(heroSection);
  }

  // ─── 13. SMOOTH SCROLL FOR ANCHORS ──────────────────────
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", (e) => {
      const target = document.querySelector(anchor.getAttribute("href"));
      if (target) {
        e.preventDefault();
        const navbarH = navbar?.offsetHeight || 72;
        const top =
          target.getBoundingClientRect().top + window.scrollY - navbarH - 20;
        window.scrollTo({ top, behavior: "smooth" });
      }
    });
  });

  // ─── 14. ACTIVE NAV LINK on scroll ──────────────────────
  const sections = document.querySelectorAll("section[id]");
  const navLinks = document.querySelectorAll(".nav-link");

  const activeNavObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          navLinks.forEach((link) => {
            link.classList.toggle(
              "active",
              link.getAttribute("href") === `#${entry.target.id}`,
            );
          });
        }
      });
    },
    { threshold: 0.4 },
  );

  sections.forEach((s) => activeNavObserver.observe(s));

  // ─── 15. FLOAT BADGES VISIBILITY ───────────────────────
  setTimeout(() => {
    document.querySelectorAll(".float-badge").forEach((badge) => {
      badge.classList.add("visible");
    });
  }, 800);

  // ─── 16. SEATS BAR ANIMATION ──────────────────────────
  const seatsBars = document.querySelectorAll(
    ".seats-bar__fill, .seats-left__fill",
  );
  const seatsObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.style.animation = "fillGrow 1.5s ease-out forwards";
          seatsObserver.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.5 },
  );
  seatsBars.forEach((bar) => seatsObserver.observe(bar));

  // ─── 17. CURSOR GLOW EFFECT (desktop) ──────────────────
  if (window.innerWidth > 768) {
    const glow = document.createElement("div");
    glow.style.cssText = `
      position: fixed;
      width: 300px;
      height: 300px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(34,197,94,0.04) 0%, transparent 70%);
      pointer-events: none;
      z-index: 9999;
      transform: translate(-50%, -50%);
      transition: left 0.12s ease, top 0.12s ease;
    `;
    document.body.appendChild(glow);
    document.addEventListener("mousemove", (e) => {
      glow.style.left = e.clientX + "px";
      glow.style.top = e.clientY + "px";
    });
  }

  // ─── 18. CARD TILT EFFECT ───────────────────────────────
  document
    .querySelectorAll(".speaker-card, .problem-card, .pricing-card")
    .forEach((card) => {
      card.addEventListener("mousemove", (e) => {
        const rect = card.getBoundingClientRect();
        const x = ((e.clientX - rect.left) / rect.width - 0.5) * 8;
        const y = ((e.clientY - rect.top) / rect.height - 0.5) * -8;
        card.style.transform = `perspective(800px) rotateY(${x}deg) rotateX(${y}deg) translateY(-4px)`;
      });
      card.addEventListener("mouseleave", () => {
        card.style.transform = "";
      });
    });

  // ─── 19. SALES NUMBERS — GREEN PARTICLE CANVAS (center) ─
  const salesCanvas = document.getElementById("salesCanvas");
  if (salesCanvas) {
    const ctx = salesCanvas.getContext("2d");
    let cW, cH;

    const resizeCanvas = () => {
      cW = salesCanvas.width = salesCanvas.offsetWidth;
      cH = salesCanvas.height = salesCanvas.offsetHeight;
    };
    resizeCanvas();
    window.addEventListener("resize", resizeCanvas);

    // Particles radiate from center outward, fade out before edges
    class CenterParticle {
      constructor() {
        this.init(true);
      }
      init(stagger = false) {
        this.x = cW / 2 + (Math.random() - 0.5) * 40;
        this.y = cH / 2 + (Math.random() - 0.5) * 40;
        const angle = Math.random() * Math.PI * 2;
        const spd = 0.2 + Math.random() * 0.8;
        this.vx = Math.cos(angle) * spd;
        this.vy = Math.sin(angle) * spd;
        this.r = 1 + Math.random() * 2.2;
        this.maxLife = 140 + Math.random() * 160;
        this.life = stagger ? Math.random() * this.maxLife : 0;
        this.color = Math.random() > 0.4 ? "34,197,94" : "74,222,128";
      }
      update() {
        this.x += this.vx;
        this.y += this.vy;
        this.life++;
        if (this.life >= this.maxLife) this.init();
      }
      get alpha() {
        const p = this.life / this.maxLife;
        if (p < 0.15) return (p / 0.15) * 0.55;
        if (p > 0.65) return ((1 - p) / 0.35) * 0.55;
        return 0.55;
      }
      draw() {
        ctx.save();
        ctx.globalAlpha = this.alpha;
        ctx.shadowBlur = 8;
        ctx.shadowColor = "rgba(34,197,94,0.7)";
        ctx.fillStyle = `rgb(${this.color})`;
        ctx.beginPath();
        ctx.arc(this.x, this.y, this.r, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();
      }
    }

    const PCOUNT = 80;
    const pts = Array.from({ length: PCOUNT }, () => new CenterParticle());

    let snAnimId,
      snVisible = false;
    const snSection = document.getElementById("sales-numbers");

    const drawLoop = () => {
      ctx.clearRect(0, 0, cW, cH);
      pts.forEach((p) => {
        p.update();
        p.draw();
      });
      snAnimId = requestAnimationFrame(drawLoop);
    };

    new IntersectionObserver(
      (entries) => {
        if (entries[0].isIntersecting && !snVisible) {
          snVisible = true;
          drawLoop();
        } else if (!entries[0].isIntersecting && snVisible) {
          snVisible = false;
          cancelAnimationFrame(snAnimId);
        }
      },
      { threshold: 0.05 },
    ).observe(snSection || document.body);
  }

  // ─── 20. SALES NUMBERS — FREE FLOATING LOGOS (Mobbin style) ─
  (() => {
    const field = document.getElementById("snLogosField");
    const section = document.getElementById("sales-numbers");
    const logos = field ? Array.from(field.querySelectorAll(".sn-logo")) : [];
    if (!logos.length || !field || !section) return;

    // Safe zones: keep logos away from center text area
    // Each logo has: x, y (center %), vx, vy, wobblePhase, wobbleAmp
    const states = [];

    const isSafe = (x, y, w, h) => {
      // Avoid center 38% wide x 60% tall
      const cx = w / 2,
        cy = h / 2;
      const forbidW = w * 0.38,
        forbidH = h * 0.6;
      return !(
        x > cx - forbidW / 2 - 50 &&
        x < cx + forbidW / 2 + 50 &&
        y > cy - forbidH / 2 - 30 &&
        y < cy + forbidH / 2 + 30
      );
    };

    const randomPos = (w, h, logoSize) => {
      let x,
        y,
        tries = 0;
      do {
        x = logoSize / 2 + Math.random() * (w - logoSize);
        y = logoSize / 2 + Math.random() * (h - logoSize);
        tries++;
      } while (!isSafe(x, y, w, h) && tries < 60);
      return { x, y };
    };

    const init = () => {
      const w = section.offsetWidth;
      const h = section.offsetHeight;
      const logoSize = w < 480 ? 46 : w < 768 ? 56 : 72;

      states.length = 0;
      logos.forEach((logo, i) => {
        logo.style.width = logoSize + "px";
        logo.style.height = logoSize + "px";
        const { x, y } = randomPos(w, h, logoSize);
        // Very slow drift
        const angle = Math.random() * Math.PI * 2;
        const spd = 0.025 + Math.random() * 0.035;
        states.push({
          x,
          y,
          vx: Math.cos(angle) * spd,
          vy: Math.sin(angle) * spd,
          wobblePhase: Math.random() * Math.PI * 2,
          wobbleAmp: 0.3 + Math.random() * 0.5,
          wobbleSpd: 0.003 + Math.random() * 0.003,
        });
        logo.style.left = x + "px";
        logo.style.top = y + "px";
        logo.style.transform = "translate(-50%,-50%)";
        logo.style.opacity = "0";
        logo.style.transition = "opacity 0.6s ease";
        setTimeout(
          () => {
            logo.style.opacity = "1";
          },
          300 + i * 80,
        );
      });
    };

    let floatAnimId,
      floatVisible = false,
      floatT = 0;

    const animate = () => {
      const w = section.offsetWidth;
      const h = section.offsetHeight;
      const logoSize = w < 480 ? 46 : w < 768 ? 56 : 72;
      floatT++;

      logos.forEach((logo, i) => {
        const s = states[i];
        if (!s) return;

        // Wobble
        s.x +=
          s.vx + Math.sin(floatT * s.wobbleSpd + s.wobblePhase) * s.wobbleAmp;
        s.y +=
          s.vy +
          Math.cos(floatT * s.wobbleSpd + s.wobblePhase * 1.3) *
            s.wobbleAmp *
            0.6;

        // Bounce off edges
        const margin = logoSize / 2 + 8;
        if (s.x < margin || s.x > w - margin) {
          s.vx *= -1;
          s.x = Math.max(margin, Math.min(w - margin, s.x));
        }
        if (s.y < margin || s.y > h - margin) {
          s.vy *= -1;
          s.y = Math.max(margin, Math.min(h - margin, s.y));
        }

        // Nudge away from center zone
        const cx = w / 2,
          cy = h / 2;
        const dx = s.x - cx,
          dy = s.y - cy;
        const forbidW = w * 0.2,
          forbidH = h * 0.32;
        if (Math.abs(dx) < forbidW && Math.abs(dy) < forbidH) {
          s.vx += dx > 0 ? 0.015 : -0.015;
          s.vy += dy > 0 ? 0.015 : -0.015;
        }

        // Speed cap
        const maxSpd = 0.55;
        const spd = Math.sqrt(s.vx ** 2 + s.vy ** 2);
        if (spd > maxSpd) {
          s.vx = (s.vx / spd) * maxSpd;
          s.vy = (s.vy / spd) * maxSpd;
        }

        logo.style.left = s.x + "px";
        logo.style.top = s.y + "px";
      });

      floatAnimId = requestAnimationFrame(animate);
    };

    new IntersectionObserver(
      (entries) => {
        if (entries[0].isIntersecting && !floatVisible) {
          floatVisible = true;
          init();
          animate();
        } else if (!entries[0].isIntersecting && floatVisible) {
          floatVisible = false;
          cancelAnimationFrame(floatAnimId);
        }
      },
      { threshold: 0.05 },
    ).observe(section);

    window.addEventListener("resize", () => {
      if (floatVisible) init();
    });
  })();

  // ─── 21. SALES NUMBERS — COUNT-UP ───────────────────────
  const snStats = document.querySelectorAll(".sn-stat");
  const snObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const el = entry.target;
          const countEl = el.querySelector(".sn-count");
          const target = parseInt(el.getAttribute("data-count") || "0");
          if (!countEl || el.dataset.counted) return;
          el.dataset.counted = "1";

          let start = null;
          const duration = 2200;
          const step = (ts) => {
            if (!start) start = ts;
            const prog = Math.min((ts - start) / duration, 1);
            const eased = 1 - Math.pow(1 - prog, 4);
            countEl.textContent = Math.floor(eased * target).toLocaleString(
              "id-ID",
            );
            if (prog < 1) requestAnimationFrame(step);
            else countEl.textContent = target.toLocaleString("id-ID");
          };
          requestAnimationFrame(step);
          snObserver.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.4 },
  );
  snStats.forEach((el) => snObserver.observe(el));

  console.log(
    "%c⚙ HeavySkills Loaded",
    "color: #22c55e; font-size: 16px; font-weight: bold;",
  );
});

(() => {
  const slides = document.querySelectorAll(".screen-slide");
  if (!slides.length) return;

  // Create dots
  const phoneWrap = document.querySelector(".hero__phone-wrap");
  const dotsWrap = document.createElement("div");
  dotsWrap.className = "phone__screen-dots";
  slides.forEach((_, i) => {
    const dot = document.createElement("div");
    dot.className = "screen-dot" + (i === 0 ? " active" : "");
    dotsWrap.appendChild(dot);
  });
  phoneWrap?.after(dotsWrap);

  const dots = dotsWrap.querySelectorAll(".screen-dot");
  let current = 0;

  const goTo = (idx) => {
    slides[current].classList.remove("active");
    dots[current].classList.remove("active");
    current = (idx + slides.length) % slides.length;
    slides[current].classList.add("active");
    dots[current].classList.add("active");
  };

  setInterval(() => goTo(current + 1), 3000);
})();

console.log(
  "%c⚙ HeavySkills Loaded",
  "color: #22c55e; font-size: 16px; font-weight: bold;",
);
