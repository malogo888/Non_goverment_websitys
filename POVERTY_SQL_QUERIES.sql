-- ============================================================================
-- NOG POVERTY MANAGEMENT SYSTEM - USEFUL SQL QUERIES
-- ============================================================================

-- ============================================================================
-- 1. DATA ANALYSIS QUERIES
-- ============================================================================

-- Get poverty statistics
SELECT 
    COUNT(*) as total_records,
    SUM(CASE WHEN poverty_level = 'extreme' THEN 1 ELSE 0 END) as extreme_count,
    SUM(CASE WHEN poverty_level = 'moderate' THEN 1 ELSE 0 END) as moderate_count,
    SUM(CASE WHEN poverty_level = 'mild' THEN 1 ELSE 0 END) as mild_count,
    AVG(monthly_income) as avg_income,
    SUM(family_size) as total_people_affected
FROM poverty;

-- Get poverty distribution by level
SELECT 
    poverty_level,
    COUNT(*) as count,
    ROUND((COUNT(*) * 100 / (SELECT COUNT(*) FROM poverty)), 2) as percentage,
    AVG(monthly_income) as avg_income,
    AVG(family_size) as avg_family_size
FROM poverty
GROUP BY poverty_level
ORDER BY 
    CASE 
        WHEN poverty_level = 'extreme' THEN 1
        WHEN poverty_level = 'moderate' THEN 2
        WHEN poverty_level = 'mild' THEN 3
    END;

-- Get assistance type statistics
SELECT 
    assistance_type,
    COUNT(*) as count,
    ROUND((COUNT(*) * 100 / (SELECT COUNT(*) FROM poverty)), 2) as percentage,
    AVG(monthly_income) as avg_income
FROM poverty
GROUP BY assistance_type
ORDER BY count DESC;

-- Get records by status
SELECT 
    status,
    COUNT(*) as count,
    ROUND((COUNT(*) * 100 / (SELECT COUNT(*) FROM poverty)), 2) as percentage
FROM poverty
GROUP BY status;

-- ============================================================================
-- 2. PRIORITY QUERIES
-- ============================================================================

-- Get extreme poverty cases (highest priority)
SELECT 
    id, name, email, phone, family_size, monthly_income,
    poverty_level, assistance_type, status
FROM poverty
WHERE poverty_level = 'extreme' AND status = 'active'
ORDER BY monthly_income ASC, family_size DESC;

-- Get records needing immediate food assistance
SELECT 
    id, name, email, phone, family_size, monthly_income,
    created_at
FROM poverty
WHERE assistance_type = 'food' 
    AND poverty_level IN ('extreme', 'moderate')
    AND status = 'active'
ORDER BY created_at ASC;

-- Get records by assistance type
SELECT 
    id, name, email, phone, assistance_type, poverty_level, monthly_income
FROM poverty
WHERE assistance_type = 'food'  -- Change to: medical, education, housing, financial, vocational
    AND status = 'active'
ORDER BY poverty_level ASC, monthly_income ASC;

-- ============================================================================
-- 3. INCOME ANALYSIS
-- ============================================================================

-- Income distribution analysis
SELECT 
    CASE 
        WHEN monthly_income < 50 THEN 'Under $50'
        WHEN monthly_income < 100 THEN '$50-$100'
        WHEN monthly_income < 150 THEN '$100-$150'
        WHEN monthly_income < 200 THEN '$150-$200'
        WHEN monthly_income < 300 THEN '$200-$300'
        ELSE 'Over $300'
    END as income_range,
    COUNT(*) as count,
    AVG(family_size) as avg_family_size,
    AVG(monthly_income) as avg_income
FROM poverty
GROUP BY income_range
ORDER BY monthly_income ASC;

-- Get lowest income records
SELECT 
    id, name, email, family_size, monthly_income, poverty_level
FROM poverty
ORDER BY monthly_income ASC
LIMIT 10;

-- Get records with large families
SELECT 
    id, name, email, family_size, monthly_income, poverty_level
FROM poverty
WHERE family_size >= 5
ORDER BY family_size DESC;

-- ============================================================================
-- 4. FAMILY ANALYSIS
-- ============================================================================

-- Family size analysis
SELECT 
    CASE 
        WHEN family_size = 1 THEN 'Single'
        WHEN family_size = 2 THEN 'Couple'
        WHEN family_size BETWEEN 3 AND 4 THEN 'Small Family (3-4)'
        WHEN family_size BETWEEN 5 AND 7 THEN 'Large Family (5-7)'
        ELSE 'Very Large Family (8+)'
    END as family_category,
    COUNT(*) as count,
    AVG(monthly_income) as avg_income,
    AVG(poverty_level = 'extreme') * 100 as extreme_percentage
FROM poverty
GROUP BY family_category
ORDER BY family_size ASC;

-- Get families with most members
SELECT 
    id, name, email, family_size, monthly_income, poverty_level
FROM poverty
WHERE family_size >= 6
ORDER BY family_size DESC;

-- ============================================================================
-- 5. TEMPORAL QUERIES
-- ============================================================================

-- Recent records (last 30 days)
SELECT 
    id, name, email, poverty_level, status,
    FROM_UNIXTIME(created_at) as created_date
FROM poverty
WHERE created_at >= UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 30 DAY))
ORDER BY created_at DESC;

-- Records by month
SELECT 
    MONTH(FROM_UNIXTIME(created_at)) as month,
    YEAR(FROM_UNIXTIME(created_at)) as year,
    COUNT(*) as count,
    AVG(monthly_income) as avg_income
FROM poverty
WHERE YEAR(FROM_UNIXTIME(created_at)) = YEAR(NOW())
GROUP BY MONTH(FROM_UNIXTIME(created_at))
ORDER BY month DESC;

-- Unprocessed records (oldest first)
SELECT 
    id, name, email, assistance_type, poverty_level,
    FROM_UNIXTIME(created_at) as created_date
FROM poverty
WHERE status = 'active'
ORDER BY created_at ASC;

-- ============================================================================
-- 6. DUPLICATE/DATA QUALITY CHECKS
-- ============================================================================

-- Find duplicate emails
SELECT 
    email, COUNT(*) as count
FROM poverty
GROUP BY email
HAVING count > 1
ORDER BY count DESC;

-- Find records with same name
SELECT 
    name, COUNT(*) as count, GROUP_CONCAT(id) as ids
FROM poverty
GROUP BY name
HAVING count > 1
ORDER BY count DESC;

-- Find incomplete records (no description)
SELECT 
    id, name, email, poverty_level,
    IF(description IS NULL OR description = '', 'No', 'Yes') as has_description
FROM poverty
WHERE description IS NULL OR description = ''
ORDER BY created_at DESC;

-- ============================================================================
-- 7. AUDIT QUERIES
-- ============================================================================

-- Who created most records
SELECT 
    created_by, COUNT(*) as records_created
FROM poverty
GROUP BY created_by
ORDER BY records_created DESC;

-- Recently updated records
SELECT 
    id, name, poverty_level, 
    FROM_UNIXTIME(updated_at) as last_updated
FROM poverty
ORDER BY updated_at DESC
LIMIT 20;

-- Records updated today
SELECT 
    id, name, status, 
    FROM_UNIXTIME(updated_at) as updated_date
FROM poverty
WHERE DATE(FROM_UNIXTIME(updated_at)) = CURDATE()
ORDER BY updated_at DESC;

-- ============================================================================
-- 8. MANAGEMENT QUERIES
-- ============================================================================

-- Summary dashboard
SELECT 
    'Total Records' as metric, COUNT(*) as value FROM poverty
UNION ALL
SELECT 'Active Records', COUNT(*) FROM poverty WHERE status = 'active'
UNION ALL
SELECT 'Processed Records', COUNT(*) FROM poverty WHERE status = 'processed'
UNION ALL
SELECT 'Extreme Poverty', COUNT(*) FROM poverty WHERE poverty_level = 'extreme'
UNION ALL
SELECT 'Total People Affected', SUM(family_size) FROM poverty
UNION ALL
SELECT 'Average Monthly Income', ROUND(AVG(monthly_income), 2) FROM poverty;

-- Get processing status
SELECT 
    status,
    COUNT(*) as count,
    AVG(monthly_income) as avg_income,
    AVG(family_size) as avg_family_size,
    COUNT(DISTINCT YEAR(FROM_UNIXTIME(created_at))) as years_spanning
FROM poverty
GROUP BY status;

-- ============================================================================
-- 9. UPDATE/MAINTENANCE QUERIES
-- ============================================================================

-- Mark records as inactive (for archive)
UPDATE poverty 
SET status = 'inactive'
WHERE 
    created_at < UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 1 YEAR))
    AND status = 'active';

-- Recalculate poverty levels (if logic changes)
-- First, back up current data
CREATE TABLE poverty_backup LIKE poverty;
INSERT INTO poverty_backup SELECT * FROM poverty;

-- Then update based on new criteria
UPDATE poverty 
SET poverty_level = CASE 
    WHEN monthly_income < (family_size * 1.90 * 30 * 0.5) THEN 'extreme'
    WHEN monthly_income < (family_size * 1.90 * 30) THEN 'moderate'
    ELSE 'mild'
END
WHERE 1=1;

-- ============================================================================
-- 10. REPORTING QUERIES
-- ============================================================================

-- Monthly report
SELECT 
    MONTHNAME(FROM_UNIXTIME(created_at)) as month,
    COUNT(*) as new_records,
    SUM(CASE WHEN poverty_level = 'extreme' THEN 1 ELSE 0 END) as extreme,
    SUM(CASE WHEN poverty_level = 'moderate' THEN 1 ELSE 0 END) as moderate,
    SUM(CASE WHEN poverty_level = 'mild' THEN 1 ELSE 0 END) as mild,
    AVG(monthly_income) as avg_income,
    SUM(family_size) as total_people
FROM poverty
WHERE YEAR(FROM_UNIXTIME(created_at)) = YEAR(NOW())
GROUP BY MONTH(FROM_UNIXTIME(created_at))
ORDER BY MONTH(FROM_UNIXTIME(created_at));

-- Assistance needs report
SELECT 
    assistance_type,
    COUNT(*) as count,
    SUM(family_size) as people_needing_help,
    ROUND(AVG(monthly_income), 2) as avg_income,
    SUM(CASE WHEN poverty_level = 'extreme' THEN 1 ELSE 0 END) as extreme,
    SUM(CASE WHEN poverty_level = 'moderate' THEN 1 ELSE 0 END) as moderate
FROM poverty
WHERE status = 'active'
GROUP BY assistance_type
ORDER BY count DESC;

-- ============================================================================
-- NOTES
-- ============================================================================
-- Replace table/column names as needed
-- All timestamps are stored as UNIX timestamps (use FROM_UNIXTIME to convert)
-- Remember to back up database before running UPDATE/DELETE queries
-- ============================================================================
