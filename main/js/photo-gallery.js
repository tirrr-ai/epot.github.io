(function () {
  'use strict';

  const GOLDEN_ANGLE_DEG = 137.5;
  const DEG_TO_RAD = Math.PI / 180;

  const POINTER_SPRING_CONFIG = { stiffness: 60, damping: 25, mass: 0.5, restDelta: 0.0001 };
  const SCROLL_SPRING_CONFIG = { stiffness: 80, damping: 30, mass: 1.0, restDelta: 0.0001 };

  function clamp(value, min, max) {
    return Math.min(max, Math.max(min, value));
  }

  function mapRange(value, inMin, inMax, outMin, outMax) {
    if (inMax === inMin) return outMin;
    const t = clamp((value - inMin) / (inMax - inMin), 0, 1);
    return outMin + t * (outMax - outMin);
  }

  function piecewise(value, stops, outputs) {
    if (value <= stops[0]) return outputs[0];
    for (let i = 0; i < stops.length - 1; i++) {
      if (value <= stops[i + 1]) {
        return mapRange(value, stops[i], stops[i + 1], outputs[i], outputs[i + 1]);
      }
    }
    return outputs[outputs.length - 1];
  }

  function createSpringValue(initialValue, config) {
    const stiffness = config.stiffness || 80;
    const damping = config.damping || 30;
    const mass = config.mass || 1;
    const restDelta = config.restDelta || 0.0001;

    return {
      current: initialValue,
      target: initialValue,
      velocity: 0,
      set: function (nextTarget) {
        this.target = nextTarget;
      },
      jump: function (instantValue) {
        this.current = instantValue;
        this.target = instantValue;
        this.velocity = 0;
      },
      step: function (dtSeconds) {
        const displacement = this.current - this.target;
        if (Math.abs(displacement) <= restDelta && Math.abs(this.velocity) <= restDelta) {
          this.current = this.target;
          this.velocity = 0;
          return this.current;
        }

        const steps = Math.max(1, Math.ceil(dtSeconds / 0.008));
        const h = dtSeconds / steps;

        for (let i = 0; i < steps; i++) {
          const disp = this.current - this.target;
          const springForce = -stiffness * disp;
          const dampingForce = -damping * this.velocity;
          const acceleration = (springForce + dampingForce) / mass;

          this.velocity += acceleration * h;
          this.current += this.velocity * h;
        }

        if (Math.abs(this.current - this.target) <= restDelta && Math.abs(this.velocity) <= restDelta) {
          this.current = this.target;
          this.velocity = 0;
        }

        return this.current;
      }
    };
  }

  let activeGalleryInstance = null;

  function mountPhotoGallery(options) {
    if (activeGalleryInstance && typeof activeGalleryInstance.destroy === 'function') {
      activeGalleryInstance.destroy();
      activeGalleryInstance = null;
    }

    const opts = options || {};
    const sectionEl = document.getElementById('sec-2');
    const viewportEl = document.getElementById('gpGalleryViewport');
    const stageEl = document.getElementById('gpGalleryStage');
    const indicatorEl = document.getElementById('gpGalleryIndicator');

    if (!sectionEl || !viewportEl || !stageEl) return null;

    const cardElements = Array.prototype.slice.call(stageEl.querySelectorAll('.gp-card'));
    if (cardElements.length === 0) return null;

    const prefersReducedMotion =
      typeof window.matchMedia === 'function' &&
      window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const totalCards = cardElements.length;

    const cardDomNodes = cardElements.map(function (cardEl, index) {
      const angle = index * GOLDEN_ANGLE_DEG * DEG_TO_RAD;
      const radiusFactorX = 0.28 + (index % 3) * 0.08;
      const radiusFactorY = 0.26 + (index % 2) * 0.09;
      const rotationZ = (index % 2 === 0 ? 1 : -1) * (3 + (index % 5) * 2);

      cardEl.style.zIndex = String(index + 1);

      const imgEl = cardEl.querySelector('img');
      const titleText = cardEl.getAttribute('data-title') || (imgEl ? imgEl.alt : '');
      const descText = cardEl.getAttribute('data-desc') || '';
      const imgSrc = imgEl ? imgEl.getAttribute('src') : '';

      cardEl.addEventListener('click', function () {
        if (typeof opts.onCardClick === 'function') {
          opts.onCardClick({
            src: imgSrc,
            title: titleText,
            desc: descText
          });
        }
      });

      return {
        el: cardEl,
        angleCos: Math.cos(angle),
        angleSin: Math.sin(angle),
        radiusFactorX: radiusFactorX,
        radiusFactorY: radiusFactorY,
        rotationZ: rotationZ,
        index: index
      };
    });

    const stageState = {
      width: window.innerWidth || 1440,
      height: window.innerHeight || 900,
      isMobile: (window.innerWidth || 1440) < 768
    };

    function updateStageDimensions() {
      const w = viewportEl.clientWidth || window.innerWidth || 1440;
      const h = viewportEl.clientHeight || window.innerHeight || 900;
      const isMobile = w < 768;

      stageState.width = w;
      stageState.height = h;
      stageState.isMobile = isMobile;

      viewportEl.style.perspective = isMobile ? '900px' : '1200px';

      const cardWidth = isMobile
        ? Math.max(135, Math.min(185, w * 0.38))
        : Math.max(195, Math.min(285, w * 0.19));

      for (let i = 0; i < cardDomNodes.length; i++) {
        cardDomNodes[i].el.style.width = Math.round(cardWidth) + 'px';
      }
    }

    updateStageDimensions();

    const scrollSpring = createSpringValue(0, SCROLL_SPRING_CONFIG);
    const pointerXSpring = createSpringValue(0, POINTER_SPRING_CONFIG);
    const pointerYSpring = createSpringValue(0, POINTER_SPRING_CONFIG);

    let isInView = false;
    let rafId = 0;
    let lastTickTime = 0;
    let boundaryOverscrollDown = 0;
    let boundaryOverscrollUp = 0;
    let lastSectionTransitionTime = 0;

    function handleWindowPointerMove(event) {
      if (!isInView || prefersReducedMotion) return;
      if (event.pointerType === 'touch') return;
      const vw = window.innerWidth || stageState.width || 1;
      const vh = window.innerHeight || stageState.height || 1;
      pointerXSpring.set((event.clientX / vw - 0.5) * 2);
      pointerYSpring.set((event.clientY / vh - 0.5) * 2);
    }

    window.addEventListener('pointermove', handleWindowPointerMove, { passive: true });

    function advanceScrollProgress(deltaPx) {
      const now = Date.now();
      if (now - lastSectionTransitionTime < 750) return true;

      const virtualScrollDistance = Math.max(520, stageState.height * 1.2);
      const currentTarget = scrollSpring.target;

      if (deltaPx > 0) {
        boundaryOverscrollUp = 0;
        if (currentTarget < 0.999) {
          const next = clamp(currentTarget + deltaPx / virtualScrollDistance, 0, 1);
          scrollSpring.set(next);
          boundaryOverscrollDown = 0;
          return true;
        } else {
          boundaryOverscrollDown += deltaPx;
          if (boundaryOverscrollDown >= 90) {
            boundaryOverscrollDown = 0;
            lastSectionTransitionTime = now;
            if (typeof opts.onNavigateSection === 'function') {
              opts.onNavigateSection(3);
              return true;
            }
          }
          return false;
        }
      } else if (deltaPx < 0) {
        boundaryOverscrollDown = 0;
        if (currentTarget > 0.001) {
          const next = clamp(currentTarget + deltaPx / virtualScrollDistance, 0, 1);
          scrollSpring.set(next);
          boundaryOverscrollUp = 0;
          return true;
        } else {
          boundaryOverscrollUp += Math.abs(deltaPx);
          if (boundaryOverscrollUp >= 90) {
            boundaryOverscrollUp = 0;
            lastSectionTransitionTime = now;
            if (typeof opts.onNavigateSection === 'function') {
              opts.onNavigateSection(1);
              return true;
            }
          }
          return false;
        }
      }

      return false;
    }

    function handleWheel(event) {
      if (Math.abs(event.deltaY) < Math.abs(event.deltaX)) return;

      let deltaPx = event.deltaY;
      if (event.deltaMode === 1) deltaPx *= 32;
      else if (event.deltaMode === 2) deltaPx *= stageState.height * 0.85;

      deltaPx = clamp(deltaPx, -180, 180);

      const consumed = advanceScrollProgress(deltaPx);
      if (consumed && event.cancelable) {
        event.preventDefault();
        event.stopPropagation();
      }
    }

    sectionEl.addEventListener('wheel', handleWheel, { passive: false });

    let touchStartY = 0;
    let touchLastY = 0;
    let isTouching = false;

    function handleTouchStart(event) {
      if (!event.touches || event.touches.length !== 1) return;
      touchStartY = event.touches[0].clientY;
      touchLastY = touchStartY;
      isTouching = true;
    }

    function handleTouchMove(event) {
      if (!isTouching || !event.touches || event.touches.length !== 1) return;
      const currentY = event.touches[0].clientY;
      const deltaY = touchLastY - currentY;
      touchLastY = currentY;

      if (Math.abs(deltaY) < 1) return;

      const consumed = advanceScrollProgress(deltaY * 1.35);
      if (consumed && event.cancelable) {
        event.preventDefault();
        event.stopPropagation();
      }
    }

    function handleTouchEnd() {
      isTouching = false;
    }

    sectionEl.addEventListener('touchstart', handleTouchStart, { passive: true });
    sectionEl.addEventListener('touchmove', handleTouchMove, { passive: false });
    sectionEl.addEventListener('touchend', handleTouchEnd, { passive: true });
    sectionEl.addEventListener('touchcancel', handleTouchEnd, { passive: true });

    function renderFrame(now) {
      const dt = lastTickTime ? Math.min(0.05, Math.max(0.001, (now - lastTickTime) / 1000)) : 1 / 60;
      lastTickTime = now;

      const smoothScroll = prefersReducedMotion ? scrollSpring.target : scrollSpring.step(dt);
      const px = prefersReducedMotion ? 0 : pointerXSpring.step(dt);
      const py = prefersReducedMotion ? 0 : pointerYSpring.step(dt);

      const w = mapRange(smoothScroll, 0, 1, 0.14, 1.02);

      if (indicatorEl) {
        const indicatorOpacity = mapRange(smoothScroll, 0, 0.16, 1, 0);
        indicatorEl.style.opacity = indicatorOpacity.toFixed(3);
      }

      const startZ = stageState.isMobile ? -1200 : -1700;
      const endZ = stageState.isMobile ? 350 : 500;
      const parallaxStrength = stageState.isMobile ? 20 : 45;

      for (let i = 0; i < cardDomNodes.length; i++) {
        const node = cardDomNodes[i];

        const a = (node.index / totalCards) * 0.45;
        const m = a + 0.55;
        const l = mapRange(w, a, m, 0, 1);

        const translateZ = mapRange(l, 0, 1, startZ, endZ);
        const opacity = piecewise(l, [0, 0.18, 0.82, 0.98], [0, 1, 1, 0]);
        const pointerEvents = l > 0.06 && l < 0.86 ? 'auto' : 'none';

        const baseX = node.angleCos * (stageState.width * node.radiusFactorX);
        const baseY = node.angleSin * (stageState.height * node.radiusFactorY);

        const finalX = baseX - px * parallaxStrength;
        const finalY = baseY - py * parallaxStrength;

        node.el.style.transform =
          'translate3d(calc(-50% + ' +
          finalX.toFixed(2) +
          'px), calc(-50% + ' +
          finalY.toFixed(2) +
          'px), ' +
          translateZ.toFixed(2) +
          'px) rotateZ(' +
          node.rotationZ +
          'deg)';
        node.el.style.opacity = opacity.toFixed(3);
        node.el.style.pointerEvents = pointerEvents;
      }

      if (isInView) {
        rafId = window.requestAnimationFrame(renderFrame);
      } else {
        rafId = 0;
      }
    }

    function startLoop() {
      if (!rafId) {
        lastTickTime = 0;
        rafId = window.requestAnimationFrame(renderFrame);
      }
    }

    function stopLoop() {
      if (rafId) {
        window.cancelAnimationFrame(rafId);
        rafId = 0;
      }
    }

    let intersectionObserver = null;
    if ('IntersectionObserver' in window) {
      intersectionObserver = new IntersectionObserver(
        function (entries) {
          const entry = entries[0];
          isInView = Boolean(entry && entry.isIntersecting);
          if (isInView) {
            startLoop();
          } else {
            boundaryOverscrollDown = 0;
            boundaryOverscrollUp = 0;
            scrollSpring.jump(0);
            renderFrame(performance.now());
            stopLoop();
          }
        },
        { rootMargin: '80px 0px', threshold: 0.01 }
      );
      intersectionObserver.observe(sectionEl);
    } else {
      isInView = true;
      startLoop();
    }

    window.addEventListener('resize', updateStageDimensions, { passive: true });

    isInView = true;
    renderFrame(performance.now());
    startLoop();

    const instance = {
      setProgress: function (nextProgress, instant) {
        const clamped = clamp(nextProgress, 0, 1);
        boundaryOverscrollDown = 0;
        boundaryOverscrollUp = 0;
        if (instant) {
          scrollSpring.jump(clamped);
          renderFrame(performance.now());
        } else {
          scrollSpring.set(clamped);
          startLoop();
        }
      },
      stepProgress: function (deltaStep) {
        const currentTarget = scrollSpring.target;
        if (deltaStep > 0 && currentTarget < 0.999) {
          scrollSpring.set(clamp(currentTarget + deltaStep, 0, 1));
          startLoop();
          return true;
        }
        if (deltaStep < 0 && currentTarget > 0.001) {
          scrollSpring.set(clamp(currentTarget + deltaStep, 0, 1));
          startLoop();
          return true;
        }
        return false;
      },
      destroy: function () {
        stopLoop();
        if (intersectionObserver) intersectionObserver.disconnect();
        window.removeEventListener('pointermove', handleWindowPointerMove);
        window.removeEventListener('resize', updateStageDimensions);
        sectionEl.removeEventListener('wheel', handleWheel);
        sectionEl.removeEventListener('touchstart', handleTouchStart);
        sectionEl.removeEventListener('touchmove', handleTouchMove);
        sectionEl.removeEventListener('touchend', handleTouchEnd);
        sectionEl.removeEventListener('touchcancel', handleTouchEnd);
      }
    };

    activeGalleryInstance = instance;
    return instance;
  }

  window.PhotoGallery = {
    mount: mountPhotoGallery,
    getActiveInstance: function () {
      return activeGalleryInstance;
    }
  };
})();