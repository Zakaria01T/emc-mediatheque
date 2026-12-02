# Modèle de données (cible)

```mermaid
erDiagram
  WORK ||--o{ EDITION : has
  WORK ||--o{ CONTRIBUTION : has
  CONTRIBUTOR ||--o{ CONTRIBUTION : creates
  EDITION ||--o{ COPY : contains
  LIBRARY ||--o{ COPY : owns
  USER ||--o{ LOAN : borrows
  COPY ||--o{ LOAN : tracks
  WORK ||--o{ RESERVATION : requested
  USER ||--o{ RESERVATION : queues
  USER }o--|| SUBSCRIPTION : has
  LOAN ||--o{ PENALTY : incurs
  COPY ||--o{ TRANSFER : moves
  LIBRARY ||--o{ TRANSFER : participates
```

Les migrations et contraintes SQL seront livrées dans la phase 01. Le diagramme représente la cible, pas un schéma déjà créé.
