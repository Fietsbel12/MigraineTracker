<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Migraine Tracker - Dashboard</title>
    <link rel="stylesheet"  href="assets/css/style.css">
</head>

<body>
    <div class="app-container">
        <aside class="sidebar">
            <div class="logo">
                <div class="logo-icon">M</div>
                <span class="logo-text">Migraine Tracker</span>
            </div>

        <div class="sidebar-section">
                <span class="sidebar-label">MENU</span>

                <a href="index.php" class="nav-link active">
                    <span class="nav-icon">⌂</span>
                    Dashboard
                </a>

                <a href="#" class="nav-link">
                    <span class="nav-icon">◷</span>
                    Migraineaanvallen
                </a>

                <a href="#" class="nav-link">
                    <span class="nav-icon">▤</span>
                    Dagboek
                </a>

                <a href="#" class="nav-link">
                    <span class="nav-icon">☾</span>
                    Slaap
                </a>

                <a href="#" class="nav-link">
                    <span class="nav-icon">✚</span>
                    Medicatie
                </a>

                <a href="#" class="nav-link">
                    <span class="nav-icon">◎</span>
                    Triggers
                </a>

                <a href="#" class="nav-link">
                    <span class="nav-icon">▥</span>
                    Statistieken
                </a>
            </div>

            <div class="sidebar-bottom">
                <a href="#" class="nav-link">
                    <span class="nav-icon">⚙</span>
                    Instellingen
                </a>
            </div>

        </aside>

        <!-- Main content -->
        <main class="main-content">

            <header class="topbar">
                <div>
                    <span class="page-label">OVERZICHT</span>
                    <h1>Dashboard</h1>
                </div>

                <div class="profile">
                    <div class="profile-avatar">G</div>
                    <div>
                        <strong>Gastgebruiker</strong>
                        <span>Persoonlijk overzicht</span>
                    </div>
                </div>
            </header>

            <section class="welcome-section">
                <div>
                    <h2>Goedemiddag!</h2>
                    <p>
                        Houd bij hoe je je voelt en krijg meer inzicht
                        in jouw migrainepatronen.
                    </p>
                </div>

                <a href="#" class="primary-button">
                    + Nieuwe migraineaanval
                </a>
            </section>

            <!-- Statistics -->
            <section class="stats-grid">

                <div class="stat-card">
                    <div class="stat-heading">
                        <span>Migraineaanvallen</span>
                        <span class="stat-icon purple">◷</span>
                    </div>
                    <div class="stat-value">--</div>
                    <span class="stat-description">
                        Deze maand
                    </span>
                </div>

                <div class="stat-card">
                    <div class="stat-heading">
                        <span>Slaapgemiddelde</span>
                        <span class="stat-icon blue">☾</span>
                    </div>
                    <div class="stat-value">--</div>
                    <span class="stat-description">
                        Afgelopen 7 dagen
                    </span>
                </div>

                <div class="stat-card">
                    <div class="stat-heading">
                        <span>Medicatiegebruik</span>
                        <span class="stat-icon orange">✚</span>
                    </div>
                    <div class="stat-value">--</div>
                    <span class="stat-description">
                        Gebruiksdagen deze maand
                    </span>
                </div>

                <div class="stat-card">
                    <div class="stat-heading">
                        <span>Dagboek</span>
                        <span class="stat-icon green">▤</span>
                    </div>
                    <div class="stat-value">--</div>
                    <span class="stat-description">
                        Registraties deze maand
                    </span>
                </div>

            </section>

            <!-- Dashboard content -->
            <section class="dashboard-grid">

                <div class="content-card">
                    <div class="card-header">
                        <div>
                            <h3>Dagelijkse registratie</h3>
                            <p>Hoe voel je je vandaag?</p>
                        </div>
                        <span class="card-icon">▤</span>
                    </div>

                    <div class="empty-state">
                        <div class="empty-icon">✎</div>
                        <strong>Nog niets geregistreerd</strong>
                        <p>
                            Vul je dagelijkse registratie in
                            om je voortgang bij te houden.
                        </p>
                        <a href="#" class="secondary-button">
                            Registratie invullen
                        </a>
                    </div>
                </div>

                <div class="content-card">
                    <div class="card-header">
                        <div>
                            <h3>Slaapoverzicht</h3>
                            <p>Je meest recente nachtrust</p>
                        </div>
                        <span class="card-icon">☾</span>
                    </div>

                    <div class="empty-state">
                        <div class="empty-icon">☾</div>
                        <strong>Nog geen slaapgegevens</strong>
                        <p>
                            Registreer je nachtrust om inzicht
                            te krijgen in je slaappatroon.
                        </p>
                        <a href="#" class="secondary-button">
                            Slaap registreren
                        </a>
                    </div>
                </div>

                <div class="content-card weather-card">
                    <div class="card-header">
                        <div>
                            <h3>Weer & omgeving</h3>
                            <p>Weersinformatie op jouw locatie</p>
                        </div>
                        <span class="card-icon">☁</span>
                    </div>

                    <div class="weather-placeholder">
                        <span class="weather-symbol">☁</span>
                        <strong>Nog geen locatie ingesteld</strong>
                        <p>
                            Stel je locatie in om weersgegevens
                            te kunnen bekijken.
                        </p>
                    </div>
                </div>

                <div class="content-card">
                    <div class="card-header">
                        <div>
                            <h3>Recente migraineaanvallen</h3>
                            <p>Je laatst geregistreerde aanvallen</p>
                        </div>
                        <span class="card-icon">◷</span>
                    </div>

                    <div class="empty-state">
                        <strong>Nog geen aanvallen geregistreerd</strong>
                        <p>
                            Je geregistreerde migraineaanvallen
                            verschijnen hier.
                        </p>
                    </div>
                </div>

            </section>

            <footer class="footer">
                MigraineTracker · Persoonlijk inzicht in jouw gezondheid
            </footer>

        </main>

    </div>

</body>
</html>