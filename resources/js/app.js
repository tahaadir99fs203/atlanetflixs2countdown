// Target Release: June 25, 2026, 07:00:00 UTC
// 12AM PT (UTC-7) and 8AM GMT+1 (Morocco, UTC+1) both align to exactly 7:00 AM UTC.
const TARGET_UTC = Date.UTC(2026, 5, 25, 7, 0, 0); // Month is 0-indexed, so 5 is June.

document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------
    // 1. Core State
    // -------------------------------------------------------------
    let currentTimezone = localStorage.getItem('avatar_timezone') || 'Morocco'; // Default to Morocco (GMT+1)
    
    // Timezone Selector Buttons
    const tzButtons = {
        PT: document.getElementById('tz-pt'),
        Morocco: document.getElementById('tz-morocco'),
        Local: document.getElementById('tz-local')
    };

    // -------------------------------------------------------------
    // 2. Countdown Timer
    // -------------------------------------------------------------
    const updateTimezoneButtons = () => {
        Object.keys(tzButtons).forEach(tz => {
            if (tzButtons[tz]) {
                if (tz === currentTimezone) {
                    tzButtons[tz].classList.add('bg-earth-emerald', 'text-earth-dark', 'font-bold');
                    tzButtons[tz].classList.remove('bg-earth-stone', 'text-gray-400');
                } else {
                    tzButtons[tz].classList.remove('bg-earth-emerald', 'text-earth-dark', 'font-bold');
                    tzButtons[tz].classList.add('bg-earth-stone', 'text-gray-400');
                }
            }
        });
    };

    const formatTargetDate = () => {
        const targetDate = new Date(TARGET_UTC);
        const options = { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric',
            hour: '2-digit', 
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        };

        const targetLabelEl = document.getElementById('target-date-label');
        if (!targetLabelEl) return;

        if (currentTimezone === 'PT') {
            options.timeZone = 'America/Los_Angeles';
            const formatted = targetDate.toLocaleString('en-US', options);
            targetLabelEl.textContent = `${formatted} (Pacific Time - PT)`;
        } else if (currentTimezone === 'Morocco') {
            options.timeZone = 'Africa/Casablanca';
            const formatted = targetDate.toLocaleString('en-US', options);
            targetLabelEl.textContent = `${formatted} (Morocco Time - GMT+1)`;
        } else {
            // Local Browser time
            const localTzName = Intl.DateTimeFormat().resolvedOptions().timeZone;
            const formatted = targetDate.toLocaleString(undefined, options);
            targetLabelEl.textContent = `${formatted} (Your Timezone - ${localTzName})`;
        }
    };

    const updateCountdown = () => {
        const now = new Date().getTime();
        const difference = TARGET_UTC - now;

        const daysEl = document.getElementById('days');
        const hoursEl = document.getElementById('hours');
        const minutesEl = document.getElementById('minutes');
        const secondsEl = document.getElementById('seconds');
        const countdownContainer = document.getElementById('countdown-clock');

        if (difference <= 0) {
            if (countdownContainer) {
                countdownContainer.innerHTML = `
                    <div class="col-span-4 text-center py-6 px-4 glass-panel-emerald rounded-2xl animate-pulse-glow">
                        <h2 class="text-3xl md:text-5xl font-cinzel text-earth-emerald font-bold mb-2">Book 2: Earth Has Arrived!</h2>
                        <p class="text-gray-200">Stream the second season of Avatar: The Last Airbender on Netflix now.</p>
                        <a href="https://www.netflix.com" target="_blank" class="mt-4 inline-block bg-earth-emerald text-earth-dark px-6 py-3 rounded-lg font-bold hover:scale-105 transition-transform duration-300">Watch Now</a>
                    </div>
                `;
            }
            return;
        }

        const days = Math.floor(difference / (1000 * 60 * 60 * 24));
        const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((difference % (1000 * 60)) / 1000);

        if (daysEl) daysEl.textContent = String(days).padStart(2, '0');
        if (hoursEl) hoursEl.textContent = String(hours).padStart(2, '0');
        if (minutesEl) minutesEl.textContent = String(minutes).padStart(2, '0');
        if (secondsEl) secondsEl.textContent = String(seconds).padStart(2, '0');
    };

    // Add event listeners to timezone buttons
    Object.keys(tzButtons).forEach(tz => {
        if (tzButtons[tz]) {
            tzButtons[tz].addEventListener('click', () => {
                currentTimezone = tz;
                localStorage.setItem('avatar_timezone', tz);
                updateTimezoneButtons();
                formatTargetDate();
            });
        }
    });

    // Initialize Countdown and Timezones
    updateTimezoneButtons();
    formatTargetDate();
    updateCountdown();
    setInterval(updateCountdown, 1000);

    // -------------------------------------------------------------
    // 3. Particle System (Floating Crystals/Dust)
    // -------------------------------------------------------------
    const particleCanvas = document.getElementById('particle-canvas');
    if (particleCanvas) {
        const ctx = particleCanvas.getContext('2d');
        let particles = [];
        const particleCount = 40;

        const resizeCanvas = () => {
            const rect = particleCanvas.parentElement.getBoundingClientRect();
            particleCanvas.width = rect.width;
            particleCanvas.height = rect.height;
        };

        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        class Particle {
            constructor() {
                this.reset();
                this.y = Math.random() * particleCanvas.height;
            }

            reset() {
                this.x = Math.random() * particleCanvas.width;
                this.y = particleCanvas.height + Math.random() * 20;
                this.size = Math.random() * 4 + 1.5;
                this.speedY = Math.random() * 0.8 + 0.3;
                this.speedX = Math.random() * 0.4 - 0.2;
                this.opacity = Math.random() * 0.5 + 0.15;
                this.color = Math.random() > 0.5 
                    ? `rgba(16, 185, 129, ${this.opacity})` // Emerald green
                    : `rgba(197, 168, 128, ${this.opacity})`; // Gold/sand
            }

            update() {
                this.y -= this.speedY;
                this.x += this.speedX;
                if (this.y < -10 || this.x < -10 || this.x > particleCanvas.width + 10) {
                    this.reset();
                }
            }

            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fillStyle = this.color;
                ctx.shadowBlur = this.size * 2;
                ctx.shadowColor = this.color;
                ctx.fill();
                ctx.shadowBlur = 0; // reset
            }
        }

        for (let i = 0; i < particleCount; i++) {
            particles.push(new Particle());
        }

        const animateParticles = () => {
            ctx.clearRect(0, 0, particleCanvas.width, particleCanvas.height);
            particles.forEach(p => {
                p.update();
                p.draw();
            });
            requestAnimationFrame(animateParticles);
        };
        animateParticles();
    }

    // -------------------------------------------------------------
    // 4. Earth Kingdom Interactive Map
    // -------------------------------------------------------------
    const mapContainer = document.getElementById('map-explore-container');
    const mapMarkers = document.querySelectorAll('.map-marker');
    const mapDetailTitle = document.getElementById('map-detail-title');
    const mapDetailDesc = document.getElementById('map-detail-desc');
    const mapDetailExtra = document.getElementById('map-detail-extra');
    const mapDetailPanel = document.getElementById('map-detail-panel');

    const locationData = {
        omashu: {
            title: "Omashu (New Ozai)",
            desc: "One of the Earth Kingdom's greatest fortresses. In Book 2, King Bumi surrenders the city to the Fire Nation to wait for the right moment. The Fire Nation renames it 'New Ozai'. Aang sneaks in to rescue Bumi, only to learn about the philosophy of 'neutral jing'—doing nothing and waiting for the opportune moment.",
            extra: "Key Event: Princess Azula and her allies (Mai and Ty Lee) fight Aang on a high-speed delivery mail chute network."
        },
        swamp: {
            title: "The Foggy Swamp",
            desc: "A massive, mystical wetland in the southern Earth Kingdom that behaves as a single giant living organism. Here, the gang experiences hallucinations of their past and future. Aang has a vision of a laughing girl with a flying pig, foreshadowing his meeting with Toph Beifong.",
            extra: "Key Event: Meeting the Swamp Benders who bend the water inside vines, and learning that 'everything is connected'."
        },
        gaoling: {
            title: "Gaoling (Earth Rumble VI)",
            desc: "A wealthy, picturesque Earth Kingdom city nestled in the mountains. Aang travels here looking for an Earthbending teacher. He attends Earth Rumble VI, an underground bending tournament, and discovers the legendary champion 'The Blind Bandit'—Toph Beifong, a blind 12-year-old girl who bends with absolute mastery by sensing vibrations through the earth.",
            extra: "Key Event: Aang defeats Toph in the arena using airbending, prompting her to eventually run away from her strict home and join Aang."
        },
        library: {
            title: "Wan Shi Tong's Library",
            desc: "A legendary repository of knowledge located in the middle of the scorching Si Wong Desert, built by the spirit owl Wan Shi Tong. The gang travels here to find information to defeat the Fire Nation and discovers the date of the Day of Black Sun (a solar eclipse that robs firebenders of their powers).",
            extra: "Key Event: Sandbenders kidnap Appa, and Wan Shi Tong sinks the library into the spirit world after feeling betrayed by humans using knowledge for war."
        },
        serpent: {
            title: "The Serpent's Pass",
            desc: "A narrow, dangerous strip of land flanked by deep waters, acting as the only path to Ba Sing Se for refugees who cannot afford ferry tickets. The pass is guarded by a massive sea serpent. Sokka, Katara, Aang, and Toph help a refugee family cross safely.",
            extra: "Key Event: Toph, terrified of being over deep water where she has no seismic sense, is saved by Suki, and Katara bends the water to create a path."
        },
        basingse: {
            title: "Ba Sing Se (The Walled Capital)",
            desc: "The massive, impenetrable capital of the Earth Kingdom. It is divided into rings by giant stone walls. The gang enters the city to inform the Earth King about the solar eclipse, but they discover a dark conspiracy: the Grand Secretariat, Long Feng, and the Dai Li secret police brainwash the citizens to maintain the illusion that 'there is no war in Ba Sing Se'.",
            extra: "Key Event: Princess Azula infiltrates the Dai Li, orchestrates a coup, kills Aang (who is revived by Katara's spirit water), and takes control of the Earth Kingdom."
        },
        laogai: {
            title: "Lake Laogai",
            desc: "A peaceful lake just outside Ba Sing Se that hides an underwater fortress serving as the secret base of the Dai Li. It is here that Long Feng brainwashes political dissidents, including Jet, and where Appa is temporarily kept captive before being freed by Uncle Iroh.",
            extra: "Key Event: The Gaang fights the Dai Li, Jet breaks free of his brainwashing but is mortally wounded by Long Feng."
        }
    };

    mapMarkers.forEach(marker => {
        marker.addEventListener('click', () => {
            const locKey = marker.getAttribute('data-location');
            const data = locationData[locKey];
            if (!data) return;

            // Trigger seismic tremor on the map container
            if (mapContainer) {
                mapContainer.classList.remove('animate-seismic');
                // trigger reflow
                void mapContainer.offsetWidth;
                mapContainer.classList.add('animate-seismic');
                setTimeout(() => mapContainer.classList.remove('animate-seismic'), 350);
            }

            // Update details panel
            if (mapDetailPanel) {
                mapDetailPanel.classList.remove('opacity-0', 'translate-y-2');
                mapDetailPanel.classList.add('opacity-100', 'translate-y-0');
            }
            if (mapDetailTitle) mapDetailTitle.textContent = data.title;
            if (mapDetailDesc) mapDetailDesc.textContent = data.desc;
            if (mapDetailExtra) mapDetailExtra.textContent = data.extra;

            // Set active states on markers
            mapMarkers.forEach(m => m.classList.remove('scale-150', 'ring-2', 'ring-earth-emerald'));
            marker.classList.add('scale-150', 'ring-2', 'ring-earth-emerald');
        });
    });

    // -------------------------------------------------------------
    // 5. Personality Quiz: "Which Bender Are You?"
    // -------------------------------------------------------------
    const quizQuestions = [
        {
            question: "When facing an obstacle in your path, how do you handle it?",
            answers: [
                { text: "Find a way to flow around it, waiting for the right moment.", element: "water" },
                { text: "Direct confrontation—stand your ground and smash through it.", element: "earth" },
                { text: "Dodge and redirect, leaping over or circumventing it.", element: "air" },
                { text: "Unleash direct force, burning it away with raw energy.", element: "fire" }
            ]
        },
        {
            question: "Which quality do you value most in yourself?",
            answers: [
                { text: "Adaptability, healing, and deep emotional connection.", element: "water" },
                { text: "Resilience, stability, patience, and loyalty.", element: "earth" },
                { text: "Freedom, creativity, peace, and spiritual growth.", element: "air" },
                { text: "Passion, drive, ambition, and fierce determination.", element: "fire" }
            ]
        },
        {
            question: "What is your ideal environment for relaxation?",
            answers: [
                { text: "A tranquil beach or stream under a bright moon.", element: "water" },
                { text: "A deep, quiet forest or rocky mountain valley.", element: "earth" },
                { text: "High in a mountain temple with a cool breeze.", element: "air" },
                { text: "Sitting near a warm, roaring hearth or campfire.", element: "fire" }
            ]
        },
        {
            question: "In a group or team, what role do you naturally fall into?",
            answers: [
                { text: "The peacemaker and mediator who supports everyone.", element: "water" },
                { text: "The steady anchor and defender who keeps everyone grounded.", element: "earth" },
                { text: "The brainstormer and visionary who finds creative routes.", element: "air" },
                { text: "The energetic spark who drives decisions and action.", element: "fire" }
            ]
        },
        {
            question: "How do you express your creativity?",
            answers: [
                { text: "Painting, playing flowing music, or dancing.", element: "water" },
                { text: "Sculpting, crafting, gardening, or building structures.", element: "earth" },
                { text: "Writing poetry, dreaming, or inventing philosophical riddles.", element: "air" },
                { text: "Performing dynamically, writing dramatic stories, or pyrotechnics.", element: "fire" }
            ]
        }
    ];

    let currentQuestionIdx = 0;
    let quizScores = { air: 0, water: 0, earth: 0, fire: 0 };

    const quizScreenIntro = document.getElementById('quiz-intro');
    const quizScreenQuestion = document.getElementById('quiz-question-screen');
    const quizScreenResult = document.getElementById('quiz-result-screen');
    const startQuizBtn = document.getElementById('start-quiz-btn');
    const restartQuizBtn = document.getElementById('restart-quiz-btn');
    const questionText = document.getElementById('quiz-question-text');
    const answersContainer = document.getElementById('quiz-answers-container');
    const quizProgress = document.getElementById('quiz-progress');
    const quizProgressText = document.getElementById('quiz-progress-text');

    const resultTitle = document.getElementById('result-element-title');
    const resultIcon = document.getElementById('result-element-icon');
    const resultDesc = document.getElementById('result-element-desc');
    const resultQualities = document.getElementById('result-element-qualities');

    const elementDetails = {
        earth: {
            title: "Earthbender",
            icon: "🪨",
            colorClass: "text-green-500",
            desc: "You are an Earthbender! Like the mountains, you are strong, stubborn, and deeply grounded. You endure difficulties with patience and face conflicts head-on. Your strength lies in your stability, loyalty, and your connection to the physical world around you. You believe in hard work, direct action, and standing firm in your beliefs.",
            qualities: "Resilient, Grounded, Persistent, Loyal, Patient"
        },
        water: {
            title: "Waterbender",
            icon: "🌊",
            colorClass: "text-blue-400",
            desc: "You are a Waterbender! You understand the power of flow, change, and adaptation. You are deeply intuitive and emotional, capable of great gentleness and healing, yet holding the potential to become a raging storm when pushed too far. You value community, relationships, and finding harmony amidst chaos.",
            qualities: "Adaptable, Intuitive, Empathetic, Flowing, Strong-willed"
        },
        air: {
            title: "Airbender",
            icon: "🌀",
            colorClass: "text-yellow-200",
            desc: "You are an Airbender! You value freedom, detached perspective, and spiritual peace. You prefer to avoid direct conflict, using evasion and clever routing to resolve issues. You have an active imagination, a love for adventure, and a lighthearted spirit. You find joy in simplicity and seek to connect with the universe.",
            qualities: "Free-spirited, Peaceful, Inventive, Flexible, Detached"
        },
        fire: {
            title: "Firebender",
            icon: "🔥",
            colorClass: "text-red-500",
            desc: "You are a Firebender! You are fueled by passion, drive, and intense inner energy. You are direct, ambitious, and possess a fierce spark that inspires others. Your power comes from control and willpower. You must balance your passion with discipline, ensuring your flame warms those around you rather than destroying them.",
            qualities: "Passionate, Dynamic, Confident, Ambitious, Energetic"
        }
    };

    const showQuestion = () => {
        if (!questionText || !answersContainer || !quizProgress || !quizProgressText) return;

        const q = quizQuestions[currentQuestionIdx];
        questionText.textContent = q.question;
        
        // Progress Bar
        const progressPercent = ((currentQuestionIdx + 1) / quizQuestions.length) * 100;
        quizProgress.style.width = `${progressPercent}%`;
        quizProgressText.textContent = `Question ${currentQuestionIdx + 1} of ${quizQuestions.length}`;

        // Render Answers
        answersContainer.innerHTML = '';
        q.answers.forEach(ans => {
            const btn = document.createElement('button');
            btn.className = "w-full text-left p-4 rounded-xl border border-gray-700 bg-earth-dark/60 hover:bg-earth-green/40 hover:border-earth-emerald transition-all duration-300 transform hover:scale-[1.01] text-gray-200 text-sm md:text-base";
            btn.textContent = ans.text;
            btn.addEventListener('click', () => handleAnswer(ans.element));
            answersContainer.appendChild(btn);
        });
    };

    const handleAnswer = (element) => {
        quizScores[element]++;
        currentQuestionIdx++;

        if (currentQuestionIdx < quizQuestions.length) {
            showQuestion();
        } else {
            showQuizResults();
        }
    };

    const showQuizResults = () => {
        if (!quizScreenQuestion || !quizScreenResult || !resultTitle || !resultIcon || !resultDesc || !resultQualities) return;
        
        quizScreenQuestion.classList.add('hidden');
        quizScreenResult.classList.remove('hidden');

        // Find the element with the highest score
        let winner = 'earth'; // Default fallback
        let maxScore = -1;
        Object.keys(quizScores).forEach(el => {
            if (quizScores[el] > maxScore) {
                maxScore = quizScores[el];
                winner = el;
            }
        });

        const details = elementDetails[winner];
        resultTitle.textContent = details.title;
        resultTitle.className = `text-3xl md:text-5xl font-cinzel font-bold tracking-wider mb-2 ${details.colorClass}`;
        resultIcon.textContent = details.icon;
        resultDesc.textContent = details.desc;
        resultQualities.textContent = details.qualities;
    };

    if (startQuizBtn) {
        startQuizBtn.addEventListener('click', () => {
            if (quizScreenIntro && quizScreenQuestion) {
                quizScreenIntro.classList.add('hidden');
                quizScreenQuestion.classList.remove('hidden');
                currentQuestionIdx = 0;
                quizScores = { air: 0, water: 0, earth: 0, fire: 0 };
                showQuestion();
            }
        });
    }

    if (restartQuizBtn) {
        restartQuizBtn.addEventListener('click', () => {
            if (quizScreenResult && quizScreenQuestion) {
                quizScreenResult.classList.add('hidden');
                quizScreenQuestion.classList.remove('hidden');
                currentQuestionIdx = 0;
                quizScores = { air: 0, water: 0, earth: 0, fire: 0 };
                showQuestion();
            }
        });
    }

    // -------------------------------------------------------------
    // 6. Toph's Earthbending Arena Minigame
    // -------------------------------------------------------------
    const gameCanvas = document.getElementById('game-canvas');
    const startPlayBtn = document.getElementById('game-start-btn');
    const scoreValEl = document.getElementById('game-score-val');
    const livesValEl = document.getElementById('game-lives-val');
    const highscoreValEl = document.getElementById('game-highscore-val');
    const gameOverlay = document.getElementById('game-overlay');
    const gameOverlayTitle = document.getElementById('game-overlay-title');
    const gameOverlaySubtitle = document.getElementById('game-overlay-subtitle');

    if (gameCanvas) {
        const gCtx = gameCanvas.getContext('2d');
        let gameRunning = false;
        let gameScore = 0;
        let gameLives = 3;
        let gameHighscore = parseInt(localStorage.getItem('avatar_earth_highscore')) || 0;
        let gameRocks = [];
        let rockSpawnTimer = 0;
        let targetLineY = 0; // Set dynamically based on height
        let shakeOffset = { x: 0, y: 0 };
        let activeShake = 0;

        // Shockwaves array to store visual dust particles on hit
        let shockwaves = [];

        // Save Highscore display
        if (highscoreValEl) highscoreValEl.textContent = gameHighscore;

        const resizeGameCanvas = () => {
            const container = gameCanvas.parentElement;
            gameCanvas.width = container.clientWidth;
            gameCanvas.height = 400; // fixed height for better gameplay
            targetLineY = gameCanvas.height - 85;
        };

        window.addEventListener('resize', resizeGameCanvas);
        resizeGameCanvas();

        class Rock {
            constructor(x, speedY) {
                this.x = x;
                this.y = gameCanvas.height + 20;
                this.radius = Math.random() * 15 + 20;
                this.speedY = speedY;
                this.bended = false;
                this.missed = false;
                this.angle = Math.random() * Math.PI * 2;
                this.rotSpeed = Math.random() * 0.05 - 0.025;
                // Rock facets for realistic drawing
                this.facets = [];
                const facetCount = 6 + Math.floor(Math.random() * 4);
                for (let i = 0; i < facetCount; i++) {
                    const angle = (i / facetCount) * Math.PI * 2 + (Math.random() * 0.4 - 0.2);
                    const length = this.radius * (0.85 + Math.random() * 0.3);
                    this.facets.push({ angle, length });
                }
            }

            update() {
                this.y -= this.speedY;
                this.angle += this.rotSpeed;

                // Mark missed if it goes past the screen
                if (this.y < -this.radius && !this.bended && !this.missed) {
                    this.missed = true;
                    gameLives--;
                    triggerEarthquake(10);
                    if (livesValEl) livesValEl.textContent = '❤️'.repeat(Math.max(0, gameLives));
                    if (gameLives <= 0) {
                        endGame();
                    }
                }
            }

            draw() {
                gCtx.save();
                gCtx.translate(this.x, this.y);
                gCtx.rotate(this.angle);

                // Earth stone gradient
                const grad = gCtx.createRadialGradient(0, 0, this.radius * 0.2, 0, 0, this.radius);
                grad.addColorStop(0, '#5c6d70');
                grad.addColorStop(0.7, '#2f3e46');
                grad.addColorStop(1, '#1b262c');

                gCtx.beginPath();
                this.facets.forEach((f, idx) => {
                    const fx = Math.cos(f.angle) * f.length;
                    const fy = Math.sin(f.angle) * f.length;
                    if (idx === 0) {
                        gCtx.moveTo(fx, fy);
                    } else {
                        gCtx.lineTo(fx, fy);
                    }
                });
                gCtx.closePath();
                gCtx.fillStyle = grad;
                gCtx.strokeStyle = '#10b981';
                gCtx.lineWidth = this.bended ? 3 : 1;
                gCtx.fill();
                gCtx.stroke();
                
                // Add cracks or moss highlights
                gCtx.strokeStyle = 'rgba(16, 185, 129, 0.4)';
                gCtx.beginPath();
                gCtx.moveTo(-this.radius * 0.4, -this.radius * 0.2);
                gCtx.lineTo(this.radius * 0.3, this.radius * 0.4);
                gCtx.stroke();

                gCtx.restore();
            }
        }

        class Shockwave {
            constructor(x, y) {
                this.x = x;
                this.y = y;
                this.radius = 5;
                this.maxRadius = 70;
                this.opacity = 1;
                this.debris = [];
                for (let i = 0; i < 15; i++) {
                    this.debris.push({
                        x: 0,
                        y: 0,
                        vx: Math.random() * 8 - 4,
                        vy: Math.random() * 8 - 4 - 2, // burst upwards slightly
                        size: Math.random() * 4 + 2,
                        opacity: 1
                    });
                }
            }

            update() {
                this.radius += 3;
                this.opacity = Math.max(0, 1 - this.radius / this.maxRadius);
                
                this.debris.forEach(d => {
                    d.x += d.vx;
                    d.y += d.vy;
                    d.vy += 0.15; // gravity
                    d.opacity -= 0.02;
                });
            }

            draw() {
                // Expanding circle
                gCtx.save();
                gCtx.beginPath();
                gCtx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                gCtx.strokeStyle = `rgba(16, 185, 129, ${this.opacity})`;
                gCtx.lineWidth = 2;
                gCtx.stroke();

                // Bending shockwave ring fill
                gCtx.fillStyle = `rgba(16, 185, 129, ${this.opacity * 0.1})`;
                gCtx.fill();

                // Debris particles
                gCtx.translate(this.x, this.y);
                this.debris.forEach(d => {
                    if (d.opacity > 0) {
                        gCtx.fillStyle = `rgba(110, 120, 115, ${d.opacity})`;
                        gCtx.fillRect(d.x, d.y, d.size, d.size);
                    }
                });
                gCtx.restore();
            }
        }

        const triggerEarthquake = (intensity) => {
            activeShake = intensity;
        };

        const handleShake = () => {
            if (activeShake > 0.1) {
                shakeOffset.x = (Math.random() * activeShake * 2) - activeShake;
                shakeOffset.y = (Math.random() * activeShake * 2) - activeShake;
                activeShake *= 0.9; // decay
            } else {
                shakeOffset.x = 0;
                shakeOffset.y = 0;
            }
        };

        const spawnRock = () => {
            // Speed slowly escalates based on score
            const baseSpeed = Math.min(2.2 + (gameScore * 0.1), 5.5);
            const speed = baseSpeed + (Math.random() * 0.8);
            
            // Limit spawn zones to prevent overlaps
            const minX = 40;
            const maxX = gameCanvas.width - 40;
            const x = minX + Math.random() * (maxX - minX);

            gameRocks.push(new Rock(x, speed));
        };

        const checkBendingAction = (clickX, clickY) => {
            if (!gameRunning) return;

            let hit = false;
            // User bended a rock! Let's check which rocks are close to the target area
            for (let i = 0; i < gameRocks.length; i++) {
                const rock = gameRocks[i];
                if (rock.bended || rock.missed) continue;

                // Click target matching - checking proximity to rock center
                const dist = Math.hypot(rock.x - clickX, rock.y - clickY);
                const isClicked = dist < (rock.radius + 15);

                // Checking if the rock is within the Bending Zone
                const inZone = Math.abs(rock.y - targetLineY) < 45;

                if (isClicked && inZone) {
                    rock.bended = true;
                    hit = true;
                    gameScore++;
                    if (scoreValEl) scoreValEl.textContent = gameScore;

                    // Add shockwave
                    shockwaves.push(new Shockwave(rock.x, rock.y));

                    // Small shake feedback
                    triggerEarthquake(4);

                    // Splice rock immediately or let it fly off screen. Let's make it shatter!
                    gameRocks.splice(i, 1);
                    break;
                }
            }

            if (!hit) {
                // If they clicked/tapped but missed, slight shake penalty
                triggerEarthquake(2);
            }
        };

        const startGame = () => {
            gameRunning = true;
            gameScore = 0;
            gameLives = 3;
            gameRocks = [];
            shockwaves = [];
            rockSpawnTimer = 0;
            if (scoreValEl) scoreValEl.textContent = 0;
            if (livesValEl) livesValEl.textContent = '❤️❤️❤️';
            if (gameOverlay) gameOverlay.classList.add('hidden');
            gameLoop();
        };

        const endGame = () => {
            gameRunning = false;
            if (gameScore > gameHighscore) {
                gameHighscore = gameScore;
                localStorage.setItem('avatar_earth_highscore', gameHighscore);
                if (highscoreValEl) highscoreValEl.textContent = gameHighscore;
            }

            if (gameOverlay) {
                gameOverlay.classList.remove('hidden');
                if (gameOverlayTitle) gameOverlayTitle.textContent = "Earthbending Training Complete";
                if (gameOverlaySubtitle) {
                    gameOverlaySubtitle.innerHTML = `
                        <p class="text-xl text-gray-200 mb-2">You shattered <span class="text-earth-emerald font-bold">${gameScore}</span> boulders!</p>
                        <p class="text-gray-400 text-sm mb-4">Master Toph says: ${getTophFeedback(gameScore)}</p>
                        <p class="text-xs text-gray-500">Practice makes perfect. Click below to bend again!</p>
                    `;
                }
            }
        };

        const getTophFeedback = (score) => {
            if (score === 0) return "Are you sure you aren't a firebender? You didn't even touch a pebble!";
            if (score < 5) return "Meh. My grandma bends faster than you, and she's not even a bender!";
            if (score < 15) return "Not bad, Lily liver. You've got some dirt on your hands, at least.";
            if (score < 30) return "Impressive! You can actually feel the rocks. Keep it up!";
            return "Unbelievable! You are a true Earthbending Master! Ready to face the Fire Lord?";
        };

        const gameLoop = () => {
            if (!gameRunning) return;

            handleShake();

            // Clear with semi-transparent background for trails
            gCtx.fillStyle = 'rgba(13, 18, 28, 0.3)';
            gCtx.fillRect(0, 0, gameCanvas.width, gameCanvas.height);

            // Draw Background Gradients & Grid details
            gCtx.strokeStyle = 'rgba(255, 255, 255, 0.02)';
            gCtx.lineWidth = 1;
            for (let i = 0; i < gameCanvas.width; i += 40) {
                gCtx.beginPath();
                gCtx.moveTo(i, 0);
                gCtx.lineTo(i, gameCanvas.height);
                gCtx.stroke();
            }

            // Draw Bending Zone
            gCtx.save();
            gCtx.translate(shakeOffset.x, shakeOffset.y);

            // Bending Zone glowing highlight
            const zoneGrad = gCtx.createLinearGradient(0, targetLineY - 30, 0, targetLineY + 30);
            zoneGrad.addColorStop(0, 'rgba(16, 185, 129, 0.0)');
            zoneGrad.addColorStop(0.5, 'rgba(16, 185, 129, 0.25)');
            zoneGrad.addColorStop(1, 'rgba(16, 185, 129, 0.0)');
            gCtx.fillStyle = zoneGrad;
            gCtx.fillRect(0, targetLineY - 35, gameCanvas.width, 70);

            // Boundary lines
            gCtx.strokeStyle = 'rgba(16, 185, 129, 0.6)';
            gCtx.setLineDash([5, 5]);
            gCtx.beginPath();
            gCtx.moveTo(0, targetLineY - 35);
            gCtx.lineTo(gameCanvas.width, targetLineY - 35);
            gCtx.moveTo(0, targetLineY + 35);
            gCtx.lineTo(gameCanvas.width, targetLineY + 35);
            gCtx.stroke();
            gCtx.setLineDash([]); // reset

            // Bending Zone Indicator Text
            gCtx.fillStyle = 'rgba(16, 185, 129, 0.8)';
            gCtx.font = '10px "Plus Jakarta Sans", sans-serif';
            gCtx.textAlign = 'center';
            gCtx.fillText("EARTHBENDING ZONE - SMASH ROCKS HERE", gameCanvas.width / 2, targetLineY + 4);

            // Spawn logic
            rockSpawnTimer++;
            // Spawning threshold scales down (spawns faster) with score
            const spawnInterval = Math.max(30, 85 - (gameScore * 1.5));
            if (rockSpawnTimer >= spawnInterval) {
                spawnRock();
                rockSpawnTimer = 0;
            }

            // Update & Draw Rocks
            for (let i = gameRocks.length - 1; i >= 0; i--) {
                const rock = gameRocks[i];
                rock.update();
                if (rock.missed) {
                    gameRocks.splice(i, 1);
                } else {
                    rock.draw();
                }
            }

            // Update & Draw Shockwaves
            for (let i = shockwaves.length - 1; i >= 0; i--) {
                const s = shockwaves[i];
                s.update();
                if (s.opacity <= 0) {
                    shockwaves.splice(i, 1);
                } else {
                    s.draw();
                }
            }

            gCtx.restore();

            requestAnimationFrame(gameLoop);
        };

        // Click / Touch input logic
        const processInput = (clientX, clientY) => {
            const rect = gameCanvas.getBoundingClientRect();
            const x = clientX - rect.left;
            const y = clientY - rect.top;
            checkBendingAction(x, y);
        };

        gameCanvas.addEventListener('mousedown', (e) => {
            processInput(e.clientX, e.clientY);
        });

        gameCanvas.addEventListener('touchstart', (e) => {
            if (e.touches && e.touches[0]) {
                processInput(e.touches[0].clientX, e.touches[0].clientY);
                e.preventDefault(); // prevent zoom or double tap zooms
            }
        }, { passive: false });

        if (startPlayBtn) {
            startPlayBtn.addEventListener('click', startGame);
        }
    }
});
