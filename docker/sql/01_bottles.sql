SET NAMES utf8mb4;

-- Every bottle belongs to one user (users 1:N bottles)
CREATE TABLE IF NOT EXISTS bottles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    userId INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    producer VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    country VARCHAR(50) NOT NULL,
    vintage INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    location VARCHAR(100) NOT NULL,
    rating INT NULL,
    FOREIGN KEY (userId) REFERENCES users (id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_slovak_ci;

INSERT INTO bottles (userId, name, producer, category, country, vintage, quantity, location, rating) VALUES
    (2, 'Frankovka modrá', 'Vinárstvo Prietrž', 'Červené víno', 'Slovensko', 2018, 3, 'Pivnica, regál A2', 4),
    (2, 'Skalický rubín', 'Vinárstvo Skalica', 'Červené víno', 'Slovensko', 2016, 1, 'Pivnica, regál B1', 5),
    (2, 'Modrý Portugal', 'Vinárstvo Radošovce', 'Červené víno', 'Slovensko', 2017, 2, 'Obývačka, vitrína', NULL),
    (2, 'Svätovavrinecké', 'Vinárstvo Holíč', 'Červené víno', 'Slovensko', 2019, 6, 'Pivnica, regál A1', 3),
    (1, 'Rulandské modré', 'Vinárstvo Vrádište', 'Červené víno', 'Slovensko', 2020, 2, 'Pivnica, regál B3', 4),
    (1, 'Dunaj', 'Vinárstvo Kopčany', 'Červené víno', 'Slovensko', 2015, 1, 'Kuchyňa, horná skrinka', 2);
