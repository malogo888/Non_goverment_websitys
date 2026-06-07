## ER Diagram (Mermaid) - Table Relationships with Connecting Lines

The diagram below shows **tables with connecting lines/arrows** that indicate foreign key relationships. An arrow pointing from Table A → Table B means "Table A has a foreign key referencing Table B's primary key."

```mermaid
erDiagram
    ORGANIZATION ||--o{ BENEFICIARY : "org_id"
    ORGANIZATION ||--o{ USER : "org_id"
    ORGANIZATION ||--o{ POVERTY_ASSESSMENT : "org_id"
    ORGANIZATION ||--o{ ASSISTANCE_PROVIDED : "org_id"
    ORGANIZATION ||--o{ BENEFICIARY_FOLLOW_UP : "org_id"

    USER ||--o{ BENEFICIARY : "created_by/updated_by"
    USER ||--o{ POVERTY_ASSESSMENT : "created_by/approved_by"
    USER ||--o{ ASSISTANCE_PROVIDED : "created_by"
    USER ||--o{ BENEFICIARY_FOLLOW_UP : "created_by"

    BENEFICIARY ||--o{ POVERTY_ASSESSMENT : "beneficiary_id"
    BENEFICIARY ||--o{ ASSISTANCE_PROVIDED : "beneficiary_id"
    BENEFICIARY ||--o{ FAMILY_MEMBER : "beneficiary_id"
    BENEFICIARY ||--o{ BENEFICIARY_FOLLOW_UP : "beneficiary_id"

    POVERTY_LEVEL ||--o{ POVERTY_ASSESSMENT : "poverty_level_id"
    ASSISTANCE_CATEGORY ||--o{ ASSISTANCE_PROVIDED : "category_id"
```

**Legend:**
- `||--o{` = One-to-Many relationship (parent table → many child table rows)
- Arrow points FROM child TO parent (the direction of the FK constraint)

---

## Visual Diagram with Mermaid Graph Format

Alternative view showing all connections as a directed graph:

```mermaid
graph TD
    ORG["🏢 ORGANIZATION<br/>(PK: id)"]
    USER["👤 USER<br/>(PK: id)"]
    BEN["👥 BENEFICIARY<br/>(PK: id)"]
    PA["📋 POVERTY_ASSESSMENT<br/>(PK: id)"]
    AP["💝 ASSISTANCE_PROVIDED<br/>(PK: id)"]
    FM["👨‍👩‍👧 FAMILY_MEMBER<br/>(PK: id)"]
    BFU["📞 BENEFICIARY_FOLLOW_UP<br/>(PK: id)"]
    PL["📊 POVERTY_LEVEL<br/>(PK: id)"]
    AC["🏷️ ASSISTANCE_CATEGORY<br/>(PK: id)"]

    %% Organization relationships
    ORG -->|org_id| BEN
    ORG -->|org_id| USER
    ORG -->|org_id| PA
    ORG -->|org_id| AP
    ORG -->|org_id| BFU

    %% User relationships (created_by, updated_by, approved_by)
    USER -->|created_by<br/>updated_by| BEN
    USER -->|created_by<br/>approved_by| PA
    USER -->|created_by| AP
    USER -->|created_by| BFU

    %% Beneficiary relationships
    BEN -->|beneficiary_id| PA
    BEN -->|beneficiary_id| AP
    BEN -->|beneficiary_id| FM
    BEN -->|beneficiary_id| BFU

    %% Reference table relationships
    PL -->|poverty_level_id| PA
    AC -->|category_id| AP

    %% Styling
    classDef parent fill:#e1f5ff,stroke:#01579b,stroke-width:3px
    classDef child fill:#fff3e0,stroke:#e65100,stroke-width:2px
    classDef reference fill:#f3e5f5,stroke:#4a148c,stroke-width:2px

    class ORG,USER,BEN parent
    class PA,AP,FM,BFU child
    class PL,AC reference
```

**How to read:**
- Arrow `A → B` = Table A has a foreign key that references Table B's primary key
- **Blue boxes** = Parent/Hub tables (Organization, User, Beneficiary)
- **Orange boxes** = Child tables (hold FK references)
- **Purple boxes** = Reference/Lookup tables (Poverty Level, Assistance Category)

---

## Text Format - Connection List

```
ORGANIZATION (parent)
  ├─ BENEFICIARY.organization_id → ORGANIZATION.id
  ├─ USER.organization_id → ORGANIZATION.id
  ├─ POVERTY_ASSESSMENT.organization_id → ORGANIZATION.id
  ├─ ASSISTANCE_PROVIDED.organization_id → ORGANIZATION.id
  └─ BENEFICIARY_FOLLOW_UP.organization_id → ORGANIZATION.id

USER (parent)
  ├─ BENEFICIARY.created_by → USER.id
  ├─ BENEFICIARY.updated_by → USER.id
  ├─ POVERTY_ASSESSMENT.created_by → USER.id
  ├─ POVERTY_ASSESSMENT.approved_by → USER.id
  ├─ ASSISTANCE_PROVIDED.created_by → USER.id
  └─ BENEFICIARY_FOLLOW_UP.created_by → USER.id

BENEFICIARY (parent)
  ├─ POVERTY_ASSESSMENT.beneficiary_id → BENEFICIARY.id
  ├─ ASSISTANCE_PROVIDED.beneficiary_id → BENEFICIARY.id
  ├─ FAMILY_MEMBER.beneficiary_id → BENEFICIARY.id
  └─ BENEFICIARY_FOLLOW_UP.beneficiary_id → BENEFICIARY.id

POVERTY_LEVEL (parent)
  └─ POVERTY_ASSESSMENT.poverty_level_id → POVERTY_LEVEL.id

ASSISTANCE_CATEGORY (parent)
  └─ ASSISTANCE_PROVIDED.category_id → ASSISTANCE_CATEGORY.id
```


