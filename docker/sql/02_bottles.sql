SET NAMES utf8mb4;

-- Every bottle belongs to one user (users 1:N bottles) and one category (categories 1:N bottles)
CREATE TABLE IF NOT EXISTS bottles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    userId INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    producer VARCHAR(100) NOT NULL,
    categoryId INT NOT NULL,
    country VARCHAR(50) NOT NULL,
    vintage INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    location VARCHAR(100) NOT NULL,
    rating INT NULL,
    photo VARCHAR(255) NULL,
    FOREIGN KEY (userId) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (categoryId) REFERENCES categories (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_slovak_ci;

INSERT INTO bottles (userId, name, producer, categoryId, country, vintage, quantity, location, rating) VALUES
    (2, 'Frankovka modrá', 'Vinárstvo Prietrž', 1, 'Slovensko', 2018, 3, 'Pivnica, regál A2', 4),
    (2, 'Skalický rubín', 'Vinárstvo Skalica', 1, 'Slovensko', 2016, 1, 'Pivnica, regál B1', 5),
    (2, 'Modrý Portugal', 'Vinárstvo Radošovce', 1, 'Slovensko', 2017, 2, 'Obývačka, vitrína', NULL),
    (2, 'Svätovavrinecké', 'Vinárstvo Holíč', 1, 'Slovensko', 2019, 6, 'Pivnica, regál A1', 3),
    (1, 'Rulandské modré', 'Vinárstvo Vrádište', 1, 'Slovensko', 2020, 2, 'Pivnica, regál B3', 4),
    (1, 'Dunaj', 'Vinárstvo Kopčany', 1, 'Slovensko', 2015, 1, 'Kuchyňa, horná skrinka', 2),
    (2, 'Rizling rýnsky', 'Vinárstvo Pezinok', 2, 'Slovensko', 2021, 4, 'Pivnica, regál C1', 4),
    (2, 'Veltlínske zelené', 'Vinárstvo Modra', 2, 'Slovensko', 2022, 6, 'Pivnica, regál C2', 3),
    (2, 'Chablis', 'Domaine Laroche', 2, 'Francúzsko', 2020, 1, 'Obývačka, vitrína', 5),
    (2, 'Cabernet Sauvignon rosé', 'Vinárstvo Pavelka', 3, 'Slovensko', 2023, 2, 'Chladnička', NULL),
    (2, 'Rioja Reserva', 'Bodegas Muga', 1, 'Španielsko', 2017, 2, 'Pivnica, regál B2', 4),
    (2, 'Glenfiddich 12', 'Glenfiddich', 4, 'Škótsko', 2010, 1, 'Obývačka, bar', 5),
    (2, 'Diplomático Reserva', 'Destilerías Unidas', 5, 'Venezuela', 2015, 1, 'Obývačka, bar', 4),
    (2, 'Slivovica', 'Domáca pálenica', 6, 'Slovensko', 2019, 3, 'Komora', NULL);
