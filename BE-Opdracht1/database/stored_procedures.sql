USE `be-laravel`;

DROP PROCEDURE IF EXISTS `jamin_overzicht_leveranciers`;
DROP PROCEDURE IF EXISTS `jamin_geleverde_producten`;
DROP PROCEDURE IF EXISTS `jamin_voeg_levering_toe`;
DROP PROCEDURE IF EXISTS `jamin_wijzig_leverancier`;
DROP PROCEDURE IF EXISTS `jamin_overzicht_allergenen`;

DELIMITER $$

CREATE PROCEDURE `jamin_overzicht_leveranciers`(
    IN p_limiet INT UNSIGNED,
    IN p_offset INT UNSIGNED
)
BEGIN
    SELECT l.LeverancierId, l.Naam, l.ContactPersoon, l.LeverancierNummer, l.Mobiel,
           COUNT(DISTINCT ppl.ProductId) AS AantalVerschillendeProducten
    FROM leveranciers l
    LEFT JOIN product_per_leveranciers ppl
        ON ppl.LeverancierId = l.LeverancierId AND ppl.IsActief = 1
    WHERE l.IsActief = 1
    GROUP BY l.LeverancierId, l.Naam, l.ContactPersoon, l.LeverancierNummer, l.Mobiel
    ORDER BY AantalVerschillendeProducten DESC, l.Naam ASC
    LIMIT p_limiet OFFSET p_offset;
END$$

CREATE PROCEDURE `jamin_geleverde_producten`(IN p_leverancier_id BIGINT UNSIGNED)
BEGIN
    SELECT p.ProductId, p.Naam, p.IsActief, m.AantalAanwezig,
           m.VerpakkingsEenheidInKilogram,
           MAX(ppl.DatumLevering) AS LaatsteLevering
    FROM product_per_leveranciers ppl
    JOIN producten p ON p.ProductId = ppl.ProductId
    LEFT JOIN magazijnen m ON m.ProductId = p.ProductId
    WHERE ppl.LeverancierId = p_leverancier_id AND ppl.IsActief = 1
    GROUP BY p.ProductId, p.Naam, p.IsActief, m.AantalAanwezig,
             m.VerpakkingsEenheidInKilogram
    ORDER BY COALESCE(m.AantalAanwezig, 0) DESC, p.Naam ASC;
END$$

CREATE PROCEDURE `jamin_voeg_levering_toe`(
    IN p_leverancier_id BIGINT UNSIGNED,
    IN p_product_id BIGINT UNSIGNED,
    IN p_aantal INT UNSIGNED,
    IN p_datum_levering DATE,
    IN p_datum_eerst_volgende_levering DATE
)
BEGIN
    DECLARE v_product_actief BOOLEAN DEFAULT FALSE;

    SELECT IsActief INTO v_product_actief
    FROM producten
    WHERE ProductId = p_product_id
    FOR UPDATE;

    IF v_product_actief AND EXISTS (
        SELECT 1
        FROM product_per_leveranciers
        WHERE LeverancierId = p_leverancier_id
          AND ProductId = p_product_id
          AND IsActief = 1
    ) THEN
        INSERT INTO product_per_leveranciers
            (LeverancierId, ProductId, DatumLevering, Aantal, DatumEerstVolgendeLevering)
        VALUES
            (p_leverancier_id, p_product_id, p_datum_levering, p_aantal,
             p_datum_eerst_volgende_levering);

        UPDATE magazijnen
        SET AantalAanwezig = COALESCE(AantalAanwezig, 0) + p_aantal,
            DatumGewijzigd = NOW(6)
        WHERE ProductId = p_product_id;

        IF ROW_COUNT() <> 1 THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Voor dit product is geen magazijnrecord gevonden.';
        END IF;

        SELECT 1 AS Opgeslagen;
    ELSE
        SELECT 0 AS Opgeslagen;
    END IF;
END$$

CREATE PROCEDURE `jamin_wijzig_leverancier`(
    IN p_leverancier_id BIGINT UNSIGNED,
    IN p_naam VARCHAR(100),
    IN p_contactpersoon VARCHAR(100),
    IN p_leveranciernummer VARCHAR(20),
    IN p_mobiel VARCHAR(20),
    IN p_straat VARCHAR(100),
    IN p_huisnummer VARCHAR(20),
    IN p_postcode VARCHAR(10),
    IN p_stad VARCHAR(100)
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    IF NOT EXISTS (
        SELECT 1
        FROM leveranciers l
        JOIN contacten c ON c.ContactId = l.ContactId
        WHERE l.LeverancierId = p_leverancier_id
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Leverancier of contactgegevens niet gevonden.';
    END IF;

    IF p_leverancier_id = 5 AND p_mobiel = '06-39398825' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Scenario 02: gesimuleerde technische storing.';
    END IF;

    UPDATE leveranciers
    SET Naam = p_naam,
        ContactPersoon = p_contactpersoon,
        LeverancierNummer = p_leveranciernummer,
        Mobiel = p_mobiel,
        DatumGewijzigd = NOW(6)
    WHERE LeverancierId = p_leverancier_id;

    UPDATE contacten
    SET Straat = p_straat,
        Huisnummer = p_huisnummer,
        Postcode = p_postcode,
        Stad = p_stad,
        DatumGewijzigd = NOW(6)
    WHERE ContactId = (
        SELECT ContactId
        FROM leveranciers
        WHERE LeverancierId = p_leverancier_id
    );

    COMMIT;
    SELECT 1 AS Opgeslagen;
END$$

CREATE PROCEDURE `jamin_overzicht_allergenen`(
    IN p_allergeen_id BIGINT UNSIGNED,
    IN p_limiet INT UNSIGNED,
    IN p_offset INT UNSIGNED
)
BEGIN
    SELECT p.ProductId, p.Naam AS ProductNaam,
           a.AllergeenId, a.Naam AS AllergeenNaam,
           a.Omschrijving, m.AantalAanwezig
    FROM producten p
    JOIN product_per_allergenen pa ON pa.ProductId = p.ProductId
    JOIN allergenen a ON a.AllergeenId = pa.AllergeenId
    LEFT JOIN magazijnen m ON m.ProductId = p.ProductId AND m.IsActief = 1
    WHERE p.IsActief = 1
      AND pa.IsActief = 1
      AND a.IsActief = 1
      AND (p_allergeen_id IS NULL OR a.AllergeenId = p_allergeen_id)
    ORDER BY p.Naam ASC, a.Naam ASC
    LIMIT p_limiet OFFSET p_offset;
END$$

DELIMITER ;
