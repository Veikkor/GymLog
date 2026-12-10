<?php
require_once "php/dashboard.php";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymLog - Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/tyyli.css">
</head>
<body>
    <header>
        <div class="logo">
        <h1>GymLog</h1>
        </div>
        <div class="digital-clock" id="clock">
        00:00:00
        </div>
        <nav>
            <a href="#dashboard" class="active">Dashboard</a>
            <a href="#workouts">Workouts</a>
            <a href="#progress">Progress</a>
            <a href="#settings">Settings</a>
        </nav>
    </header>
    <main>
        <section class="welcome">
            <div class="welcome-text">
                <h2>Welcome to GymLog</h2>
                <p>Track your workouts and progress with ease.</p>
            </div>
            <div class="welcome-actions">
                <button class="new-workout-btn">
                    + New Workout
                </button>
            </div>
        </section>
        <section class="overview">
            <div class="stat-card">
                <h3>Total Workouts</h3>
                <p><?php echo $treenit_yhteensa; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Sets</h3>
                <p>120</p>
            </div>
            <div class="stat-card">
                <h3>Workouts this week</h3>
                <p>4</p>
            </div>
        </section>
        <div class="dashboard-content"> 
        <section class="recent-workouts">
            <div class="section-header">
                <h2>Recent Workouts</h2>
                <a href="#">View All</a>
            </div>
            <div class="workout-card">
                <div>
                    <h3>Push Day</h3>
                    <p>December 8, 2026</p>
                </div>
                <span>12 Sets</span>
            </div>

            <div class="workout-card">
                <div>
                    <h3>Pull Day</h3>
                    <p>December 6, 2026</p>
                </div>
                <span>15 Sets</span>
            </div>

            <div class="workout-card">
                <div>
                    <h3>Leg Day</h3>
                    <p>December 4, 2026</p>
                </div>
                <span>18 Sets</span>
            </div>
        </section>
        <section class="muscle-groups">
            <h2>Muscle Groups</h2>
            <div class="muscle-card">
            <div class="muscle-info">
                <h3>Chest</h3>
                <span>80%</span>
            </div>

            <div class="progress-bar">
            <div class="progress-fill" style="width: 80%;"></div>
            </div>
            </div>
            <div class="muscle-card">
            <div class="muscle-info">
                <h3>Back</h3>
                <span>65%</span>
            </div>

            <div class="progress-bar">
            <div class="progress-fill" style="width: 65%;"></div>
            </div>
            </div>

            <div class="muscle-card">
            <div class="muscle-info">
                <h3>Shoulders</h3>
                <span>45%</span>
            </div>

            <div class="progress-bar">
            <div class="progress-fill" style="width: 45%;"></div>
            </div>
            </div>
        </section>
        </div>
        </main>
    <footer>
        <p>&copy; 2026 GymLog. All rights reserved.</p>
    </footer>
<script src="jahva/ebg.js"></script>
</body>
</html>