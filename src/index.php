<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Global War Strategy - Command. Build. Conquer.</title>
    <link rel="stylesheet" href="gws.css" />
</head>
<body>
    <div class="battlefield-bg"></div>

    <header class="header">
        <div class="logo-section">
            <div class="logo">
                <img src="images/gws.png" alt="Game Logo" />
            </div>
            <div class="brand-text">
                <div class="brand-name">Global War Strategy</div>
                <div class="tagline">Command. Build. Conquer.</div>
            </div>
        </div>
        <nav class="nav">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#support">Support</a>
            <select class="language-selector">
                <option value="en">Language: EN ▼</option>
                <option value="es">Español</option>
                <option value="fr">Français</option>
                <option value="de">Deutsch</option>
            </select>
        </nav>
    </header>

    <div class="main-layout">
        <div class="left-sidebar">
            <div class="stats-panel">
                <div class="stats-title">⚡ Server Status</div>
                <div class="stat-item">
                    <span class="stat-label">Aktivni igrači:</span>
                    <span class="stat-value" id="active-players">2,847</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Ukupno registrovanih:</span>
                    <span class="stat-value" id="total-players">156,293</span>
                </div>
            </div>
            <div class="radar"></div>
        </div>

        <div class="center-content">
            <h1 class="game-title">GLOBAL WAR STRATEGY</h1>
            <p class="subtitle">
                Real-time base building and modern warfare in your browser. Join thousands of commanders worldwide.
            </p>
            <div class="cta-section">
                <button class="primary-btn" onclick="register()">CREATE ACCOUNT</button>
                <div class="login-link">
                    Already have an account? <a href="#login" onclick="login()">Login</a>
                </div>
            </div>
        </div>

        <div class="right-sidebar">
            <div class="leaderboard military">
                <div class="leaderboard-title">🎖️ Top vojni poeni</div>
                <div class="player-entry"><span class="player-rank">#1</span><span class="player-name">GeneralStorm</span><span class="player-points">94,250</span></div>
                <div class="player-entry"><span class="player-rank">#2</span><span class="player-name">WarLord_X</span><span class="player-points">87,630</span></div>
                <div class="player-entry"><span class="player-rank">#3</span><span class="player-name">TankCommander</span><span class="player-points">81,940</span></div>
                <div class="player-entry"><span class="player-rank">#4</span><span class="player-name">BattleKing</span><span class="player-points">76,820</span></div>
                <div class="player-entry"><span class="player-rank">#5</span><span class="player-name">IronFist</span><span class="player-points">71,450</span></div>
            </div>
            <div class="leaderboard political">
                <div class="leaderboard-title">🏛️ Top politički poeni</div>
                <div class="player-entry"><span class="player-rank">#1</span><span class="player-name">Diplomat_Pro</span><span class="player-points">68,890</span></div>
                <div class="player-entry"><span class="player-rank">#2</span><span class="player-name">Ambassador</span><span class="player-points">64,230</span></div>
                <div class="player-entry"><span class="player-rank">#3</span><span class="player-name">NegotiatorX</span><span class="player-points">59,780</span></div>
                <div class="player-entry"><span class="player-rank">#4</span><span class="player-name">AllianceMaster</span><span class="player-points">55,640</span></div>
                <div class="player-entry"><span class="player-rank">#5</span><span class="player-name">PeaceMaker</span><span class="player-points">52,110</span></div>
            </div>
            <div class="leaderboard economic">
                <div class="leaderboard-title">💰 Top ekonomski poeni</div>
                <div class="player-entry"><span class="player-rank">#1</span><span class="player-name">TradeLord</span><span class="player-points">102,450</span></div>
                <div class="player-entry"><span class="player-rank">#2</span><span class="player-name">GoldRush</span><span class="player-points">95,780</span></div>
                <div class="player-entry"><span class="player-rank">#3</span><span class="player-name">MarketKing</span><span class="player-points">88,320</span></div>
                <div class="player-entry"><span class="player-rank">#4</span><span class="player-name">Banker_Elite</span><span class="player-points">82,960</span></div>
                <div class="player-entry"><span class="player-rank">#5</span><span class="player-name">ResourceMaster</span><span class="player-points">77,540</span></div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <a href="#terms">Terms of Service</a>
        <a href="#privacy">Privacy Policy</a>
        <a href="#contact">Contact</a>
    </footer>

    <div id="loginModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">🎯 Prijavi se</h2>
                <button class="close-btn" onclick="closeModal('loginModal')">&times;</button>
            </div>
            <form id="loginForm" onsubmit="handleLogin(event)">
                <div class="form-group">
                    <label class="form-label" for="loginUsername">Korisničko ime</label>
                    <input type="text" id="loginUsername" name="username" class="form-input" placeholder="Unesite korisničko ime" required />
                </div>
                <div class="form-group">
                    <label class="form-label" for="loginPassword">Lozinka</label>
                    <input type="password" id="loginPassword" name="password" class="form-input" placeholder="Unesite lozinku" required />
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" id="rememberMe" class="checkbox" />
                    <label for="rememberMe" class="checkbox-label">Zapamti me</label>
                </div>
                <button type="submit" class="submit-btn">Uloguj se</button>
            </form>
            <div class="modal-footer">
                <p style="color: #b0b0b0; font-size: 0.9rem;">
                    Nemaš nalog? 
                    <a href="#" class="modal-link" onclick="switchModal('loginModal', 'registerModal')">Registruj se</a>
                </p>
            </div>
        </div>
    </div>

    <div id="registerModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">⚡ Registracija</h2>
                <button class="close-btn" onclick="closeModal('registerModal')">&times;</button>
            </div>
            <form id="registerForm" onsubmit="handleRegister(event)">
                <div class="form-group">
                    <label class="form-label" for="registerUsername">Korisničko ime</label>
                    <input type="text" id="registerUsername" name="username" class="form-input" placeholder="Izaberi korisničko ime" required minlength="3" />
                </div>
                <div class="form-group">
                    <label class="form-label" for="registerEmail">Email</label>
                    <input type="email" id="registerEmail" name="email" class="form-input" placeholder="Unesite email adresu" required />
                </div>
                <div class="form-group">
                    <label class="form-label" for="registerPassword">Lozinka</label>
                    <input type="password" id="registerPassword" name="password" class="form-input" placeholder="Izaberi lozinku" required minlength="6" />
                </div>
                <div class="form-group">
                    <label class="form-label" for="confirmPassword">Potvrdi lozinku</label>
                    <input type="password" id="confirmPassword" name="confirmPassword" class="form-input" placeholder="Potvrdi lozinku" required />
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" id="agreeTerms" class="checkbox" required />
                    <label for="agreeTerms" class="checkbox-label">Slažem se sa uslovima korišćenja</label>
                </div>
                <button type="submit" class="submit-btn">Kreiraj nalog</button>
            </form>
            <div class="modal-footer">
                <p style="color: #b0b0b0; font-size: 0.9rem;">
                    Već imaš nalog? 
                    <a href="#" class="modal-link" onclick="switchModal('registerModal', 'loginModal')">Uloguj se</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Faction Selection Modal -->
    <div id="factionSelectionModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">⚔️ Izaberi svoju silu</h2>
            </div>
            <div class="faction-choice">
                <p class="faction-welcome">Dobrodošao, Komandante!</p>
                <p class="faction-instruction">Izaberi za koju silu ćeš se boriti:</p>

                <div class="faction-buttons">
                    <button class="faction-btn usa-faction" onclick="selectFaction('usa')">
                        <img src="images/usa_logo.png" alt="USA" class="faction-logo" />
                        <span class="faction-name">United States</span>
                    </button>

                    <button class="faction-btn rf-faction" onclick="selectFaction('rf')">
                        <img src="images/rf_logo.png" alt="RF" class="faction-logo" />
                        <span class="faction-name">Russian Federation</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function register() {
            openModal('registerModal');
        }
        function login() {
            openModal('loginModal');
        }
        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.remove('show');
            document.body.style.overflow = 'auto';
        }
        function switchModal(fromModalId, toModalId) {
            closeModal(fromModalId);
            setTimeout(() => openModal(toModalId), 200);
        }

        function handleLogin(event) {
            event.preventDefault();

            const formData = new FormData(event.target);

            fetch('login.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert("Dobrodošao nazad, Komandante " + formData.get('username') + "!");
                    closeModal('loginModal');
                    openModal('factionSelectionModal');
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error("Greška:", error);
                alert("Došlo je do greške prilikom prijave.");
            });
        }

        function handleRegister(event) {
            event.preventDefault();

            const formData = new FormData(event.target);

            if (formData.get('password') !== formData.get('confirmPassword')) {
                alert("Lozinke se ne poklapaju!");
                return;
            }

            fetch('register.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert("Uspešna registracija! Dobrodošao, Komandante " + formData.get('username') + "!");
                    closeModal('registerModal');
                    openModal('factionSelectionModal');
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error("Greška:", error);
                alert("Došlo je do greške prilikom registracije.");
            });
        }

        function selectFaction(faction) {
            alert("Izabrali ste: " + faction.toUpperCase());
            closeModal('factionSelectionModal');
        }
    </script>
</body>
</html>
