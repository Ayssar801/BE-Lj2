# Klassendiagram Jamin

```mermaid
classDiagram
    class AllergeenController {
        +index(request) View
        +leverancier(productId) View
    }

    class LeverancierController {
        +index() View
        +show(leverancierId) View
        +edit(leverancierId) View
        +update(request, leverancierId) RedirectResponse
        +producten(leverancierId) View
        +createLevering(leverancierId, productId) View
        +storeLevering(request, leverancierId, productId) RedirectResponse
    }

    class Leverancier {
        +overzicht(perPage) LengthAwarePaginator
        +wijzigGegevens(gegevens) bool
        +geleverdeProducten() LengthAwarePaginator
        +voegLeveringToe(productId, aantal, volgendeLevering) bool
    }

    class Contact {
        +Straat
        +Huisnummer
        +Postcode
        +Stad
    }

    class Product {
        +Naam
        +Barcode
        +allergenenOverzicht(allergeenId, perPage) LengthAwarePaginator
    }

    class Allergeen {
        +Naam
        +Omschrijving
    }

    class ProductPerLeverancier {
        +DatumLevering
        +Aantal
        +DatumEerstVolgendeLevering
    }

    LeverancierController --> Leverancier : gebruikt
    AllergeenController --> Product : overzicht via PDO stored procedure
    AllergeenController --> Allergeen : filteropties
    Product "1" --> "0..*" ProductPerAllergeen : bevat allergenen
    Allergeen "1" --> "0..*" ProductPerAllergeen : koppeling
    Leverancier "1" --> "1" Contact : ContactId
    Leverancier "1" --> "0..*" ProductPerLeverancier : levert
    Product "1" --> "0..*" ProductPerLeverancier : geleverd product
```

De controller valideert de invoer. `Leverancier::wijzigGegevens` roept op MySQL/MariaDB de stored procedure via Laravel's PDO-verbinding aan. De procedure wijzigt leverancier en contact in één transactie.

Voor het allergenenoverzicht valideert `AllergeenController` de filter en roept `Product::allergenenOverzicht` aan. Dit model voert op MySQL/MariaDB de procedure `jamin_overzicht_allergenen` met PDO uit en geeft maximaal vier resultaten per pagina terug.
