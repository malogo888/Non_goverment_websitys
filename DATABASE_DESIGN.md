# 🗄️ Complete NGO Poverty Database Design & Relationships

## Database Schema Overview

```
┌─────────────────────────────────────────────────────────────────┐
│                    COMPLETE ER DIAGRAM                          │
└─────────────────────────────────────────────────────────────────┘

                        ┌──────────────────┐
                        │   Organization   │
                        │   (NGO/Dept)     │
                        └────────┬─────────┘
                                 │
                    ┌────────────┼────────────┐
                    │            │            │
                    ▼            ▼            ▼
           ┌──────────────┐  ┌────────┐  ┌─────────┐
           │ Beneficiary  │  │ Users  │  │ Poverty │
           │   (People)   │  │        │  │ Levels  │
           └──────┬───────┘  └────────┘  └─────────┘
                  │
        ┌─────────┼──────────────┐
        │         │              │
        ▼         ▼              ▼
    ┌─────────┐ ┌──────────────┐ ┌────────────────┐
    │  Family │ │   Poverty    │ │  Assistance    │
    │ Members │ │ Assessments  │ │   Provided     │
    └─────────┘ └──────┬───────┘ └────────┬───────┘
                       │                  │
                       ▼                  ▼
                  ┌─────────────┐  ┌──────────────────┐
                  │ Poverty     │  │ Assistance       │
                  │ Levels      │  │ Categories       │
                  └─────────────┘  └──────────────────┘
                       
         ┌──────────────────────┐
         │ Beneficiary Follow-up│
         │ (Tracking & Notes)   │
         └──────────────────────┘
```

---

## � Primary Key → Foreign Key Reference Map

**How to read:** `Parent Table (PK)` → `Child Table (FK column)` — Description

### Organization (PK: id)
- → `beneficiary.organization_id`
- → `user.organization_id`
- → `poverty_assessment.organization_id`
- → `assistance_provided.organization_id`
- → `beneficiary_follow_up.organization_id`

### User (PK: id)
- → `beneficiary.created_by`
- → `beneficiary.updated_by`
- → `poverty_assessment.created_by`
- → `poverty_assessment.approved_by`
- → `assistance_provided.created_by`
- → `beneficiary_follow_up.created_by`

### Beneficiary (PK: id)
- → `poverty_assessment.beneficiary_id`
- → `assistance_provided.beneficiary_id`
- → `family_member.beneficiary_id`
- → `beneficiary_follow_up.beneficiary_id`

### Poverty Level (PK: id)
- → `poverty_assessment.poverty_level_id`

### Assistance Category (PK: id)
- → `assistance_provided.assistance_category_id`

---

## �📊 Table Relationships (Foreign Keys)

### 1. **Organization** ← Core Hub
   - **Has Many**: Beneficiaries
   - **Has Many**: Users
   - **Has Many**: Poverty Assessments
   - **Has Many**: Assistance Provided
   - **Has Many**: Beneficiary Follow-ups

### 2. **Beneficiary** ← Central Entity
   **Relationships:**
   - `organization_id` → Organization (Many-to-One)
   - `created_by` → User (Many-to-One)
   - `updated_by` → User (Many-to-One)
   
   **Has Many:**
   - Poverty Assessments
   - Assistance Provided
   - Family Members
   - Follow-ups

### 3. **Poverty Assessment** ← Evaluation Records
   **Relationships:**
   - `beneficiary_id` → Beneficiary (Many-to-One, REQUIRED)
   - `poverty_level_id` → Poverty Level (Many-to-One)
   - `organization_id` → Organization (Many-to-One)
   - `created_by` → User (Many-to-One)
   - `approved_by` → User (Many-to-One)

### 4. **Assistance Provided** ← Aid Records
   **Relationships:**
   - `beneficiary_id` → Beneficiary (Many-to-One, REQUIRED)
   - `assistance_category_id` → Assistance Category (Many-to-One, REQUIRED)
   - `organization_id` → Organization (Many-to-One)
   - `created_by` → User (Many-to-One)

### 5. **Family Member** ← Household Info
   **Relationships:**
   - `beneficiary_id` → Beneficiary (Many-to-One, REQUIRED)
   - Cascades on delete (if beneficiary deleted, family members deleted too)

### 6. **Beneficiary Follow-up** ← Tracking Records
   **Relationships:**
   - `beneficiary_id` → Beneficiary (Many-to-One, REQUIRED)
   - `organization_id` → Organization (Many-to-One)
   - `created_by` → User (Many-to-One)

### 7. **Poverty Level** ← Reference Data
   - **Has Many**: Poverty Assessments

### 8. **Assistance Category** ← Reference Data
   - **Has Many**: Assistance Provided

### 9. **User** ← Staff/Admin
   - `organization_id` → Organization (Many-to-One)
   - Can create multiple beneficiaries, assessments, assistance records

---

## 🧩 Full Table Relationship Matrix

| Table | Foreign Key | References | Cardinality | Notes |
|---|---|---|---|---|
| beneficiary | organization_id | organization.id | Many → One | Each beneficiary belongs to one organization |
| beneficiary | created_by | user.id | Many → One | The staff user who created the record |
| beneficiary | updated_by | user.id | Many → One | The staff user who last updated the record |
| poverty_assessment | beneficiary_id | beneficiary.id | Many → One | Each assessment belongs to one beneficiary |
| poverty_assessment | poverty_level_id | poverty_level.id | Many → One | Classification of the assessment |
| poverty_assessment | organization_id | organization.id | Many → One | Organization that owns the assessment |
| poverty_assessment | created_by | user.id | Many → One | Staff who created the assessment |
| poverty_assessment | approved_by | user.id | Many → One | Staff who approved the assessment |
| assistance_provided | beneficiary_id | beneficiary.id | Many → One | Assistance given to one beneficiary |
| assistance_provided | assistance_category_id | assistance_category.id | Many → One | Category of aid delivered |
| assistance_provided | organization_id | organization.id | Many → One | Organization responsible for the aid |
| assistance_provided | created_by | user.id | Many → One | Staff record creator |
| family_member | beneficiary_id | beneficiary.id | Many → One | Family member belongs to one beneficiary |
| beneficiary_follow_up | beneficiary_id | beneficiary.id | Many → One | Follow-up record belongs to one beneficiary |
| beneficiary_follow_up | organization_id | organization.id | Many → One | Organization that manages the follow-up |
| beneficiary_follow_up | created_by | user.id | Many → One | Staff who created the follow-up |
| poverty_level | id | — | One → Many | Poverty level referenced by assessments |
| assistance_category | id | — | One → Many | Assistance category referenced by aid records |
| organization | id | — | One → Many | Organization is the root entity for related records |
| user | organization_id | organization.id | Many → One | Each user belongs to one organization |

---

## 🔗 Model Relationships in Yii2

### Beneficiary Model Example
```php
// Get all assessments for a beneficiary
$beneficiary = Beneficiary::findOne(1);
$assessments = $beneficiary->assessments; // Gets all assessments

// Get latest assessment
$latestAssessment = $beneficiary->latestAssessment;

// Get all assistance provided
$assistance = $beneficiary->assistanceProvided;

// Get all family members
$family = $beneficiary->familyMembers;

// Get all follow-ups
$followUps = $beneficiary->followUps;

// Get creator info
$creator = $beneficiary->createdByUser;

// Get organization
$org = $beneficiary->organization;
```

### PovertyAssessment Model Example
```php
$assessment = PovertyAssessment::findOne(1);

// Get associated beneficiary
$beneficiary = $assessment->beneficiary;

// Get poverty level details
$level = $assessment->povertyLevel;

// Get organization
$org = $assessment->organization;

// Get who created/approved
$createdBy = $assessment->createdByUser;
$approvedBy = $assessment->approvedByUser;
```

### Query Examples with Relationships
```php
// Get all active beneficiaries with their latest assessment
$beneficiaries = Beneficiary::find()
    ->where(['status' => 'active'])
    ->with('latestAssessment', 'organization')
    ->all();

// Get beneficiaries in extreme poverty with all assistance
$extreme = Beneficiary::find()
    ->joinWith('assessments')
    ->where(['poverty_assessment.poverty_level_id' => 1]) // Assuming ID 1 is extreme
    ->with('assistanceProvided.assistanceCategory')
    ->all();

// Get all assistance provided in a category with beneficiary info
$foodAssistance = AssistanceProvided::find()
    ->joinWith('assistanceCategory')
    ->where(['assistance_category.name' => 'Food'])
    ->with('beneficiary')
    ->all();

// Get beneficiaries needing follow-up
$needFollowUp = Beneficiary::find()
    ->joinWith('followUps')
    ->where(['beneficiary_follow_up.status' => 'pending'])
    ->all();
```

---

## 🚀 Setup Instructions

### Step 1: Run Migrations
```bash
php yii migrate
```

This will create all 9 tables with proper relationships and indexes.

### Step 2: Insert Reference Data
```php
// Insert poverty levels
$extreme = new PovertyLevel();
$extreme->name = 'Extreme Poverty';
$extreme->code = 'EXTREME';
$extreme->min_income_threshold = 0;
$extreme->max_income_threshold = 57;
$extreme->priority_level = 1;
$extreme->color = '#dc3545';
$extreme->save();

// Insert assistance categories
$food = new AssistanceCategory();
$food->name = 'Food Assistance';
$food->icon = 'fa-utensils';
$food->color = '#28a745';
$food->save();
```

### Step 3: Use Models Together
```php
// Create a beneficiary with full information
$beneficiary = new Beneficiary();
$beneficiary->first_name = 'John';
$beneficiary->last_name = 'Doe';
$beneficiary->email = 'john@example.com';
$beneficiary->organization_id = 1;
$beneficiary->created_by = Yii::$app->user->id;
$beneficiary->save();

// Add family members
$member = new FamilyMember();
$member->beneficiary_id = $beneficiary->id;
$member->first_name = 'Jane';
$member->last_name = 'Doe';
$member->relationship = 'Spouse';
$member->save();

// Create assessment
$assessment = new PovertyAssessment();
$assessment->beneficiary_id = $beneficiary->id;
$assessment->organization_id = 1;
$assessment->monthly_income = 150;
$assessment->poverty_level_id = 1; // Extreme
$assessment->assessment_date = date('Y-m-d');
$assessment->created_by = Yii::$app->user->id;
$assessment->save();

// Provide assistance
$assistance = new AssistanceProvided();
$assistance->beneficiary_id = $beneficiary->id;
$assistance->assistance_category_id = 1;
$assistance->amount = 100;
$assistance->provision_date = date('Y-m-d');
$assistance->status = 'delivered';
$assistance->created_by = Yii::$app->user->id;
$assistance->save();
```

---

## 📈 Advanced Queries

### Get Organization Statistics
```php
$org = Organization::findOne(1);
$totalBeneficiaries = count($org->beneficiaries);
$totalAssistance = AssistanceProvided::find()
    ->where(['organization_id' => $org->id])
    ->sum('amount');
```

### Get Beneficiary Complete Profile
```php
$profile = [
    'beneficiary' => Beneficiary::findOne(1),
    'assessment' => PovertyAssessment::find()
        ->where(['beneficiary_id' => 1])
        ->orderBy(['assessment_date' => SORT_DESC])
        ->one(),
    'family' => FamilyMember::find()
        ->where(['beneficiary_id' => 1])
        ->all(),
    'assistance' => AssistanceProvided::find()
        ->where(['beneficiary_id' => 1])
        ->orderBy(['provision_date' => SORT_DESC])
        ->all(),
    'followUps' => BeneficiaryFollowUp::find()
        ->where(['beneficiary_id' => 1])
        ->all(),
];
```

### Get Assistance Report by Category
```php
$report = AssistanceProvided::find()
    ->select([
        'category' => 'assistance_category.name',
        'count' => 'COUNT(*)',
        'total_amount' => 'SUM(assistance_provided.amount)',
        'avg_amount' => 'AVG(assistance_provided.amount)',
    ])
    ->joinWith('assistanceCategory')
    ->groupBy('assistance_category_id')
    ->asArray()
    ->all();
```

---

## � Visual Arrows: Primary Key → Foreign Key Connections

**All Foreign Key Relationships with Direction of Connection:**

```
┌────────────────────────────────────────────────────────────────────────┐
│                    COMPLETE RELATIONSHIP TREE                          │
│              (Lines show PK → FK connections)                          │
└────────────────────────────────────────────────────────────────────────┘

ROOT TABLES (No parent):
│
├─ 🏢 ORGANIZATION (PK: id)
│  ├──────┬─────────────────────┬──────────────┬────────────────┐
│  │      │                     │              │                │
│  ▼      ▼                     ▼              ▼                ▼
│  
│  ┌─────────────────┐    ┌──────────────────┐   ┌──────────────────┐
│  │   BENEFICIARY   │    │      USER        │   │  POVERTY_ASSESS  │
│  │  .org_id → 🏢   │    │   .org_id → 🏢   │   │   .org_id → 🏢   │
│  └─────────────────┘    └──────────────────┘   └──────────────────┘
│  │                                              │
│  │                                              ├─ .created_by → USER
│  │                                              └─ .approved_by → USER
│  │
│  ├──────────────┬─────────────────┬──────────────┐
│  │              │                 │              │
│  ▼              ▼                 ▼              ▼
│
│  ┌──────────────┐  ┌────────────────┐  ┌──────────────┐  ┌─────────────┐
│  │ FAMILY_MBRS  │  │ ASSIT_PROVIDED │  │ FOLLOW_UP    │  │   USER      │
│  │.ben_id → 👥  │  │ .ben_id → 👥   │  │ .ben_id → 👥 │  │.created_by→👤
│  └──────────────┘  │ .org_id → 🏢   │  │ .org_id → 🏢 │  │.updated_by→👤
│                    │.created_by→👤  │  │.created_by→👤  │  └─────────────┘
│                    │ .cat_id → 🏷️   │  └──────────────┘
│                    └────────────────┘
│
├─ 📊 POVERTY_LEVEL (PK: id)
│  │
│  └─────────────────────────┐
│                            ▼
│                  ┌──────────────────┐
│                  │ POVERTY_ASSESS   │
│                  │ .level_id → 📊   │
│                  └──────────────────┘
│
└─ 🏷️ ASSISTANCE_CATEGORY (PK: id)
   │
   └─────────────────────────┐
                             ▼
                   ┌──────────────────┐
                   │ ASSIT_PROVIDED   │
                   │ .cat_id → 🏷️    │
                   └──────────────────┘


═══════════════════════════════════════════════════════════════════════════

SUMMARY: ALL PRIMARY KEY → FOREIGN KEY ARROWS

🏢 ORGANIZATION.id (5 arrows pointing down ↓):
   ├─→ beneficiary.organization_id
   ├─→ user.organization_id
   ├─→ poverty_assessment.organization_id
   ├─→ assistance_provided.organization_id
   └─→ beneficiary_follow_up.organization_id

👥 BENEFICIARY.id (4 arrows pointing down ↓):
   ├─→ poverty_assessment.beneficiary_id
   ├─→ assistance_provided.beneficiary_id
   ├─→ family_member.beneficiary_id
   └─→ beneficiary_follow_up.beneficiary_id

👤 USER.id (6 arrows pointing down ↓):
   ├─→ beneficiary.created_by
   ├─→ beneficiary.updated_by
   ├─→ poverty_assessment.created_by
   ├─→ poverty_assessment.approved_by
   ├─→ assistance_provided.created_by
   └─→ beneficiary_follow_up.created_by

📊 POVERTY_LEVEL.id (1 arrow pointing down ↓):
   └─→ poverty_assessment.poverty_level_id

🏷️ ASSISTANCE_CATEGORY.id (1 arrow pointing down ↓):
   └─→ assistance_provided.assistance_category_id
```

### Connection Summary

| Parent Table | Total Arrows ↓ | Direct Children |
|---|---|---|
| 🏢 Organization | **5** | beneficiary, user, poverty_assessment, assistance_provided, beneficiary_follow_up |
| 👥 Beneficiary | **4** | poverty_assessment, assistance_provided, family_member, beneficiary_follow_up |
| 👤 User | **6** | beneficiary(2), poverty_assessment(2), assistance_provided, beneficiary_follow_up |
| 📊 PovertyLevel | **1** | poverty_assessment |
| 🏷️ AssistanceCategory | **1** | assistance_provided |
| **TOTAL** | **17 FK Relationships** | — |

---

## �🗝️ Key Features

✅ **Full Relational Design** - All tables properly linked
✅ **Data Integrity** - Foreign keys ensure valid relationships
✅ **Cascading Operations** - Delete beneficiary = delete dependent records
✅ **Audit Tracking** - Who created/updated records
✅ **Reference Tables** - Standardized dropdowns (Poverty Levels, Categories)
✅ **Flexible Queries** - Use with() and joinWith() for eager loading
✅ **Complete History** - Track assessments, assistance, follow-ups over time

---

## 📋 Migration Order (Automatic)

1. Organization
2. Assistance Category
3. Poverty Level
4. Beneficiary
5. Poverty Assessment
6. Assistance Provided
7. Beneficiary Follow-up
8. Family Member
9. User (Updated)

---

## 🔐 Data Cascading Rules

| Action | Cascade | Effect |
|--------|---------|--------|
| Delete Organization | NO | Only if no beneficiaries/users |
| Delete Beneficiary | YES | Deletes assessments, assistance, family, follow-ups |
| Delete Assessment | NO | Only if no references |
| Delete Assistance | NO | Only if no references |
| Delete Follow-up | NO | Only if no references |

---

All tables are ready! Run `php yii migrate` to create them. 🎉
