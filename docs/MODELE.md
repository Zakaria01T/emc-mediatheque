# Modèle de données — Phase 01

Les 12 entités Doctrine sont dans `src/Entity/`. Les montants de pénalité sont exprimés en centimes afin d'éviter les imprécisions flottantes.

```mermaid
erDiagram
    WORK ||--o{ EDITION : editions
    WORK ||--o{ CONTRIBUTION : contributions
    CONTRIBUTOR ||--o{ CONTRIBUTION : has
    EDITION ||--o{ COPY : copies
    LIBRARY ||--o{ COPY : holds
    SUBSCRIPTION ||--o{ USER : governs
    USER ||--o{ LOAN : borrows
    COPY ||--o{ LOAN : history
    WORK ||--o{ RESERVATION : queue
    USER ||--o{ RESERVATION : reserves
    LIBRARY ||--o{ RESERVATION : pickups
    LOAN ||--o{ PENALTY : fines
    COPY ||--o{ TRANSFER : transfers
```

Statuts conventionnels : copy (available, borrowed, reserved, transfer, lost, damaged), loan (active, returned, lost), reservation (waiting, ready, fulfilled, cancelled, expired), transfer (pending, completed), penalty (unpaid, paid, waived).

La migration `Version20261202140000` inclut les clés étrangères et index nécessaires. La migration complémentaire aligne les noms d'index et les types datetime sur les métadonnées Doctrine.
