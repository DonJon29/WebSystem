<?php
session_start();

// --- CRITICAL SECURITY CHECK: Redirect unauthenticated users to the login page ---
if (!isset($_SESSION['user'])) {
    header('Location: login.html');
    exit;
}

// Security headers to prevent the browser from caching the page.
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>HydroSmart Hydroponics</title>
    <link rel="stylesheet" href="css/styles.css" /> 
    <link href="https://fonts.googleapis.com/css2?family=Yeseva+One&display=swap" rel="stylesheet" />
    <style>
        #sidebar ul li a.logout-link {
            color: #000000ff;
            font-weight: bold;
        }

        #sidebar ul li a.logout-link:hover {
            background-color: #ffe0d5;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <header>
        <div class="header-left">
            <button id="toggleSidebar" class="hamburger" aria-label="Toggle sidebar">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
        <div class="header-logo" style="display:flex; align-items:center; gap:10px;">
            <img src="images/logo2.png" alt="HydroSmart Logo" style="width:40px; height:40px;">
            <h1>Hydrosmart</h1>
        </div>
        <nav>
            <ul class="nav-links">
                <li class="notification-wrapper">
                    <a href="#" id="btnNotifications" aria-label="Notifications">
                        🔔 <span id="notifCount" class="badge">3</span>
                    </a>
                    <ul id="notificationDropdown" class="dropdown hidden">
                    </ul>
                </li>
                <li><button id="btnArticle">Home</button></li>
                <li><button id="btnTable">Table</button></li>
                <li><button id="btnChart">Chart</button></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <aside id="sidebar" class="sidebar-collapsed">
            <ul>
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="html/crop_profile.html">Crop Profile</a></li>
                <li><a href="html/about.html">About</a></li>
                <li><a href="html/contacts.html">Contact</a></li>
                <li><a href="#" id="btnLogout" class="logout-link">← Logout</a></li>
            </ul>
        </aside>

        <main id="article-section" class="content-section">
            <section>
                <div id="weatherUpdate">
                    <div class="weather-header">
                        <h2>Weather Forecast</h2>
                        <button id="btnReloadWeather">⟳ Reload</button>
                    </div>
                    <div id="loader" class="loader hidden"></div>
                    <p id="weatherMessage">Loading weather data...</p>
                </div>

                <div class="home-summary">
                    <div class="summary-header">
                        <h2>Summary</h2>
                    </div>
                    <div class="card">
                        <h3>Average Light</h3>
                        <div id="avgLight">—</div>
                    </div>

                    <div class="card">
                        <h3>Average Temperature (°C)</h3>
                        <div id="avgTemp">—</div>
                    </div>

                    <div class="card">
                        <h3>Average Humidity (%)</h3>
                        <div id="avgHum">—</div>
                    </div>

                    <div class="card">
                        <h3>Average Moisture (%)</h3>
                        <div id="avgMoist">—</div>
                    </div>

                    <div class="card">
                        <h3>Average pH</h3>
                        <div id="avgPH">—</div>
                    </div>

                    <div class="card">
                        <h3>Records</h3>
                        <div id="todayCount">0</div>
                    </div>
                    <div class="homeUpdated-wrapper">
                        <strong id="homeUpdated">
                            <span class="update-label">Last updated:</span>
                            <span class="update-time">—</span>
                        </strong>
                    </div>
                </div>

                <div id="waterAlert">
                    <p id="waterMessage">
                        Soil moisture of the garden is dropping, click to water manually
                    </p>
                    <button id="btnWater">Water Now</button>
                </div>
            </section>
        </main>

        <main id="table-section" class="content-section hidden">
            <section>
                <h2>Crop Data Table</h2>
                <div class="crop-block">
                    <div class="table-controls">
                        <label for="dateSelect">Show data for day:</label>
                        <input type="date" id="dateSelect" />
                        <button id="btnFilterDate">Filter</button>
                        <button id="btnClearDate">Clear</button>
                        <span id="tableStatus" aria-live="polite"></span>
                    </div>

                    <table id="dataTable">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Light</th>
                                <th>Temperature</th>
                                <th>Humidity</th>
                                <th>Moisture</th>
                                <th>pH</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody"></tbody>
                    </table>
                </div>
            </section>
        </main>

        <main id="chart-section" class="content-section hidden">
            <section>
                <h2>Crop Data Visualization</h2>
                <div class="chart-block">
                    <h3>Crop: Lettuce</h3>
                    <div class="chart-header">
                        <label for="chartDateSelect">Show data for day:</label>
                        <input type="date" id="chartDateSelect" />
                        <button id="btnFilterChart">Apply</button>
                        <button id="btnClearChart">Clear</button>
                        <span id="chartStatus" aria-live="polite"></span>
                        <div class="chart-controls">
                            <label>Chart Type:</label>
                            <select id="chartType">
                                <option value="line">Line</option>
                                <option value="bar">Bar</option>
                                <option value="area">Area</option>
                            </select>
                            <label>Parameter:</label>
                            <select id="parameterSelect">
                                <option value="all">All</option>
                                <option value="light">Light</option>
                                <option value="temperature">Temperature</option>
                                <option value="humidity">Humidity</option>
                                <option value="moisture">Moisture</option>
                                <option value="ph">pH</option>
                            </select>
                        </div>
                    </div>
                    <div id="dataChart"></div>
                    <p id="analysisText"></p>
                </div>
            </section>
        </main>
    </div>

    <footer>
        <p>&copy; 2025 Hydroponics</p>
    </footer>
    <script>
        // CRITICAL SECURITY SCRIPTS FIRST
        
        // ⭐ CRITICAL BFCache FIX: Forces a full reload if the page is loaded from cache.
        // This ensures the PHP session check always runs, defeating the 'Forward' button after logout.
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                console.log('BFCache detected! Forcing server reload.'); 
                window.location.href = 'index.php';
            }
        });
        
        // Safety net to ensure the current dashboard page is not backward-linkable to the login form.
        // This acts as a backup for the primary fix located in login.html.
        history.replaceState(null, document.title, location.pathname);


        document.addEventListener("DOMContentLoaded", () => {
            const btnWater = document.getElementById("btnWater");
            const waterAlert = document.getElementById("waterAlert");
            const waterMessage = document.getElementById("waterMessage");
            const btnLogout = document.getElementById("btnLogout");

            if (btnWater && waterAlert && waterMessage) {
                btnWater.addEventListener("click", () => {
                    const confirmAction = confirm("Soil moisture is low. Do you want to water manually?");
                    if (confirmAction) {
                        waterMessage.textContent = "Garden watered successfully, you're good for the next few hours";

                        waterAlert.style.backgroundColor = "#f9f9f9";
                        waterAlert.style.color = "#232323";
                        waterAlert.style.border = "1px solid #ddd";
                        waterAlert.style.boxShadow = "0 2px 6px rgba(0,0,0,0.1)";

                        btnWater.textContent = "Watering...";
                        btnWater.disabled = true;
                        btnWater.style.opacity = "0.6";
                        btnWater.style.cursor = "not-allowed";
                    }
                });
            }

            // LOGOUT FUNCTIONALITY
            if (btnLogout) {
                btnLogout.addEventListener("click", (e) => {
                    e.preventDefault();
                    if (confirm("Are you sure you want to log out?")) {
                        // Use fetch to call the secure logout script
                        fetch('logout.php')
                            .then(response => response.json())
                            .then(data => {
                                alert(data.message);
                                
                                // ⭐ POST-LOGOUT FIX: Replace the secure dashboard history entry
                                // This prevents the user from hitting the 'forward' button back to the dashboard.
                                history.replaceState(null, null, 'landingPage.html');
                                
                                // Now redirect to the public page
                                window.location.href = 'landingPage.html'; 
                            })
                            .catch(error => {
                                console.error('Error during logout:', error);
                                alert('Logout failed. Please try again.');
                            });
                    }
                });
            }
        });
    </script>
    <script src="js/weather.js"></script>
    <script src="js/apexcharts.min.js"></script>
    <script src="js/script.js"></script>
    <script src="js/buttons.js"></script>
</body>

</html>