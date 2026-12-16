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
            <span class="ebg">COMING SOON --></span>            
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
                <section class="new-workout">
                    <h2>Add New Workout</h2>
                    <form method="post" action="php/tallennatreeni.php">
                        <div class="form-group">
                            <label for="workout-name">Workout Name</label>
                            <input type="text" id="treeni_nimi" name="treeni_nimi" placeholder="E.g. push day" required>
                        </div>
                        <div class="form-group">
                            <label for="paivamaara">Date</label>
                            <input type="date" id="paivamaara" name="paivamaara" required>
                        </div>
                        <div class="form-group">
                            <label for="liike_id">Exercise</label>
                            <select id="liike_id" name="liike_id" required>
                                <option value="">Select an exercise</option>
                                <?php while ($liike = mysqli_fetch_assoc($liikkeet)): ?>
                                    <option value="<?php echo $liike['id']; ?>"><?php echo htmlspecialchars($liike['nimi'] . ' (' . $liike['lihasryhmat'] . ')'); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <button type="button" class="new-workout-button">
                            + Add Workout
                        </button>
                        <div id="selected-exercises">
                            <button type="submit" class="save-workout-button">
                            Save Workout
                            </button>
                        </div>
                    </form>
                </section>        
            </div>
        </section>
        <section class="overview">
            <div class="stat-card">
                <h3>Total Workouts</h3>
                <p><?php echo $treenit_yhteensa; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Sets</h3>
                <p><?php echo $sarjat_yhteensa; ?></p>
            </div>
            <div class="stat-card">
                <h3>Workouts this week</h3>
                <p><?php echo $treenit_viikko; ?></p>
            </div>
        </section>
        <div class="dashboard-content"> 
        <section class="recent-workouts">
            <div class="section-header">
                <h2>Recent Workouts</h2>
                <a href="#">View All</a>
            </div>
            <?php if (mysqli_num_rows($viimeisimmat_treenit) > 0): ?>
                <?php while ($treeni = mysqli_fetch_assoc($viimeisimmat_treenit)): ?>
                    <div class="workout-card" onclick="toggleWorkout(this)">
                        <div>
                            <h3><?php echo htmlspecialchars($treeni['treeni_nimi']); ?></h3>
                            <p><?php echo date('F j, Y', strtotime($treeni['paivamaara'])); ?></p>
                        </div>
                        <span>
                            <?php echo $treeni['sarjoja']; ?> Sets
                        </span>
                         <div class="workout-details">
                             <?php
                            $treeni_id = (int)$treeni['id'];
                            $treenin_sisalto = mysqli_query($yhteys, "
                                SELECT
                                    liikkeet.nimi,
                                    sarjat.sarjanumero,
                                    sarjat.paino_kg,
                                    sarjat.toistot,
                                    treenin_liikkeet.liike_id
                                FROM treenin_liikkeet
                                JOIN liikkeet
                                    ON treenin_liikkeet.liike_id = liikkeet.id
                                JOIN sarjat
                                    ON treenin_liikkeet.id = sarjat.treenin_liike_id
                                WHERE treenin_liikkeet.treeni_id = $treeni_id
                                ORDER BY
                                    treenin_liikkeet.jarjestys,
                                    sarjat.sarjanumero
                            ");
                            if (!$treenin_sisalto) {
                                die("Tietokantakysely epäonnistui: " . mysqli_error($yhteys));
                            }
                            ?>
                            <?php 
                            while ($sarja = mysqli_fetch_assoc($treenin_sisalto)):

                            $liike_id = $sarja['liike_id'];
                            $tiering = mysqli_query($yhteys, "
                            select
                                lihasryhmat.nimi,
                                liike_lihasryhmat.tier
                            from liike_lihasryhmat
                            join lihasryhmat
                                on liike_lihasryhmat.lihasryhma_id = lihasryhmat.id
                            where liike_lihasryhmat.liike_id = $liike_id
                            ");
                            ?>
                                <p>
                                    <?php echo htmlspecialchars($sarja['nimi']); ?>
                                    <?php while($lihas = mysqli_fetch_assoc($tiering)): ?>
                                       ( <?php echo htmlspecialchars($lihas['nimi']); ?> , 
                                        <span class="tiering">
                                            <?php echo htmlspecialchars($lihas['tier']); ?> 
                                        </span>
                                        )
                                    <?php endwhile; ?>
                                </p>
                                <p>
                                    - Set <?php echo $sarja['sarjanumero']; ?>:
                                    <?php echo htmlspecialchars($sarja['paino_kg']); ?> kg x
                                    <?php echo $sarja['toistot']; ?> reps
                                </p>
                            <?php endwhile; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="no-data">No recent workouts.</p>
            <?php endif; ?>
        </section>
        <section class="muscle-groups">
            <h2>Muscle Groups</h2>
            <?php if (mysqli_num_rows($lihasten_treenimaara) > 0): ?>
            <?php while ($lihasryhma = mysqli_fetch_assoc($lihasten_treenimaara)): ?>
                <?php
                $sarjamaara = $lihasryhma['sarjoja'];
                if ($suurin_sarjamaara > 0) {
                    $prosentti = ($sarjamaara / $suurin_sarjamaara) * 100;
                } else {
                    $prosentti = 0;
                }
                ?>
                <div class="muscle-card">
                    <div class="muscle-info">
                        <h3><?php echo htmlspecialchars($lihasryhma['nimi']); ?></h3>
                        <span><?php echo round($prosentti); ?>%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill"
                            style="width: <?php echo $prosentti; ?>%;">
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
            <?php else: ?>
                <p class="no-data">No muscle group data.</p>
            <?php endif; ?>
        </section>
        </div>
        </main>
    <footer>
        <p>&copy; 2026 GymLog. All rights reserved.</p>
    </footer>
<script src="jahva/ebg.js"></script>
</body>
</html>