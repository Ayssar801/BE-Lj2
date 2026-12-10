# Testrapport - Overzicht Allergenen

**Testdatum:** 9 december 2026  
**Onderdeel:** User story 01 - Overzicht Allergenen  
**Resultaat:** Geslaagd

## Uitgevoerde geautomatiseerde tests

Commando: `php artisan test`

| Testgroep | Resultaat |
|---|---|
| Allergenenoverzicht: manager-link, Lactosefilter, leveranciersgegevens, ontbrekend adres, autorisatie, ongeldige filter en paginering | Geslaagd |
| UserRole unit-tests | 2 tests geslaagd |
| Bestaande authenticatie-, leveranciers- en feature-tests | Geslaagd |
| **Totaal** | **60 tests geslaagd, 0 mislukt; 252 assertions** |

## Bevindingen

- De Lactoseselectie geeft alleen de drie gekoppelde actieve producten terug, op productnaam gesorteerd.
- Kruis Drop toont de gekoppelde leverancier met contact- en adresgegevens.
- Drop ninja's toont Hom Ken Food en de melding dat er geen adresgegevens bekend zijn.
- De overzichtspagina toont maximaal vier product/allergeenregels per pagina en heeft werkende paginering.
- De nieuwe allergenenroutes zijn alleen voor de rol `manager` toegankelijk.
- Ongeldige allergeen-ID's worden afgewezen met validatiefouten.

De tests zijn geautomatiseerd uitgevoerd. Een handmatige browserdemonstratie en opname zijn nog niet vastgelegd.
