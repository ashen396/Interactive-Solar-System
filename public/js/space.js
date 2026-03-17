/* =============================================
   SPACE EXPLORER — MAIN JAVASCRIPT
   Stars, Planet Rotation, Scroll Animations
   =============================================  */

(function () {
  'use strict';

  /* ---- STAR FIELD ---- */
  function createStarfield() {
    const container = document.getElementById('starfield');
    if (!container) return;
    const count = window.innerWidth > 900 ? 300 : 150;
    const fragment = document.createDocumentFragment();

    for (let i = 0; i < count; i++) {
      const star = document.createElement('div');
      star.className = 'star';
      const size = Math.random() * 2.5 + 0.5;
      const x = Math.random() * 100;
      const y = Math.random() * 100;
      const dur = (Math.random() * 4 + 2).toFixed(1);
      const delay = (Math.random() * 5).toFixed(1);
      const maxOp = (Math.random() * 0.6 + 0.3).toFixed(2);

      star.style.cssText = `
        width: ${size}px;
        height: ${size}px;
        left: ${x}%;
        top: ${y}%;
        --dur: ${dur}s;
        --delay: ${delay}s;
        --max-opacity: ${maxOp};
      `;
      fragment.appendChild(star);
    }
    container.appendChild(fragment);
  }

  /* ---- SHOOTING STARS ---- */
  function launchShootingStar() {
    const star = document.createElement('div');
    star.className = 'shooting-star';

    const startX = Math.random() * 80 + 10;
    const startY = Math.random() * 40;
    const duration = Math.random() * 800 + 600;

    star.style.cssText = `
      left: ${startX}%;
      top: ${startY}%;
      animation: shoot ${duration}ms linear forwards;
    `;

    document.body.appendChild(star);
    setTimeout(() => star.remove(), duration + 100);
  }

  setInterval(launchShootingStar, 3500);

  /* ---- NAVBAR SCROLL ---- */
  const navbar = document.getElementById('navbar');
  const progressBar = document.getElementById('progressBar');

  function onScroll() {
    const scrollY = window.scrollY;
    const docH = document.documentElement.scrollHeight - window.innerHeight;
    const progress = Math.min(100, (scrollY / docH) * 100);

    if (progressBar) progressBar.style.width = progress + '%';
    if (navbar) navbar.classList.toggle('scrolled', scrollY > 50);
  }

  window.addEventListener('scroll', onScroll, { passive: true });

  /* ---- ACTIVE NAV LINK ---- */
  const navLinks = document.querySelectorAll('.nav-link[data-section]');
  const sections = ['hero', 'solar-system', 'planets', 'about'];

  function updateActiveNav() {
    let currentSection = 'hero';
    const scrollY = window.scrollY + 120;

    sections.forEach(id => {
      const el = document.getElementById(id);
      if (el && el.offsetTop <= scrollY) currentSection = id;
    });

    navLinks.forEach(link => {
      link.classList.toggle('active', link.dataset.section === currentSection);
    });
  }

  window.addEventListener('scroll', updateActiveNav, { passive: true });

  /* ---- SCROLL REVEAL ---- */
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
      }
    });
  }, {
    threshold: 0.1,
    rootMargin: '0px 0px -60px 0px'
  });

  document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

  /* ---- PLANET DRAG ROTATION ---- */
  function initPlanetRotation() {
    const planets = document.querySelectorAll('.planet-sphere');

    planets.forEach(planet => {
      let isDragging = false;
      let startX = 0, startY = 0;
      let rotX = 0, rotY = 0;
      let velX = 0, velY = 0;
      let lastX = 0, lastY = 0;
      let animFrame = null;

      const surface = planet.querySelector('.planet-surface');
      if (!surface) return;

      function applyTransform(rx, ry) {
        planet.style.transform = `rotateX(${rx}deg) rotateY(${ry}deg)`;
        if (surface) {
          surface.style.backgroundPositionX = (ry * 0.5) + 'px';
        }
      }

      function inertia() {
        velX *= 0.94;
        velY *= 0.94;

        if (Math.abs(velX) < 0.01 && Math.abs(velY) < 0.01) {
          cancelAnimationFrame(animFrame);
          return;
        }

        rotY += velX;
        rotX -= velY;
        rotX = Math.max(-45, Math.min(45, rotX));
        applyTransform(rotX, rotY);
        animFrame = requestAnimationFrame(inertia);
      }

      planet.addEventListener('mousedown', e => {
        isDragging = true;
        startX = e.clientX;
        startY = e.clientY;
        lastX = e.clientX;
        lastY = e.clientY;
        velX = 0; velY = 0;
        cancelAnimationFrame(animFrame);
        planet.style.cursor = 'grabbing';
        e.preventDefault();
      });

      window.addEventListener('mousemove', e => {
        if (!isDragging) return;
        const dx = e.clientX - lastX;
        const dy = e.clientY - lastY;
        velX = dx * 0.5;
        velY = dy * 0.5;
        rotY += dx * 0.4;
        rotX -= dy * 0.4;
        rotX = Math.max(-45, Math.min(45, rotX));
        applyTransform(rotX, rotY);
        lastX = e.clientX;
        lastY = e.clientY;
      });

      window.addEventListener('mouseup', () => {
        if (!isDragging) return;
        isDragging = false;
        planet.style.cursor = 'grab';
        animFrame = requestAnimationFrame(inertia);
      });

      // Touch support
      planet.addEventListener('touchstart', e => {
        const t = e.touches[0];
        isDragging = true;
        startX = lastX = t.clientX;
        startY = lastY = t.clientY;
        velX = 0; velY = 0;
        cancelAnimationFrame(animFrame);
        e.preventDefault();
      }, { passive: false });

      planet.addEventListener('touchmove', e => {
        if (!isDragging) return;
        const t = e.touches[0];
        const dx = t.clientX - lastX;
        const dy = t.clientY - lastY;
        velX = dx * 0.5;
        velY = dy * 0.5;
        rotY += dx * 0.4;
        rotX -= dy * 0.4;
        rotX = Math.max(-45, Math.min(45, rotX));
        applyTransform(rotX, rotY);
        lastX = t.clientX;
        lastY = t.clientY;
        e.preventDefault();
      }, { passive: false });

      planet.addEventListener('touchend', () => {
        isDragging = false;
        animFrame = requestAnimationFrame(inertia);
      });

      // Hover glow effect
      planet.addEventListener('mouseenter', () => {
        planet.style.willChange = 'transform';
      });

      planet.addEventListener('mouseleave', () => {
        planet.style.willChange = 'auto';
      });
    });
  }

  /* ---- PLANET INFO MODAL ---- */
  const planetData = {
    mercury: {
      name: 'Mercury',
      emoji: '⚫',
      color: '#a09080',
      facts: [
        'Smallest planet — just slightly larger than Earth\'s Moon',
        'No atmosphere — temperatures swing from 430°C to -180°C',
        'Covered in craters, scarps, and volcanic plains',
        'Has no moons and no rings',
        'One of only two planets with no moons (Venus is the other)',
        'Named after the Roman messenger god',
      ]
    },
    venus: {
      name: 'Venus',
      emoji: '🟡',
      color: '#d4a830',
      facts: [
        'Hottest planet — 465°C surface temperature',
        'Thick CO₂ atmosphere causes extreme greenhouse effect',
        'Rotates in reverse (retrograde rotation)',
        'A day on Venus is longer than its year',
        'Clouds made of sulfuric acid',
        'Called Earth\'s evil twin due to similar size',
      ]
    },
    earth: {
      name: 'Earth',
      emoji: '🌍',
      color: '#2266bb',
      facts: [
        'Only known planet to harbor life',
        'Protected by a powerful magnetic field',
        '71% of the surface is covered by water',
        'Has one large Moon that stabilizes its axial tilt',
        'Fifth largest planet in the Solar System',
        'Named after the Old English word "eorþe" meaning ground',
      ]
    },
    mars: {
      name: 'Mars',
      emoji: '🔴',
      color: '#c04020',
      facts: [
        'Home to Olympus Mons — tallest volcano in the Solar System',
        'Has two small moons: Phobos and Deimos',
        'Red color from iron oxide (rust) on its surface',
        'Ancient riverbeds suggest liquid water once flowed',
        'Thin atmosphere — mostly CO₂',
        'Day length similar to Earth: 24h 37min',
      ]
    },
    jupiter: {
      name: 'Jupiter',
      emoji: '🟫',
      color: '#c89050',
      facts: [
        'Largest planet — 1,300 Earths could fit inside',
        'Great Red Spot: a storm raging for 400+ years',
        'Has 95 confirmed moons including Ganymede (largest moon)',
        'Emits more energy than it receives from the Sun',
        'Fastest rotation: one day = 10 Earth hours',
        'Acts as a cosmic shield protecting inner planets',
      ]
    },
    saturn: {
      name: 'Saturn',
      emoji: '🪐',
      color: '#d0b860',
      facts: [
        'Ring system extends 282,000 km but just 20m thick',
        'Least dense planet — it would float on water!',
        '146 confirmed moons including Titan with thick atmosphere',
        'Titan has lakes of liquid methane and ethane',
        'Winds reach up to 1,800 km/h',
        'Named after the Roman god of agriculture',
      ]
    },
    uranus: {
      name: 'Uranus',
      emoji: '🩵',
      color: '#50c0c0',
      facts: [
        'Tilted 98° — orbits on its side unlike any other planet',
        'Coldest planetary atmosphere: -224°C',
        'Has 13 known rings (discovered 1977)',
        '28 moons named after Shakespeare characters',
        'Blue-green color from methane gas',
        'First planet discovered in modern times (1781)',
      ]
    },
    neptune: {
      name: 'Neptune',
      emoji: '🔵',
      color: '#3060e0',
      facts: [
        'Fastest winds in the Solar System: 2,100 km/h',
        'Takes 165 Earth years to orbit the Sun',
        'Has 16 moons; largest is Triton (orbits backwards)',
        '17× more massive than Earth',
        'Predicted mathematically before it was observed',
        'Named after the Roman god of the sea',
      ]
    }
  };

  function openPlanetModal(planetKey) {
    const data = planetData[planetKey];
    if (!data) return;

    const content = document.getElementById('modalContent');
    const overlay = document.getElementById('modalOverlay');
    if (!content || !overlay) return;

    content.innerHTML = `
      <div style="margin-bottom: 24px;">
        <div style="font-size: 2rem; margin-bottom: 12px;">${data.emoji}</div>
        <h2 style="font-family: var(--font-heading); font-size: 2.4rem; font-weight: 900; color: var(--text-primary); margin-bottom: 8px; letter-spacing: -0.03em;">${data.name}</h2>
        <div style="height: 3px; width: 60px; background: linear-gradient(90deg, ${data.color}, transparent); border-radius: 2px;"></div>
      </div>
      <ul style="list-style: none; display: flex; flex-direction: column; gap: 12px;">
        ${data.facts.map(fact => `
          <li style="display: flex; align-items: flex-start; gap: 12px; padding: 12px 16px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06); border-radius: 10px;">
            <span style="color: ${data.color}; font-size: 1rem; margin-top: 1px; flex-shrink: 0;">◆</span>
            <span style="font-size: 0.9rem; color: var(--text-secondary); line-height: 1.6;">${fact}</span>
          </li>
        `).join('')}
      </ul>
    `;

    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    const overlay = document.getElementById('modalOverlay');
    if (overlay) overlay.classList.remove('open');
    document.body.style.overflow = '';
  }

  document.getElementById('modalClose')?.addEventListener('click', closeModal);
  document.getElementById('modalOverlay')?.addEventListener('click', e => {
    if (e.target === e.currentTarget) closeModal();
  });

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeModal();
  });

  // Open modal on planet double-click
  document.querySelectorAll('.planet-sphere').forEach(sphere => {
    sphere.addEventListener('dblclick', () => {
      const row = sphere.closest('.planet-row');
      if (row) openPlanetModal(row.dataset.planet);
    });
  });

  // Open modal on planet name click
  document.querySelectorAll('.planet-name').forEach(el => {
    el.style.cursor = 'pointer';
    el.title = 'Click for more facts';
    el.addEventListener('click', () => {
      const row = el.closest('.planet-row');
      if (row) openPlanetModal(row.dataset.planet);
    });
  });

  /* ---- PLANET ROW HOVER PARALLAX (subtle) ---- */
  document.querySelectorAll('.planet-sphere').forEach(sphere => {
    sphere.addEventListener('mousemove', e => {
      const rect = sphere.getBoundingClientRect();
      const cx = rect.left + rect.width / 2;
      const cy = rect.top + rect.height / 2;
      const dx = (e.clientX - cx) / (rect.width / 2);
      const dy = (e.clientY - cy) / (rect.height / 2);

      const shine = sphere.querySelector('.planet-shine');
      if (shine) {
        const shineX = 6 + dx * 8;
        const shineY = 8 + dy * 6;
        shine.style.top = `${shineY}%`;
        shine.style.left = `${shineX}%`;
      }
    });

    sphere.addEventListener('mouseleave', () => {
      const shine = sphere.querySelector('.planet-shine');
      if (shine) {
        shine.style.top = '8%';
        shine.style.left = '6%';
      }
    });
  });

  /* ---- SMOOTH NAV SCROLL ---- */
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', e => {
      const href = anchor.getAttribute('href');
      const target = document.querySelector(href);
      if (target) {
        e.preventDefault();
        const offset = 70;
        const top = target.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top, behavior: 'smooth' });
      }
    });
  });

  /* ---- PLANET SECTION PARALLAX ---- */
  function initParallax() {
    const planetScenes = document.querySelectorAll('.planet-scene');
    let ticking = false;

    window.addEventListener('scroll', () => {
      if (ticking) return;
      requestAnimationFrame(() => {
        const scrollY = window.scrollY;
        planetScenes.forEach(scene => {
          const rect = scene.getBoundingClientRect();
          const mid = rect.top + rect.height / 2;
          const vh = window.innerHeight / 2;
          const dist = (mid - vh) / vh;
          const parallax = dist * 15;
          scene.style.transform = `translateY(${parallax}px)`;
        });
        ticking = false;
      });
      ticking = true;
    }, { passive: true });
  }

  /* ---- ORRERY PLANET TOOLTIPS ---- */
  function initOrreryInteraction() {
    document.querySelectorAll('.orrery-planet').forEach(planet => {
      planet.addEventListener('click', () => {
        const planetKey = planet.className
          .replace('orrery-planet ', '')
          .replace('-p', '');
        const mapping = {
          mercury: 'mercury', venus: 'venus', earth: 'earth',
          mars: 'mars', jupiter: 'jupiter', saturn: 'saturn',
          uranus: 'uranus', neptune: 'neptune'
        };
        if (mapping[planetKey]) openPlanetModal(mapping[planetKey]);
      });
    });
  }

  /* ---- CURSOR GLOW EFFECT ---- */
  function initCursorGlow() {
    if (window.matchMedia('(pointer: coarse)').matches) return; // skip on touch

    const glow = document.createElement('div');
    glow.style.cssText = `
      position: fixed;
      width: 300px; height: 300px;
      border-radius: 50%;
      pointer-events: none;
      z-index: 0;
      background: radial-gradient(circle, rgba(59,135,247,0.04), transparent 70%);
      transition: transform 0.15s ease;
      transform: translate(-50%, -50%);
    `;
    document.body.appendChild(glow);

    document.addEventListener('mousemove', e => {
      glow.style.left = e.clientX + 'px';
      glow.style.top = e.clientY + 'px';
    });
  }

  /* ---- INIT ---- */
  createStarfield();
  initPlanetRotation();
  initParallax();
  initOrreryInteraction();
  initCursorGlow();

  // Hint text under planets
  setTimeout(() => {
    document.querySelectorAll('.planet-name').forEach(el => {
      const hint = document.createElement('span');
      hint.style.cssText = `
        display: block;
        font-size: 0.72rem;
        color: var(--text-muted);
        letter-spacing: 0.08em;
        margin-top: -14px;
        margin-bottom: 4px;
      `;
      hint.textContent = '↕ Drag to rotate · Click name for facts';
      el.parentNode.insertBefore(hint, el.nextSibling);
    });
  }, 500);

  /* ---- SATURN RINGS Z-INDEX trick ---- */
  // rings should visually wrap around saturn
  function fixSaturnRings() {
    const saturnWrapper = document.querySelector('.saturn-rings-wrapper');
    const saturnSphere = document.querySelector('.saturn-sphere');
    if (saturnWrapper && saturnSphere) {
      saturnSphere.style.zIndex = '5';
      saturnWrapper.style.zIndex = '3';
    }
  }
  fixSaturnRings();

})();
