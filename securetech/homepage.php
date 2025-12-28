<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SECURETECH | Premium Security Solutions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&display=swap');
        
        :root {
            /* DARK MODE (Default) */
            --bg-color: #020202;
            --text-main: #E5E7EB;
            --text-muted: #9CA3AF;
            --card-bg: rgba(20, 20, 20, 0.6);
            --card-border: rgba(255, 255, 255, 0.1);
            --nav-bg: rgba(0, 0, 0, 0.7);
            --overlay-gradient: linear-gradient(to bottom, rgba(0,0,0,0.7) 0%, #020202 100%);
            --spotlight-color: rgba(16, 185, 129, 0.15);
            --icon-bg: #111827;
        }

        .light-mode {
            --bg-color: #E5E7EB;
            --text-main: #111827;
            --text-muted: #374151;
            --card-bg: rgba(255, 255, 255, 0.4);
            --card-border: rgba(255, 255, 255, 0.4);
            --nav-bg: rgba(220, 220, 220, 0.7);
            --overlay-gradient: linear-gradient(to bottom, rgba(200, 200, 200, 0.6) 0%, rgba(180, 185, 190, 0.9) 100%);
            --spotlight-color: rgba(16, 185, 129, 0.2);
            --icon-bg: #E5E7EB;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            overflow-x: hidden;
            transition: color 0.5s ease;
        }

        /* --- VIDEO BACKGROUND --- */
        .video-container { position: fixed; inset: 0; z-index: -2; overflow: hidden; }
        
        /* INCREASED VISIBILITY HERE: 0.6 */
        .video-container video { width: 100%; height: 100%; object-fit: cover; opacity: 0.6; transition: opacity 0.5s; }
        
        .light-mode .video-container video { opacity: 0.35; } 

        .gradient-overlay {
            position: fixed; inset: 0; z-index: -1;
            background: var(--overlay-gradient);
            transition: background 0.5s ease;
            backdrop-filter: blur(2px);
        }

        /* --- SPOTLIGHT CARD EFFECT --- */
        .spotlight-card {
            background-color: var(--card-bg);
            border: 1px solid var(--card-border);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            transition: background-color 0.5s, border-color 0.5s;
        }
        .spotlight-card::before {
            content: '';
            position: absolute;
            background: radial-gradient(800px circle at var(--mouse-x) var(--mouse-y), var(--spotlight-color), transparent 40%);
            border-radius: inherit;
            top: 0; left: 0; width: 100%; height: 100%;
            opacity: 0;
            transition: opacity 0.5s ease;
            pointer-events: none;
            z-index: 1;
        }
        .spotlight-card:hover::before { opacity: 1; }
        
        #navbar { background-color: var(--nav-bg); border-bottom: 1px solid var(--card-border); }
        
        .nav-link { position: relative; font-size: 0.9rem; font-weight: 500; color: var(--text-muted); transition: color 0.3s; }
        .nav-link:hover { color: var(--text-main); }
        .nav-link::after {
            content: ''; position: absolute; width: 0; height: 1px; bottom: -4px; left: 0;
            background-color: #10B981; transition: width 0.3s;
        }
        .nav-link:hover::after { width: 100%; }

        .arrow-btn {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            color: var(--text-main);
            transition: all 0.2s;
        }
        .arrow-btn:hover {
            background: #10B981;
            border-color: #10B981;
            color: white;
            transform: scale(1.1);
        }

        .theme-toggle {
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            color: var(--text-main);
            transition: all 0.3s ease;
        }
        .theme-toggle:hover {
            border-color: #10B981;
            color: #10B981;
        }
    </style>
</head>
<body class="antialiased selection:bg-emerald-500 selection:text-white">

    <div class="video-container">
        <video autoplay muted loop playsinline>
            <source src="video1.mp4" type="video/mp4">
        </video>
    </div>
    <div class="gradient-overlay"></div>

    <header id="navbar" class="fixed w-full top-0 z-50 backdrop-blur-md transition-all duration-300">
        <nav class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            
            <a href="homepage.php" class="text-2xl font-bold tracking-tight group" style="color: var(--text-main)">
                SECURE<span class="text-emerald-500 transition-colors duration-300 group-hover:text-emerald-400">TECH</span>
            </a>

            <div class="hidden md:flex items-center space-x-8">
                <a href="services.php" class="nav-link">Services</a>
                <a href="#testimonials" class="nav-link">Reviews</a>
                <a href="#faq" class="nav-link">FAQ</a>
            </div>

            <div class="flex items-center gap-4">
                <button id="theme-btn" class="theme-toggle" aria-label="Toggle Theme">
                    <svg id="sun-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <svg id="moon-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                </button>

                <a href="booking.php" class="hidden md:block px-6 py-2.5 bg-emerald-600 text-white font-bold text-sm rounded hover:bg-emerald-500 transition duration-300 shadow-lg shadow-emerald-500/20">
                    Book Technician
                </a>
                <button id="mobile-menu-btn" class="md:hidden text-gray-300 p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                </button>
            </div>
        </nav>

        <div id="mobile-menu" class="hidden md:hidden bg-black border-b border-gray-800 absolute w-full left-0">
            <a href="services.php" class="block px-6 py-4 text-gray-400 hover:text-white border-b border-gray-900">Services</a>
            <a href="#testimonials" class="block px-6 py-4 text-gray-400 hover:text-white border-b border-gray-900">Reviews</a>
            <a href="booking.php" class="block px-6 py-4 text-emerald-500 font-bold bg-gray-900/50">Book Now</a>
        </div>
    </header>

    <main class="relative min-h-screen flex items-center justify-center px-6 pt-20">
        <div class="max-w-5xl mx-auto text-center z-10">
            <div class="inline-block mb-6 px-4 py-1.5 rounded-full border border-emerald-500/20 bg-emerald-500/5 text-emerald-600 text-xs font-bold tracking-widest uppercase backdrop-blur-sm">
                Licensed & Bonded • 24/7 Response
            </div>
            
            <h1 class="text-5xl md:text-7xl font-bold tracking-tight mb-8 leading-tight" style="color: var(--text-main)">
                Precision Security <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-500 to-teal-600">For The Modern World</span>
            </h1>

            <p class="text-lg max-w-2xl mx-auto mb-10 font-light leading-relaxed" style="color: var(--text-muted)">
                We combine traditional locksmith expertise with advanced digital security architecture. 
                Securing homes, enterprises, and vehicles with military-grade precision.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="booking.php" class="group relative w-full sm:w-auto px-8 py-4 bg-emerald-600 text-white font-bold rounded overflow-hidden transition-all hover:bg-emerald-700 shadow-lg shadow-emerald-500/20">
                    <span class="relative z-10">DISPATCH TECHNICIAN</span>
                    <div class="absolute top-0 -left-[100%] w-full h-full bg-gradient-to-r from-transparent via-white/20 to-transparent transform skew-x-12 transition-all duration-700 group-hover:left-[100%]"></div>
                </a>
                <a href="services.php" class="w-full sm:w-auto px-8 py-4 border font-medium rounded transition" style="border-color: var(--card-border); color: var(--text-main); background: var(--card-bg)">
                    Explore Services
                </a>
            </div>
        </div>
    </main>

    <section class="py-24 relative" id="services-section">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 border-b pb-6" style="border-color: var(--card-border)">
                <div>
                    <h2 class="text-3xl font-bold mb-2" style="color: var(--text-main)">Our Capabilities</h2>
                    <p style="color: var(--text-muted)">Select a specialized protocol.</p>
                </div>
                <a href="services.php" class="text-emerald-500 hover:text-emerald-400 transition text-sm font-bold mt-4 md:mt-0">VIEW ALL -></a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6" id="cards-container">
                
                <div class="spotlight-card rounded-xl p-8 group">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center text-2xl mb-6 border transition icon-box">🔑</div>
                    <h3 class="text-xl font-bold mb-3" style="color: var(--text-main)">Emergency Access</h3>
                    <p class="text-sm leading-relaxed mb-8" style="color: var(--text-muted)">Non-destructive entry for lockouts. Average 15-minute arrival time for residential and automotive emergencies.</p>
                    <a href="booking.php" class="inline-flex items-center text-sm font-bold transition group-hover:text-emerald-500" style="color: var(--text-main)">
                        Initiate Request <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>

                <div class="spotlight-card rounded-xl p-8 group">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center text-2xl mb-6 border transition icon-box">🛡️</div>
                    <h3 class="text-xl font-bold mb-3" style="color: var(--text-main)">Smart Fortification</h3>
                    <p class="text-sm leading-relaxed mb-8" style="color: var(--text-muted)">Installation of biometric locks, smart deadbolts (Yale, August), and reinforcement of entry points.</p>
                    <a href="booking.php" class="inline-flex items-center text-sm font-bold transition group-hover:text-emerald-500" style="color: var(--text-main)">
                        Initiate Request <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>

                <div class="spotlight-card rounded-xl p-8 group">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center text-2xl mb-6 border transition icon-box">🏢</div>
                    <h3 class="text-xl font-bold mb-3" style="color: var(--text-main)">Enterprise Systems</h3>
                    <p class="text-sm leading-relaxed mb-8" style="color: var(--text-muted)">Master key hierarchies, panic bar compliance, and high-traffic access control for commercial clients.</p>
                    <a href="booking.php" class="inline-flex items-center text-sm font-bold transition group-hover:text-emerald-500" style="color: var(--text-main)">
                        Initiate Request <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <section id="testimonials" class="py-24 transition-colors duration-500">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-3xl font-bold mb-12 text-center" style="color: var(--text-main)">Client Verification</h2>

            <div class="relative max-w-4xl mx-auto">
                <button id="prev-btn" class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-12 hidden lg:flex arrow-btn w-12 h-12 items-center justify-center rounded-full z-20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>

                <div class="spotlight-card rounded-2xl p-8 md:p-12 relative overflow-hidden min-h-[250px] flex items-center justify-center touch-pan-y" id="swipe-area">
                    <div id="testimonial-slider" class="w-full relative h-full">
                    </div>
                </div>

                <button id="next-btn" class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-12 hidden lg:flex arrow-btn w-12 h-12 items-center justify-center rounded-full z-20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </div>

            <div id="dots" class="flex justify-center gap-3 mt-8"></div>
        </div>
    </section>

    <section id="faq" class="py-24 border-t transition-colors duration-500" style="border-color: var(--card-border)">
        <div class="max-w-3xl mx-auto px-6">
            <h2 class="text-3xl font-bold mb-10 text-center" style="color: var(--text-main)">FAQ</h2>
            <div class="space-y-4">
                <div class="border rounded-lg" style="border-color: var(--card-border); background: var(--card-bg)">
                    <button class="faq-btn w-full p-6 text-left flex justify-between items-center font-medium transition" style="color: var(--text-main)">
                        What is your average response time?
                        <span class="text-emerald-500 text-xl">+</span>
                    </button>
                    <div class="faq-content hidden px-6 pb-6 text-sm leading-relaxed" style="color: var(--text-muted)">
                        We maintain an average arrival time of 15 minutes for emergency calls within the metro area.
                    </div>
                </div>
                <div class="border rounded-lg" style="border-color: var(--card-border); background: var(--card-bg)">
                    <button class="faq-btn w-full p-6 text-left flex justify-between items-center font-medium transition" style="color: var(--text-main)">
                        Are you licensed and insured?
                        <span class="text-emerald-500 text-xl">+</span>
                    </button>
                    <div class="faq-content hidden px-6 pb-6 text-sm leading-relaxed" style="color: var(--text-muted)">
                        Yes, fully licensed, bonded, and insured. License #SEC-99214.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="border-t py-10 transition-colors duration-500" style="background-color: var(--bg-color); border-color: var(--card-border)">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p class="text-sm" style="color: var(--text-muted)">&copy; 2024 SECURETECH. Licensed, Bonded, & Insured.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            
            // --- 0. THEME TOGGLE LOGIC ---
            const themeBtn = document.getElementById('theme-btn');
            const sunIcon = document.getElementById('sun-icon');
            const moonIcon = document.getElementById('moon-icon');
            const body = document.body;

            if (localStorage.getItem('theme') === 'light') {
                body.classList.add('light-mode');
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
            }

            themeBtn.addEventListener('click', () => {
                body.classList.toggle('light-mode');
                if (body.classList.contains('light-mode')) {
                    sunIcon.classList.add('hidden');
                    moonIcon.classList.remove('hidden');
                    localStorage.setItem('theme', 'light');
                } else {
                    sunIcon.classList.remove('hidden');
                    moonIcon.classList.add('hidden');
                    localStorage.setItem('theme', 'dark');
                }
            });

            // --- 1. SPOTLIGHT EFFECT ---
            const cardsContainer = document.getElementById("cards-container");
            const cards = document.querySelectorAll(".spotlight-card");
            function updateSpotlight(e) {
                cards.forEach((card) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    card.style.setProperty("--mouse-x", `${x}px`);
                    card.style.setProperty("--mouse-y", `${y}px`);
                });
            }
            if(cardsContainer) cardsContainer.addEventListener("mousemove", updateSpotlight);
            
            const swipeArea = document.getElementById('swipe-area');
            if(swipeArea) swipeArea.addEventListener("mousemove", (e) => {
                const rect = swipeArea.getBoundingClientRect();
                swipeArea.style.setProperty("--mouse-x", `${e.clientX - rect.left}px`);
                swipeArea.style.setProperty("--mouse-y", `${e.clientY - rect.top}px`);
            });

            // --- 2. TESTIMONIAL SLIDER ---
            const reviews = [
                { text: "Fastest service I've experienced. Professional, verified my ID, and got me back in minutes.", author: "James T.", role: "Homeowner" },
                { text: "Their master key system implementation was flawless.", author: "Sarah L.", role: "Facility Manager" },
                { text: "Saved me hundreds compared to the dealership. Highly recommended.", author: "Mike R.", role: "Automotive Client" }
            ];

            let currentIdx = 0;
            const slider = document.getElementById('testimonial-slider');
            const dotsContainer = document.getElementById('dots');
            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');

            reviews.forEach((r, i) => {
                const div = document.createElement('div');
                div.className = `absolute inset-0 flex flex-col items-center justify-center text-center transition-all duration-500 ease-in-out ${i === 0 ? 'opacity-100 translate-x-0' : 'opacity-0 translate-x-12 pointer-events-none'}`;
                div.innerHTML = `
                    <p class="text-xl md:text-2xl font-light italic mb-6" style="color: var(--text-main)">"${r.text}"</p>
                    <div>
                        <div class="font-bold" style="color: var(--text-main)">${r.author}</div>
                        <div class="text-emerald-500 text-xs font-bold uppercase tracking-wider">${r.role}</div>
                    </div>
                `;
                slider.appendChild(div);

                const dot = document.createElement('button');
                dot.className = `w-2 h-2 rounded-full transition-all ${i === 0 ? 'bg-emerald-500 w-8' : 'bg-gray-700'}`;
                dot.onclick = () => showSlide(i);
                dotsContainer.appendChild(dot);
            });

            function showSlide(index) {
                const slides = slider.children;
                const dots = dotsContainer.children;
                if (index < 0) index = reviews.length - 1;
                if (index >= reviews.length) index = 0;
                for (let i = 0; i < slides.length; i++) {
                    slides[i].className = `absolute inset-0 flex flex-col items-center justify-center text-center transition-all duration-500 ease-in-out opacity-0 pointer-events-none ${i < index ? '-translate-x-12' : 'translate-x-12'}`;
                    dots[i].className = 'w-2 h-2 rounded-full bg-gray-700 transition-all';
                }
                slides[index].className = 'absolute inset-0 flex flex-col items-center justify-center text-center transition-all duration-500 ease-in-out opacity-100 translate-x-0';
                dots[index].className = 'w-8 h-2 rounded-full bg-emerald-500 transition-all';
                currentIdx = index;
            }

            function nextSlide() { showSlide(currentIdx + 1); }
            function prevSlide() { showSlide(currentIdx - 1); }

            prevBtn.addEventListener('click', prevSlide);
            nextBtn.addEventListener('click', nextSlide);

            // --- 3. FAQ ---
            document.querySelectorAll('.faq-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const content = btn.nextElementSibling;
                    const icon = btn.querySelector('span');
                    content.classList.toggle('hidden');
                    icon.textContent = content.classList.contains('hidden') ? '+' : '-';
                });
            });

            // --- 4. Mobile Menu ---
            document.getElementById('mobile-menu-btn').onclick = () => {
                document.getElementById('mobile-menu').classList.toggle('hidden');
            };
        });
    </script>
</body>
</html>