# Database specificatie

Database: `be-laravel`

De database bevat de zeven opdracht-tabellen. De primaire sleutels zijn auto-increment sleutels. Foreign keys zijn verplicht, behalve `Leveranciers.ContactId`: de leverancier Hom Ken Food heeft geen adres/contactrecord. Een leverancier heeft maximaal één contactrecord.

## Tabellen

### Producten

| Kolom | Type | NULL | Sleutel / opmerkingen |
|---|---|---:|---|
| ProductId | BIGINT UNSIGNED | nee | PK, auto increment |
| Naam | VARCHAR(100) | nee | |
| Barcode | VARCHAR(20) | nee | uniek |
| IsActief | BIT | nee | standaard 1 |
| Opmerking | VARCHAR(250) | ja | |
| DatumAangemaakt | DATETIME(6) | nee | standaard huidige datum/tijd |
| DatumGewijzigd | DATETIME(6) | ja | automatisch bijgewerkt |

### Allergenen

| Kolom | Type | NULL | Sleutel / opmerkingen |
|---|---|---:|---|
| AllergeenId | BIGINT UNSIGNED | nee | PK, auto increment |
| Naam | VARCHAR(100) | nee | |
| Omschrijving | VARCHAR(250) | nee | |
| IsActief | BIT | nee | standaard 1 |
| Opmerking | VARCHAR(250) | ja | |
| DatumAangemaakt | DATETIME(6) | nee | standaard huidige datum/tijd |
| DatumGewijzigd | DATETIME(6) | ja | automatisch bijgewerkt |

### Contacten

| Kolom | Type | NULL | Sleutel / opmerkingen |
|---|---|---:|---|
| ContactId | BIGINT UNSIGNED | nee | PK, auto increment |
| Straat | VARCHAR(100) | nee | |
| Huisnummer | VARCHAR(20) | nee | |
| Postcode | VARCHAR(10) | nee | |
| Stad | VARCHAR(100) | nee | |
| IsActief | BIT | nee | standaard 1 |
| Opmerking | VARCHAR(250) | ja | |
| DatumAangemaakt | DATETIME(6) | nee | standaard huidige datum/tijd |
| DatumGewijzigd | DATETIME(6) | ja | automatisch bijgewerkt |

### Leveranciers

| Kolom | Type | NULL | Sleutel / opmerkingen |
|---|---|---:|---|
| LeverancierId | BIGINT UNSIGNED | nee | PK, auto increment |
| Naam | VARCHAR(100) | nee | |
| ContactPersoon | VARCHAR(100) | nee | |
| LeverancierNummer | VARCHAR(20) | nee | uniek |
| Mobiel | VARCHAR(20) | nee | |
| ContactId | BIGINT UNSIGNED | ja | FK naar `Contacten.ContactId`, uniek; NULL wanneer geen adres bekend is |
| IsActief | BIT | nee | standaard 1 |
| Opmerking | VARCHAR(250) | ja | |
| DatumAangemaakt | DATETIME(6) | nee | standaard huidige datum/tijd |
| DatumGewijzigd | DATETIME(6) | ja | automatisch bijgewerkt |

### Magazijnen

| Kolom | Type | NULL | Sleutel / opmerkingen |
|---|---|---:|---|
| MagazijnId | BIGINT UNSIGNED | nee | PK, auto increment |
| ProductId | BIGINT UNSIGNED | nee | FK naar `Producten.ProductId` |
| VerpakkingsEenheidInKilogram | DECIMAL(5,2) | nee | |
| AantalAanwezig | INT UNSIGNED | ja | |
| IsActief | BIT | nee | standaard 1 |
| Opmerking | VARCHAR(250) | ja | |
| DatumAangemaakt | DATETIME(6) | nee | standaard huidige datum/tijd |
| DatumGewijzigd | DATETIME(6) | ja | automatisch bijgewerkt |

### Product per allergenen

| Kolom | Type | NULL | Sleutel / opmerkingen |
|---|---|---:|---|
| ProductPerAllergeenId | BIGINT UNSIGNED | nee | PK, auto increment |
| ProductId | BIGINT UNSIGNED | nee | FK naar `Producten.ProductId` |
| AllergeenId | BIGINT UNSIGNED | nee | FK naar `Allergenen.AllergeenId` |
| IsActief | BIT | nee | standaard 1 |
| Opmerking | VARCHAR(250) | ja | |
| DatumAangemaakt | DATETIME(6) | nee | standaard huidige datum/tijd |
| DatumGewijzigd | DATETIME(6) | ja | automatisch bijgewerkt |

De combinatie `ProductId` + `AllergeenId` is uniek.

### Product per leveranciers

| Kolom | Type | NULL | Sleutel / opmerkingen |
|---|---|---:|---|
| ProductPerLeverancierId | BIGINT UNSIGNED | nee | PK, auto increment |
| LeverancierId | BIGINT UNSIGNED | nee | FK naar `Leveranciers.LeverancierId` |
| ProductId | BIGINT UNSIGNED | nee | FK naar `Producten.ProductId` |
| DatumLevering | DATE | nee | |
| Aantal | INT UNSIGNED | nee | |
| DatumEerstVolgendeLevering | DATE | ja | |
| IsActief | BIT | nee | standaard 1 |
| Opmerking | VARCHAR(250) | ja | |
| DatumAangemaakt | DATETIME(6) | nee | standaard huidige datum/tijd |
| DatumGewijzigd | DATETIME(6) | ja | automatisch bijgewerkt |

## Relaties

- `Producten` 1:N `Magazijnen`
- `Producten` N:M `Allergenen` via `ProductPerAllergenen`
- `Producten` N:M `Leveranciers` via `ProductPerLeveranciers`
- `Contacten` 1:1 `Leveranciers`

## Allergenenoverzicht

De pagina toont uitsluitend actieve producten, koppelingen en allergenen. De optionele filter selecteert op `AllergeenId`. Resultaten worden op productnaam en vervolgens allergeennaam gesorteerd en gepagineerd met maximaal vier regels per pagina. Op MySQL/MariaDB haalt de applicatie de resultaten via PDO met `jamin_overzicht_allergenen`; SQLite gebruikt dezelfde voorwaarden via de query builder.

De leverancierdetailpagina kiest de meest recente actieve levering van een product. Adresgegevens worden met een LEFT JOIN geladen, zodat Hom Ken Food ook getoond wordt wanneer er geen gekoppeld contactrecord bestaat.

## Create-script

Het complete schema, de testdata en bestaande procedures staan in [`create_jamin.sql`](../database/migrations/create_jamin.sql). De proceduredefinities zijn ook apart opgenomen in [`stored_procedures.sql`](../database/stored_procedures.sql).
