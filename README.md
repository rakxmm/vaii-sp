# Pivničný sommelier (Cellar Sommelier)

Matúš Ráček

5ZYI34

## Stručný opis projektu

Pivničný sommelier je webová aplikácia pre milovníkov vína a destilátov, ktorá im pomáha viesť si prehľad o domácej zbierke a zapisovať si, čo ochutnali. Rieši bežný problém: človek má doma desiatky fliaš, no nepamätá si, ktorú už otváral, čo mu chutilo ani k akému jedlu sa hodila.

Aplikácia je určená domácim nadšencom, ktorí zbierajú víno alebo destiláty. Jej hlavným účelom je mať na jednom mieste prehľad o tom, čo používateľ vlastní, kde to má uložené a ako mu to chutilo. Používateľské rozhranie aplikácie je v angličtine.

## Role v projekte

- **Návštevník (neprihlásený)** - vidí úvodnú stránku, môže sa zaregistrovať alebo prihlásiť.
- **Používateľ** - spravuje vlastnú zbierku fliaš a degustačné poznámky k nim. Vidí iba svoje údaje.
- **Správca** - má všetko, čo používateľ, a navyše spravuje kategórie nápojov a používateľské účty.

## Prípady použitia podľa rolí

**Návštevník**
- prezrie si úvodnú stránku s popisom aplikácie,
- zaregistruje sa a prihlási.

**Používateľ**
- pridá, upraví a odstráni fľašu (názov, výrobca, kategória, krajina, ročník, počet kusov, miesto uloženia, fotka),
- nahrá k fľaši fotku (JPG, PNG alebo WEBP, najviac 10 MB), vymení ju alebo odstráni,
- vyhľadáva vo svojej zbierke, filtruje podľa krajiny a kategórie, triedi podľa stĺpcov a listuje po stránkach,
- ohodnotí fľašu (1 - 5) priamo v zozname,
- pridá, upraví a odstráni degustačnú poznámku k fľaši (dátum, chuť, jedlo),
- odhlási sa.

**Správca**
- pridá, upraví a odstráni kategóriu nápoja (kategóriu, v ktorej sú fľaše, nemožno odstrániť),
- zobrazí zoznam používateľov, vytvorí nový účet a zmení meno, heslo alebo rolu existujúceho účtu.

## Plánované entity

- **Používateľ** (`users`) - účet v systéme. Atribúty: prihlasovacie meno, heslo (hash), rola (`user` alebo `admin`). Vlastní fľaše.
- **Kategória** (`categories`) - typ nápoja. Atribúty: názov, popis. Zaraďuje fľaše do skupín.
- **Fľaša** (`bottles`) - položka v zbierke. Atribúty: názov, výrobca, krajina, ročník, počet kusov, miesto uloženia, hodnotenie, fotka. Patrí jednému používateľovi a jednej kategórii.
- **Degustačná poznámka** (`notes`) - záznam o ochutnaní. Atribúty: dátum, opis chuti, jedlo, ku ktorému sa nápoj hodil. Patrí jednej fľaši.

## Vzťahy medzi entitami

- **Používateľ - Fľaša (1:N):** používateľ vlastní viac fliaš, každá fľaša patrí jednému používateľovi.
- **Kategória - Fľaša (1:N):** do kategórie patrí viac fliaš, každá fľaša má jednu kategóriu.
- **Fľaša - Poznámka (1:N):** k jednej fľaši môže byť viac poznámok. Pri odstránení fľaše sa zmažú aj jej poznámky.

## Hlavné stránky aplikácie

1. **Úvod** (`?c=home`) - predstavenie aplikácie.
2. **Prihlásenie** (`?c=auth&a=login`) a **registrácia** (`?c=auth&a=register`).
3. **Moja zbierka** (`?c=collection`) - zoznam fliaš s vyhľadávaním, filtrami, triedením, stránkovaním a hodnotením.
4. **Formulár fľaše** (`?c=collection&a=add`, `?c=collection&a=edit`) - pridanie a úprava fľaše vrátane fotky.
5. **Poznámky** (`?c=note`) a formulár poznámky.
6. **Kategórie** (`?c=category`) - len správca.
7. **Správa používateľov** (`?c=admin`) - len správca.

## Rozdelenie funkcionality

**Základné funkcie (hotové)**
- registrácia, prihlásenie a odhlásenie, oddelenie verejnej a súkromnej časti,
- plné CRUD nad fľašami, poznámkami a kategóriami,
- správa používateľov a ich rolí správcom,
- vyhľadávanie, filtrovanie, triedenie a stránkovanie zbierky cez AJAX.

**Rozširujúce funkcie (hotové)**
- nahrávanie fotografií fliaš,
- hodnotenie fľaše priamo v zozname (in-place editing cez AJAX),
- mazanie fľaše bez obnovenia stránky.

**Rozširujúce funkcie (neimplementované)**
- degustačné udalosti a priradenie fliaš k udalosti,
- štatistiky zbierky,
- zoznam "na dokúpenie".

## Ako sú splnené požiadavky

- **AJAX** (`public/js/collection.js`):
  - načítanie zoznamu zbierky pri filtrovaní, triedení a stránkovaní bez obnovenia stránky (adresa v prehliadači sa mení cez HTML5 History API, funguje tlačidlo Späť),
  - uloženie hodnotenia fľaše priamo v zozname,
  - odstránenie fľaše zo zoznamu.
- **Kontrola vstupov:** na serveri v `App/Helpers/Validator.php` a v `validate()` metódach controllerov, v prehliadači cez HTML atribúty (`required`, `min`, `max`, `maxlength`) a JavaScript pri fotke (`public/js/photo.js`).
- **Bezpečnosť:**
  - SQL dopyty používajú parametre, stĺpec pri triedení sa kontroluje oproti zoznamu povolených,
  - výstup sa escapuje (ochrana pred XSS),
  - heslá sa ukladajú ako `password_hash()`,
  - všetky formuláre aj AJAX volania majú CSRF token (`App/Helpers/Csrf.php`),
  - používateľ vidí a mení iba svoje fľaše a poznámky, stránky správcu otvorí iba správca,
  - pri chybe sa nezobrazujú technické detaily.
- **Práca so súbormi:** upload fotiek fliaš (`App/Helpers/Photo.php`). Typ súboru sa zisťuje z obsahu, nie z mena. Fotka sa uloží ako `bottle-{id}.{prípona}` do `public/uploads` a pri výmene fotky alebo odstránení fľaše sa starý súbor zmaže.
- **Responzívny dizajn:** vlastné CSS bez frameworku (`public/css/style.css`), pod šírkou 760 px sa rozloženie prispôsobí mobilu.

## Spustenie

Aplikácia beží na frameworku [Vaííčko](https://github.com/thevajko/vaiicko). Pôvodná statická verzia je v priečinku `html`.

V priečinku `docker` spustiť `docker compose up` a otvoriť <http://localhost/>. Adminer je na <http://localhost:8080/>.

Pri prvom spustení sa automaticky naimportujú skripty z `docker/sql` (účty, kategórie, fľaše a poznámky). Ak už databáza existuje zo starších verzií, treba ju vytvoriť nanovo (`docker compose down -v` a potom `docker compose up`).

## Testovacie účty

| Rola | Meno | Heslo |
|---|---|---|
| Správca | `adm` | `adm` |
| Používateľ | `usr` | `usr` |

Testovací používateľ má 12 fliaš (stránkovanie je po 5), správca 2.
