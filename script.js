  // Sticky navbar only (top header scrolls away)
  const navbar = document.getElementById('navbar');
  const topHeader = document.getElementById('topHeader');
  const topHeaderToggle = document.getElementById('topHeaderToggle');
  const topHeaderRight = document.getElementById('topHeaderRight');
  const mobileMenu = document.getElementById('mobileMenu');
  const hamburger = document.getElementById('hamburger');

  const setNavHeight = () => {
    const navHeight = navbar.offsetHeight;
    document.documentElement.style.setProperty('--main-nav-height', `${navHeight}px`);
  };

  const updateMobileMenuPosition = () => {
    if (!mobileMenu.classList.contains('open')) return;
    const navBottom = navbar.getBoundingClientRect().bottom;
    mobileMenu.style.top = `${navBottom}px`;
    mobileMenu.style.maxHeight = `calc(100vh - ${navBottom}px)`;
  };

  const onScroll = () => {
    const pastTopHeader = window.scrollY >= topHeader.offsetHeight - 1;
    navbar.classList.toggle('is-stuck', pastTopHeader);
    updateMobileMenuPosition();
    updateFloatingCta();
    updateActiveNav();
  };

  const floatingCta = document.getElementById('floatingCta');
  const updateFloatingCta = () => {
    if (!floatingCta) return;
    const show = window.scrollY > window.innerHeight * 0.45;
    floatingCta.classList.toggle('visible', show);
  };

  const navLinks = document.querySelectorAll('.main-nav-links a[data-section], .mobile-menu a[data-section]');
  const sections = [...new Set(
    Array.from(navLinks)
      .map(link => link.getAttribute('data-section'))
      .filter(Boolean)
  )].map(id => document.getElementById(id)).filter(Boolean);

  const updateActiveNav = () => {
    if (!sections.length) return;
    const offset = navbar.offsetHeight + 24;
    let current = sections[0].id;

    sections.forEach(section => {
      const top = section.getBoundingClientRect().top;
      if (top <= offset) current = section.id;
    });

    navLinks.forEach(link => {
      const isActive = link.getAttribute('data-section') === current;
      link.classList.toggle('is-active', isActive);
      if (link.closest('.main-nav-links')) {
        if (isActive) link.setAttribute('aria-current', 'page');
        else link.removeAttribute('aria-current');
      }
    });
  };

  setNavHeight();
  onScroll();
  updateActiveNav();
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', () => {
    setNavHeight();
    updateMobileMenuPosition();
  });

  const closeTopHeaderPanel = () => {
    topHeader.classList.remove('expanded');
    topHeaderToggle.setAttribute('aria-expanded', 'false');
  };

  topHeaderToggle.addEventListener('click', () => {
    const isOpen = topHeader.classList.toggle('expanded');
    topHeaderToggle.setAttribute('aria-expanded', String(isOpen));
    onScroll();
  });

  topHeaderRight.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', closeTopHeaderPanel);
  });

  document.addEventListener('click', (e) => {
    if (!topHeader.contains(e.target)) closeTopHeaderPanel();
  });

  const closeMobileMenu = () => {
    mobileMenu.classList.remove('open');
    hamburger.setAttribute('aria-expanded', 'false');
    mobileMenu.style.top = '';
    mobileMenu.style.maxHeight = '';
  };

  hamburger.addEventListener('click', () => {
    closeTopHeaderPanel();
    const isOpen = mobileMenu.classList.toggle('open');
    hamburger.setAttribute('aria-expanded', String(isOpen));
    if (isOpen) updateMobileMenuPosition();
    else closeMobileMenu();
  });

  mobileMenu.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', closeMobileMenu);
  });

  // FAQ accordion
  document.querySelectorAll('.faq-question').forEach(question => {
    question.addEventListener('click', () => {
      const item = question.closest('.faq-item');
      const isOpen = item.classList.contains('open');
      document.querySelectorAll('.faq-item').forEach(i => {
        i.classList.remove('open');
        i.querySelector('.faq-question')?.setAttribute('aria-expanded', 'false');
      });
      if (!isOpen) {
        item.classList.add('open');
        question.setAttribute('aria-expanded', 'true');
      }
    });
  });

  // Premium animation system
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const setRevealDelay = (el) => {
    const delay = el.dataset.delay || el.dataset.revealDelay || 0;
    el.style.setProperty('--reveal-delay', delay);
  };

  document.querySelectorAll('[data-reveal], .reveal-line').forEach(setRevealDelay);

  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-visible');
      revealObserver.unobserve(entry.target);
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -48px 0px' });

  const staggerObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-visible');
      staggerObserver.unobserve(entry.target);
    });
  }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

  const initHeroEntrance = () => {
    const hero = document.getElementById('hero');
    if (!hero || prefersReducedMotion) {
      hero?.querySelectorAll('[data-reveal], .reveal-line').forEach(el => el.classList.add('is-visible'));
      hero?.classList.add('is-ready');
      return;
    }

    hero.classList.add('is-ready');
    const items = [...hero.querySelectorAll('[data-reveal], .reveal-line')];
    items.sort((a, b) => (Number(a.dataset.delay) || 0) - (Number(b.dataset.delay) || 0));
    items.forEach((el, i) => {
      setTimeout(() => el.classList.add('is-visible'), i * 90 + 120);
    });
  };

  const initScrollReveals = () => {
    if (prefersReducedMotion) {
      document.querySelectorAll('[data-reveal], .reveal-line, .stagger-grid').forEach(el => {
        el.classList.add('is-visible');
      });
      return;
    }

    document.querySelectorAll('[data-reveal]').forEach(el => {
      if (el.closest('#hero')) return;
      revealObserver.observe(el);
    });

    document.querySelectorAll('.stagger-grid').forEach(grid => {
      grid.querySelectorAll(':scope > *').forEach((child, i) => {
        child.style.setProperty('--stagger-i', i);
      });
      staggerObserver.observe(grid);
    });
  };

  const animateCounter = (el) => {
    const target = Number(el.dataset.counter);
    const suffix = el.dataset.suffix || '';
    if (!target || prefersReducedMotion) {
      el.textContent = `${target}${suffix}`;
      return;
    }

    const duration = 1400;
    const start = performance.now();
    const step = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = `${Math.round(target * eased)}${suffix}`;
      if (progress < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };

  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      animateCounter(entry.target);
      counterObserver.unobserve(entry.target);
    });
  }, { threshold: 0.5 });

  document.querySelectorAll('[data-counter]').forEach(el => counterObserver.observe(el));

  const parallaxEl = document.querySelector('[data-parallax]');
  let parallaxTicking = false;

  const updateParallax = () => {
    parallaxTicking = false;
    if (!parallaxEl || prefersReducedMotion) return;
    const rate = Number(parallaxEl.dataset.parallax) || 0.035;
    const offset = Math.min(window.scrollY * rate, 36);
    parallaxEl.style.transform = `translate3d(0, ${offset}px, 0)`;
  };

  const onParallaxScroll = () => {
    if (parallaxTicking) return;
    parallaxTicking = true;
    requestAnimationFrame(updateParallax);
  };

  if (parallaxEl && !prefersReducedMotion) {
    window.addEventListener('scroll', onParallaxScroll, { passive: true });
    updateParallax();
  }

  initHeroEntrance();
  initScrollReveals();

  // Premium eyewear showcase — parallax, hero rotation, brand swap
  const heroFrames = [
    {
      image: 'assets/images/download.jpg',
      alt: 'Premium gold metal eyeglasses',
    },
    {
      image: 'assets/images/3cd4b02b-e4bd-455f-8fad-733fb675b7e6.jpg',
      alt: 'Clear acetate and gold browline eyeglasses',
    },
    {
      image: 'assets/images/bd03ea67-4b25-4e1a-8e49-f243728b1ef6.jpg',
      alt: 'Crystal clear acetate eyeglasses',
    },
  ];

  const eyewearCatalog = {
    gucci: {
      name: 'Gucci',
      image: 'assets/images/eyewear/eyewear-gucci.png',
      alt: 'Gucci premium eyewear',
      frameIndex: null,
    },
    rayban: {
      name: 'Ray-Ban',
      image: 'assets/images/eyewear/eyewear-rayban.png',
      alt: 'Ray-Ban premium eyewear',
      frameIndex: null,
    },
    nike: {
      name: 'Nike',
      image: 'assets/images/eyewear/eyewear-nike.png',
      alt: 'Nike premium eyewear',
      frameIndex: null,
    },
    prada: {
      name: 'Prada',
      image: 'assets/images/eyewear/eyewear-prada.png',
      alt: 'Prada premium eyewear',
      frameIndex: null,
    },
  };

  const eyewearStage = document.getElementById('eyewearStage');
  const eyewearHero = document.getElementById('eyewearHero');
  const eyewearHeroSlides = document.querySelectorAll('.eyewear-showcase__hero-slide');
  const eyewearHeroDots = document.querySelectorAll('.eyewear-showcase__dot');
  const eyewearFloats = document.querySelectorAll('.eyewear-showcase__float');
  const eyewearPicks = document.querySelectorAll('.eyewear-showcase__pick');
  let activeEyewearBrand = 'hero';
  let heroIndex = 0;
  let heroRotateTimer = null;
  let heroCustomMode = false;

  function setHeroSlide(index, { custom = false } = {}) {
    heroIndex = index;
    heroCustomMode = custom;

    eyewearHeroSlides.forEach((slide, i) => {
      const isActive = i === index;
      slide.classList.toggle('is-active', isActive);
      if (!custom && heroFrames[i]) {
        slide.src = heroFrames[i].image;
        slide.alt = heroFrames[i].alt;
      }
    });

    eyewearHeroDots.forEach((dot, i) => {
      const isActive = !custom && i === index;
      dot.classList.toggle('is-active', isActive);
      dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
    });
  }

  function showCustomHero(image, alt) {
    heroCustomMode = true;
    eyewearHeroSlides.forEach((slide, i) => {
      if (i === 0) {
        slide.src = image;
        slide.alt = alt;
        slide.classList.add('is-active');
      } else {
        slide.classList.remove('is-active');
      }
    });
    eyewearHeroDots.forEach((dot) => {
      dot.classList.remove('is-active');
      dot.setAttribute('aria-selected', 'false');
    });
    stopHeroRotation();
  }

  function startHeroRotation() {
    if (prefersReducedMotion || heroCustomMode) return;
    stopHeroRotation();
    heroRotateTimer = window.setInterval(() => {
      if (heroCustomMode) return;
      const next = (heroIndex + 1) % heroFrames.length;
      setHeroSlide(next);
    }, 4500);
  }

  function stopHeroRotation() {
    if (heroRotateTimer) {
      window.clearInterval(heroRotateTimer);
      heroRotateTimer = null;
    }
  }

  function setEyewearHero(brandId) {
    activeEyewearBrand = brandId;

    if (brandId === 'hero') {
      heroCustomMode = false;
      setHeroSlide(heroIndex);
      startHeroRotation();
    } else {
      const brand = eyewearCatalog[brandId];
      if (!brand) return;

      if (brand.frameIndex !== null) {
        heroCustomMode = false;
        setHeroSlide(brand.frameIndex);
        stopHeroRotation();
        window.setTimeout(startHeroRotation, 8000);
      } else {
        showCustomHero(brand.image, brand.alt);
        window.setTimeout(() => {
          if (activeEyewearBrand === brandId) {
            heroCustomMode = false;
            startHeroRotation();
          }
        }, 8000);
      }
    }

    eyewearFloats.forEach((btn) => {
      btn.classList.toggle('is-active', btn.dataset.brand === brandId);
    });

    eyewearPicks.forEach((pick) => {
      const isActive = pick.dataset.brand === brandId;
      pick.classList.toggle('is-active', isActive);
      pick.setAttribute('aria-selected', isActive ? 'true' : 'false');
    });
  }

  function initEyewearShowcase() {
    if (!eyewearStage || !eyewearHero) return;

    eyewearHeroDots.forEach((dot) => {
      dot.addEventListener('click', () => {
        const index = Number(dot.dataset.heroIndex);
        heroCustomMode = false;
        activeEyewearBrand = 'hero';
        setHeroSlide(index);
        eyewearFloats.forEach((btn) => btn.classList.remove('is-active'));
        eyewearPicks.forEach((pick) => {
          const isFeatured = pick.dataset.brand === 'hero';
          pick.classList.toggle('is-active', isFeatured);
          pick.setAttribute('aria-selected', isFeatured ? 'true' : 'false');
        });
        stopHeroRotation();
        window.setTimeout(startHeroRotation, 8000);
      });
    });

    eyewearFloats.forEach((btn) => {
      btn.addEventListener('click', () => setEyewearHero(btn.dataset.brand));

      if (prefersReducedMotion) return;

      btn.addEventListener('mousemove', (e) => {
        const rect = btn.getBoundingClientRect();
        const x = (e.clientX - rect.left - rect.width / 2) * 0.2;
        const y = (e.clientY - rect.top - rect.height / 2) * 0.2;
        const panel = btn.querySelector('.eyewear-showcase__float-panel');
        if (panel) {
          const rot = getComputedStyle(panel).getPropertyValue('--float-rot').trim() || '0deg';
          panel.style.transform = `rotate(${rot}) translate(${x}px, ${y}px) scale(1.02)`;
        }
      });

      btn.addEventListener('mouseleave', () => {
        const panel = btn.querySelector('.eyewear-showcase__float-panel');
        if (panel) panel.style.transform = '';
      });
    });

    eyewearPicks.forEach((pick) => {
      pick.addEventListener('click', () => setEyewearHero(pick.dataset.brand));
    });

    if (!prefersReducedMotion) {
      eyewearStage.addEventListener('mousemove', (e) => {
        const rect = eyewearStage.getBoundingClientRect();
        const mx = (e.clientX - rect.left) / rect.width - 0.5;
        const my = (e.clientY - rect.top) / rect.height - 0.5;
        eyewearStage.style.setProperty('--mx', mx.toFixed(4));
        eyewearStage.style.setProperty('--my', my.toFixed(4));
      });

      eyewearStage.addEventListener('mouseleave', () => {
        eyewearStage.style.setProperty('--mx', '0');
        eyewearStage.style.setProperty('--my', '0');
      });
    }

    setHeroSlide(0);
    startHeroRotation();
  }

  initEyewearShowcase();

  // Why choose us slider (4 cards per slide on desktop)
  const whySlider = document.getElementById('whySlider');
  if (whySlider) {
    const track = document.getElementById('whyTrack');
    const pagination = document.getElementById('whyPagination');
    const prevBtn = document.getElementById('whyPrev');
    const nextBtn = document.getElementById('whyNext');
    let cards = Array.from(track.querySelectorAll('.why-card'));
    let currentSlide = 0;
    let slideCount = 0;
    let resizeTimer = null;

    const getPerSlide = () => {
      if (window.innerWidth < 640) return 1;
      if (window.innerWidth < 900) return 2;
      if (window.innerWidth < 1200) return 3;
      return 4;
    };

    const buildSlides = () => {
      cards = Array.from(track.querySelectorAll('.why-card'));
      const perSlide = getPerSlide();
      track.innerHTML = '';
      slideCount = 0;

      for (let i = 0; i < cards.length; i += perSlide) {
        const chunk = cards.slice(i, i + perSlide);
        const slide = document.createElement('div');
        slide.className = 'why-slide';

        const grid = document.createElement('div');
        grid.className = 'why-slide-grid';

        chunk.forEach(card => grid.appendChild(card));
        slide.appendChild(grid);
        track.appendChild(slide);
        slideCount += 1;
      }

      currentSlide = Math.min(currentSlide, Math.max(slideCount - 1, 0));
      renderPagination();
      goTo(currentSlide, false);
    };

    const renderPagination = () => {
      pagination.innerHTML = '';
      for (let i = 0; i < slideCount; i += 1) {
        const page = document.createElement('button');
        page.type = 'button';
        page.className = 'why-slider-page' + (i === currentSlide ? ' active' : '');
        page.textContent = String(i + 1);
        page.setAttribute('role', 'tab');
        page.setAttribute('aria-label', `Page ${i + 1}`);
        page.setAttribute('aria-selected', i === currentSlide ? 'true' : 'false');
        page.addEventListener('click', () => goTo(i));
        pagination.appendChild(page);
      }
    };

    const goTo = (index, animate = true) => {
      currentSlide = Math.max(0, Math.min(index, slideCount - 1));
      if (!animate) track.style.transition = 'none';
      track.style.transform = `translateX(-${currentSlide * 100}%)`;
      if (!animate) {
        track.offsetHeight;
        track.style.transition = '';
      }
      pagination.querySelectorAll('.why-slider-page').forEach((page, i) => {
        page.classList.toggle('active', i === currentSlide);
        page.setAttribute('aria-selected', i === currentSlide ? 'true' : 'false');
      });
      prevBtn.disabled = currentSlide === 0;
      nextBtn.disabled = currentSlide >= slideCount - 1;
    };

    prevBtn.addEventListener('click', () => goTo(currentSlide - 1));
    nextBtn.addEventListener('click', () => goTo(currentSlide + 1));

    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(buildSlides, 150);
    });

    buildSlides();
  }

  // Doctors slider (4 cards per slide on desktop)
  const doctorsSlider = document.getElementById('doctorsSlider');
  if (doctorsSlider) {
    const track = document.getElementById('doctorsTrack');
    const dotsContainer = document.getElementById('doctorsDots');
    const prevBtn = document.getElementById('doctorsPrev');
    const nextBtn = document.getElementById('doctorsNext');
    let cards = Array.from(track.querySelectorAll('.doctor-card'));
    let currentSlide = 0;
    let slideCount = 0;
    let resizeTimer = null;

    const getPerSlide = () => {
      if (window.innerWidth < 640) return 1;
      if (window.innerWidth < 900) return 2;
      if (window.innerWidth < 1200) return 3;
      return 4;
    };

    const buildSlides = () => {
      cards = Array.from(track.querySelectorAll('.doctor-card'));
      const perSlide = getPerSlide();
      track.innerHTML = '';
      slideCount = 0;

      for (let i = 0; i < cards.length; i += perSlide) {
        const chunk = cards.slice(i, i + perSlide);
        const slide = document.createElement('div');
        slide.className = 'doctors-slide';

        const grid = document.createElement('div');
        grid.className = 'doctors-slide-grid' + (chunk.length < perSlide ? ' is-partial' : '');

        chunk.forEach(card => grid.appendChild(card));
        slide.appendChild(grid);
        track.appendChild(slide);
        slideCount += 1;
      }

      currentSlide = Math.min(currentSlide, Math.max(slideCount - 1, 0));
      renderDots();
      goTo(currentSlide, false);
    };

    const renderDots = () => {
      dotsContainer.innerHTML = '';
      for (let i = 0; i < slideCount; i += 1) {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'doctors-slider-dot' + (i === currentSlide ? ' active' : '');
        dot.setAttribute('role', 'tab');
        dot.setAttribute('aria-label', `Doctor slide ${i + 1}`);
        dot.setAttribute('aria-selected', i === currentSlide ? 'true' : 'false');
        dot.addEventListener('click', () => goTo(i));
        dotsContainer.appendChild(dot);
      }
    };

    const goTo = (index, animate = true) => {
      currentSlide = Math.max(0, Math.min(index, slideCount - 1));
      if (!animate) track.style.transition = 'none';
      track.style.transform = `translateX(-${currentSlide * 100}%)`;
      if (!animate) {
        track.offsetHeight;
        track.style.transition = '';
      }
      dotsContainer.querySelectorAll('.doctors-slider-dot').forEach((dot, i) => {
        dot.classList.toggle('active', i === currentSlide);
        dot.setAttribute('aria-selected', i === currentSlide ? 'true' : 'false');
      });
      prevBtn.disabled = currentSlide === 0;
      nextBtn.disabled = currentSlide >= slideCount - 1;
    };

    prevBtn.addEventListener('click', () => goTo(currentSlide - 1));
    nextBtn.addEventListener('click', () => goTo(currentSlide + 1));

    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(buildSlides, 150);
    });

    buildSlides();
  }

  window.addEventListener('load', setNavHeight);
