<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services | SECURETECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&display=swap');
        
        /* --- CSS VARIABLES (THEMING) --- */
        :root {
            /* DARK MODE (Default) */
            --bg-color: #020202;
            --text-main: #E5E7EB;
            --text-muted: #9CA3AF;
            --card-bg: rgba(20, 20, 20, 0.6);
            --card-border: rgba(255, 255, 255, 0.1);
            --nav-bg: rgba(0, 0, 0, 0.7);
            --overlay-gradient: linear-gradient(to bottom, rgba(2,2,2,0.6) 0%, #020202 100%);
            --spotlight-color: rgba(16, 185, 129, 0.15);
            --filter-bg: rgba(255,255,255,0.03);
            --icon-bg: rgba(255,255,255,0.05);
        }

        /* --- PLATINUM LIGHT MODE --- */
        .light-mode {
            --bg-color: #E5E7EB;
            --text-main: #111827; /* Deep Charcoal */
            --text-muted: #374151; /* Medium Grey */
            --card-bg: rgba(255, 255, 255, 0.45); /* Frosted Silver/White */
            --card-border: rgba(255, 255, 255, 0.5);
            --nav-bg: rgba(220, 220, 220, 0.75);
            --overlay-gradient: linear-gradient(to bottom, rgba(200, 200, 200, 0.6) 0%, rgba(180, 185, 190, 0.95) 100%);
            --spotlight-color: rgba(16, 185, 129, 0.25);
            --filter-bg: rgba(255, 255, 255, 0.3);
            --icon-bg: rgba(255, 255, 255, 0.6);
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
        
        /* DARK MODE: Opacity 0.6 */
        .video-container video { width: 100%; height: 100%; object-fit: cover; opacity: 0.6; transition: opacity 0.5s; }
        
        /* LIGHT MODE: Opacity 0.3 */
        .light-mode .video-container video { opacity: 0.3; } 

        .gradient-overlay {
            position: fixed; inset: 0; z-index: -1;
            background: var(--overlay-gradient);
            transition: background 0.5s ease;
            backdrop-filter: blur(3px); /* Reduced blur for clarity */
        }

        /* --- SPOTLIGHT CARD EFFECT --- */
        .spotlight-card {
            background-color: var(--card-bg);
            border: 1px solid var(--card-border);
            position: relative;
            overflow: hidden;
            border-radius: 1rem;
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

        /* --- NAVIGATION LINKS --- */
        #navbar { background-color: var(--nav-bg); border-bottom: 1px solid var(--card-border); }
        .nav-link { position: relative; font-size: 0.9rem; font-weight: 500; color: var(--text-muted); transition: color 0.3s; }
        .nav-link:hover { color: var(--text-main); }
        .nav-link::after {
            content: ''; position: absolute; width: 0; height: 1px; bottom: -4px; left: 0;
            background-color: #10B981; transition: width 0.3s;
        }
        .nav-link:hover::after { width: 100%; }

        /* --- FILTER BUTTONS --- */
        .filter-btn {
            background: var(--filter-bg);
            border: 1px solid var(--card-border);
            color: var(--text-muted);
            transition: all 0.3s ease;
        }
        .filter-btn:hover {
            background: rgba(16, 185, 129, 0.1);
            color: var(--text-main);
            border-color: #10B981;
        }
        .filter-btn.active {
            background: #10B981;
            border-color: #10B981;
            color: white;
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.3);
        }

        /* --- THEME TOGGLE BUTTON --- */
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

        /* --- ANIMATIONS --- */
        .fade-in { animation: fadeIn 0.4s ease-out forwards; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-emerald-500 selection:text-white">

    <div class="video-container">
        <video autoplay muted loop playsinline>
            <source src="video1.mp4" type="video/mp4">
        </video>
    </div>
    <div class="gradient-overlay"></div>

    <header id="navbar" class="fixed w-full top-0 z-50 backdrop-blur-xl transition-all duration-300">
        <nav class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            
            <a href="homepage.php" class="text-2xl font-bold tracking-tight group" style="color: var(--text-main)">
                SECURE<span class="text-emerald-500 transition-colors duration-300 group-hover:text-emerald-400">TECH</span>
            </a>

            <div class="hidden md:flex items-center space-x-8">
                <a href="homepage.php" class="nav-link">Home</a>
                <a href="#" class="nav-link text-emerald-500 after:w-full">Services</a> <a href="homepage.php#testimonials" class="nav-link">Reviews</a>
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
            <a href="homepage.php" class="block px-6 py-4 text-gray-400 hover:text-white border-b border-gray-900">Home</a>
            <a href="#" class="block px-6 py-4 text-white bg-white/5 border-b border-gray-900">Services</a>
            <a href="booking.php" class="block px-6 py-4 text-emerald-500 font-bold bg-gray-900/50">Book Now</a>
        </div>
    </header>

    <section class="relative pt-32 pb-16 px-6 text-center">
        <div class="max-w-4xl mx-auto">
            <div class="inline-block mb-4 px-3 py-1 rounded-full border border-emerald-500/20 bg-emerald-500/5 text-emerald-500 text-xs font-bold tracking-widest uppercase">
                Enterprise & Residential
            </div>
            <h1 class="text-4xl md:text-6xl font-bold mb-6 tracking-tight" style="color: var(--text-main)">
                Comprehensive <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-teal-500">Security Architecture</span>
            </h1>
            <p class="text-lg max-w-2xl mx-auto font-light leading-relaxed" style="color: var(--text-muted)">
                From biometric access to heavy-duty commercial hardware. Select a category below to filter our specialized solutions.
            </p>
        </div>
    </section>

    <section class="sticky top-20 z-40 py-4 backdrop-blur-md border-y transition-colors duration-500" style="background-color: var(--nav-bg); border-color: var(--card-border)">
        <div class="max-w-7xl mx-auto px-4 flex flex-wrap justify-center gap-2 md:gap-4">
            <button class="filter-btn active px-5 py-2 rounded-full text-sm font-medium" data-filter="all">All Services</button>
            <button class="filter-btn px-5 py-2 rounded-full text-sm font-medium" data-filter="residential">Residential</button>
            <button class="filter-btn px-5 py-2 rounded-full text-sm font-medium" data-filter="commercial">Commercial</button>
            <button class="filter-btn px-5 py-2 rounded-full text-sm font-medium" data-filter="automotive">Automotive</button>
            <button class="filter-btn px-5 py-2 rounded-full text-sm font-medium" data-filter="emergency">Emergency</button>
        </div>
    </section>

    <main class="flex-grow py-16 px-6 relative z-10" id="cards-main">
        <div class="max-w-7xl mx-auto">
            <div id="services-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <div class="spotlight-card service-card residential p-8 group">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center text-2xl mb-6 transition" style="background: var(--icon-bg); color: var(--text-main)">🏠</div>
                    <h3 class="text-xl font-bold mb-3" style="color: var(--text-main)">Smart Home Integration</h3>
                    <p class="mb-6 text-sm leading-relaxed" style="color: var(--text-muted)">Installation of Wi-Fi and Bluetooth enabled locks (August, Yale, Schlage). Integration with Apple HomeKit and Google Home.</p>
                    <ul class="space-y-2 text-sm border-t pt-4" style="color: var(--text-muted); border-color: var(--card-border)">
                        <li class="flex items-center"><span class="text-emerald-500 mr-2">✓</span> Keyless Entry Config</li>
                        <li class="flex items-center"><span class="text-emerald-500 mr-2">✓</span> Remote Access Setup</li>
                    </ul>
                </div>

                <div class="spotlight-card service-card commercial p-8 group">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center text-2xl mb-6 transition" style="background: var(--icon-bg); color: var(--text-main)">🏢</div>
                    <h3 class="text-xl font-bold mb-3" style="color: var(--text-main)">Master Key Systems</h3>
                    <p class="mb-6 text-sm leading-relaxed" style="color: var(--text-muted)">Hierarchical key management for offices and buildings. Grant access levels to specific employees with one master key.</p>
                    <ul class="space-y-2 text-sm border-t pt-4" style="color: var(--text-muted); border-color: var(--card-border)">
                        <li class="flex items-center"><span class="text-emerald-500 mr-2">✓</span> Restricted Keyways</li>
                        <li class="flex items-center"><span class="text-emerald-500 mr-2">✓</span> Audit Trail Capability</li>
                    </ul>
                </div>

                <div class="spotlight-card service-card automotive p-8 group">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center text-2xl mb-6 transition" style="background: var(--icon-bg); color: var(--text-main)">🚗</div>
                    <h3 class="text-xl font-bold mb-3" style="color: var(--text-main)">High-End Automotive</h3>
                    <p class="mb-6 text-sm leading-relaxed" style="color: var(--text-muted)">Specialized programming for luxury vehicle fobs (BMW, Mercedes, Audi, Lexus). Laser key cutting and syncing.</p>
                    <ul class="space-y-2 text-sm border-t pt-4" style="color: var(--text-muted); border-color: var(--card-border)">
                        <li class="flex items-center"><span class="text-emerald-500 mr-2">✓</span> On-Site Programming</li>
                        <li class="flex items-center"><span class="text-emerald-500 mr-2">✓</span> Ignition Repair</li>
                    </ul>
                </div>

                <div class="spotlight-card service-card emergency p-8 group">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center text-2xl mb-6 transition" style="background: var(--icon-bg); color: var(--text-main)">🚨</div>
                    <h3 class="text-xl font-bold mb-3" style="color: var(--text-main)">Rapid Lockout Response</h3>
                    <p class="mb-6 text-sm leading-relaxed" style="color: var(--text-muted)">Our nearest mobile unit is dispatched immediately. We use air wedges and specialized picks for damage-free entry.</p>
                    <ul class="space-y-2 text-sm border-t pt-4" style="color: var(--text-muted); border-color: var(--card-border)">
                        <li class="flex items-center"><span class="text-emerald-500 mr-2">✓</span> <span class="font-bold" style="color: var(--text-main)">15 Minute</span> Avg Arrival</li>
                        <li class="flex items-center"><span class="text-emerald-500 mr-2">✓</span> Available 24/7/365</li>
                    </ul>
                </div>

                <div class="spotlight-card service-card commercial p-8 group">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center text-2xl mb-6 transition" style="background: var(--icon-bg); color: var(--text-main)">🔐</div>
                    <h3 class="text-xl font-bold mb-3" style="color: var(--text-main)">Panic Bars & Exits</h3>
                    <p class="mb-6 text-sm leading-relaxed" style="color: var(--text-muted)">Code-compliant installation of push bars and fire exit devices. Essential for retail, warehouses, and corporate buildings.</p>
                    <ul class="space-y-2 text-sm border-t pt-4" style="color: var(--text-muted); border-color: var(--card-border)">
                        <li class="flex items-center"><span class="text-emerald-500 mr-2">✓</span> Fire Code Compliance</li>
                        <li class="flex items-center"><span class="text-emerald-500 mr-2">✓</span> Alarm Integration</li>
                    </ul>
                </div>

                <div class="spotlight-card service-card residential p-8 group">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center text-2xl mb-6 transition" style="background: var(--icon-bg); color: var(--text-main)">🛡️</div>
                    <h3 class="text-xl font-bold mb-3" style="color: var(--text-main)">Burglary Reinforcement</h3>
                    <p class="mb-6 text-sm leading-relaxed" style="color: var(--text-muted)">Secure your home after a break-in. We repair damage and install strike plates and reinforcement hardware to prevent future entry.</p>
                    <ul class="space-y-2 text-sm border-t pt-4" style="color: var(--text-muted); border-color: var(--card-border)">
                        <li class="flex items-center"><span class="text-emerald-500 mr-2">✓</span> High-Security Strike Plates</li>
                        <li class="flex items-center"><span class="text-emerald-500 mr-2">✓</span> Door Frame Repair</li>
                    </ul>
                </div>

            </div>
        </div>
    </main>

    <section class="py-20 border-t transition-colors duration-500" style="border-color: var(--card-border); background-color: var(--nav-bg)">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-12" style="color: var(--text-main)">Deployment Protocol</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
                <div class="hidden md:block absolute top-8 left-0 w-full h-px bg-gradient-to-r from-transparent via-emerald-600 to-transparent z-0 opacity-20"></div>

                <div class="relative z-10">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center text-emerald-500 text-xl font-bold mx-auto mb-4 border shadow-lg" style="background: var(--card-bg); border-color: var(--card-border)">1</div>
                    <h4 class="font-semibold text-lg" style="color: var(--text-main)">Contact</h4>
                    <p class="text-sm mt-2" style="color: var(--text-muted)">Book online or call our 24/7 command center.</p>
                </div>

                <div class="relative z-10">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center text-emerald-500 text-xl font-bold mx-auto mb-4 border shadow-lg" style="background: var(--card-bg); border-color: var(--card-border)">2</div>
                    <h4 class="font-semibold text-lg" style="color: var(--text-main)">Assessment</h4>
                    <p class="text-sm mt-2" style="color: var(--text-muted)">Technician evaluates needs and provides a quote.</p>
                </div>

                <div class="relative z-10">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center text-emerald-500 text-xl font-bold mx-auto mb-4 border shadow-lg" style="background: var(--card-bg); border-color: var(--card-border)">3</div>
                    <h4 class="font-semibold text-lg" style="color: var(--text-main)">Execution</h4>
                    <p class="text-sm mt-2" style="color: var(--text-muted)">Professional installation with warranty.</p>
                </div>
            </div>

            <div class="mt-16">
                <a href="booking.php" class="inline-block px-8 py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded transition duration-300 uppercase tracking-wide">
                    Book a Technician Now
                </a>
            </div>
        </div>
    </section>

    <footer class="py-10 border-t transition-colors duration-500" style="background-color: var(--bg-color); border-color: var(--card-border)">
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

            // Check Local Storage
            if (localStorage.getItem('theme') === 'light') {
                body.classList.add('light-mode');
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
            }

            themeBtn.addEventListener('click', () => {
                body.classList.toggle('light-mode');
                
                // Toggle Icons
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
            const mainContainer = document.getElementById('cards-main');
            const cards = document.querySelectorAll('.spotlight-card');
            
            mainContainer.addEventListener('mousemove', (e) => {
                cards.forEach(card => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    card.style.setProperty('--mouse-x', `${x}px`);
                    card.style.setProperty('--mouse-y', `${y}px`);
                });
            });

            // --- 2. MOBILE MENU TOGGLE ---
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });

            // --- 3. FILTERING LOGIC ---
            const filterBtns = document.querySelectorAll('.filter-btn');
            
            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    // Remove active class from all
                    filterBtns.forEach(b => b.classList.remove('active'));
                    // Add active class to clicked
                    btn.classList.add('active');

                    const filterValue = btn.getAttribute('data-filter');

                    cards.forEach(card => {
                        // Reset animation
                        card.classList.remove('fade-in');
                        void card.offsetWidth; // Trigger reflow

                        if (filterValue === 'all') {
                            card.style.display = 'block';
                            card.classList.add('fade-in');
                        } else {
                            if (card.classList.contains(filterValue)) {
                                card.style.display = 'block';
                                card.classList.add('fade-in');
                            } else {
                                card.style.display = 'none';
                            }
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>