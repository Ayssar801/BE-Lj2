# Testplan - Overzicht Allergenen

**Onderdeel:** User story 01 - Overzicht Allergenen  
**Uitvoerder:** Manager  
**Testomgeving:** Laravel-applicatie, SQLite voor geautomatiseerde tests; stored procedure aangemaakt via migratie voor MySQL/MariaDB  
**Voorwaarde:** Database is gemigreerd en gevuld met `JaminSeeder`; gebruiker is ingelogd met de rol `manager`.

| Test-ID | Scenario | Uit te voeren stappen | Verwacht resultaat |
|---|---|---|---|
| A-01 | Overzicht openen | Log in als manager en klik op **Overzicht Allergenen** op dashboard of navigatie. | De pagina opent en toont alleen actieve producten met een actief allergeen, alfabetisch op productnaam. |
| A-02 | Filter op Lactose | Kies **Lactose** en klik **Maak selectie**. | Alleen Honingdrop, Kruis Drop en Zoute Ruitjes worden getoond. |
| A-03 | Leverancier met adres | Kies Lactose en klik op `?` bij Kruis Drop. | De pagina toont De Bron, contactpersoon Remco Veenstra, mobiel en adresgegevens. |
| A-04 | Leverancier zonder adres | Kies Soja en klik op `?` bij Drop ninja's. | De pagina toont Hom Ken Food en de mededeling **Er zijn geen adresgegevens bekend.** |
| A-05 | Paginering | Open het ongefilterde overzicht en navigeer naar pagina 2. | Iedere pagina bevat maximaal vier regels; de volgende pagina bevat andere records en behoudt een gekozen filter. |
| A-06 | Ongeldige filter | Vraag het overzicht op met een niet-bestaand allergeen-ID. | De invoer wordt gevalideerd; de gebruiker krijgt een validatiefout en de query wordt niet uitgevoerd. |
| A-07 | Autorisatie | Open de allergenenpagina als magazijnmedewerker of klant. | De pagina is uitsluitend toegankelijk voor managers; andere rollen krijgen HTTP 403. |

Geautomatiseerde aanvullingen: twee unit-tests controleren de Manager-rol en de rolvalidatie. Feature-tests controleren de hierboven genoemde scenario's, inclusief limiet van vier records.
