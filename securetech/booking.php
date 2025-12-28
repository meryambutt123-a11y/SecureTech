<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Booking | SECURETECH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&display=swap');
        
        /* --- CSS VARIABLES --- */
        :root {
            /* DARK MODE (Default) */
            --bg-color: #020202;
            --text-main: #E5E7EB;
            --text-muted: #9CA3AF;
            --glass-panel: rgba(255, 255, 255, 0.02);
            --glass-border: rgba(255, 255, 255, 0.05);
            --card-bg: rgba(255, 255, 255, 0.03);
            --card-border: rgba(255, 255, 255, 0.1);
            --nav-bg: rgba(0, 0, 0, 0.7);
            --overlay-gradient: linear-gradient(to bottom, rgba(2,2,2,0.6) 0%, #020202 100%);
            --spotlight-color: rgba(16, 185, 129, 0.15);
            --icon-filter: grayscale(100%);
            --icon-hover: grayscale(0%);
        }

        /* --- LIGHT MODE --- */
        .light-mode {
            --bg-color: #E5E7EB;
            --text-main: #111827;
            --text-muted: #4B5563;
            --glass-panel: rgba(255, 255, 255, 0.6);
            --glass-border: rgba(255, 255, 255, 0.8);
            --card-bg: rgba(255, 255, 255, 0.5);
            --card-border: rgba(0, 0, 0, 0.05);
            --nav-bg: rgba(220, 220, 220, 0.75);
            --overlay-gradient: linear-gradient(to bottom, rgba(200, 200, 200, 0.6) 0%, rgba(180, 185, 190, 0.95) 100%);
            --spotlight-color: rgba(16, 185, 129, 0.25);
            --icon-filter: grayscale(0%);
            --icon-hover: grayscale(0%);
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
        /* Dark Mode: 0.6 Opacity */
        .video-container video { width: 100%; height: 100%; object-fit: cover; opacity: 0.6; transition: opacity 0.5s; }
        /* Light Mode: 0.35 Opacity */
        .light-mode .video-container video { opacity: 0.35; }

        .gradient-overlay {
            position: fixed; inset: 0; z-index: -1;
            background: var(--overlay-gradient);
            transition: background 0.5s ease;
            backdrop-filter: blur(8px);
        }

        /* --- GLASS PANEL --- */
        .glass-panel {
            background: var(--glass-panel);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--glass-border);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3);
            transition: background 0.5s, border 0.5s;
        }

        /* --- SPOTLIGHT SELECTION CARDS --- */
        .spotlight-card {
            background-color: var(--card-bg);
            border: 1px solid var(--card-border);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .spotlight-card::before {
            content: '';
            position: absolute;
            background: radial-gradient(400px circle at var(--mouse-x) var(--mouse-y), var(--spotlight-color), transparent 40%);
            border-radius: inherit;
            top: 0; left: 0; width: 100%; height: 100%;
            opacity: 0;
            transition: opacity 0.5s ease;
            pointer-events: none;
            z-index: 1;
        }
        .spotlight-card:hover::before { opacity: 1; }
        
        .card-icon { filter: var(--icon-filter); transition: filter 0.3s; }
        .spotlight-card:hover .card-icon { filter: var(--icon-hover); }

        /* Selected State */
        .service-radio:checked + .spotlight-card {
            border-color: #10B981;
            background-color: rgba(16, 185, 129, 0.1);
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.15);
        }
        .service-radio:checked + .spotlight-card .check-icon {
            opacity: 1; transform: scale(1);
        }

        /* --- FORM INPUTS --- */
        .input-glass {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            color: var(--text-main);
            transition: all 0.3s ease;
        }
        .input-glass::placeholder { color: var(--text-muted); opacity: 0.7; }
        .input-glass:focus {
            background: rgba(16, 185, 129, 0.05);
            border-color: #10B981;
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.1);
            outline: none;
        }

        /* --- DYNAMIC FIELD --- */
        .dynamic-field {
            max-height: 0; opacity: 0; overflow: hidden;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .dynamic-field.active {
            max-height: 300px; opacity: 1; margin-top: 1.5rem;
        }

        /* --- THEME TOGGLE --- */
        .theme-toggle {
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            color: var(--text-main);
            transition: all 0.3s ease;
        }
        .theme-toggle:hover { border-color: #10B981; color: #10B981; }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-emerald-500 selection:text-white">
    
    <div class="video-container">
        <video autoplay muted loop playsinline>
            <source src="video1.mp4" type="video/mp4">
        </video>
    </div>
    <div class="gradient-overlay"></div>

    <header class="fixed w-full top-0 z-50 backdrop-blur-xl transition-colors duration-500" style="background-color: var(--nav-bg); border-bottom: 1px solid var(--glass-border)">
        <nav class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <a href="homepage.php" class="text-2xl font-bold tracking-tight group" style="color: var(--text-main)">
                SECURE<span class="text-emerald-500 transition-colors duration-300 group-hover:text-emerald-400">TECH</span>
            </a>
            
            <div class="flex items-center gap-4">
                <button id="theme-btn" class="theme-toggle" aria-label="Toggle Theme">
                    <svg id="sun-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <svg id="moon-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                </button>

                <a href="services.php" class="text-sm flex items-center gap-2 transition font-medium" style="color: var(--text-muted)">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    Cancel
                </a>
            </div>
        </nav>
    </header>

    <main class="relative z-10 flex-grow pt-32 pb-16 px-4 sm:px-6">
        <div class="max-w-4xl mx-auto">
            
            <div class="text-center mb-10">
                <h1 class="text-3xl sm:text-4xl font-bold mb-3" style="color: var(--text-main)">Service Configuration</h1>
                <p style="color: var(--text-muted)">Select your issue type to initialize the appropriate <span class="text-emerald-500 font-bold">deployment protocol</span>.</p>
            </div>

            <form id="smartBookingForm" class="glass-panel rounded-2xl p-6 sm:p-10">
                
                <div class="mb-10">
                    <label class="block text-xs font-bold text-emerald-500 uppercase tracking-widest mb-6">01 // Select Category</label>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4" id="category-grid">
                        
                        <label class="cursor-pointer group h-full">
                            <input type="radio" name="service_category" value="automotive" class="service-radio hidden" onchange="handleCategoryChange(this)">
                            <div class="spotlight-card rounded-xl p-4 text-center h-full relative">
                                <div class="text-3xl mb-3 card-icon">🚗</div>
                                <div class="font-bold text-sm" style="color: var(--text-main)">Automotive</div>
                                <div class="text-xs mt-2" style="color: var(--text-muted)">Key Fobs, Ignitions</div>
                                <div class="check-icon absolute top-2 right-2 text-emerald-500 opacity-0 transition transform scale-50 bg-emerald-500/10 rounded-full p-1 border border-emerald-500/50">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                            </div>
                        </label>

                        <label class="cursor-pointer group h-full">
                            <input type="radio" name="service_category" value="residential" class="service-radio hidden" onchange="handleCategoryChange(this)">
                            <div class="spotlight-card rounded-xl p-4 text-center h-full relative">
                                <div class="text-3xl mb-3 card-icon">🏠</div>
                                <div class="font-bold text-sm" style="color: var(--text-main)">Residential</div>
                                <div class="text-xs mt-2" style="color: var(--text-muted)">Lockouts, Smart Locks</div>
                                <div class="check-icon absolute top-2 right-2 text-emerald-500 opacity-0 transition transform scale-50 bg-emerald-500/10 rounded-full p-1 border border-emerald-500/50">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                            </div>
                        </label>

                        <label class="cursor-pointer group h-full">
                            <input type="radio" name="service_category" value="commercial" class="service-radio hidden" onchange="handleCategoryChange(this)">
                            <div class="spotlight-card rounded-xl p-4 text-center h-full relative">
                                <div class="text-3xl mb-3 card-icon">🏢</div>
                                <div class="font-bold text-sm" style="color: var(--text-main)">Commercial</div>
                                <div class="text-xs mt-2" style="color: var(--text-muted)">Access Control</div>
                                <div class="check-icon absolute top-2 right-2 text-emerald-500 opacity-0 transition transform scale-50 bg-emerald-500/10 rounded-full p-1 border border-emerald-500/50">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                            </div>
                        </label>

                        <label class="cursor-pointer group h-full">
                            <input type="radio" name="service_category" value="emergency" class="service-radio hidden" onchange="handleCategoryChange(this)">
                            <div class="spotlight-card rounded-xl p-4 text-center h-full relative border-red-500/30 hover:border-red-500">
                                <div class="text-3xl mb-3 card-icon">🚨</div>
                                <div class="font-bold text-sm" style="color: var(--text-main)">Emergency</div>
                                <div class="text-xs text-red-400 mt-2">Critical Priority</div>
                                <div class="check-icon absolute top-2 right-2 text-red-500 opacity-0 transition transform scale-50 bg-red-500/10 rounded-full p-1 border border-red-500/50">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                            </div>
                        </label>
                    </div>

                    <div id="automotive-fields" class="dynamic-field grid grid-cols-1 md:grid-cols-3 gap-4 p-6 rounded-xl mt-6 transition-colors" style="background-color: var(--card-bg); border: 1px solid var(--card-border)">
                        <div class="col-span-3 text-emerald-500 text-xs font-bold uppercase tracking-widest mb-1">Vehicle Specifications</div>
                        <input type="number" name="year" placeholder="Year (e.g. 2023)" class="input-glass rounded-lg px-4 py-3 w-full text-sm">
                        <input type="text" name="make" placeholder="Make (e.g. BMW)" class="input-glass rounded-lg px-4 py-3 w-full text-sm">
                        <input type="text" name="model" placeholder="Model (e.g. X5)" class="input-glass rounded-lg px-4 py-3 w-full text-sm">
                    </div>

                     <div id="commercial-fields" class="dynamic-field p-6 rounded-xl mt-6 transition-colors" style="background-color: var(--card-bg); border: 1px solid var(--card-border)">
                        <div class="text-emerald-500 text-xs font-bold uppercase tracking-widest mb-3">Authorization Check</div>
                        <input type="text" name="company_name" placeholder="Registered Company Name" class="input-glass rounded-lg px-4 py-3 w-full text-sm mb-3">
                        <label class="flex items-center text-xs cursor-pointer" style="color: var(--text-muted)">
                            <input type="checkbox" class="mr-2 accent-emerald-500 h-4 w-4 rounded" style="background-color: var(--card-bg); border-color: var(--card-border)">
                            I confirm I am an authorized signatory for this property.
                        </label>
                    </div>
                </div>

                <div class="space-y-8">
                    <label class="block text-xs font-bold text-emerald-500 uppercase tracking-widest">02 // Location & Contact</label>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-xs mb-2 block uppercase tracking-wide" style="color: var(--text-muted)">Full Name</label>
                            <input type="text" name="full_name" required class="w-full input-glass px-4 py-3 rounded-lg">
                        </div>
                        <div>
                            <label class="text-xs mb-2 block uppercase tracking-wide" style="color: var(--text-muted)">Mobile Number</label>
                            <input type="tel" name="phone" required class="w-full input-glass px-4 py-3 rounded-lg">
                        </div>
                    </div>

                    <div>
                        <label class="text-xs mb-2 block uppercase tracking-wide" style="color: var(--text-muted)">Service Address</label>
                        <div class="relative">
                            <input type="text" name="address" required class="w-full input-glass pl-10 pr-4 py-3 rounded-lg" placeholder="Enter precise location...">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: var(--text-muted)"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" id="submitBtn" class="mt-10 w-full group relative overflow-hidden bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-4 rounded-lg transition-all duration-300 shadow-[0_0_20px_rgba(16,185,129,0.3)]">
                    <span class="relative z-10 flex items-center justify-center gap-2 uppercase tracking-widest text-sm">
                        Confirm Dispatch
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </span>
                    <div class="absolute top-0 -left-[100%] w-full h-full bg-gradient-to-r from-transparent via-white/20 to-transparent transform skew-x-12 transition-all duration-700 group-hover:left-[100%]"></div>
                </button>

            </form>
        </div>
    </main>

    <div id="successModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center bg-black/80 backdrop-blur-md px-4">
        <div class="glass-panel border-emerald-500/50 p-8 rounded-2xl max-w-md w-full text-center relative overflow-hidden" style="background: var(--glass-panel)">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-600 to-teal-500"></div>
            
            <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6 shadow-[0_0_30px_rgba(16,185,129,0.2)]" style="background: rgba(16, 185, 129, 0.2)">
                <svg class="w-8 h-8 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            
            <h3 class="text-2xl font-bold mb-2" style="color: var(--text-main)">Technician Dispatched</h3>
            <p class="mb-8 text-sm" style="color: var(--text-muted)">A specialist equipped for <span id="modal-service-type" class="text-emerald-500 font-bold uppercase"></span> has been assigned to your ticket.</p>
            
            <div class="rounded-lg p-4 mb-8 border text-left flex justify-between items-center" style="background: var(--card-bg); border-color: var(--card-border)">
                <div>
                    <p class="text-[10px] uppercase tracking-wider" style="color: var(--text-muted)">Estimated Arrival</p>
                    <p class="font-mono text-lg" style="color: var(--text-main)">15 MIN</p>
                </div>
                <div class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></div>
            </div>
            
            <button onclick="window.location.href='homepage.php'" class="w-full py-3 rounded-lg font-semibold transition border text-sm uppercase tracking-wide hover:border-emerald-500" style="background: var(--card-bg); border-color: var(--card-border); color: var(--text-main)">
                Return to Command Center
            </button>
        </div>
    </div>

    <script>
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

        // --- 1. SPOTLIGHT LOGIC ---
        const grid = document.getElementById('category-grid');
        const cards = document.querySelectorAll('.spotlight-card');

        grid.addEventListener('mousemove', (e) => {
            cards.forEach(card => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                card.style.setProperty('--mouse-x', `${x}px`);
                card.style.setProperty('--mouse-y', `${y}px`);
            });
        });

        // --- 2. DYNAMIC FIELD LOGIC ---
        function handleCategoryChange(radio) {
            document.querySelectorAll('.dynamic-field').forEach(el => el.classList.remove('active'));
            if (radio.value === 'automotive') {
                document.getElementById('automotive-fields').classList.add('active');
            } else if (radio.value === 'commercial') {
                document.getElementById('commercial-fields').classList.add('active');
            }
        }

        // --- 3. SUBMIT LOGIC ---
        const form = document.getElementById('smartBookingForm');
        const submitBtn = document.getElementById('submitBtn');
        const modal = document.getElementById('successModal');

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const selectedCategory = document.querySelector('input[name="service_category"]:checked');
            
            if (!selectedCategory) {
                alert("Please select a Service Category first.");
                return;
            }

            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="animate-spin h-5 w-5 border-2 border-white border-t-transparent rounded-full"></span>';

            const formData = new FormData(form);

            fetch('process_booking.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    document.getElementById('modal-service-type').innerText = selectedCategory.value;
                    modal.classList.remove('hidden');
                } else {
                    alert("Error: " + data.message);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert("Something went wrong.");
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    </script>
</body>
</html>