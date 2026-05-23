<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Unofficial Fan Countdown | Avatar: The Last Airbender - Book 2: Earth (Netflix Live-Action)</title>
    
    <!-- Meta tags for SEO -->
    <meta name="description" content="Count down to Book 2: Earth of the live-action Avatar: The Last Airbender series coming to Netflix on June 25, 2026. Explore character guides, interactive map, bending quiz, and play Toph's Earthbending Arena!">
    <meta name="keywords" content="Avatar, Avatar Netflix, Avatar Season 2, Avatar Book 2 Earth, Countdown, Netflix, Toph Beifong, Earthbending, Live Action Avatar, Aang">
    <meta property="og:title" content="Unofficial Fan Countdown | Avatar: The Last Airbender - Book 2: Earth (Netflix Live-Action)">
    <meta property="og:description" content="Get ready for Book 2: Earth. Count down to the Netflix live-action release on June 25, 2026. Play bending games, take the personality quiz, and explore the Earth Kingdom!">
    <meta property="og:image" content="/images/bg.png">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">

    <!-- Stylesheets / Scripts compiled via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-earth-dark text-stone-100 font-sans min-h-screen relative overflow-x-hidden bg-overlay-pattern selection:bg-earth-emerald selection:text-earth-dark">

    <!-- Ambient Floating Particles (Overlay behind text) -->
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
        <canvas id="particle-canvas"></canvas>
    </div>

    <!-- Navigation Header -->
    <header class="relative z-50 w-full glass-panel border-b border-white/5 py-4 px-6 md:px-12 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <img src="/images/logo.png" alt="Avatar The Last Airbender Logo" class="h-10 md:h-12 w-auto object-contain hover:scale-105 transition-transform duration-300">
        </div>
        <nav class="hidden md:flex items-center gap-6">
            <a href="#countdown" class="text-gray-300 hover:text-earth-emerald transition-colors text-sm font-semibold tracking-wider uppercase">Countdown</a>
            <a href="#story" class="text-gray-300 hover:text-earth-emerald transition-colors text-sm font-semibold tracking-wider uppercase">Explore Map</a>
            <a href="#characters" class="text-gray-300 hover:text-earth-emerald transition-colors text-sm font-semibold tracking-wider uppercase">Characters</a>
            <a href="#quiz" class="text-gray-300 hover:text-earth-emerald transition-colors text-sm font-semibold tracking-wider uppercase">Bending Quiz</a>
            <a href="#game" class="text-gray-300 hover:text-earth-emerald transition-colors text-sm font-semibold tracking-wider uppercase">Earthbending Game</a>
        </nav>
        <div>
            <a href="https://www.netflix.com" target="_blank" class="bg-red-600 hover:bg-red-700 text-white font-bold text-xs uppercase px-4 py-2 rounded-md tracking-wider transition-colors duration-300">
                Watch Netflix
            </a>
        </div>
    </header>

    <!-- Main Content Grid -->
    <main class="relative z-10 w-full flex flex-col items-center">

        <!-- 1. HERO & COUNTDOWN SECTION -->
        <section id="countdown" class="w-full max-w-7xl px-4 md:px-8 pt-12 pb-20 flex flex-col items-center justify-center min-h-[85vh] text-center">
            
            <!-- Unofficial Fan Made Badge -->
            <div class="mb-4 inline-flex flex-col items-center gap-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-earth-green/40 border border-earth-emerald/30 text-earth-emerald text-[11px] font-bold uppercase tracking-widest animate-bounce">
                    <span>🪨</span>
                    <span>Unofficial Fan-Made Countdown</span>
                    <span>🪨</span>
                </div>
                <span class="text-xs uppercase font-extrabold tracking-widest text-earth-gold opacity-80 mt-1">Book 2: Earth — Live-Action Fan Tribute</span>
            </div>

            <!-- Big Logo Heading with FAN-MADE Subheading -->
            <h1 class="hidden">Unofficial Fan-Made Countdown - Avatar: The Last Airbender Season 2 Book 2 Earth</h1>
            <div class="max-w-2xl mx-auto mb-6 transform hover:scale-[1.02] transition-transform duration-500 relative">
                <img src="/images/logo.png" alt="Avatar: The Last Airbender Netflix Series" class="w-full h-auto drop-shadow-[0_0_35px_rgba(16,185,129,0.3)]">
                <div class="absolute -bottom-2 right-4 bg-red-700/90 text-white text-[9px] font-black uppercase tracking-widest px-2.5 py-0.5 rounded shadow-lg border border-red-500/50">
                    Fan Tribute Site
                </div>
            </div>

            <p class="text-lg md:text-2xl text-gray-300 font-light max-w-3xl mb-10 leading-relaxed font-sans px-4">
                The journey continues in the Earth Kingdom. Aang must find an earthbending master, uncover the conspiracies of Ba Sing Se, and escape the pursuit of Princess Azula.
            </p>

            <!-- Timezone Switcher Controls -->
            <div class="flex flex-wrap items-center justify-center gap-2 mb-8 bg-earth-dark/80 p-1.5 rounded-xl border border-white/5 shadow-2xl">
                <span class="text-xs uppercase font-semibold text-gray-400 px-3 py-1.5">Timezone:</span>
                <button id="tz-morocco" class="px-4 py-1.5 rounded-lg text-xs uppercase font-bold transition-all duration-300 cursor-pointer">
                    GMT+1 (Morocco)
                </button>
                <button id="tz-pt" class="px-4 py-1.5 rounded-lg text-xs uppercase font-bold transition-all duration-300 cursor-pointer">
                    PT (Pacific Time)
                </button>
                <button id="tz-local" class="px-4 py-1.5 rounded-lg text-xs uppercase font-bold transition-all duration-300 cursor-pointer">
                    Your Local Time
                </button>
            </div>

            <!-- Countdown Timer Blocks -->
            <div id="countdown-clock" class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 w-full max-w-4xl px-2">
                <!-- Days Card -->
                <div class="glass-panel-emerald rounded-2xl p-6 md:p-8 flex flex-col justify-center items-center shadow-xl border border-earth-emerald/20">
                    <span id="days" class="text-5xl md:text-7xl font-bold font-cinzel text-earth-emerald glow-green tracking-tight">00</span>
                    <span class="text-xs md:text-sm uppercase tracking-widest text-gray-400 mt-2 font-medium">Days</span>
                </div>
                <!-- Hours Card -->
                <div class="glass-panel-emerald rounded-2xl p-6 md:p-8 flex flex-col justify-center items-center shadow-xl border border-earth-emerald/20">
                    <span id="hours" class="text-5xl md:text-7xl font-bold font-cinzel text-earth-emerald glow-green tracking-tight">00</span>
                    <span class="text-xs md:text-sm uppercase tracking-widest text-gray-400 mt-2 font-medium">Hours</span>
                </div>
                <!-- Minutes Card -->
                <div class="glass-panel-emerald rounded-2xl p-6 md:p-8 flex flex-col justify-center items-center shadow-xl border border-earth-emerald/20">
                    <span id="minutes" class="text-5xl md:text-7xl font-bold font-cinzel text-earth-emerald glow-green tracking-tight">00</span>
                    <span class="text-xs md:text-sm uppercase tracking-widest text-gray-400 mt-2 font-medium">Minutes</span>
                </div>
                <!-- Seconds Card -->
                <div class="glass-panel-emerald rounded-2xl p-6 md:p-8 flex flex-col justify-center items-center shadow-xl border border-earth-emerald/20">
                    <span id="seconds" class="text-5xl md:text-7xl font-bold font-cinzel text-earth-emerald glow-green tracking-tight">00</span>
                    <span class="text-xs md:text-sm uppercase tracking-widest text-gray-400 mt-2 font-medium">Seconds</span>
                </div>
            </div>

            <!-- Target Timezone Info Text -->
            <div class="mt-8">
                <p class="text-xs text-gray-400 tracking-wider uppercase font-semibold">Releasing Globally On</p>
                <p id="target-date-label" class="text-md md:text-lg font-cinzel font-bold text-earth-gold mt-1 tracking-wide">
                    Loading Target Release Date...
                </p>
            </div>

            <!-- Scroll indicator -->
            <div class="mt-16 animate-bounce">
                <a href="#story" class="text-earth-emerald text-sm flex flex-col items-center gap-1 opacity-70 hover:opacity-100 transition-opacity">
                    <span>Explore Book 2 Content</span>
                    <span class="text-lg">↓</span>
                </a>
            </div>
        </section>

        <!-- 2. BOOK 2 STORY & SEISMIC SENSE MAP -->
        <section id="story" class="w-full max-w-7xl px-4 md:px-8 py-20 border-t border-white/5 relative bg-gradient-to-b from-transparent via-earth-green/10 to-transparent">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Story Narrative Description -->
                <div class="lg:col-span-5 space-y-6">
                    <h2 class="text-3xl md:text-4xl font-cinzel text-earth-gold font-bold tracking-wide">The Saga of Book Two: Earth</h2>
                    <div class="w-20 h-1 bg-earth-emerald rounded-full"></div>
                    <p class="text-gray-300 text-sm md:text-base leading-relaxed">
                        Following the desperate defense of the Northern Water Tribe, Avatar Aang must continue his training to master the four elements. Book Two leads Aang and his companions directly into the heart of the Earth Kingdom—a territory of massive fortresses, dangerous passes, and hidden conspiracies.
                    </p>
                    <p class="text-gray-300 text-sm md:text-base leading-relaxed">
                        Their main quest is to find an earthbending teacher. This search introduces them to the legendary blind prodigy, <span class="text-earth-emerald font-bold">Toph Beifong</span>. Together, they trek toward the massive, multi-tiered capital city of <span class="text-earth-gold font-bold">Ba Sing Se</span>, hoping to convince the Earth King to aid them in the war.
                    </p>
                    <p class="text-gray-300 text-sm md:text-base leading-relaxed">
                        But danger lurks everywhere. Princess Azula, accompanied by her lethal companions Mai and Ty Lee, pursues Aang with calculating efficiency, while the insidious Dai Li secret police keep a stranglehold on the capital city.
                    </p>
                    
                    <!-- Instructions for Map -->
                    <div class="bg-earth-stone/30 border border-white/5 p-4 rounded-xl flex items-start gap-3 mt-4">
                        <span class="text-2xl">🗺️</span>
                        <div>
                            <h4 class="text-xs uppercase font-bold text-earth-emerald">Interactive Seismic Map</h4>
                            <p class="text-xs text-gray-400 mt-1">Tap the green pulsating locations on the map to trigger Toph's Seismic Sense and uncover key plot summaries for Book 2.</p>
                        </div>
                    </div>
                </div>

                <!-- Seismic Sense Map Grid / Graphical Display -->
                <div class="lg:col-span-7 flex flex-col gap-6">
                    
                    <!-- The Map Container -->
                    <div id="map-explore-container" class="relative w-full aspect-[4/3] rounded-2xl overflow-hidden border border-earth-green/40 shadow-2xl bg-earth-dark/95 transition-all">
                        
                        <!-- Map Background Artificially Constructed (Styled Earth Kingdom Map Silhouette) -->
                        <div class="absolute inset-0 bg-cover bg-center opacity-40 mix-blend-luminosity hover:opacity-50 transition-opacity duration-700" style="background-image: url('/images/bg.png');"></div>
                        
                        <div class="absolute inset-0 flex items-center justify-center z-1 pointer-events-none">
                            <!-- Artistic SVG Borders representing the Earth Kingdom boundaries -->
                            <svg class="w-full h-full stroke-earth-green/20 fill-none" viewBox="0 0 800 600">
                                <path d="M 150 100 Q 300 80 450 150 T 700 200 Q 750 350 650 500 T 350 550 Q 200 500 100 400 T 150 100 Z" stroke-width="2" stroke-dasharray="10 5" />
                                <path d="M 220 220 Q 300 250 400 200 T 550 300" stroke-width="1.5" />
                            </svg>
                        </div>

                        <!-- Pulse Hotspots -->
                        <!-- 1. Omashu -->
                        <div class="map-marker" data-location="omashu" style="top: 32%; left: 24%;" title="Omashu">
                            <span class="absolute -top-6 -left-8 text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-earth-dark/80 px-2 py-0.5 rounded border border-white/5">Omashu</span>
                        </div>
                        <!-- 2. The Swamp -->
                        <div class="map-marker" data-location="swamp" style="top: 70%; left: 45%;" title="The Swamp">
                            <span class="absolute -top-6 -left-10 text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-earth-dark/80 px-2 py-0.5 rounded border border-white/5">The Swamp</span>
                        </div>
                        <!-- 3. Gaoling -->
                        <div class="map-marker" data-location="gaoling" style="top: 55%; left: 30%;" title="Gaoling">
                            <span class="absolute -top-6 -left-9 text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-earth-dark/80 px-2 py-0.5 rounded border border-white/5">Gaoling</span>
                        </div>
                        <!-- 4. The Library -->
                        <div class="map-marker" data-location="library" style="top: 48%; left: 55%;" title="Desert Library">
                            <span class="absolute -top-6 -left-8 text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-earth-dark/80 px-2 py-0.5 rounded border border-white/5">Library</span>
                        </div>
                        <!-- 5. Serpent's Pass -->
                        <div class="map-marker" data-location="serpent" style="top: 35%; left: 63%;" title="Serpent's Pass">
                            <span class="absolute -top-6 -left-14 text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-earth-dark/80 px-2 py-0.5 rounded border border-white/5">Serpent's Pass</span>
                        </div>
                        <!-- 6. Ba Sing Se -->
                        <div class="map-marker" data-location="basingse" style="top: 25%; left: 72%;" title="Ba Sing Se">
                            <span class="absolute -top-6 -left-14 text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-earth-dark/80 px-2 py-0.5 rounded border border-white/5">Ba Sing Se</span>
                        </div>
                        <!-- 7. Lake Laogai -->
                        <div class="map-marker" data-location="laogai" style="top: 22%; left: 82%;" title="Lake Laogai">
                            <span class="absolute -top-6 -left-12 text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-earth-dark/80 px-2 py-0.5 rounded border border-white/5">Lake Laogai</span>
                        </div>
                    </div>

                    <!-- Detail Card Panel (Dynamically populated by JS) -->
                    <div id="map-detail-panel" class="opacity-0 translate-y-2 transition-all duration-500 bg-earth-stone/60 border border-earth-emerald/30 p-6 rounded-2xl shadow-xl glass-panel-emerald">
                        <div class="flex items-center justify-between mb-2">
                            <h3 id="map-detail-title" class="text-xl font-cinzel font-bold text-earth-emerald">Location Selected</h3>
                            <span class="text-xs px-2 py-1 rounded bg-earth-green/60 text-earth-emerald font-semibold uppercase tracking-wider">Book 2 Destination</span>
                        </div>
                        <p id="map-detail-desc" class="text-sm text-gray-300 leading-relaxed">
                            Click on one of the glowing locations on the map to begin exploration and retrieve information.
                        </p>
                        <hr class="border-white/5 my-3">
                        <p id="map-detail-extra" class="text-xs text-earth-gold italic font-medium">
                            Toph's Seismic Sense is active. Standing ground.
                        </p>
                    </div>

                </div>

            </div>

        </section>

        <!-- 3. CHARACTER SHOWCASE GRID -->
        <section id="characters" class="w-full max-w-7xl px-4 md:px-8 py-20 border-t border-white/5">
            
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-cinzel text-earth-gold font-bold tracking-wide">Key Players of Book 2</h2>
                <div class="w-24 h-1 bg-earth-emerald mx-auto mt-4 mb-6 rounded-full"></div>
                <p class="text-gray-300 text-sm md:text-base leading-relaxed">
                    Familiar heroes, banished princes, and deadly new adversaries face off in the Earth Kingdom. Explore the legends shaping the live-action second season.
                </p>
            </div>

            <!-- Characters Grid Layout -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- 1. Toph Beifong (Spotlight) -->
                <div class="glass-card rounded-2xl overflow-hidden border border-earth-emerald/30 relative flex flex-col group min-h-[380px] shadow-lg">
                    <!-- Dynamic Toph Image generated by AI -->
                    <div class="w-full h-52 overflow-hidden relative">
                        <div class="absolute inset-0 bg-gradient-to-t from-earth-dark to-transparent z-10"></div>
                        <img src="/images/toph.png" alt="Toph Beifong portrait" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-3 left-3 bg-earth-emerald/90 text-earth-dark text-[10px] font-extrabold uppercase px-2.5 py-1 rounded tracking-wider z-20 shadow-md">NEW CHARACTER</span>
                    </div>
                    <div class="p-5 flex flex-col flex-grow relative z-20 bg-earth-dark/40">
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="text-lg font-cinzel font-bold text-earth-emerald">Toph Beifong</h3>
                            <span class="text-xs text-earth-gold" title="Earthbending Master">🪨 BENDER</span>
                        </div>
                        <p class="text-xs text-gray-400 font-semibold mb-3">Played by Miya Cech</p>
                        <p class="text-xs text-gray-300 leading-relaxed flex-grow">
                            A blind 12-year-old earthbending prodigy from the wealthy Beifong family. Rejecting her parents' overprotective guidelines, she bends by feeling vibrations through her feet (seismic sense). She joins Aang as his tutor.
                        </p>
                    </div>
                </div>

                <!-- 2. Aang -->
                <div class="glass-card rounded-2xl overflow-hidden border border-white/5 relative flex flex-col group min-h-[380px] shadow-lg">
                    <div class="w-full h-52 overflow-hidden relative">
                        <div class="absolute inset-0 bg-gradient-to-t from-earth-dark to-transparent z-10"></div>
                        <!-- Re-use background or generate image or use placeholder art style -->
                        <div class="w-full h-full bg-slate-800 flex items-center justify-center text-4xl group-hover:scale-105 transition-transform duration-500 bg-cover bg-center" style="background-image: linear-gradient(rgba(10,14,20,0.6), rgba(10,14,20,0.9)), url('/images/bg.png');">🌀</div>
                        <span class="absolute top-3 left-3 bg-sky-500/90 text-white text-[10px] font-extrabold uppercase px-2.5 py-1 rounded tracking-wider z-20 shadow-md">AVATAR</span>
                    </div>
                    <div class="p-5 flex flex-col flex-grow relative z-20 bg-earth-dark/40">
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="text-lg font-cinzel font-bold text-gray-200">Aang</h3>
                            <span class="text-xs text-earth-gold" title="All Elements">✨ AVATAR</span>
                        </div>
                        <p class="text-xs text-gray-400 font-semibold mb-3">Played by Gordon Cormier</p>
                        <p class="text-xs text-gray-300 leading-relaxed flex-grow">
                            The last remaining Airbender and the current Avatar. In Book 2, Aang focuses on mastering Earthbending, which proves difficult as earth is the natural opposite element of air. He must learn to be firm, direct, and unyielding.
                        </p>
                    </div>
                </div>

                <!-- 3. Princess Azula -->
                <div class="glass-card rounded-2xl overflow-hidden border border-white/5 relative flex flex-col group min-h-[380px] shadow-lg">
                    <div class="w-full h-52 overflow-hidden relative">
                        <div class="absolute inset-0 bg-gradient-to-t from-earth-dark to-transparent z-10"></div>
                        <div class="w-full h-full bg-slate-800 flex items-center justify-center text-4xl group-hover:scale-105 transition-transform duration-500 bg-cover bg-center" style="background-image: linear-gradient(rgba(10,14,20,0.6), rgba(10,14,20,0.9)), url('/images/bg.png');">🔥</div>
                        <span class="absolute top-3 left-3 bg-red-600/90 text-white text-[10px] font-extrabold uppercase px-2.5 py-1 rounded tracking-wider z-20 shadow-md">ANTAGONIST</span>
                    </div>
                    <div class="p-5 flex flex-col flex-grow relative z-20 bg-earth-dark/40">
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="text-lg font-cinzel font-bold text-red-400">Princess Azula</h3>
                            <span class="text-xs text-earth-gold" title="Firebending Prodigy">🔥 BENDER</span>
                        </div>
                        <p class="text-xs text-gray-400 font-semibold mb-3">Played by Elizabeth Yu</p>
                        <p class="text-xs text-gray-300 leading-relaxed flex-grow">
                            Zuko's younger sister and a cruel, manipulative firebending prodigy. Tasked by Fire Lord Ozai to capture the Avatar and her traitorous brother and uncle, she pursues them across the Earth Kingdom alongside her friends Mai and Ty Lee.
                        </p>
                    </div>
                </div>

                <!-- 4. Prince Zuko -->
                <div class="glass-card rounded-2xl overflow-hidden border border-white/5 relative flex flex-col group min-h-[380px] shadow-lg">
                    <div class="w-full h-52 overflow-hidden relative">
                        <div class="absolute inset-0 bg-gradient-to-t from-earth-dark to-transparent z-10"></div>
                        <div class="w-full h-full bg-slate-800 flex items-center justify-center text-4xl group-hover:scale-105 transition-transform duration-500 bg-cover bg-center" style="background-image: linear-gradient(rgba(10,14,20,0.6), rgba(10,14,20,0.9)), url('/images/bg.png');">👑</div>
                        <span class="absolute top-3 left-3 bg-amber-600/90 text-white text-[10px] font-extrabold uppercase px-2.5 py-1 rounded tracking-wider z-20 shadow-md">REFUGEE</span>
                    </div>
                    <div class="p-5 flex flex-col flex-grow relative z-20 bg-earth-dark/40">
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="text-lg font-cinzel font-bold text-amber-500">Prince Zuko</h3>
                            <span class="text-xs text-earth-gold" title="Firebending Specialist">🔥 BENDER</span>
                        </div>
                        <p class="text-xs text-gray-400 font-semibold mb-3">Played by Dallas Liu</p>
                        <p class="text-xs text-gray-300 leading-relaxed flex-grow">
                            Now branded an exiled traitor by his father, Zuko wanders the Earth Kingdom alongside Uncle Iroh as a fugitive. Stripped of his royal identity, he suffers an identity crisis, struggling between his desire to redeem himself and his growing conscience.
                        </p>
                    </div>
                </div>

            </div>

        </section>

        <!-- 4. PERSONALITY QUIZ: "WHICH BENDER ARE YOU?" -->
        <section id="quiz" class="w-full max-w-7xl px-4 md:px-8 py-20 border-t border-white/5 relative">
            
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h2 class="text-3xl md:text-4xl font-cinzel text-earth-gold font-bold tracking-wide">Which Bending Element Fits You?</h2>
                <div class="w-24 h-1 bg-earth-emerald mx-auto mt-4 mb-6 rounded-full"></div>
                <p class="text-gray-300 text-sm md:text-base leading-relaxed">
                    Bending is not just physical martial arts—it is a reflection of your personality, philosophy, and approach to life's obstacles. Take the quiz to unlock your style.
                </p>
            </div>

            <!-- Quiz Main Box -->
            <div class="max-w-2xl mx-auto glass-panel rounded-2xl border border-white/10 shadow-2xl p-6 md:p-10 relative overflow-hidden">
                
                <!-- Inner glow / ambient detail -->
                <div class="absolute -top-16 -right-16 w-32 h-32 bg-earth-emerald/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-16 -left-16 w-32 h-32 bg-earth-gold/10 rounded-full blur-3xl pointer-events-none"></div>

                <!-- Intro Screen -->
                <div id="quiz-intro" class="text-center space-y-6">
                    <div class="text-5xl md:text-6xl flex justify-center gap-4 animate-bounce">
                        <span>🌀</span><span>🌊</span><span>🪨</span><span>🔥</span>
                    </div>
                    <h3 class="text-xl md:text-2xl font-cinzel font-bold text-gray-200">Bending Character Evaluation</h3>
                    <p class="text-gray-300 text-sm md:text-base leading-relaxed max-w-lg mx-auto">
                        Answer 5 philosophical questions about conflict, values, relaxation, and creative expressions to discover whether your spirit aligns with the Air Nomads, Water Tribe, Earth Kingdom, or Fire Nation.
                    </p>
                    <button id="start-quiz-btn" class="bg-earth-emerald text-earth-dark px-8 py-3.5 rounded-xl font-bold uppercase tracking-wider hover:scale-105 hover:bg-emerald-400 transition-all duration-300 cursor-pointer shadow-lg">
                        Begin Evaluation
                    </button>
                </div>

                <!-- Question Screen (Hidden by default) -->
                <div id="quiz-question-screen" class="hidden space-y-6">
                    
                    <!-- Progress meter -->
                    <div class="w-full bg-earth-stone/80 h-2.5 rounded-full overflow-hidden border border-white/5">
                        <div id="quiz-progress" class="bg-earth-emerald h-full w-0 transition-all duration-300"></div>
                    </div>
                    <div class="flex justify-between items-center text-xs text-gray-400 uppercase tracking-widest">
                        <span id="quiz-progress-text">Question 1 of 5</span>
                        <span class="text-earth-emerald">Evaluation In Progress...</span>
                    </div>

                    <!-- Question text -->
                    <h3 id="quiz-question-text" class="text-lg md:text-xl font-cinzel font-bold text-gray-100 min-h-[50px] leading-relaxed">
                        Loading question...
                    </h3>

                    <!-- Answers Stack -->
                    <div id="quiz-answers-container" class="space-y-3">
                        <!-- Populated by JS -->
                    </div>
                </div>

                <!-- Result Screen (Hidden by default) -->
                <div id="quiz-result-screen" class="hidden text-center space-y-6 animate-fade-in">
                    <div class="text-xs uppercase tracking-widest text-gray-400 font-semibold">Your evaluation is complete</div>
                    
                    <div class="flex flex-col items-center justify-center">
                        <span id="result-element-icon" class="text-7xl md:text-8xl mb-4 drop-shadow-[0_0_20px_rgba(16,185,129,0.3)]">🪨</span>
                        <h3 id="result-element-title" class="text-3xl md:text-5xl font-cinzel font-bold tracking-wider text-earth-emerald mb-2">Earthbender</h3>
                    </div>

                    <p id="result-element-desc" class="text-sm md:text-base text-gray-300 leading-relaxed max-w-lg mx-auto">
                        Description loading...
                    </p>

                    <div class="bg-earth-stone/40 border border-white/5 p-4 rounded-xl max-w-md mx-auto text-left">
                        <h4 class="text-xs uppercase tracking-wider text-earth-gold font-bold mb-1">Key Qualities:</h4>
                        <p id="result-element-qualities" class="text-sm text-gray-300">Loading qualities...</p>
                    </div>

                    <button id="restart-quiz-btn" class="border border-earth-emerald/40 hover:bg-earth-emerald hover:text-earth-dark text-earth-emerald px-6 py-2.5 rounded-lg font-bold text-xs uppercase tracking-wider transition-all duration-300 cursor-pointer">
                        Retake Evaluation
                    </button>
                </div>

            </div>

        </section>

        <!-- 5. TOPH'S EARTHBENDING ARENA MINIGAME -->
        <section id="game" class="w-full max-w-7xl px-4 md:px-8 py-20 border-t border-white/5">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Game Text Instructions -->
                <div class="lg:col-span-5 space-y-6">
                    <span class="bg-earth-green/50 border border-earth-emerald/30 text-earth-emerald text-[10px] font-extrabold uppercase px-2.5 py-1 rounded tracking-wider">TRAINING ARENA</span>
                    <h2 class="text-3xl md:text-4xl font-cinzel text-earth-gold font-bold tracking-wide">Toph's Earthbending Practice</h2>
                    <div class="w-20 h-1 bg-earth-emerald rounded-full"></div>
                    
                    <p class="text-gray-300 text-sm md:text-base leading-relaxed">
                        To master earthbending, Aang must stand his ground, listen to the vibrations in the rock, and strike at the exact moment of connection. Toph is ready to test your speed!
                    </p>
                    <p class="text-gray-300 text-sm md:text-base leading-relaxed">
                        In this training game, massive boulders will shoot up from the earth. Wait for them to enter the glowing <span class="text-earth-emerald font-bold">Earthbending Zone</span>, and click or tap directly on them to shatter them into dust.
                    </p>
                    <p class="text-gray-300 text-sm md:text-base leading-relaxed">
                        Striking at the correct time increases your score. Letting a rock slip past or swinging too early will break your stance, causing a seismic shockwave and costing a life. You have 3 lives.
                    </p>

                    <!-- Instructions bullet points -->
                    <div class="space-y-2.5 text-sm text-gray-400">
                        <div class="flex items-center gap-2">
                            <span class="text-earth-emerald">🎯</span>
                            <span>Click/Tap boulders exactly in the glowing zone.</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-earth-emerald">❤️</span>
                            <span>Avoid letting boulders fly off the top of the arena.</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-earth-emerald">⚡</span>
                            <span>Speed escalates as your score increases!</span>
                        </div>
                    </div>
                </div>

                <!-- Canvas Game Display -->
                <div class="lg:col-span-7">
                    
                    <!-- Game Box -->
                    <div class="game-container rounded-2xl relative shadow-2xl">
                        
                        <!-- Top HUD Bar -->
                        <div class="absolute top-0 inset-x-0 p-4 flex justify-between items-center z-20 pointer-events-none select-none">
                            <div class="flex gap-4">
                                <div class="game-score-pill px-3 py-1.5 rounded-lg flex items-center gap-2">
                                    <span class="text-[10px] uppercase font-bold text-gray-400">Score:</span>
                                    <span id="game-score-val" class="font-cinzel text-earth-emerald font-bold text-sm">0</span>
                                </div>
                                <div class="game-score-pill px-3 py-1.5 rounded-lg flex items-center gap-2">
                                    <span class="text-[10px] uppercase font-bold text-gray-400">Best:</span>
                                    <span id="game-highscore-val" class="font-cinzel text-earth-gold font-bold text-sm">0</span>
                                </div>
                            </div>
                            <div class="game-score-pill px-3 py-1.5 rounded-lg flex items-center gap-2">
                                <span class="text-[10px] uppercase font-bold text-gray-400">Stance:</span>
                                <span id="game-lives-val" class="text-xs">❤️❤️❤️</span>
                            </div>
                        </div>

                        <!-- Main Playable Canvas -->
                        <canvas id="game-canvas" class="w-full block cursor-crosshair z-10"></canvas>

                        <!-- Game Start / Game Over Overlay screen -->
                        <div id="game-overlay" class="absolute inset-0 flex flex-col justify-center items-center text-center p-6 bg-earth-dark/90 z-30 transition-all duration-300">
                            
                            <div id="game-overlay-subtitle" class="space-y-2 mb-6">
                                <h3 id="game-overlay-title" class="text-2xl md:text-3xl font-cinzel font-bold text-earth-emerald">Toph's Earth Rumble VI</h3>
                                <p class="text-gray-300 text-sm max-w-sm">Ready to practice earthbending? Stand firm, focus on the seismic vibrations, and click the rocks in the green target zone!</p>
                            </div>

                            <button id="game-start-btn" class="bg-earth-emerald text-earth-dark px-8 py-3 rounded-lg font-extrabold uppercase text-sm tracking-wider hover:bg-emerald-400 hover:scale-105 transition-all duration-300 cursor-pointer shadow-lg">
                                Begin Practice
                            </button>
                        </div>

                    </div>

                </div>

            </div>

        </section>

    </main>

    <!-- Footer -->
    <footer class="relative z-20 w-full bg-earth-dark border-t border-white/5 py-12 px-6 md:px-12 mt-20 text-center">
        <div class="max-w-7xl mx-auto flex flex-col items-center gap-6">
            <img src="/images/logo.png" alt="Avatar logo" class="h-10 opacity-70 hover:opacity-100 transition-opacity">
            <p class="text-xs text-gray-500 max-w-md leading-relaxed">
                This website is a 100% unofficial fan tribute countdown created solely for entertainment and promotional celebration of Netflix's live-action Avatar: The Last Airbender Season 2 (Book 2: Earth). It is not affiliated, endorsed, or connected with Netflix, Nickelodeon, or the copyright holders in any way. All characters, graphics, and trademarks belong to their respective owners.
            </p>
            <div class="flex gap-6 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                <a href="#countdown" class="hover:text-earth-emerald transition-colors">Countdown</a>
                <span>•</span>
                <a href="#story" class="hover:text-earth-emerald transition-colors">Seismic Map</a>
                <span>•</span>
                <a href="#characters" class="hover:text-earth-emerald transition-colors">Characters</a>
                <span>•</span>
                <a href="#quiz" class="hover:text-earth-emerald transition-colors">Personality Quiz</a>
                <span>•</span>
                <a href="#game" class="hover:text-earth-emerald transition-colors">Bending Arena</a>
            </div>
            <p class="text-[10px] text-gray-600 mt-4">
                &copy; 2026. Bending the elements, one pixel at a time.
            </p>
        </div>
    </footer>

</body>
</html>
