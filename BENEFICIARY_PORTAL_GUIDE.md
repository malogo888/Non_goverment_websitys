# Beneficiary Login Portal - Complete Guide

## Overview

The beneficiary login portal is a dedicated user interface that allows beneficiaries to:
- ✅ Login securely with email and password
- ✅ View their dashboard with key statistics
- ✅ Track their applications and assessments
- ✅ Monitor assistance they've received
- ✅ View follow-up interactions from NGO staff
- ✅ Check their poverty assessment status

## Quick Start

### 1. Create a Beneficiary Account

Visit the account creation form:
```
http://localhost/Non_goverment_websity/frontend/web/create-beneficiary.php
```

**Form Fields:**
- First Name (required)
- Last Name (required)
- Email Address (required, unique)
- Phone Number (optional)
- Address (optional)
- Family Size (default: 1)
- Password (required, minimum 6 characters)
- Confirm Password (required)

**Example Test Account:**
```
First Name: John
Last Name: Doe
Email: john.doe@example.com
Password: password123
Family Size: 4
```

### 2. Login to Portal

Navigate to:
```
http://localhost/Non_goverment_websity/frontend/web/index.php?r=site/beneficiary-login
```

**Or from the homepage:**
1. Visit: `http://localhost/Non_goverment_websity/frontend/web/`
2. Click "Login" in the navigation (top right)
3. Or use the Programs/Apply navigation

**Login Credentials:**
- Use the email and password you created above
- Check "Remember me" to stay logged in for 30 days

## Portal Features

### Dashboard (`?r=site/beneficiary-dashboard`)

**Statistics Cards:**
- 📋 Assessments: Total number of poverty assessments
- ✅ Active Assistance: Currently active assistance programs
- ⏳ Pending Requests: Pending assistance requests
- 💰 Total Assistance: Total value of assistance received

**Poverty Status Card:**
- Shows current poverty level with color coding
- Displays last assessment date
- Includes level description and recommendations

**Active Assistance Section:**
- Shows current active assistance
- Displays amount, delivery method, and provision date
- Links to full assistance history

**Recent Follow-ups Section:**
- Timeline of recent interactions
- Shows follow-up type (call, visit, meeting, email)
- Displays notes and contact information
- Links to all follow-ups

### Applications (`?r=site/beneficiary-applications`)

**View All Assessments:**
- Shows poverty assessment applications
- Status badges: Pending, Approved, Completed, Rejected
- Financial information:
  - Monthly income
  - Annual income
  - Poverty level with color coding
- Living conditions:
  - Housing condition
  - Food security status
  - Healthcare access
- Assessment notes from evaluator
- Next reassessment date

### Assistance History (`?r=site/beneficiary-assistance`)

**Summary Statistics:**
- Total assistance value received
- Active assistance count
- Pending requests count
- Completed assistance count

**Detailed Table:**
- Category (food, medical, education, housing, etc.)
- Amount received
- Delivery method (cash, voucher, goods, service)
- Provision date
- Current status

### Follow-ups & Interactions (`?r=site/beneficiary-followups`)

**Timeline View:**
- All interactions in chronological order
- Follow-up type icons
- Status indicators (Completed, Pending, Planned, Cancelled)
- Priority level (High, Medium, Low)
- Contact method used
- Staff notes and observations
- Assigned staff member name

## User Flows

### First Time Login Flow
1. Create account at `create-beneficiary.php`
2. Login at `?r=site/beneficiary-login`
3. View dashboard to understand status
4. Check applications for assessment history
5. Review received assistance in history
6. Monitor follow-ups for staff interactions

### Apply for Assistance Flow
1. From dashboard, click "Apply for Assistance" (if no assessments)
2. Go to Programs: `?r=site/programs`
3. Click "Apply for This Program" on desired category
4. Complete application form with:
   - Personal information
   - Family information
   - Financial details
   - Assistance type needed
   - Situation description
5. Submit and receive confirmation number

### Check Status Flow
1. Login to dashboard
2. Check statistics for quick overview
3. View poverty status card for current level
4. Go to Applications for detailed assessment info
5. Check Assistance History for received help
6. Review Follow-ups for recent staff contact

## Navigation

**Main Portal Links:**
- Dashboard: `?r=site/beneficiary-dashboard`
- Applications: `?r=site/beneficiary-applications`
- Assistance: `?r=site/beneficiary-assistance`
- Follow-ups: `?r=site/beneficiary-followups`
- Logout: `?r=site/beneficiary-logout`

**Frontend Links:**
- Home: `?r=site/index`
- Programs: `?r=site/programs`
- Apply: `?r=site/apply`
- About: `?r=site/about`
- Contact: `?r=site/contact`

## Database Schema

### Beneficiary Table
```sql
-- Core beneficiary information
id (PK)
first_name VARCHAR(255)
last_name VARCHAR(255)
middle_name VARCHAR(255)
email VARCHAR(255) UNIQUE
phone VARCHAR(255)
address TEXT
family_size INT
date_of_birth DATE
gender ENUM (male, female, other)
marital_status ENUM (single, married, divorced, widowed, other)
education_level ENUM (none, primary, secondary, tertiary)
occupation VARCHAR(255)
status ENUM (active, inactive, archived)
organization_id FK -> Organization
registration_date DATETIME

-- Authentication fields
password_hash VARCHAR(255) NULL
access_token VARCHAR(100) UNIQUE NULL
last_login DATETIME NULL

-- Audit fields
created_by FK -> User
updated_by FK -> User
created_at TIMESTAMP
updated_at TIMESTAMP
```

### Relationships
```
Beneficiary 1 ──→ Many PovertyAssessment (CASCADE DELETE)
Beneficiary 1 ──→ Many AssistanceProvided (CASCADE DELETE)
Beneficiary 1 ──→ Many BeneficiaryFollowUp (CASCADE DELETE)
Beneficiary 1 ──→ Many FamilyMember (CASCADE DELETE)
Beneficiary M ──→ 1 Organization (SET NULL)
```

## Security Features

### Authentication
- ✅ Password hashing with bcrypt (Yii's security component)
- ✅ Session management with secure cookies
- ✅ Access token generation for persistent login
- ✅ CSRF token protection on all forms
- ✅ Remember me functionality (30-day tokens)

### Access Control
- ✅ Guest users redirected to login
- ✅ Beneficiary data isolation per user
- ✅ Only own data visible (no data leakage)
- ✅ Last login tracking
- ✅ Unique email per beneficiary

### Data Protection
- ✅ Timestamps for audit trail
- ✅ Created/Updated by user tracking
- ✅ Soft delete support via status field
- ✅ Foreign key constraints (CASCADE/SET NULL)
- ✅ Data validation on all inputs

## Troubleshooting

### Cannot Login
**Problem:** Email/Password incorrect
- ✓ Verify email and password match account creation
- ✓ Check email for typos
- ✓ Password is case-sensitive
- ✓ Create new account if forgotten

**Problem:** "Access Denied"
- ✓ Ensure account status is "active"
- ✓ Check if account was deactivated by admin

### Cannot See Applications
**Problem:** No applications showing
- ✓ Account may be new with no assessments
- ✓ Admin may need to create assessment first
- ✓ Refresh page or logout/login again

### Password Reset
**Current:** No self-service password reset
- Contact NGO staff for password reset
- Admin can update password in backend

### Session Timeout
- Sessions expire after inactivity
- Check "Remember me" for 30-day persistence
- Re-login after session expires

## Admin Tasks

### Viewing Beneficiary Data (Backend)

Access backend: `http://localhost/Non_goverment_websity/backend/web/`

**Available Models:**
- Beneficiary: View/Edit/Create beneficiary records
- PovertyAssessment: Create assessments for beneficiaries
- AssistanceProvided: Record assistance given
- BeneficiaryFollowUp: Log interactions and follow-ups
- FamilyMember: Manage household members

### Creating Assessments

1. Go to Backend Dashboard
2. Navigate to Poverty → Poverty Assessment
3. Click "Create Assessment"
4. Select beneficiary
5. Fill in financial information
6. Assess poverty level
7. Add assessor notes
8. Set reassessment date
9. Save

### Recording Assistance

1. Go to Backend Dashboard
2. Navigate to Poverty → Assistance Provided
3. Click "Create Record"
4. Select beneficiary
5. Choose assistance category
6. Enter amount and delivery method
7. Set provision date
8. Save

### Creating Follow-ups

1. Go to Backend Dashboard
2. Navigate to Poverty → Beneficiary Follow-up
3. Click "Create Record"
4. Select beneficiary
5. Choose follow-up type (call, visit, meeting, email)
6. Set follow-up date
7. Add interaction notes
8. Save

## Performance Considerations

### Database Indexes
- `beneficiary.email` - Unique index for fast login
- `beneficiary.access_token` - Unique index for token lookup
- `poverty_assessment.beneficiary_id` - FK index
- `assistance_provided.beneficiary_id` - FK index
- `beneficiary_follow_up.beneficiary_id` - FK index

### Query Optimization
- Latest assessment fetched with SORT_DESC limit 1
- Statistics use SUM() aggregation for totals
- Pagination on list views (20 per page default)
- Eager loading to prevent N+1 queries

### Caching
- Bootstrap page for initial load
- Consider caching reference tables (PovertyLevel, AssistanceCategory)
- Cache beneficiary statistics for dashboard

## Future Enhancements

**Planned Features:**
- [ ] Password reset via email
- [ ] Two-factor authentication
- [ ] Document upload for applications
- [ ] Application status email notifications
- [ ] Mobile app or PWA version
- [ ] Multi-language support
- [ ] Accessibility improvements (WCAG 2.1)
- [ ] Export assistance records as PDF
- [ ] Family member portal for dependents
- [ ] Beneficiary feedback/survey form

## Configuration

### Frontend Config (`frontend/config/main.php`)

Beneficiary identity class:
```php
'user' => [
    'identityClass' => 'frontend\models\Beneficiary',
    'enableAutoLogin' => true,
    'identityCookie' => ['name' => '_identity-frontend', 'httpOnly' => true],
    'loginUrl' => ['site/beneficiary-login'],
],
```

### Session Settings

```php
'session' => [
    'name' => 'advanced-frontend',
],
```

## Support & Contact

**For NGO Staff:**
- Create test accounts: `frontend/web/create-beneficiary.php`
- Manage beneficiary data in backend
- View reports and statistics

**For Beneficiaries:**
- Email support or visit office
- Call hotline for assistance
- Visit programs page for information

---

**Version:** 1.0.0
**Last Updated:** May 26, 2026
**Status:** Production Ready
