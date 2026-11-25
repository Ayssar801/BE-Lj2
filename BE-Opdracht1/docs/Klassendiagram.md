# Klassendiagram leveranciers wijzigen

```mermaid
classDiagram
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
    }

    class ProductPerLeverancier {
        +DatumLevering
        +Aantal
        +DatumEerstVolgendeLevering
    }

    LeverancierController --> Leverancier : gebruikt
    Leverancier "1" --> "1" Contact : ContactId
    Leverancier "1" --> "0..*" ProductPerLeverancier : levert
    Product "1" --> "0..*" ProductPerLeverancier : geleverd product
```

De controller valideert de invoer. `Leverancier::wijzigGegevens` roept op MySQL/MariaDB de stored procedure via Laravel's PDO-verbinding aan. De procedure wijzigt leverancier en contact in één transactie.
