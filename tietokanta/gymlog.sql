CREATE DATABASE IF NOT EXISTS gymlog
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE gymlog;

CREATE TABLE Lihasryhmat (
id INT AUTO_INCREMENT,
nimi VARCHAR(50) NOT NULL,
PRIMARY KEY (id)
)
ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO lihasryhmat (nimi)
VALUES
('Upper Chest'),
('Chest'),
('Front Delts'),
('Side Delts'),
('Rear Delts'),
('Triceps'),
('Biceps'),
('Forearms'),
('Lats'),
('Upper Back'),
('Lower Back'),
('Quadriceps'),
('Hamstrings'),
('Glutes'),
('Calves'),
('Abs');

CREATE TABLE liikkeet (
id INT AUTO_INCREMENT,
nimi VARCHAR(100) NOT NULL UNIQUE,
PRIMARY KEY (id)
) 
ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO liikkeet (nimi)
VALUES
('Incline Smith Machine Press'),
('Incline Chest Press'),
('Bench Press'),
('Chest Press Machine'),
('Shoulder Press Machine'),
('Lateral Raise Machine'),
('Cable Lateral Raise'),
('Reverse Pec Deck'),
('Cable Pushdown'),
('Overhead Cable Extension'),
('Preacher Curl Machine'),
('Cable Curl'),
('Reverse Curl'),
('Wrist Curl'),
('Lat Pulldown'),
('Straight Arm Pulldown'),
('Chest Supported Row'),
('Seated Cable Row'),
('Back Extension'),
('Hack Squat'),
('Leg Press'),
('Leg Extension'),
('Seated Leg Curl'),
('Lying Leg Curl'),
('Hip Thrust Machine'),
('Glute Drive'),
('Seated Calf Raise'),
('Standing Calf Raise'),
('Cable Crunch'),
('Abdominal Crunch Machine');

INSERT INTO liikkeet (nimi)
VALUES
('Single Arm Cable Pushdown'),
('Single Arm Overhead Cable Extension'),
('Incline Dumbbell Curl'),
('Bayesian Cable Curl'),
('Hammer Curl'),
('Single Arm Cable Curl'),
('Pec Deck'),
('Cable Chest Fly'),
('Incline Dumbbell Press'),
('Cable Low-to-High Fly');

CREATE TABLE liike_lihasryhmat (
id INT AUTO_INCREMENT PRIMARY KEY,
liike_id INT NOT NULL,
lihasryhma_id INT NOT NULL,
tier ENUM('S', 'A', 'B', 'C', 'D') NOT NULL,
FOREIGN KEY (liike_id)
    REFERENCES liikkeet(id),

FOREIGN KEY (lihasryhma_id)
    REFERENCES lihasryhmat(id),

UNIQUE (liike_id, lihasryhma_id)
) 
ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO liike_lihasryhmat (liike_id, lihasryhma_id, tier)
-- RINTA JA VINOPENKIT
SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Upper Chest'
WHERE l.nimi = 'Incline Smith Machine Press'

UNION ALL SELECT l.id, g.id, 'B'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Front Delts'
WHERE l.nimi = 'Incline Smith Machine Press'

UNION ALL SELECT l.id, g.id, 'B'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Triceps'
WHERE l.nimi = 'Incline Smith Machine Press'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Upper Chest'
WHERE l.nimi = 'Incline Chest Press'

UNION ALL SELECT l.id, g.id, 'B'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Front Delts'
WHERE l.nimi = 'Incline Chest Press'

UNION ALL SELECT l.id, g.id, 'B'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Triceps'
WHERE l.nimi = 'Incline Chest Press'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Chest'
WHERE l.nimi = 'Bench Press'

UNION ALL SELECT l.id, g.id, 'B'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Triceps'
WHERE l.nimi = 'Bench Press'

UNION ALL SELECT l.id, g.id, 'B'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Front Delts'
WHERE l.nimi = 'Bench Press'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Chest'
WHERE l.nimi = 'Chest Press Machine'

UNION ALL SELECT l.id, g.id, 'B'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Triceps'
WHERE l.nimi = 'Chest Press Machine'

UNION ALL SELECT l.id, g.id, 'C'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Front Delts'
WHERE l.nimi = 'Chest Press Machine'

-- OLKAPÄÄT
UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Front Delts'
WHERE l.nimi = 'Shoulder Press Machine'

UNION ALL SELECT l.id, g.id, 'A'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Triceps'
WHERE l.nimi = 'Shoulder Press Machine'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Side Delts'
WHERE l.nimi = 'Lateral Raise Machine'

UNION ALL SELECT l.id, g.id, 'C'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Front Delts'
WHERE l.nimi = 'Lateral Raise Machine'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Side Delts'
WHERE l.nimi = 'Cable Lateral Raise'

UNION ALL SELECT l.id, g.id, 'C'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Front Delts'
WHERE l.nimi = 'Cable Lateral Raise'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Rear Delts'
WHERE l.nimi = 'Reverse Pec Deck'

UNION ALL SELECT l.id, g.id, 'B'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Upper Back'
WHERE l.nimi = 'Reverse Pec Deck'

-- OJENTAJAT
UNION ALL SELECT l.id, g.id, 'A'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Triceps'
WHERE l.nimi = 'Cable Pushdown'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Triceps'
WHERE l.nimi = 'Overhead Cable Extension'

UNION ALL SELECT l.id, g.id, 'A'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Triceps'
WHERE l.nimi = 'Single Arm Cable Pushdown'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Triceps'
WHERE l.nimi = 'Single Arm Overhead Cable Extension'

-- HAUIKSET JA KYNSIVARRET
UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Biceps'
WHERE l.nimi = 'Preacher Curl Machine'

UNION ALL SELECT l.id, g.id, 'A'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Biceps'
WHERE l.nimi = 'Cable Curl'

UNION ALL SELECT l.id, g.id, 'A'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Forearms'
WHERE l.nimi = 'Cable Curl'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Forearms'
WHERE l.nimi = 'Reverse Curl'

UNION ALL SELECT l.id, g.id, 'A'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Biceps'
WHERE l.nimi = 'Reverse Curl'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Forearms'
WHERE l.nimi = 'Wrist Curl'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Biceps'
WHERE l.nimi = 'Incline Dumbbell Curl'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Biceps'
WHERE l.nimi = 'Bayesian Cable Curl'

UNION ALL SELECT l.id, g.id, 'A'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Biceps'
WHERE l.nimi = 'Hammer Curl'

UNION ALL SELECT l.id, g.id, 'A'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Forearms'
WHERE l.nimi = 'Hammer Curl'

UNION ALL SELECT l.id, g.id, 'A'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Biceps'
WHERE l.nimi = 'Single Arm Cable Curl'

-- SELKÄ
UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Lats'
WHERE l.nimi = 'Lat Pulldown'

UNION ALL SELECT l.id, g.id, 'B'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Biceps'
WHERE l.nimi = 'Lat Pulldown'

UNION ALL SELECT l.id, g.id, 'B'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Upper Back'
WHERE l.nimi = 'Lat Pulldown'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Lats'
WHERE l.nimi = 'Straight Arm Pulldown'

UNION ALL SELECT l.id, g.id, 'C'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Upper Back'
WHERE l.nimi = 'Straight Arm Pulldown'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Upper Back'
WHERE l.nimi = 'Chest Supported Row'

UNION ALL SELECT l.id, g.id, 'A'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Lats'
WHERE l.nimi = 'Chest Supported Row'

UNION ALL SELECT l.id, g.id, 'B'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Biceps'
WHERE l.nimi = 'Chest Supported Row'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Upper Back'
WHERE l.nimi = 'Seated Cable Row'

UNION ALL SELECT l.id, g.id, 'A'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Lats'
WHERE l.nimi = 'Seated Cable Row'

UNION ALL SELECT l.id, g.id, 'B'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Biceps'
WHERE l.nimi = 'Seated Cable Row'

UNION ALL SELECT l.id, g.id, 'A'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Lower Back'
WHERE l.nimi = 'Back Extension'

UNION ALL SELECT l.id, g.id, 'A'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Glutes'
WHERE l.nimi = 'Back Extension'

-- RINTALIHASTA ERISTÄVÄT LIIKKEET
UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Chest'
WHERE l.nimi = 'Pec Deck'

UNION ALL SELECT l.id, g.id, 'A'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Chest'
WHERE l.nimi = 'Cable Chest Fly'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Upper Chest'
WHERE l.nimi = 'Incline Dumbbell Press'

UNION ALL SELECT l.id, g.id, 'B'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Front Delts'
WHERE l.nimi = 'Incline Dumbbell Press'

UNION ALL SELECT l.id, g.id, 'B'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Triceps'
WHERE l.nimi = 'Incline Dumbbell Press'

UNION ALL SELECT l.id, g.id, 'A'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Upper Chest'
WHERE l.nimi = 'Cable Low-to-High Fly'

-- JALAT JA PAKARAT
UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Quadriceps'
WHERE l.nimi = 'Hack Squat'

UNION ALL SELECT l.id, g.id, 'A'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Glutes'
WHERE l.nimi = 'Hack Squat'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Quadriceps'
WHERE l.nimi = 'Leg Press'

UNION ALL SELECT l.id, g.id, 'A'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Glutes'
WHERE l.nimi = 'Leg Press'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Quadriceps'
WHERE l.nimi = 'Leg Extension'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Hamstrings'
WHERE l.nimi = 'Seated Leg Curl'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Hamstrings'
WHERE l.nimi = 'Lying Leg Curl'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Glutes'
WHERE l.nimi = 'Hip Thrust Machine'

UNION ALL SELECT l.id, g.id, 'A'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Hamstrings'
WHERE l.nimi = 'Hip Thrust Machine'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Glutes'
WHERE l.nimi = 'Glute Drive'

-- POHKEET
UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Calves'
WHERE l.nimi = 'Seated Calf Raise'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Calves'
WHERE l.nimi = 'Standing Calf Raise'

-- VATSA
UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Abs'
WHERE l.nimi = 'Cable Crunch'

UNION ALL SELECT l.id, g.id, 'S'
FROM liikkeet l
JOIN lihasryhmat g ON g.nimi = 'Abs'
WHERE l.nimi = 'Abdominal Crunch Machine';

CREATE TABLE treenit (
id INT AUTO_INCREMENT PRIMARY KEY,
paivamaara DATE NOT NULL,
treeni_nimi VARCHAR(100) NOT NULL,
kommentti text
)
engine=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE treenin_liikkeet (
id INT AUTO_INCREMENT PRIMARY KEY,
treeni_id INT NOT NULL,
liike_id INT NOT NULL,
jarjestys INT NOT NULL,
FOREIGN KEY (treeni_id) REFERENCES treenit(id) ON DELETE CASCADE,
FOREIGN KEY (liike_id) REFERENCES liikkeet(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE sarjat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    treenin_liike_id INT NOT NULL,
    sarjanumero INT NOT NULL,
    paino_kg DECIMAL(6,2) NOT NULL,
    toistot INT NOT NULL,
    FOREIGN KEY (treenin_liike_id)
        REFERENCES treenin_liikkeet(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;