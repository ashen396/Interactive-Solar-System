<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solar System Explorer — Space</title>
    <meta name="description" content="Explore our Solar System — stunning 3D planets, space facts and interactive information about every planet orbiting our Sun.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/space.css') }}">
</head>
<body>

    <!-- Star Field Background -->
    <div class="starfield" id="starfield"></div>
    <div class="nebula-bg"></div>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-logo">
            <span class="nav-icon">✦</span>
            <span>Solar Explorer</span>
        </div>
        <div class="nav-links">
            <a href="#hero" class="nav-link active" data-section="hero">Home</a>
            <a href="#solar-system" class="nav-link" data-section="solar-system">Solar System</a>
            <a href="#planets" class="nav-link" data-section="planets">Planets</a>
            <a href="#about" class="nav-link" data-section="about">About</a>
        </div>
        <div class="nav-progress">
            <div class="nav-progress-bar" id="progressBar"></div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="hero">
        <div class="hero-content">
            <div class="hero-badge">
                <span class="badge-dot"></span>
                Our Solar System
            </div>
            <h1 class="hero-title">
                Explore the
                <span class="gradient-text">Universe</span>
                <br>Beyond Earth
            </h1>
            <p class="hero-subtitle">
                Journey through our cosmic neighborhood. Discover the eight magnificent planets,
                their moons, rings, and the mysterious forces that bind our Solar System together.
            </p>
            <div class="hero-actions">
                <a href="#solar-system" class="btn-primary">
                    <span>Begin Journey</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12l7 7 7-7"/></svg>
                </a>
                <a href="#planets" class="btn-secondary">View Planets</a>
            </div>
            <div class="hero-stats">
                <div class="stat">
                    <span class="stat-value">8</span>
                    <span class="stat-label">Planets</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat">
                    <span class="stat-value">4.6B</span>
                    <span class="stat-label">Years Old</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat">
                    <span class="stat-value">1AU</span>
                    <span class="stat-label">Earth–Sun</span>
                </div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-sun">
                <div class="sun-core"></div>
                <div class="sun-glow"></div>
                <div class="sun-corona"></div>
                <div class="sun-flare flare-1"></div>
                <div class="sun-flare flare-2"></div>
            </div>
            <div class="hero-orbit orbit-1">
                <div class="orbit-planet mercury-sm"></div>
            </div>
            <div class="hero-orbit orbit-2">
                <div class="orbit-planet earth-sm"></div>
            </div>
            <div class="hero-orbit orbit-3">
                <div class="orbit-planet mars-sm"></div>
            </div>
        </div>
        <div class="scroll-indicator">
            <div class="scroll-line"></div>
            <span>Scroll to Explore</span>
        </div>
    </section>

    <!-- Solar System Overview -->
    <section class="solar-system-section" id="solar-system">
        <div class="section-header reveal">
            <span class="section-tag">Our Cosmic Home</span>
            <h2 class="section-title">The Solar System</h2>
            <p class="section-desc">
                Our Solar System formed approximately 4.6 billion years ago from a dense cloud of interstellar gas and dust.
                The gravitational collapse of this cloud formed the Sun at its center, with the remaining material
                coalescing into the planets, moons, asteroids, and comets that surround it today.
            </p>
        </div>

        <div class="solar-overview reveal">
            <div class="solar-fact-card">
                <div class="solar-fact-icon">☀️</div>
                <h3>The Sun</h3>
                <p>Contains 99.86% of all the Solar System's mass. A yellow dwarf star, 109× Earth's diameter.</p>
            </div>
            <div class="solar-fact-card">
                <div class="solar-fact-icon">🪐</div>
                <h3>Inner Planets</h3>
                <p>Mercury, Venus, Earth & Mars are rocky terrestrial worlds closest to the Sun.</p>
            </div>
            <div class="solar-fact-card">
                <div class="solar-fact-icon">💫</div>
                <h3>Asteroid Belt</h3>
                <p>Millions of rocky bodies between Mars and Jupiter — remnants of early Solar System formation.</p>
            </div>
            <div class="solar-fact-card">
                <div class="solar-fact-icon">🌌</div>
                <h3>Outer Giants</h3>
                <p>Jupiter, Saturn, Uranus & Neptune are gas and ice giants with powerful magnetic fields.</p>
            </div>
        </div>

        <!-- Solar System Orbital View -->
        <div class="orrery-container reveal">
            <div class="orrery">
                <div class="orrery-sun">
                    <div class="orrery-sun-glow"></div>
                </div>
                <div class="orrery-ring ring-1"><div class="orrery-planet mercury-p" title="Mercury"></div></div>
                <div class="orrery-ring ring-2"><div class="orrery-planet venus-p" title="Venus"></div></div>
                <div class="orrery-ring ring-3"><div class="orrery-planet earth-p" title="Earth"></div></div>
                <div class="orrery-ring ring-4"><div class="orrery-planet mars-p" title="Mars"></div></div>
                <div class="orrery-ring ring-5"><div class="orrery-planet jupiter-p" title="Jupiter"></div></div>
                <div class="orrery-ring ring-6"><div class="orrery-planet saturn-p" title="Saturn"></div></div>
                <div class="orrery-ring ring-7"><div class="orrery-planet uranus-p" title="Uranus"></div></div>
                <div class="orrery-ring ring-8"><div class="orrery-planet neptune-p" title="Neptune"></div></div>
            </div>
            <p class="orrery-caption">Interactive Orbital Map — Not to scale</p>
        </div>
    </section>

    <!-- Planets Section -->
    <section class="planets-section" id="planets">
        <div class="section-header reveal">
            <span class="section-tag">Eight Worlds</span>
            <h2 class="section-title">The Planets</h2>
            <p class="section-desc">Each planet is a unique world with its own atmosphere, geology, and secrets waiting to be discovered. Scroll through our solar neighbors and click any planet to learn more.</p>
        </div>

        <!-- Mercury -->
        <div class="planet-row reveal" data-planet="mercury">
            <div class="planet-visual-col">
                <div class="planet-scene">
                    <div class="planet-sphere mercury-sphere" id="mercury">
                        <div class="planet-surface mercury-surface"></div>
                        <div class="planet-atmosphere mercury-atm"></div>
                        <div class="planet-shine"></div>
                    </div>
                    <div class="planet-number">01</div>
                </div>
            </div>
            <div class="planet-info-col">
                <div class="planet-tag">Inner Planet · Rocky</div>
                <h2 class="planet-name">Mercury</h2>
                <p class="planet-description">
                    The smallest and innermost planet in our Solar System. Mercury has no substantial atmosphere to retain heat, causing extreme temperature swings from 430°C during the day to -180°C at night. Its heavily cratered surface resembles our Moon.
                </p>
                <div class="planet-stats">
                    <div class="planet-stat">
                        <span class="pstat-label">Distance from Sun</span>
                        <span class="pstat-value">57.9M km</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Orbital Period</span>
                        <span class="pstat-value">88 days</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Diameter</span>
                        <span class="pstat-value">4,879 km</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Moons</span>
                        <span class="pstat-value">0</span>
                    </div>
                </div>
                <div class="planet-fun-fact">
                    <span class="fact-icon">⚡</span>
                    <span>A year on Mercury is just 88 Earth days, but a day lasts 59 Earth days!</span>
                </div>
            </div>
        </div>

        <!-- Venus -->
        <div class="planet-row planet-row-reverse reveal" data-planet="venus">
            <div class="planet-visual-col">
                <div class="planet-scene">
                    <div class="planet-sphere venus-sphere" id="venus">
                        <div class="planet-surface venus-surface"></div>
                        <div class="planet-atmosphere venus-atm"></div>
                        <div class="planet-shine"></div>
                    </div>
                    <div class="planet-number">02</div>
                </div>
            </div>
            <div class="planet-info-col">
                <div class="planet-tag">Inner Planet · Rocky · Hottest</div>
                <h2 class="planet-name">Venus</h2>
                <p class="planet-description">
                    Often called Earth's twin due to its similar size, Venus is paradoxically our most hostile neighbor. A runaway greenhouse effect creates surface temperatures of 465°C — hot enough to melt lead. Its thick clouds of sulfuric acid make it the brightest object in our night sky after the Moon.
                </p>
                <div class="planet-stats">
                    <div class="planet-stat">
                        <span class="pstat-label">Distance from Sun</span>
                        <span class="pstat-value">108.2M km</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Orbital Period</span>
                        <span class="pstat-value">225 days</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Diameter</span>
                        <span class="pstat-value">12,104 km</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Moons</span>
                        <span class="pstat-value">0</span>
                    </div>
                </div>
                <div class="planet-fun-fact">
                    <span class="fact-icon">⚡</span>
                    <span>Venus rotates backwards — the Sun rises in the west and sets in the east!</span>
                </div>
            </div>
        </div>

        <!-- Earth -->
        <div class="planet-row reveal" data-planet="earth">
            <div class="planet-visual-col">
                <div class="planet-scene">
                    <div class="planet-sphere earth-sphere" id="earth">
                        <div class="planet-surface earth-surface"></div>
                        <div class="planet-atmosphere earth-atm"></div>
                        <div class="planet-clouds earth-clouds"></div>
                        <div class="planet-shine"></div>
                    </div>
                    <div class="planet-number">03</div>
                    <div class="moon-orbit">
                        <div class="moon"></div>
                    </div>
                </div>
            </div>
            <div class="planet-info-col">
                <div class="planet-tag">Inner Planet · Rocky · Home</div>
                <h2 class="planet-name">Earth</h2>
                <p class="planet-description">
                    Our pale blue dot — the only known world to harbor life. Earth's perfect distance from the Sun, liquid water, oxygen-rich atmosphere, and protective magnetic field make it uniquely suited for billions of species. From towering mountains to deep ocean trenches, our world is breathtakingly diverse.
                </p>
                <div class="planet-stats">
                    <div class="planet-stat">
                        <span class="pstat-label">Distance from Sun</span>
                        <span class="pstat-value">149.6M km</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Orbital Period</span>
                        <span class="pstat-value">365.25 days</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Diameter</span>
                        <span class="pstat-value">12,742 km</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Moons</span>
                        <span class="pstat-value">1</span>
                    </div>
                </div>
                <div class="planet-fun-fact">
                    <span class="fact-icon">⚡</span>
                    <span>Earth is the densest planet in the Solar System and the only one not named after a god!</span>
                </div>
            </div>
        </div>

        <!-- Mars -->
        <div class="planet-row planet-row-reverse reveal" data-planet="mars">
            <div class="planet-visual-col">
                <div class="planet-scene">
                    <div class="planet-sphere mars-sphere" id="mars">
                        <div class="planet-surface mars-surface"></div>
                        <div class="planet-atmosphere mars-atm"></div>
                        <div class="planet-shine"></div>
                    </div>
                    <div class="planet-number">04</div>
                </div>
            </div>
            <div class="planet-info-col">
                <div class="planet-tag">Inner Planet · Rocky · Red Planet</div>
                <h2 class="planet-name">Mars</h2>
                <p class="planet-description">
                    The Red Planet — humanity's next frontier. Mars hosts Olympus Mons, the tallest volcano in the Solar System at 21km high, and Valles Marineris, a canyon system that stretches 4,000km. Ancient riverbeds suggest Mars once had liquid water flowing across its surface.
                </p>
                <div class="planet-stats">
                    <div class="planet-stat">
                        <span class="pstat-label">Distance from Sun</span>
                        <span class="pstat-value">227.9M km</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Orbital Period</span>
                        <span class="pstat-value">687 days</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Diameter</span>
                        <span class="pstat-value">6,779 km</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Moons</span>
                        <span class="pstat-value">2</span>
                    </div>
                </div>
                <div class="planet-fun-fact">
                    <span class="fact-icon">⚡</span>
                    <span>A Martian day (sol) is 24 hours and 37 minutes — almost identical to Earth's!</span>
                </div>
            </div>
        </div>

        <!-- Jupiter -->
        <div class="planet-row reveal" data-planet="jupiter">
            <div class="planet-visual-col">
                <div class="planet-scene">
                    <div class="planet-sphere jupiter-sphere" id="jupiter">
                        <div class="planet-surface jupiter-surface"></div>
                        <div class="planet-atmosphere jupiter-atm"></div>
                        <div class="planet-shine"></div>
                    </div>
                    <div class="planet-number">05</div>
                </div>
            </div>
            <div class="planet-info-col">
                <div class="planet-tag">Outer Planet · Gas Giant · Largest</div>
                <h2 class="planet-name">Jupiter</h2>
                <p class="planet-description">
                    The king of our Solar System — Jupiter is so massive that all other planets could fit inside it twice over. Its iconic Great Red Spot is a storm that has raged for over 400 years, wider than Earth itself. Jupiter's strong gravity acts as a cosmic shield, deflecting comets and asteroids.
                </p>
                <div class="planet-stats">
                    <div class="planet-stat">
                        <span class="pstat-label">Distance from Sun</span>
                        <span class="pstat-value">778.5M km</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Orbital Period</span>
                        <span class="pstat-value">11.86 years</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Diameter</span>
                        <span class="pstat-value">139,820 km</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Moons</span>
                        <span class="pstat-value">95</span>
                    </div>
                </div>
                <div class="planet-fun-fact">
                    <span class="fact-icon">⚡</span>
                    <span>Jupiter rotates faster than any planet — one day lasts only 10 Earth hours!</span>
                </div>
            </div>
        </div>

        <!-- Saturn -->
        <div class="planet-row planet-row-reverse reveal" data-planet="saturn">
            <div class="planet-visual-col">
                <div class="planet-scene">
                    <div class="planet-sphere saturn-sphere" id="saturn">
                        <div class="planet-surface saturn-surface"></div>
                        <div class="planet-atmosphere saturn-atm"></div>
                        <div class="planet-shine"></div>
                    </div>
                    <div class="saturn-rings-wrapper">
                        <div class="saturn-rings"></div>
                    </div>
                    <div class="planet-number">06</div>
                </div>
            </div>
            <div class="planet-info-col">
                <div class="planet-tag">Outer Planet · Gas Giant · Rings</div>
                <h2 class="planet-name">Saturn</h2>
                <p class="planet-description">
                    The jewel of the Solar System. Saturn's magnificent ring system stretches 282,000km across but is only 20 meters thick in places. Made of countless ice and rock particles, the rings are a breathtaking cosmic spectacle. Saturn is so light it would float on water — it's less dense than water!
                </p>
                <div class="planet-stats">
                    <div class="planet-stat">
                        <span class="pstat-label">Distance from Sun</span>
                        <span class="pstat-value">1.43B km</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Orbital Period</span>
                        <span class="pstat-value">29.5 years</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Diameter</span>
                        <span class="pstat-value">116,460 km</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Moons</span>
                        <span class="pstat-value">146</span>
                    </div>
                </div>
                <div class="planet-fun-fact">
                    <span class="fact-icon">⚡</span>
                    <span>Saturn has 146 confirmed moons — more than any other planet. Titan even has a thick atmosphere!</span>
                </div>
            </div>
        </div>

        <!-- Uranus -->
        <div class="planet-row reveal" data-planet="uranus">
            <div class="planet-visual-col">
                <div class="planet-scene">
                    <div class="planet-sphere uranus-sphere" id="uranus">
                        <div class="planet-surface uranus-surface"></div>
                        <div class="planet-atmosphere uranus-atm"></div>
                        <div class="planet-shine"></div>
                    </div>
                    <div class="uranus-rings-wrapper">
                        <div class="uranus-rings"></div>
                    </div>
                    <div class="planet-number">07</div>
                </div>
            </div>
            <div class="planet-info-col">
                <div class="planet-tag">Outer Planet · Ice Giant · Tilted</div>
                <h2 class="planet-name">Uranus</h2>
                <p class="planet-description">
                    The tilted ice giant — Uranus orbits the Sun on its side at a 98° tilt, likely caused by a collision with an Earth-sized object billions of years ago. This extreme tilt means its poles experience 42 years of continuous sunlight followed by 42 years of darkness. Its blue-green hue comes from methane in its atmosphere.
                </p>
                <div class="planet-stats">
                    <div class="planet-stat">
                        <span class="pstat-label">Distance from Sun</span>
                        <span class="pstat-value">2.87B km</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Orbital Period</span>
                        <span class="pstat-value">84 years</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Diameter</span>
                        <span class="pstat-value">50,724 km</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Moons</span>
                        <span class="pstat-value">28</span>
                    </div>
                </div>
                <div class="planet-fun-fact">
                    <span class="fact-icon">⚡</span>
                    <span>Uranus is the coldest planet in the Solar System, reaching -224°C despite being closer to the Sun than Neptune!</span>
                </div>
            </div>
        </div>

        <!-- Neptune -->
        <div class="planet-row planet-row-reverse reveal" data-planet="neptune">
            <div class="planet-visual-col">
                <div class="planet-scene">
                    <div class="planet-sphere neptune-sphere" id="neptune">
                        <div class="planet-surface neptune-surface"></div>
                        <div class="planet-atmosphere neptune-atm"></div>
                        <div class="planet-shine"></div>
                    </div>
                    <div class="planet-number">08</div>
                </div>
            </div>
            <div class="planet-info-col">
                <div class="planet-tag">Outer Planet · Ice Giant · Windiest</div>
                <h2 class="planet-name">Neptune</h2>
                <p class="planet-description">
                    The windy ice giant at the edge of our Solar System. Neptune experiences the most violent weather of any planet — supersonic winds reaching 2,100 km/h. Its Great Dark Spot, a storm the size of Earth, was discovered by Voyager 2 in 1989. Neptune takes 165 Earth years to complete one orbit.
                </p>
                <div class="planet-stats">
                    <div class="planet-stat">
                        <span class="pstat-label">Distance from Sun</span>
                        <span class="pstat-value">4.50B km</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Orbital Period</span>
                        <span class="pstat-value">165 years</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Diameter</span>
                        <span class="pstat-value">49,244 km</span>
                    </div>
                    <div class="planet-stat">
                        <span class="pstat-label">Moons</span>
                        <span class="pstat-value">16</span>
                    </div>
                </div>
                <div class="planet-fun-fact">
                    <span class="fact-icon">⚡</span>
                    <span>Neptune was predicted mathematically before it was ever observed — the first planet discovered by pure math!</span>
                </div>
            </div>
        </div>
    </section>

    <!-- About / Closing Section -->
    <section class="about-section" id="about">
        <div class="about-content reveal">
            <span class="section-tag">The Bigger Picture</span>
            <h2 class="section-title">Our Place in the Cosmos</h2>
            <p class="about-text">
                Our Solar System is just one of hundreds of billions of star systems in the Milky Way galaxy. 
                The Milky Way itself is one of an estimated two trillion galaxies in the observable universe. 
                Yet, within this incomprehensible vastness, our small blue planet remains the only known 
                harbor of life — a precious and fragile cosmic oasis.
            </p>
            <div class="cosmos-stats">
                <div class="cosmos-stat">
                    <span class="cstat-value">8</span>
                    <span class="cstat-label">Planets</span>
                </div>
                <div class="cosmos-stat">
                    <span class="cstat-value">290+</span>
                    <span class="cstat-label">Moons</span>
                </div>
                <div class="cosmos-stat">
                    <span class="cstat-value">1M+</span>
                    <span class="cstat-label">Asteroids</span>
                </div>
                <div class="cosmos-stat">
                    <span class="cstat-value">3,000+</span>
                    <span class="cstat-label">Comets</span>
                </div>
            </div>
        </div>
        <div class="about-visual reveal">
            <div class="galaxy-visual">
                <div class="galaxy-core"></div>
                <div class="galaxy-arm arm-1"></div>
                <div class="galaxy-arm arm-2"></div>
                <div class="galaxy-arm arm-3"></div>
                <div class="galaxy-arm arm-4"></div>
                <div class="galaxy-label">Milky Way Galaxy</div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-logo">
                <span class="nav-icon">✦</span>
                <span>Solar Explorer</span>
            </div>
            <p class="footer-text">Built with ❤️ and curiosity about the cosmos · Laravel Space Project · 2026</p>
            <div class="footer-planets">
                <span class="fp">☿</span>
                <span class="fp">♀</span>
                <span class="fp">♁</span>
                <span class="fp">♂</span>
                <span class="fp">♃</span>
                <span class="fp">♄</span>
                <span class="fp">⛢</span>
                <span class="fp">♆</span>
            </div>
        </div>
    </footer>

    <!-- Planet Info Modal -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal-panel" id="modalPanel">
            <button class="modal-close" id="modalClose">✕</button>
            <div class="modal-content" id="modalContent"></div>
        </div>
    </div>

    <script src="{{ asset('js/space.js') }}"></script>
</body>
</html>
