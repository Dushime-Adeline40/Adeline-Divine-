<!DOCTYPE html>
<html lang="rw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HydroPay IoT - Smart Water Vending System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    
    <nav>
        <div class="logo" onclick="navigate('home')">💧 HydroPay IoT</div>
        <div class="nav-right">
            <ul class="nav-links">
                <li><a onclick="navigate('home')" id="nav-home" class="active" data-i18n="nav_home">Home</a></li>
                <li><a onclick="navigate('about')" id="nav-about" data-i18n="nav_about">About</a></li>
                <li><a onclick="navigate('services')" id="nav-services" data-i18n="nav_services">Services</a></li>
                <li><a onclick="navigate('login')" id="nav-login" class="btn-nav-login" data-i18n="nav_login">Admin Login</a></li>
            </ul>

            
            <div class="lang-drop-wrapper" title="EAC Languages / Indimi za EAC">
                <button type="button" class="water-drop-btn" id="lang-drop-btn">
                    <svg class="drop-icon" viewBox="0 0 24 28" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="dropGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#ffffff"/>
                                <stop offset="55%" stop-color="#e0f2fe"/>
                                <stop offset="100%" stop-color="#7dd3fc"/>
                            </linearGradient>
                        </defs>
                        <path d="M12 1.5C12 1.5 3 11.8 3 17.8C3 22.8 7.03 26.5 12 26.5C16.97 26.5 21 22.8 21 17.8C21 11.8 12 1.5 12 1.5Z" fill="url(#dropGrad)" stroke="#0284c7" stroke-width="1.4"/>
                        <ellipse cx="8.8" cy="15.2" rx="1.8" ry="3.4" transform="rotate(-18 8.8 15.2)" fill="#ffffff" opacity="0.9"/>
                    </svg>
                    <span id="lang-current-code">RW</span>
                    <span>▾</span>
                </button>
                <select class="lang-select-overlay" id="eac-lang-select" aria-label="Select EAC Language" onchange="setLanguage(this.value)">
                    <option value="rw">🇷🇼 Kinyarwanda (RW)</option>
                    <option value="en">🇬🇧/🇺🇬/🇰🇪 English (EN)</option>
                    <option value="sw">🇹🇿/🇰🇪/🇺🇬 Kiswahili (SW)</option>
                    <option value="fr">🇧🇮/🇨🇩/🇷🇼 Français (FR)</option>
                </select>
            </div>
        </div>
    </nav>

    
    <section id="page-home" class="page-section active">
        <div class="hero">
            <h1 data-i18n="hero_title">Smart Automated Water Vending System</h1>
            <p data-i18n="hero_desc">Uburyo bugezweho bwo kugura no gucunga amazi meza hakoreshejwe ikoranabuhanga rya IoT, Sensors z'umutekano, n'ubwishyu bwikora (100 RWF ku gikombe).</p>
            <button class="btn btn-primary" onclick="document.getElementById('simulator-area').scrollIntoView({behavior:'smooth'})" data-i18n="hero_btn_demo">Gerageza Imashini (Live Demo)</button>
            <button class="btn btn-outline" style="margin-left: 10px;" onclick="navigate('about')" data-i18n="hero_btn_more">Menya Byinshi</button>
        </div>

        <div class="container" id="simulator-area">
            <div class="section-title">
                <h2 data-i18n="sim_title">Igerageza ry'Imashini (IoT Vending Simulator)</h2>
                <p data-i18n="sim_sub">Reba uko imashini ikora igihe umukiriya yishyuye n'uko ihagarika amazi igihe igikombe gikuweho hakiri kare.</p>
            </div>

            <div class="simulator-grid">
                
                <div class="card">
                    <h3 style="margin-bottom: 1rem;" data-i18n="sim_ctrl_title">1. Igenzura ry'Umukiriya</h3>
                    <div class="lcd-screen" id="lcd-display">
                        BITEGEREJE ICYUMA...<br>ISHYURA 100 RWF
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 0.8rem;">
                        <button class="btn btn-primary" onclick="insertCoin()" data-i18n="btn_coin">🪙 Injiza Igiceri cya 100 RWF</button>
                        <button class="btn btn-success" id="btn-cup" onclick="toggleCup()" data-i18n="btn_cup">🥤 Tereka / Kuraho Igikombe</button>
                    </div>

                    <div style="margin-top: 1.5rem; padding: 1rem; background: #f8fafc; border-radius: 8px;">
                        <strong data-i18n="sys_status_lbl">Imiterere ya System:</strong>
                        <p id="sim-status" style="color: var(--warning); font-weight: 600; margin-top: 0.3rem;" data-i18n="status_wait_coin">Tegereje ko wishyura 100 RWF...</p>
                    </div>
                </div>

                
                <div class="card">
                    <h3 style="margin-bottom: 1rem;" data-i18n="sim_vis_title">2. Aho Amazi Atembera (Sensor Zone)</h3>
                    <div class="dispenser-stage">
                        <div class="nozzle"></div>
                        <div class="water-stream" id="water-stream"></div>
                        <div class="cup" id="visual-cup" data-i18n="cup_none">Nta Gikombe</div>
                    </div>
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: 1rem; text-align: center;" data-i18n="sim_note">
                        * Ultrasonic & Weight Sensor: Amazi ntashobora kuza nta gikombe kiriho, kandi ahita ahagarara igikombe nikivaho kitaruzura.
                    </p>
                </div>
            </div>
        </div>
    </section>

    
    <section id="page-about" class="page-section">
        <div class="container">
            <div class="section-title">
                <h2 data-i18n="about_title">Ibyerekeye Umushinga (About HydroPay IoT)</h2>
                <p data-i18n="about_sub">Gukemura ikibazo cy'isesagura ry'amazi no koroshya uburyo bwo kuyagurisha mu baturage.</p>
            </div>

            <div class="card" style="margin-bottom: 2rem;">
                <h3 style="color: var(--primary-dark); margin-bottom: 1rem;" data-i18n="prob_title">Ikibazo Umushinga Ukemura</h3>
                <p style="margin-bottom: 1rem;" data-i18n="prob_p1">
                    Mu bigo by'amashuri, amasoko, n'ahantu hahurira abantu benshi, kugurisha amazi meza bisaba umukozi uhoraho wo gupima no kwakira amafaranga, kandi akenshi amazi menshi arasesagurwa igihe abantu bayafunguye bakibagirwa kuyafunga.
                </p>
                <p data-i18n="prob_p2">
                    HydroPay IoT ikemura iki kibazo ikoresheje microcontroller (Arduino / ESP32), Coin Acceptor yakira ibiceri bya 100 RWF, YF-S201 Water Flow Sensor ipima ingano nyayo y'igikombe (250ml), ndetse na Ultrasonic/Load Cell Sensor yemeza ko hariho igikombe nyacyo mbere yo kurekura amazi.
                </p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <h3 data-i18n="f1_title">🎯 Intego Nyamukuru</h3>
                    <p data-i18n="f1_desc">Gutanga amazi meza ku buryo bwikora (24/7) hatabayeho uburiganya cyangwa isesagura ry'amazi.</p>
                </div>
                <div class="feature-card">
                    <h3 data-i18n="f2_title">🛡️ Umutekano w'Igikombe</h3>
                    <p data-i18n="f2_desc">System irinda ko umuntu yakoresha intoki cyangwa ibindi bikoresho bitemewe, kandi ihagarika amazi ako kanya igikombe gikuweho.</p>
                </div>
                <div class="feature-card">
                    <h3 data-i18n="f3_title">📊 Igenzura rya Kure (IoT)</h3>
                    <p data-i18n="f3_desc">Nyiri imashini abona amafaranga yinjiye n'amazi asigaye mu kigega yibereye kuri mudasobwa cyangwa telefoni ye.</p>
                </div>
            </div>
        </div>
    </section>

    
    <section id="page-services" class="page-section">
        <div class="container">
            <div class="section-title">
                <h2 data-i18n="srv_title">Serivisi n'Ikoranabuhanga Bikoreshwa (Services)</h2>
                <p data-i18n="srv_sub">Ibice by'ingenzi bigize iyi system kuva kuri Hardware kugeza kuri Software.</p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <h3 data-i18n="s1_title">1. Automated Coin Payment</h3>
                    <p data-i18n="s1_desc">Kwakira no gusuzuma ibiceri bya 100 RWF mu buryo bwihuse kandi bwizewe binyuze muri Coin Acceptor module.</p>
                </div>
                <div class="feature-card">
                    <h3 data-i18n="s2_title">2. Precision Flow Metering</h3>
                    <p data-i18n="s2_desc">Gukoresha YF-S201 Flow Sensor kugira ngo buri mukiriya ahabwe ingano y'amazi ihwanye n'amafaranga yishyuye (250ml).</p>
                </div>
                <div class="feature-card">
                    <h3 data-i18n="s3_title">3. Anti-Spill Cup Detection</h3>
                    <p data-i18n="s3_desc">Gukoresha Ultrasonic na Weight sensors zigenzura ko igikombe gihari mbere no mu gihe amazi ari gutembera.</p>
                </div>
                <div class="feature-card">
                    <h3 data-i18n="s4_title">4. Cloud Admin Dashboard</h3>
                    <p data-i18n="s4_desc">Sisitemu ikorera kuri XAMPP/Server ibika amakuru y'ubucuruzi, ikagaragaza raporo z'umunsi, kandi igatanga uburenganzira bwo guhagarika imashini.</p>
                </div>
            </div>
        </div>
    </section>

    
    <section id="page-login" class="page-section">
        <div class="container">
            <div class="login-wrapper">
                <h2 style="text-align: center; color: var(--secondary); margin-bottom: 0.5rem;" data-i18n="login_title">Kwinjira muri Admin</h2>
                <p style="text-align: center; color: var(--text-muted); margin-bottom: 1.5rem; font-size: 0.9rem;" data-i18n="login_sub">Shyiramo umwirondoro wawe kugira ngo ugene imashini</p>
                
                <form onsubmit="handleLogin(event)">
                    <div class="form-group">
                        <label data-i18n="lbl_user">Izina rya Admin (Username)</label>
                        <input type="text" id="login-user" placeholder="admin" required>
                    </div>
                    <div class="form-group">
                        <label data-i18n="lbl_pass">Ijambo ry'Ibanga (Password)</label>
                        <input type="password" id="login-pass" placeholder="1234" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;" data-i18n="btn_login">Injira (Login)</button>
                    <p id="login-error" style="color: var(--danger); font-size: 0.85rem; text-align: center; margin-top: 1rem; display: none;" data-i18n="login_err">
                        Izina cyangwa ijambo ry'ibanga sibyo! (Koresha: admin / 1234)
                    </p>
                </form>
            </div>
        </div>
    </section>

    
    <section id="page-dashboard" class="page-section">
        <div class="container">
            <div class="dash-header">
                <div>
                    <h2 data-i18n="dash_title">Admin Dashboard - HydroPay IoT</h2>
                    <p style="color: var(--text-muted); font-size: 0.9rem;" data-i18n="dash_sub">Gukurikirana imikorere y'imashini mu gihe nyacyo (Real-Time Monitoring)</p>
                </div>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <span id="machine-badge" style="padding: 0.4rem 0.9rem; background: #dcfce7; color: var(--success); border-radius: 20px; font-weight: 600; font-size: 0.85rem;">● Online</span>
                    <button class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.9rem;" onclick="handleLogout()" data-i18n="btn_logout">Sohoka</button>
                </div>
            </div>

        
            <div class="stats-grid">
                <div class="stat-box">
                    <span data-i18n="st_money">Amafaranga Yose Yinjiye</span>
                    <h3 id="dash-money">14,500 RWF</h3>
                </div>
                <div class="stat-box">
                    <span data-i18n="st_cups">Ibyikombe Byaguzwe</span>
                    <h3 id="dash-cups">145</h3>
                </div>
                <div class="stat-box">
                    <span data-i18n="st_tank">Amazi Asigaye mu Kigega</span>
                    <h3 id="dash-tank" style="color: var(--primary);">78%</h3>
                </div>
                <div class="stat-box">
                    <span data-i18n="st_aborted">Ibikombe Byakuweho Hakiri Kare</span>
                    <h3 id="dash-aborted" style="color: var(--danger);">2</h3>
                </div>
            </div>

            
            <div class="card" style="margin-bottom: 2rem;">
                <h3 style="margin-bottom: 0.5rem;" data-i18n="ctrl_title">Kugenzura Imashini (Remote Control)</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;" data-i18n="ctrl_desc">Ushobora guhagarika imashini mu gihe hari isuku iri gukorwa cyangwa amazi yashize.</p>
                <button class="btn btn-danger" id="btn-toggle-machine" onclick="toggleMachinePower()" data-i18n="btn_turn_off">Hagarika Imashini</button>
            </div>

            
            <div class="card">
                <h3 style="margin-bottom: 1rem;" data-i18n="logs_title">Urutonde rw'Ibikorwa (Transaction & Safety Logs)</h3>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th data-i18n="th_time">Igihe</th>
                                <th data-i18n="th_amt">Amafaranga</th>
                                <th data-i18n="th_vol">Ingano y'Amazi</th>
                                <th data-i18n="th_status">Imiterere</th>
                            </tr>
                        </thead>
                        <tbody id="dash-logs">
                            <tr>
                                <td>#1045</td>
                                <td>09:15</td>
                                <td>100 RWF</td>
                                <td>250 ml</td>
                                <td style="color: var(--success); font-weight: 600;" data-i18n="log_ok">Byarangiye neza</td>
                            </tr>
                            <tr>
                                <td>#1044</td>
                                <td>08:50</td>
                                <td>100 RWF</td>
                                <td>110 ml</td>
                                <td style="color: var(--danger); font-weight: 600;" data-i18n="log_abort">Igikombe cyakuweho hakiri kare</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    
    <script>
        
        const translations = {
            rw: {
                nav_home: "Home",
                nav_about: "About",
                nav_services: "Services",
                nav_login: "Admin Login",
                nav_dash: "Dashboard",
                hero_title: "Smart Automated Water Vending System",
                hero_desc: "Uburyo bugezweho bwo kugura no gucunga amazi meza hakoreshejwe ikoranabuhanga rya IoT, Sensors z'umutekano, n'ubwishyu bwikora (100 RWF ku gikombe).",
                hero_btn_demo: "Gerageza Imashini (Live Demo)",
                hero_btn_more: "Menya Byinshi",
                sim_title: "Igerageza ry'Imashini (IoT Vending Simulator)",
                sim_sub: "Reba uko imashini ikora igihe umukiriya yishyuye n'uko ihagarika amazi igihe igikombe gikuweho hakiri kare.",
                sim_ctrl_title: "1. Igenzura ry'Umukiriya",
                btn_coin: "🪙 Injiza Igiceri cya 100 RWF",
                btn_cup: "🥤 Tereka / Kuraho Igikombe",
                sys_status_lbl: "Imiterere ya System:",
                status_wait_coin: "Tegereje ko wishyura 100 RWF...",
                sim_vis_title: "2. Aho Amazi Atembera (Sensor Zone)",
                cup_none: "Nta Gikombe",
                cup_present: "Igikombe\nGihari",
                sim_note: "* Ultrasonic & Weight Sensor: Amazi ntashobora kuza nta gikombe kiriho, kandi ahita ahagarara igikombe nikivaho kitaruzura.",
                about_title: "Ibyerekeye Umushinga (About HydroPay IoT)",
                about_sub: "Gukemura ikibazo cy'isesagura ry'amazi no koroshya uburyo bwo kuyagurisha mu baturage.",
                prob_title: "Ikibazo Umushinga Ukemura",
                prob_p1: "Mu bigo by'amashuri, amasoko, n'ahantu hahurira abantu benshi, kugurisha amazi meza bisaba umukozi uhoraho wo gupima no kwakira amafaranga, kandi akenshi amazi menshi arasesagurwa igihe abantu bayafunguye bakibagirwa kuyafunga.",
                prob_p2: "HydroPay IoT ikemura iki kibazo ikoresheje microcontroller (Arduino / ESP32), Coin Acceptor yakira ibiceri bya 100 RWF, YF-S201 Water Flow Sensor ipima ingano nyayo y'igikombe (250ml), ndetse na Ultrasonic/Load Cell Sensor yemeza ko hariho igikombe nyacyo mbere yo kurekura amazi.",
                f1_title: "🎯 Intego Nyamukuru",
                f1_desc: "Gutanga amazi meza ku buryo bwikora (24/7) hatabayeho uburiganya cyangwa isesagura ry'amazi.",
                f2_title: "🛡️ Umutekano w'Igikombe",
                f2_desc: "System irinda ko umuntu yakoresha intoki cyangwa ibindi bikoresho bitemewe, kandi ihagarika amazi ako kanya igikombe gikuweho.",
                f3_title: "📊 Igenzura rya Kure (IoT)",
                f3_desc: "Nyiri imashini abona amafaranga yinjiye n'amazi asigaye mu kigega yibereye kuri mudasobwa cyangwa telefoni ye.",
                srv_title: "Serivisi n'Ikoranabuhanga Bikoreshwa (Services)",
                srv_sub: "Ibice by'ingenzi bigize iyi system kuva kuri Hardware kugeza kuri Software.",
                s1_title: "1. Automated Coin Payment",
                s1_desc: "Kwakira no gusuzuma ibiceri bya 100 RWF mu buryo bwihuse kandi bwizewe binyuze muri Coin Acceptor module.",
                s2_title: "2. Precision Flow Metering",
                s2_desc: "Gukoresha YF-S201 Flow Sensor kugira ngo buri mukiriya ahabwe ingano y'amazi ihwanye n'amafaranga yishyuye (250ml).",
                s3_title: "3. Anti-Spill Cup Detection",
                s3_desc: "Gukoresha Ultrasonic na Weight sensors zigenzura ko igikombe gihari mbere no mu gihe amazi ari gutembera.",
                s4_title: "4. Cloud Admin Dashboard",
                s4_desc: "Sisitemu ikorera kuri XAMPP/Server ibika amakuru y'ubucuruzi, ikagaragaza raporo z'umunsi, kandi igatanga uburenganzira bwo guhagarika imashini.",
                login_title: "Kwinjira muri Admin",
                login_sub: "Shyiramo umwirondoro wawe kugira ngo ugene imashini",
                lbl_user: "Izina rya Admin (Username)",
                lbl_pass: "Ijambo ry'Ibanga (Password)",
                btn_login: "Injira (Login)",
                login_err: "Izina cyangwa ijambo ry'ibanga sibyo! (Koresha: admin / 1234)",
                dash_title: "Admin Dashboard - HydroPay IoT",
                dash_sub: "Gukurikirana imikorere y'imashini mu gihe nyacyo (Real-Time Monitoring)",
                btn_logout: "Sohoka",
                st_money: "Amafaranga Yose Yinjiye",
                st_cups: "Ibyikombe Byaguzwe",
                st_tank: "Amazi Asigaye mu Kigega",
                st_aborted: "Ibikombe Byakuweho Hakiri Kare",
                ctrl_title: "Kugenzura Imashini (Remote Control)",
                ctrl_desc: "Ushobora guhagarika imashini mu gihe hari isuku iri gukorwa cyangwa amazi yashize.",
                btn_turn_off: "Hagarika Imashini",
                btn_turn_on: "Tangiza Imashini",
                logs_title: "Urutonde rw'Ibikorwa (Transaction & Safety Logs)",
                th_time: "Igihe",
                th_amt: "Amafaranga",
                th_vol: "Ingano y'Amazi",
                th_status: "Imiterere",
                log_ok: "Byarangiye neza",
                log_abort: "Igikombe cyakuweho hakiri kare",
                footer_txt: "© 2026 HydroPay IoT - Smart Water Vending Final Year Project. Uburenganzira bwose burasigasiriwe."
            },
            en: {
                nav_home: "Home",
                nav_about: "About",
                nav_services: "Services",
                nav_login: "Admin Login",
                nav_dash: "Dashboard",
                hero_title: "Smart Automated Water Vending System",
                hero_desc: "A modern solution for purchasing and managing clean water using IoT technology, safety sensors, and automated payment (100 RWF per cup).",
                hero_btn_demo: "Try Machine (Live Demo)",
                hero_btn_more: "Learn More",
                sim_title: "Machine Simulator (IoT Vending Simulator)",
                sim_sub: "See how the machine operates after payment and how it stops water immediately if the cup is removed early.",
                sim_ctrl_title: "1. Customer Controls",
                btn_coin: "🪙 Insert 100 RWF Coin",
                btn_cup: "🥤 Place / Remove Cup",
                sys_status_lbl: "System Status:",
                status_wait_coin: "Waiting for 100 RWF payment...",
                sim_vis_title: "2. Dispensing Area (Sensor Zone)",
                cup_none: "No Cup",
                cup_present: "Cup\nDetected",
                sim_note: "* Ultrasonic & Weight Sensor: Water cannot flow without a cup, and stops immediately if the cup is removed before filling.",
                about_title: "About the Project (About HydroPay IoT)",
                about_sub: "Solving water wastage and simplifying clean water distribution for communities.",
                prob_title: "Problem Addressed",
                prob_p1: "In schools, markets, and public spaces, selling drinking water requires a full-time attendant to measure and collect payments, and water is often wasted when taps are left open.",
                prob_p2: "HydroPay IoT solves this using a microcontroller (Arduino / ESP32), a Coin Acceptor for 100 RWF coins, a YF-S201 Water Flow Sensor to measure exact cup volume (250ml), and an Ultrasonic/Load Cell Sensor to verify a valid cup before dispensing.",
                f1_title: "🎯 Core Objective",
                f1_desc: "Deliver clean water automatically (24/7) without fraud or water wastage.",
                f2_title: "🛡️ Cup Safety Verification",
                f2_desc: "Prevents unauthorized objects/hands and halts water immediately if the cup is removed early.",
                f3_title: "📊 Remote IoT Monitoring",
                f3_desc: "The operator monitors revenue and remaining tank water in real time from a computer or phone.",
                srv_title: "Services & Technologies (Services)",
                srv_sub: "Key components of the system from hardware to software.",
                s1_title: "1. Automated Coin Payment",
                s1_desc: "Fast and reliable 100 RWF coin detection and validation via the Coin Acceptor module.",
                s2_title: "2. Precision Flow Metering",
                s2_desc: "Uses the YF-S201 Flow Sensor so each customer gets the exact paid volume (250ml).",
                s3_title: "3. Anti-Spill Cup Detection",
                s3_desc: "Ultrasonic and weight sensors verify cup presence before and during water flow.",
                s4_title: "4. Cloud Admin Dashboard",
                s4_desc: "XAMPP/Server-backed interface recording transactions, displaying daily analytics, and enabling remote machine control.",
                login_title: "Admin Login",
                login_sub: "Enter your credentials to manage the machine",
                lbl_user: "Admin Username",
                lbl_pass: "Password",
                btn_login: "Login",
                login_err: "Invalid username or password! (Use: admin / 1234)",
                dash_title: "Admin Dashboard - HydroPay IoT",
                dash_sub: "Real-Time Monitoring of Machine Operations",
                btn_logout: "Logout",
                st_money: "Total Revenue",
                st_cups: "Cups Sold",
                st_tank: "Remaining Tank Level",
                st_aborted: "Early Cup Removals",
                ctrl_title: "Machine Control (Remote Control)",
                ctrl_desc: "Stop the machine during maintenance or when water runs low.",
                btn_turn_off: "Turn Off Machine",
                btn_turn_on: "Turn On Machine",
                logs_title: "Transaction & Safety Logs",
                th_time: "Time",
                th_amt: "Amount",
                th_vol: "Water Volume",
                th_status: "Status",
                log_ok: "Completed successfully",
                log_abort: "Cup removed early",
                footer_txt: "© 2026 HydroPay IoT - Smart Water Vending Final Year Project. All rights reserved."
            },
            sw: {
                nav_home: "Nyumbani",
                nav_about: "Kuhusu",
                nav_services: "Huduma",
                nav_login: "Ingia Admin",
                nav_dash: "Dashibodi",
                hero_title: "Mfumo Mahiri wa Kuuza Maji Kiotomatiki",
                hero_desc: "Suluhisho la kisasa la kununua na kusimamia maji safi kwa kutumia teknolojia ya IoT, vitambuzi vya usalama, na malipo ya kiotomatiki (100 RWF kwa kikombe).",
                hero_btn_demo: "Jaribu Mashine (Live Demo)",
                hero_btn_more: "Jifunze Zaidi",
                sim_title: "Kijaribio cha Mashine (IoT Vending Simulator)",
                sim_sub: "Tazama jinsi mashine inavyofanya kazi baada ya malipo na jinsi inavyozima maji mara moja kikombe kikiondolewa mapema.",
                sim_ctrl_title: "1. Udhibiti wa Mteja",
                btn_coin: "🪙 Ingiza Sarafu ya 100 RWF",
                btn_cup: "🥤 Weka / Ondoa Kikombe",
                sys_status_lbl: "Hali ya Mfumo:",
                status_wait_coin: "Inasubiri malipo ya 100 RWF...",
                sim_vis_title: "2. Eneo la Kumwaga Maji (Sensor Zone)",
                cup_none: "Hakuna Kikombe",
                cup_present: "Kikombe\nKipo",
                sim_note: "* Ultrasonic & Weight Sensor: Maji hayatoki bila kikombe, na husimama mara moja kikombe kikiondolewa kabla ya kujaa.",
                about_title: "Kuhusu Mradi (About HydroPay IoT)",
                about_sub: "Kutatua upotevu wa maji na kurahisisha usambazaji wa maji safi kwa jamii.",
                prob_title: "Tatizo Linalotatuliwa",
                prob_p1: "Katika shule, masoko, na maeneo ya umma, kuuza maji ya kunywa huhitaji mhudumu wa kudumu kupima na kupokea fedha, na mara nyingi maji hupotea bomba zikiachwa wazi.",
                prob_p2: "HydroPay IoT hutatua hili kwa kutumia microcontroller (Arduino / ESP32), Coin Acceptor ya sarafu za 100 RWF, YF-S201 Water Flow Sensor kupima ujazo sahihi (250ml), na Ultrasonic/Load Cell Sensor kuhakiki kikombe kabla ya kutoa maji.",
                f1_title: "🎯 Lengo Kuu",
                f1_desc: "Kutoa maji safi kiotomatiki (24/7) bila udanganyifu wala upotevu wa maji.",
                f2_title: "🛡️ Usalama wa Kikombe",
                f2_desc: "Huzuia vitu visivyoruhusiwa na kusimamisha maji mara moja kikombe kikiondolewa mapema.",
                f3_title: "📊 Ufuatiliaji wa Mbali (IoT)",
                f3_desc: "Msimamizi huona mapato na kiwango cha maji kwenye tenki kwa wakati halisi kupitia kompyuta au simu.",
                srv_title: "Huduma na Teknolojia (Services)",
                srv_sub: "Sehemu kuu za mfumo kuanzia maunzi hadi programu.",
                s1_title: "1. Malipo ya Sarafu Kiotomatiki",
                s1_desc: "Utambuzi wa haraka na wa kuaminika wa sarafu za 100 RWF kupitia moduli ya Coin Acceptor.",
                s2_title: "2. Upimaji Sahihi wa Mtiririko",
                s2_desc: "Hutumia YF-S201 Flow Sensor ili kila mteja apate kiasi kamili alicholipia (250ml).",
                s3_title: "3. Utambuzi wa Kikombe Kuzuia Mwagiko",
                s3_desc: "Vitambuzi vya Ultrasonic na uzito hukagua uwepo wa kikombe kabla na wakati maji yakitiririka.",
                s4_title: "4. Dashibodi ya Admin",
                s4_desc: "Kiolesura cha XAMPP/Server kinachohifadhi miamala, kuonyesha takwimu za kila siku, na kuruhusu udhibiti wa mashine.",
                login_title: "Kuingia Admin",
                login_sub: "Weka taarifa zako ili kusimamia mashine",
                lbl_user: "Jina la Admin (Username)",
                lbl_pass: "Nenosiri (Password)",
                btn_login: "Ingia (Login)",
                login_err: "Jina au nenosiri si sahihi! (Tumia: admin / 1234)",
                dash_title: "Dashibodi ya Admin - HydroPay IoT",
                dash_sub: "Ufuatiliaji wa Wakati Halisi wa Uendeshaji wa Mashine",
                btn_logout: "Toka",
                st_money: "Jumla ya Mapato",
                st_cups: "Vikombe Vilivyouzwa",
                st_tank: "Maji Yaliyobaki Kwenye Tenki",
                st_aborted: "Vikombe Vilivyoondolewa Mapema",
                ctrl_title: "Udhibiti wa Mashine (Remote Control)",
                ctrl_desc: "Simamisha mashine wakati wa usafi au maji yakiwa machache.",
                btn_turn_off: "Zima Mashine",
                btn_turn_on: "Washa Mashine",
                logs_title: "Kumbukumbu za Miamala na Usalama",
                th_time: "Muda",
                th_amt: "Kiasi",
                th_vol: "Ujazo wa Maji",
                th_status: "Hali",
                log_ok: "Imekamilika vizuri",
                log_abort: "Kikombe kiliondolewa mapema",
                footer_txt: "© 2026 HydroPay IoT - Smart Water Vending Final Year Project. Haki zote zimehifadhiwa."
            },
            fr: {
                nav_home: "Accueil",
                nav_about: "À propos",
                nav_services: "Services",
                nav_login: "Connexion Admin",
                nav_dash: "Tableau de bord",
                hero_title: "Système Intelligent de Distribution d'Eau",
                hero_desc: "Une solution moderne pour acheter et gérer l'eau potable grâce à l'IoT, aux capteurs de sécurité et au paiement automatisé (100 RWF par tasse).",
                hero_btn_demo: "Tester la Machine (Démo)",
                hero_btn_more: "En savoir plus",
                sim_title: "Simulateur de Machine (IoT Vending Simulator)",
                sim_sub: "Voyez comment la machine fonctionne après paiement et coupe l'eau immédiatement si la tasse est retirée trop tôt.",
                sim_ctrl_title: "1. Contrôles Client",
                btn_coin: "🪙 Insérer une Pièce de 100 RWF",
                btn_cup: "🥤 Placer / Retirer la Tasse",
                sys_status_lbl: "État du Système :",
                status_wait_coin: "En attente du paiement de 100 RWF...",
                sim_vis_title: "2. Zone de Distribution (Capteurs)",
                cup_none: "Aucune Tasse",
                cup_present: "Tasse\nDétectée",
                sim_note: "* Capteur Ultrason & Poids : L'eau ne coule pas sans tasse et s'arrête immédiatement si la tasse est retirée avant remplissage.",
                about_title: "À propos du Projet (About HydroPay IoT)",
                about_sub: "Réduire le gaspillage d'eau et faciliter l'accès à l'eau potable.",
                prob_title: "Problème Résolu",
                prob_p1: "Dans les écoles, marchés et lieux publics, la vente d'eau potable nécessite souvent un agent permanent pour mesurer et encaisser, et l'eau est fréquemment gaspillée.",
                prob_p2: "HydroPay IoT résout ce problème avec un microcontrôleur (Arduino / ESP32), un monnayeur (100 RWF), un débitmètre YF-S201 (250 ml) et un capteur Ultrason/Poids vérifiant la présence de la tasse.",
                f1_title: "🎯 Objectif Principal",
                f1_desc: "Distribuer de l'eau propre automatiquement (24h/24) sans fraude ni gaspillage.",
                f2_title: "🛡️ Sécurité de la Tasse",
                f2_desc: "Empêche les objets non autorisés et coupe l'eau dès que la tasse est retirée.",
                f3_title: "📊 Supervision à Distance (IoT)",
                f3_desc: "L'administrateur suit les recettes et le niveau du réservoir en temps réel depuis un ordinateur ou téléphone.",
                srv_title: "Services et Technologies (Services)",
                srv_sub: "Composants clés du système du matériel jusqu'au logiciel.",
                s1_title: "1. Paiement Automatisé par Pièce",
                s1_desc: "Détection rapide et fiable des pièces de 100 RWF via le module monnayeur.",
                s2_title: "2. Mesure Précise du Débit",
                s2_desc: "Utilise le capteur YF-S201 pour délivrer le volume exact payé par le client (250 ml).",
                s3_title: "3. Détection Anti-Débordement",
                s3_desc: "Les capteurs ultrason et de poids vérifient la tasse avant et pendant l'écoulement.",
                s4_title: "4. Tableau de Bord Admin",
                s4_desc: "Interface XAMPP/Serveur enregistrant les transactions, statistiques quotidiennes et contrôle à distance.",
                login_title: "Connexion Admin",
                login_sub: "Saisissez vos identifiants pour gérer la machine",
                lbl_user: "Nom d'utilisateur Admin",
                lbl_pass: "Mot de passe",
                btn_login: "Se connecter",
                login_err: "Nom d'utilisateur ou mot de passe incorrect ! (Utilisez : admin / 1234)",
                dash_title: "Tableau de Bord Admin - HydroPay IoT",
                dash_sub: "Suivi en Temps Réel des Opérations de la Machine",
                btn_logout: "Déconnexion",
                st_money: "Recettes Totales",
                st_cups: "Tasses Vendues",
                st_tank: "Niveau d'Eau Restant",
                st_aborted: "Retraits Prématurés",
                ctrl_title: "Contrôle de la Machine (À distance)",
                ctrl_desc: "Arrêtez la machine lors de l'entretien ou lorsque le niveau d'eau est bas.",
                btn_turn_off: "Éteindre la Machine",
                btn_turn_on: "Allumer la Machine",
                logs_title: "Journal des Transactions et Sécurité",
                th_time: "Heure",
                th_amt: "Montant",
                th_vol: "Volume d'Eau",
                th_status: "Statut",
                log_ok: "Terminé avec succès",
                log_abort: "Tasse retirée trop tôt",
                footer_txt: "© 2026 HydroPay IoT - Smart Water Vending Final Year Project. Tous droits réservés."
            }
        };

        let currentLang = 'rw';

        function setLanguage(langCode) {
            if (!translations[langCode]) return;
            currentLang = langCode;
            document.documentElement.lang = langCode;
            document.getElementById('eac-lang-select').value = langCode;
            document.getElementById('lang-current-code').innerText = langCode.toUpperCase();
            applyTranslations();
        }

        function applyTranslations() {
            const dict = translations[currentLang];
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (dict[key]) {
                    el.innerText = dict[key];
                }
            });

            const cupEl = document.getElementById('visual-cup');
            cupEl.innerText = hasCup ? dict.cup_present : dict.cup_none;

            if (isLoggedIn) {
                document.getElementById('nav-login').innerText = dict.nav_dash;
            }

            const toggleBtn = document.getElementById('btn-toggle-machine');
            toggleBtn.innerText = machineOnline ? dict.btn_turn_off : dict.btn_turn_on;
        }

        
        let isLoggedIn = false;
        let machineOnline = true;
        let hasCoin = false;
        let hasCup = false;
        let isDispensing = false;
        let dispenseTimer = null;

        let totalMoney = 14500;
        let totalCups = 145;
        let abortedCups = 2;
        let tankLevel = 78;

        
        function navigate(pageId) {
            if (pageId === 'login' && isLoggedIn) {
                pageId = 'dashboard';
            }

            document.querySelectorAll('.page-section').forEach(sec => sec.classList.remove('active'));
            document.querySelectorAll('.nav-links a').forEach(link => link.classList.remove('active'));

            document.getElementById('page-' + pageId).classList.add('active');
            
            const navLink = document.getElementById('nav-' + (pageId === 'dashboard' ? 'login' : pageId));
            if (navLink) navLink.classList.add('active');
            
            window.scrollTo(0, 0);
        }

        
        function handleLogin(e) {
            e.preventDefault();
            const user = document.getElementById('login-user').value.trim();
            const pass = document.getElementById('login-pass').value.trim();

            if (user === 'admin' && pass === '1234') {
                isLoggedIn = true;
                document.getElementById('login-error').style.display = 'none';
                document.getElementById('nav-login').innerText = translations[currentLang].nav_dash;
                navigate('dashboard');
            } else {
                document.getElementById('login-error').style.display = 'block';
            }
        }

        function handleLogout() {
            isLoggedIn = false;
            document.getElementById('login-pass').value = '';
            document.getElementById('nav-login').innerText = translations[currentLang].nav_login;
            navigate('home');
        }

        // --- VENDING MACHINE LOGIC ---
        function insertCoin() {
            if (!machineOnline) {
                alert(currentLang === 'rw' ? "Imashini irahagaze (Offline)!" : "Machine is currently Offline!");
                return;
            }
            if (isDispensing) return;

            hasCoin = true;
            document.getElementById('lcd-display').innerHTML = currentLang === 'rw'
                ? "RWF 100 YAKIRIWE<br>TEREKA IGIKOMBE"
                : currentLang === 'sw'
                ? "RWF 100 IMPOKELEWA<br>WEKA KIKOMBE"
                : currentLang === 'fr'
                ? "100 RWF REÇUS<br>PLACEZ LA TASSE"
                : "RWF 100 RECEIVED<br>PLACE CUP";
            document.getElementById('sim-status').innerText = currentLang === 'rw'
                ? "Amafaranga yinjiye. Tegereje igikombe kuri Sensor..."
                : "Payment received. Waiting for cup sensor...";
            document.getElementById('sim-status').style.color = "var(--primary)";
            
            checkStartVending();
        }

        function toggleCup() {
            if (!machineOnline) {
                alert(currentLang === 'rw' ? "Imashini irahagaze (Offline)!" : "Machine is currently Offline!");
                return;
            }

            hasCup = !hasCup;
            const cupEl = document.getElementById('visual-cup');
            const dict = translations[currentLang];

            if (hasCup) {
                cupEl.style.background = "#dcfce7";
                cupEl.style.borderColor = "var(--success)";
                cupEl.innerText = dict.cup_present;
                checkStartVending();
            } else {
                cupEl.style.background = "#e2e8f0";
                cupEl.style.borderColor = "#94a3b8";
                cupEl.innerText = dict.cup_none;

                if (isDispensing) {
                    abortVending();
                }
            }
        }

        function checkStartVending() {
            if (hasCoin && hasCup && !isDispensing) {
                isDispensing = true;
                document.getElementById('water-stream').classList.add('active');
                document.getElementById('lcd-display').innerHTML = currentLang === 'rw'
                    ? "AMAZI ARI KUZA...<br>250 ML (YF-S201)"
                    : currentLang === 'sw'
                    ? "MAJI YANATOKA...<br>250 ML (YF-S201)"
                    : currentLang === 'fr'
                    ? "DISTRIBUTION EN COURS...<br>250 ML (YF-S201)"
                    : "DISPENSING WATER...<br>250 ML (YF-S201)";
                document.getElementById('sim-status').innerText = currentLang === 'rw'
                    ? "Relay ON: Amazi ari gusohoka..."
                    : "Relay ON: Water flowing...";
                document.getElementById('sim-status').style.color = "var(--success)";

                dispenseTimer = setTimeout(() => {
                    if (hasCup && isDispensing) {
                        completeVending();
                    }
                }, 3500);
            }
        }

        function completeVending() {
            isDispensing = false;
            hasCoin = false;
            document.getElementById('water-stream').classList.remove('active');
            document.getElementById('lcd-display').innerHTML = currentLang === 'rw'
                ? "IGIKOMBE CYUZUYE!<br>URAKOZE KUGURA"
                : currentLang === 'sw'
                ? "KIKOMBE KIMEJAA!<br>ASANTE KWA KUNUNUA"
                : currentLang === 'fr'
                ? "TASSE REMPLIE !<br>MERCI POUR L'ACHAT"
                : "CUP FULL!<br>THANK YOU";
            document.getElementById('sim-status').innerText = currentLang === 'rw'
                ? "Byarangiye neza! Relay OFF."
                : "Completed! Relay OFF.";
            document.getElementById('sim-status').style.color = "var(--success)";

            totalMoney += 100;
            totalCups += 1;
            if (tankLevel > 1) tankLevel -= 1;
            addDashboardLog("250 ml", translations[currentLang].log_ok, "var(--success)");

            resetLCD();
        }

        function abortVending() {
            clearTimeout(dispenseTimer);
            isDispensing = false;
            hasCoin = false;
            document.getElementById('water-stream').classList.remove('active');
            document.getElementById('lcd-display').innerHTML = currentLang === 'rw'
                ? "BYAHAGARITSWE!<br>IGIKOMBE CYAVUWEHO"
                : currentLang === 'sw'
                ? "IMESIMAMA!<br>KIKOMBE KIMEONDOLEWA"
                : currentLang === 'fr'
                ? "ARRÊTÉ !<br>TASSE RETIRÉE"
                : "STOPPED!<br>CUP REMOVED";
            document.getElementById('sim-status').innerText = currentLang === 'rw'
                ? "Sensor yahagaritse amazi kuko igikombe cyavuyeho!"
                : "Sensor stopped water because the cup was removed!";
            document.getElementById('sim-status').style.color = "var(--danger)";

            totalMoney += 100;
            abortedCups += 1;
            addDashboardLog("115 ml", translations[currentLang].log_abort, "var(--danger)");

            resetLCD();
        }

        function resetLCD() {
            setTimeout(() => {
                if (!hasCoin && !isDispensing && machineOnline) {
                    document.getElementById('lcd-display').innerHTML = currentLang === 'rw'
                        ? "BITEGEREJE ICYUMA...<br>ISHYURA 100 RWF"
                        : currentLang === 'sw'
                        ? "INASUBIRI SARAFU...<br>LIPA 100 RWF"
                        : currentLang === 'fr'
                        ? "EN ATTENTE DE PIÈCE...<br>PAYEZ 100 RWF"
                        : "WAITING FOR COIN...<br>PAY 100 RWF";
                    document.getElementById('sim-status').innerText = translations[currentLang].status_wait_coin;
                    document.getElementById('sim-status').style.color = "var(--warning)";
                }
            }, 4000);
        }

        // --- DASHBOARD UPDATES & REMOTE CONTROL ---
        function addDashboardLog(volume, statusText, color) {
            document.getElementById('dash-money').innerText = totalMoney.toLocaleString() + " RWF";
            document.getElementById('dash-cups').innerText = totalCups;
            document.getElementById('dash-tank').innerText = tankLevel + "%";
            document.getElementById('dash-aborted').innerText = abortedCups;

            const now = new Date();
            const timeStr = String(now.getHours()).padStart(2, '0') + ":" + String(now.getMinutes()).padStart(2, '0');
            const logId = 1000 + totalCups + abortedCups;

            const row = `
                <tr>
                    <td>#${logId}</td>
                    <td>${timeStr}</td>
                    <td>100 RWF</td>
                    <td>${volume}</td>
                    <td style="color: ${color}; font-weight: 600;">${statusText}</td>
                </tr>
            `;
            const tbody = document.getElementById('dash-logs');
            tbody.innerHTML = row + tbody.innerHTML;
        }

        function toggleMachinePower() {
            machineOnline = !machineOnline;
            const badge = document.getElementById('machine-badge');
            const btn = document.getElementById('btn-toggle-machine');
            const dict = translations[currentLang];

            if (machineOnline) {
                badge.innerText = "● Online";
                badge.style.background = "#dcfce7";
                badge.style.color = "var(--success)";
                btn.innerText = dict.btn_turn_off;
                btn.className = "btn btn-danger";
                document.getElementById('lcd-display').innerHTML = currentLang === 'rw'
                    ? "BITEGEREJE ICYUMA...<br>ISHYURA 100 RWF"
                    : "WAITING FOR COIN...<br>PAY 100 RWF";
            } else {
                badge.innerText = "● Offline";
                badge.style.background = "#fee2e2";
                badge.style.color = "var(--danger)";
                btn.innerText = dict.btn_turn_on;
                btn.className = "btn btn-success";
                document.getElementById('lcd-display').innerHTML = currentLang === 'rw'
                    ? "IMASHINI IRAFUNZE<br>OUT OF SERVICE"
                    : "MACHINE OFF<br>OUT OF SERVICE";
            }
        }
    </script>

    
<!-- AQUAVEND FOOTER -->
<footer class="av-footer">

    <div class="av-footer-waves">
        <div class="av-wave av-wave-one"></div>
        <div class="av-wave av-wave-two"></div>
    </div>


    <div class="av-footer-container">

        <!-- BRAND -->
        <div class="av-footer-brand">

            <a href="index.php" class="av-footer-logo">
                <span class="av-logo-icon">💧</span>
                <span>AquaVend</span>
            </a>

            <h3>
                Smart, Easy and Affordable
                Access to Clean Water.
            </h3>

            <p class="av-brand-description">
                Clean water for a healthier life.
                Anytime. Anywhere.
            </p>

            <div class="av-social-links">

                <a href="#" aria-label="Facebook">f</a>
                <a href="#" aria-label="X">X</a>
                <a href="#" aria-label="YouTube">▶</a>
                <a href="#" aria-label="LinkedIn">in</a>
                <a href="#" aria-label="WhatsApp">☏</a>

            </div>

        </div>


        <!-- QUICK LINKS -->
        <div class="av-footer-column">

            <h3>Quick Links</h3>

            <ul class="av-footer-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="#features">Our Features</a></li>
                <li><a href="#contact">Contact Us</a></li>
            </ul>

        </div>


        <!-- CONTACT -->
        <div class="av-footer-column">

            <h3>Contact Us</h3>

            <ul class="av-contact-list">

                <li>
                    <span class="av-contact-icon">✉</span>
                    <a href="mailto:info@aquavend.com">
                        info@aquavend.com
                    </a>
                </li>

                <li>
                    <span class="av-contact-icon">☎</span>
                    <a href="tel:+250700000000">
                        +250 700 000 000
                    </a>
                </li>

                <li>
                    <span class="av-contact-icon">⌖</span>
                    <span>Kigali, Rwanda</span>
                </li>

                <li>
                    <span class="av-contact-icon">◷</span>
                    <span>Monday - Saturday</span>
                </li>

            </ul>

        </div>


        <!-- OUR PROMISE -->
        <div class="av-footer-column">

            <h3>Our Promise</h3>

            <ul class="av-promise-list">

                <li><span>✓</span> Clean &amp; Safe Water</li>
                <li><span>✓</span> Secure Payments</li>
                <li><span>✓</span> Reliable Service</li>
                <li><span>✓</span> Smart Technology</li>

            </ul>

        </div>

    </div>


    <!-- FOOTER BOTTOM -->
    <div class="av-footer-bottom">

        <p>
            &copy; <?php echo date("Y"); ?>
            AquaVend. All Rights Reserved.
        </p>

        <p class="av-footer-message">
            Together for a healthier and hydrated community.
        </p>

        <div class="av-footer-languages">
            <span>🌐</span>
            <a href="#">EN</a>
            <a href="#">RW</a>
            <a href="#">FR</a>
            <a href="#">SW</a>
        </div>

    </div>

</footer>


</body>
</html>
