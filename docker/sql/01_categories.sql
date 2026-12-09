SET NAMES utf8mb4;

-- Drink categories (categories 1:N bottles)
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_slovak_ci;

INSERT INTO categories (id, name, description) VALUES
    (1, 'Červené víno', 'Vína z modrých odrôd, napr. Frankovka alebo Cabernet.'),
    (2, 'Biele víno', 'Vína z bielych odrôd, napr. Rizling alebo Veltlín.'),
    (3, 'Ružové víno', 'Ružové a klaret vína.'),
    (4, 'Whisky', 'Škótska, írska aj americká whisky.'),
    (5, 'Rum', 'Biely aj tmavý rum.'),
    (6, 'Ostatné', 'Všetko, čo nepatrí inam.');
