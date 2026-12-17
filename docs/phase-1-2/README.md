# Chingu Chikin · Requirements and database design

Review draft for Phases 1 and 2. Chingu Chikin is a pickup-only Korean-inspired fried chicken restaurant on España Boulevard, Sampaloc, Manila. Its tagline is “Every Chikin, Better with Chingu!” Prices are in Philippine pesos and store operations use Asia/Manila time.

| Deliverable | Document |
|---|---|
| System requirements, module breakdown, role permissions and acceptance criteria | [System requirements](requirements.md) |
| Online and POS workflows, order and payment states, stock handling and business decisions | [Business workflows](workflows.md) |
| Proposed architecture, constraints and complete data dictionary | [Database design](database.md) |
| Entity relationships and cardinalities | [ERD](erd.md) |
| Proposed folder structure and sequenced implementation and verification plan | [Implementation plan](implementation.md) |

The approval covers the requirements and proposed logical database design. The [open decisions](workflows.md#decisions-for-approval) include how pickup capacity works, when a paid order is refunded, and how expiring stock is allocated. Phase 3 begins after approval. The SQL schema, migrations and seed records will follow the approved design.
