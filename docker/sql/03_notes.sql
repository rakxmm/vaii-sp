SET NAMES utf8mb4;

-- Tasting notes
CREATE TABLE IF NOT EXISTS notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bottleId INT NOT NULL,
    date DATE NOT NULL,
    taste VARCHAR(500) NOT NULL,
    food VARCHAR(100) NOT NULL,
    FOREIGN KEY (bottleId) REFERENCES bottles (id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_slovak_ci;

INSERT INTO notes (bottleId, date, taste, food) VALUES
    (2, '2026-09-12', 'Po otvorení ešte lepšie, dlhá dochuť.', 'Pečená kačica'),
    (1, '2026-10-20', 'Ovocné, ľahšie, trochu kyslé.', 'Bryndzové halušky');
