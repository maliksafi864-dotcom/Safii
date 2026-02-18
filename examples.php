<?php

 $conn = new mysqli('localhost', 'root', '', 'db_rujiiin');

 if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$type = $_GET['type'] ?? 'string';
$func = $_GET['func'] ?? 'concat';

$examples = [
    'string' => [
        'concat' => [
            'name' => 'CONCAT',
            'description' => 'The CONCAT function concatenates two or more strings into one string.',
            'sql' => "SELECT CONCAT(name, ' (', department, ')') AS employee_info FROM employees LIMIT 5",
            'sql2' => "SELECT CONCAT('Email: ', email, ', Phone: ', phone) AS contact_info FROM employees LIMIT 5",
            'notes' => 'Use CONCAT_WS() to add a separator between strings.'
        ],
        'upper' => [
            'name' => 'UPPER/LOWER',
            'description' => 'The UPPER function converts a string to uppercase. The LOWER function converts a string to lowercase.',
            'sql' => "SELECT name, UPPER(name) AS upper_name, LOWER(department) AS lower_dept FROM employees LIMIT 5",
            'sql2' => "SELECT email, UPPER(email) AS email_upper FROM employees LIMIT 5",
            'notes' => 'UCASE() and LCASE() are aliases for UPPER() and LOWER().'
        ],
        'substring' => [
            'name' => 'SUBSTRING',
            'description' => 'The SUBSTRING function extracts a substring from a string (starting at any position).',
            'sql' => "SELECT email, SUBSTRING(email, 1, 5) AS first_5, SUBSTRING(email, POSITION('@' IN email) + 1) AS domain FROM employees LIMIT 5",
            'sql2' => "SELECT phone, SUBSTRING(phone, 1, 3) AS area_code FROM employees LIMIT 5",
            'notes' => 'You can use SUBSTR() as an alias for SUBSTRING().'
        ],
        'length' => [
            'name' => 'LENGTH',
            'description' => 'The LENGTH function returns the length of a string (in bytes). CHAR_LENGTH() returns the number of characters.',
            'sql' => "SELECT name, LENGTH(name) AS name_length FROM employees LIMIT 5",
            'sql2' => "SELECT email, CHAR_LENGTH(email) AS char_count FROM employees LIMIT 5",
            'notes' => 'For multi-byte characters, use CHAR_LENGTH() instead of LENGTH().'
        ],
        'replace' => [
            'name' => 'REPLACE',
            'description' => 'The REPLACE function replaces all occurrences of a substring within a string.',
            'sql' => "SELECT email, REPLACE(email, '@example.com', '@company.com') AS new_email FROM employees LIMIT 5",
            'sql2' => "SELECT phone, REPLACE(phone, '-', '') AS phone_no_dash FROM employees LIMIT 5",
            'notes' => 'REPLACE() is case-sensitive.'
        ],
        'trim' => [
            'name' => 'TRIM',
            'description' => 'The TRIM function removes leading and trailing spaces from a string.',
            'sql' => "SELECT CONCAT('   ', name, '   ') AS padded_name, TRIM(CONCAT('   ', name, '   ')) AS trimmed_name FROM employees LIMIT 5",
            'sql2' => "SELECT LTRIM('   Hello') AS left_trim, RTRIM('World   ') AS right_trim",
            'notes' => 'Use LTRIM() or RTRIM() to trim only left or right spaces.'
        ],
        'reverse' => [
            'name' => 'REVERSE',
            'description' => 'The REVERSE function reverses a string.',
            'sql' => "SELECT name, REVERSE(name) AS reversed_name FROM employees LIMIT 5",
            'sql2' => "SELECT email, REVERSE(email) AS reversed_email FROM employees LIMIT 5",
            'notes' => 'Useful for palindrome checks or string manipulation.'
        ],
        'left' => [
            'name' => 'LEFT/RIGHT',
            'description' => 'The LEFT function extracts a number of characters from the left side of a string. RIGHT extracts from the right.',
            'sql' => "SELECT name, LEFT(name, 3) AS first_3, RIGHT(name, 3) AS last_3 FROM employees LIMIT 5",
            'sql2' => "SELECT email, LEFT(email, POSITION('@' IN email) - 1) AS username FROM employees LIMIT 5",
            'notes' => 'Similar to SUBSTRING() but simpler for left/right extractions.'
        ],
        'locate' => [
            'name' => 'LOCATE',
            'description' => 'The LOCATE function returns the position of the first occurrence of a substring in a string.',
            'sql' => "SELECT email, LOCATE('@', email) AS at_position FROM employees LIMIT 5",
            'sql2' => "SELECT name, LOCATE(' ', name) AS space_position FROM employees WHERE name LIKE '% %' LIMIT 5",
            'notes' => 'Returns 0 if substring is not found. INSTR() is similar.'
        ]
    ],
    'numeric' => [
        'round' => [
            'name' => 'ROUND',
            'description' => 'The ROUND function rounds a number to a specified number of decimal places.',
            'sql' => "SELECT name, salary, ROUND(salary, -3) AS rounded_thousands FROM employees LIMIT 5",
            'sql2' => "SELECT salary, ROUND(salary, 2) AS exact_cents, ROUND(salary, 0) AS no_cents FROM employees LIMIT 5",
            'notes' => 'Negative decimal places round to left of decimal point.'
        ],
        'ceil' => [
            'name' => 'CEIL/FLOOR',
            'description' => 'CEIL returns the smallest integer greater than or equal to a number. FLOOR returns the largest integer less than or equal.',
            'sql' => "SELECT name, salary, CEIL(salary) AS ceil_salary, FLOOR(salary) AS floor_salary FROM employees LIMIT 5",
            'sql2' => "SELECT salary/1000 AS calc, CEIL(salary/1000) AS ceil_val, FLOOR(salary/1000) AS floor_val FROM employees LIMIT 5",
            'notes' => 'CEILING() is an alias for CEIL().'
        ],
        'abs' => [
            'name' => 'ABS',
            'description' => 'The ABS function returns the absolute value of a number.',
            'sql' => "SELECT -10 AS negative, ABS(-10) AS absolute_value",
            'sql2' => "SELECT name, salary - 60000 AS diff, ABS(salary - 60000) AS abs_diff FROM employees LIMIT 5",
            'notes' => 'Always returns a non-negative value.'
        ],
        'mod' => [
            'name' => 'MOD',
            'description' => 'The MOD function returns the remainder of one number divided by another.',
            'sql' => "SELECT salary, MOD(salary, 1000) AS remainder_1000 FROM employees LIMIT 5",
            'sql2' => "SELECT 17 AS dividend, 5 AS divisor, MOD(17, 5) AS remainder",
            'notes' => 'Equivalent to the % operator in other languages.'
        ],
        'power' => [
            'name' => 'POWER',
            'description' => 'The POWER function returns the value of a number raised to the power of another number.',
            'sql' => "SELECT salary, POWER(salary, 2) AS squared FROM employees LIMIT 3",
            'sql2' => "SELECT 2 AS base, 3 AS exponent, POWER(2, 3) AS result",
            'notes' => 'POW() is an alias for POWER().'
        ],
        'sqrt' => [
            'name' => 'SQRT',
            'description' => 'The SQRT function returns the square root of a number.',
            'sql' => "SELECT salary, SQRT(salary) AS square_root FROM employees LIMIT 5",
            'sql2' => "SELECT 25 AS number, SQRT(25) AS sqrt_result, 144 AS number2, SQRT(144) AS sqrt_result2",
            'notes' => 'Returns NULL for negative numbers.'
        ],
        'rand' => [
            'name' => 'RAND',
            'description' => 'The RAND function returns a random floating-point value between 0 and 1.',
            'sql' => "SELECT RAND() AS random_1, RAND() AS random_2, RAND() AS random_3",
            'sql2' => "SELECT name, RAND() AS random_value FROM employees ORDER BY RAND() LIMIT 5",
            'notes' => 'Use ORDER BY RAND() to get random rows.'
        ],
        'avg' => [
            'name' => 'AVG/SUM',
            'description' => 'AVG returns the average value. SUM returns the total sum of values.',
            'sql' => "SELECT AVG(salary) AS average_salary, SUM(salary) AS total_salary FROM employees",
            'sql2' => "SELECT department, AVG(salary) AS avg_salary, SUM(salary) AS total_salary FROM employees GROUP BY department",
            'notes' => 'AVG ignores NULL values.'
        ],
        'max' => [
            'name' => 'MAX/MIN',
            'description' => 'MAX returns the maximum value. MIN returns the minimum value.',
            'sql' => "SELECT MAX(salary) AS max_salary, MIN(salary) AS min_salary FROM employees",
            'sql2' => "SELECT name, salary FROM employees WHERE salary = (SELECT MAX(salary) FROM employees)",
            'notes' => 'Works with strings, dates, and numbers.'
        ],
        'format' => [
            'name' => 'FORMAT',
            'description' => 'The FORMAT function formats a number with commas and decimal places.',
            'sql' => "SELECT salary, FORMAT(salary, 2) AS formatted_salary FROM employees LIMIT 5",
            'sql2' => "SELECT 1234567.89 AS number, FORMAT(1234567.89, 0) AS no_decimals, FORMAT(1234567.89, 3) AS three_decimals",
            'notes' => 'Returns a string, not a number.'
        ]
    ],
    'date' => [
        'now' => [
            'name' => 'NOW/CURDATE/CURTIME',
            'description' => 'NOW returns current date and time. CURDATE returns current date. CURTIME returns current time.',
            'sql' => "SELECT NOW() AS current_datetime, CURDATE() AS current_date, CURTIME() AS current_time",
            'sql2' => "SELECT name, hire_date, DATEDIFF(CURDATE(), hire_date) AS days_employed FROM employees LIMIT 5",
            'notes' => 'NOW() includes microseconds, SYSDATE() does not.'
        ],
        'year' => [
            'name' => 'YEAR/MONTH/DAY',
            'description' => 'YEAR returns the year from a date. MONTH returns month (1-12). DAY returns day of month (1-31).',
            'sql' => "SELECT name, hire_date, YEAR(hire_date) AS hire_year, MONTH(hire_date) AS hire_month FROM employees LIMIT 5",
            'sql2' => "SELECT name, birth_date, YEAR(birth_date) AS birth_year, MONTHNAME(birth_date) AS birth_month FROM employees LIMIT 5",
            'notes' => 'MONTHNAME() returns the month name.'
        ],
        'datediff' => [
            'name' => 'DATEDIFF',
            'description' => 'The DATEDIFF function returns the number of days between two dates.',
            'sql' => "SELECT name, hire_date, DATEDIFF(CURDATE(), hire_date) AS days_employed FROM employees LIMIT 5",
            'sql2' => "SELECT name, DATEDIFF(CURDATE(), hire_date) / 365.25 AS years_employed FROM employees LIMIT 5",
            'notes' => 'Date1 - Date2. Returns integer days.'
        ],
        'date_format' => [
            'name' => 'DATE_FORMAT',
            'description' => 'The DATE_FORMAT function formats a date as specified.',
            'sql' => "SELECT name, hire_date, DATE_FORMAT(hire_date, '%M %d, %Y') AS formatted_date FROM employees LIMIT 5",
            'sql2' => "SELECT name, DATE_FORMAT(hire_date, '%W, %M %e, %Y') AS full_date FROM employees LIMIT 5",
            'notes' => '%Y=4-digit year, %y=2-digit, %M=month name, %m=month number.'
        ],
        'date_add' => [
            'name' => 'DATE_ADD/DATE_SUB',
            'description' => 'DATE_ADD adds a time/date interval to a date. DATE_SUB subtracts.',
            'sql' => "SELECT hire_date, DATE_ADD(hire_date, INTERVAL 1 YEAR) AS after_1_year FROM employees LIMIT 5",
            'sql2' => "SELECT hire_date, DATE_SUB(hire_date, INTERVAL 90 DAY) AS before_90_days FROM employees LIMIT 5",
            'notes' => 'INTERVAL can be YEAR, MONTH, DAY, HOUR, etc.'
        ],
        'dayname' => [
            'name' => 'DAYNAME/MONTHNAME',
            'description' => 'DAYNAME returns the name of the weekday. MONTHNAME returns month name.',
            'sql' => "SELECT hire_date, DAYNAME(hire_date) AS hire_day FROM employees LIMIT 5",
            'sql2' => "SELECT birth_date, MONTHNAME(birth_date) AS birth_month FROM employees LIMIT 5",
            'notes' => 'Returns full name (Monday, January, etc.)'
        ],
        'str_to_date' => [
            'name' => 'STR_TO_DATE',
            'description' => 'The STR_TO_DATE function converts a string to a date.',
            'sql' => "SELECT STR_TO_DATE('2023-12-25', '%Y-%m-%d') AS christmas_date",
            'sql2' => "SELECT STR_TO_DATE('25 December 2023', '%d %M %Y') AS christmas_date",
            'notes' => 'Format must match the string exactly.'
        ],
        'last_day' => [
            'name' => 'LAST_DAY',
            'description' => 'The LAST_DAY function returns the last day of the month for a given date.',
            'sql' => "SELECT hire_date, LAST_DAY(hire_date) AS month_end FROM employees LIMIT 5",
            'sql2' => "SELECT LAST_DAY(CURDATE()) AS current_month_end, LAST_DAY(DATE_ADD(CURDATE(), INTERVAL 1 MONTH)) AS next_month_end",
            'notes' => 'Useful for month-end calculations.'
        ],
        'timestampdiff' => [
            'name' => 'TIMESTAMPDIFF',
            'description' => 'The TIMESTAMPDIFF function returns the difference between two timestamps.',
            'sql' => "SELECT name, hire_date, TIMESTAMPDIFF(YEAR, hire_date, CURDATE()) AS years_employed FROM employees LIMIT 5",
            'sql2' => "SELECT name, TIMESTAMPDIFF(MONTH, hire_date, CURDATE()) AS months_employed FROM employees LIMIT 5",
            'notes' => 'More precise than DATEDIFF() for months/years.'
        ],
        'extract' => [
            'name' => 'EXTRACT',
            'description' => 'The EXTRACT function extracts a part from a date.',
            'sql' => "SELECT hire_date, EXTRACT(YEAR FROM hire_date) AS year_part FROM employees LIMIT 5",
            'sql2' => "SELECT hire_date, EXTRACT(WEEK FROM hire_date) AS week_number FROM employees LIMIT 5",
            'notes' => 'Standard SQL function, similar to YEAR(), MONTH(), etc.'
        ]
    ],
    'advance' => [
        'case' => [
            'name' => 'CASE',
            'description' => 'The CASE statement goes through conditions and returns a value when the first condition is met.',
            'sql' => "SELECT name, salary,
                CASE 
                    WHEN salary > 70000 THEN 'High'
                    WHEN salary > 50000 THEN 'Medium'
                    ELSE 'Low'
                END AS salary_level
                FROM employees",
            'sql2' => "SELECT department, 
                CASE department
                    WHEN 'IT' THEN 'Technology'
                    WHEN 'HR' THEN 'Human Resources'
                    ELSE department
                END AS dept_full_name
                FROM employees",
            'notes' => 'Can be used in SELECT, WHERE, and ORDER BY clauses.'
        ],
        'coalesce' => [
            'name' => 'COALESCE',
            'description' => 'The COALESCE function returns the first non-null value in a list.',
            'sql' => "SELECT COALESCE(NULL, 'First', 'Second') AS test_coalesce",
            'sql2' => "SELECT name, COALESCE(NULL, department, 'No Dept') AS dept_info FROM employees LIMIT 5",
            'notes' => 'Useful for handling NULL values.'
        ],
        'ifnull' => [
            'name' => 'IFNULL',
            'description' => 'The IFNULL function returns a specified value if the expression is NULL.',
            'sql' => "SELECT name, IFNULL(city, 'Unknown') AS city_name FROM employees LIMIT 5",
            'sql2' => "SELECT IFNULL(department, 'No Department') AS dept FROM employees LIMIT 5",
            'notes' => 'Similar to COALESCE but only takes two arguments.'
        ],
        'nullif' => [
            'name' => 'NULLIF',
            'description' => 'The NULLIF function returns NULL if two expressions are equal, otherwise returns the first expression.',
            'sql' => "SELECT NULLIF(10, 10) AS test_nullif, NULLIF(10, 20) AS test_not_null",
            'sql2' => "SELECT department, NULLIF(department, 'Sales') AS non_sales_dept FROM employees LIMIT 5",
            'notes' => 'Useful for preventing division by zero.'
        ],
        'cast' => [
            'name' => 'CAST',
            'description' => 'The CAST function converts a value from one data type to another.',
            'sql' => "SELECT name, salary, CAST(salary AS UNSIGNED) AS salary_int FROM employees LIMIT 5",
            'sql2' => "SELECT hire_date, CAST(hire_date AS CHAR) AS hire_date_string FROM employees LIMIT 5",
            'notes' => 'CONVERT() is similar but with different syntax.'
        ],
        'if' => [
            'name' => 'IF',
            'description' => 'The IF function returns one value if a condition is TRUE, or another value if FALSE.',
            'sql' => "SELECT name, salary, IF(salary > 60000, 'Above Average', 'Below Average') AS salary_status FROM employees LIMIT 5",
            'sql2' => "SELECT department, IF(department = 'IT', 'Technical', 'Non-Technical') AS dept_type FROM employees LIMIT 5",
            'notes' => 'Simpler than CASE for simple conditions.'
        ],
        'version' => [
            'name' => 'VERSION',
            'description' => 'The VERSION function returns the current version of the MySQL database.',
            'sql' => "SELECT VERSION() AS mysql_version",
            'sql2' => "SELECT VERSION() AS version, @@version_comment AS version_comment",
            'notes' => 'Useful for compatibility checks.'
        ],
        'user' => [
            'name' => 'USER',
            'description' => 'The USER function returns the current MySQL user name and host name.',
            'sql' => "SELECT USER() AS current_user",
            'sql2' => "SELECT USER(), CURRENT_USER() AS current_user",
            'notes' => 'CURRENT_USER() returns the authenticated user.'
        ],
        'database' => [
            'name' => 'DATABASE',
            'description' => 'The DATABASE function returns the name of the current database.',
            'sql' => "SELECT DATABASE() AS current_database",
            'sql2' => "SELECT DATABASE(), USER()",
            'notes' => 'Returns NULL if no database is selected.'
        ],
        'uuid' => [
            'name' => 'UUID',
            'description' => 'The UUID function returns a Universal Unique Identifier (version 1).',
            'sql' => "SELECT UUID() AS uuid_1, UUID() AS uuid_2",
            'sql2' => "SELECT UUID(), UUID_TO_BIN(UUID()) AS binary_uuid",
            'notes' => 'UUIDs are 36-character strings.'
        ],
        'row_count' => [
            'name' => 'ROW_COUNT',
            'description' => 'The ROW_COUNT function returns the number of rows affected by the last statement.',
            'sql' => "SELECT 'Before update' AS step, ROW_COUNT() AS rows_affected",
            'sql2' => "UPDATE employees SET city = CONCAT(city, ' (Updated)') WHERE id = 1; SELECT ROW_COUNT() AS updated_rows",
            'notes' => 'Must be called immediately after the affected statement.'
        ]
    ]
];

$example = $examples[$type][$func] ?? $examples['string']['concat'];

$typeInfo = [
    'string' => ['title' => ' String Functions', 'color' => '#4caf50'],
    'numeric' => ['title' => ' Numeric Functions', 'color' => '#2196f3'],
    'date' => ['title' => ' Date Functions', 'color' => '#ff9800'],
    'advance' => ['title' => ' Advanced Functions', 'color' => '#9c27b0']
];

$currentType = $typeInfo[$type] ?? $typeInfo['string'];
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $example['name']; ?> - SQL Function Example</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            min-height: 100vh;
            color: #2e7d32;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, #4caf50 0%, #2e7d32 100%);
            color: white;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 20px rgba(76, 175, 80, 0.2);
        }
        
        h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .function-type {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 1.1rem;
            margin-top: 10px;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            color: #2e7d32;
            text-decoration: none;
            font-weight: 600;
            padding: 12px 25px;
            background: white;
            border-radius: 25px;
            box-shadow: 0 5px 15px rgba(129, 199, 132, 0.2);
            transition: all 0.3s ease;
            border: 2px solid #c8e6c9;
        }
        
        .back-link:hover {
            background: #4caf50;
            color: white;
            transform: translateY(-2px);
            border-color: #2e7d32;
        }
        
        .function-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(129, 199, 132, 0.15);
            border: 2px solid #c8e6c9;
        }
        
        .function-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e8f5e9;
        }
        
        .function-name {
            font-size: 2.2rem;
            color: #2e7d32;
            font-weight: 700;
        }
        
        .function-type-badge {
            padding: 8px 20px;
            background: linear-gradient(135deg, #66bb6a 0%, #43a047 100%);
            color: white;
            border-radius: 20px;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .function-description {
            font-size: 1.2rem;
            color: #558b2f;
            margin-bottom: 25px;
            line-height: 1.8;
        }
        
        .sql-code {
            background: #1e3a28;
            color: #a5d6a7;
            padding: 20px;
            border-radius: 10px;
            font-family: 'Courier New', monospace;
            margin: 20px 0;
            border-left: 4px solid #66bb6a;
            overflow-x: auto;
            font-size: 1rem;
            line-height: 1.5;
        }
        
        .sql-label {
            color: #81c784;
            font-weight: 600;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(129, 199, 132, 0.1);
            border: 1px solid #c8e6c9;
        }
        
        th {
            background: linear-gradient(135deg, #66bb6a 0%, #43a047 100%);
            color: white;
            padding: 18px;
            text-align: left;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        td {
            padding: 16px;
            border-bottom: 1px solid #e8f5e9;
            color: #2e7d32;
        }
        
        tr:hover {
            background-color: #f1f8e9;
        }
        
        .notes-box {
            background: #f1f8e9;
            padding: 20px;
            border-radius: 10px;
            margin-top: 25px;
            border-left: 4px solid #66bb6a;
        }
        
        .notes-label {
            color: #2e7d32;
            font-weight: 600;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
        }
        
        .notes-content {
            color: #558b2f;
            line-height: 1.7;
        }
        
        .example-section {
            margin-bottom: 40px;
        }
        
        .example-title {
            color: #2e7d32;
            margin: 30px 0 20px 0;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e8f5e9;
        }
        
        .nav-tabs {
            display: flex;
            gap: 15px;
            margin: 30px 0;
            flex-wrap: wrap;
        }
        
        .nav-tab {
            padding: 12px 25px;
            background: white;
            color: #2e7d32;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 2px solid #c8e6c9;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .nav-tab:hover {
            background: linear-gradient(135deg, #66bb6a 0%, #43a047 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.2);
            border-color: #4caf50;
        }
        
        .nav-tab.active {
            background: linear-gradient(135deg, #66bb6a 0%, #43a047 100%);
            color: white;
            border-color: #4caf50;
        }
        
        .other-functions {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-top: 40px;
            box-shadow: 0 8px 25px rgba(129, 199, 132, 0.15);
            border: 2px solid #c8e6c9;
        }
        
        .other-title {
            color: #2e7d32;
            margin-bottom: 20px;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .func-links {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        
        .func-link {
            padding: 10px 20px;
            background: #f1f8e9;
            color: #2e7d32;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid #c8e6c9;
        }
        
        .func-link:hover {
            background: #66bb6a;
            color: white;
            transform: translateY(-2px);
            border-color: #4caf50;
            box-shadow: 0 5px 15px rgba(102, 187, 106, 0.3);
        }
        
        footer {
            text-align: center;
            margin-top: 50px;
            padding: 30px;
            color: #558b2f;
            border-top: 2px solid #c8e6c9;
        }
        
        .result-count {
            background: #66bb6a;
            color: white;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 0.9rem;
            margin-left: 15px;
        }
        
        .icon {
            font-size: 1.2rem;
        }
        
        @media (max-width: 768px) {
            .function-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .nav-tabs {
                justify-content: center;
            }
            
            .func-links {
                justify-content: center;
            }
            
            table {
                font-size: 0.9rem;
            }
            
            th, td {
                padding: 12px 8px;
            }
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 15px;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            .function-name {
                font-size: 1.8rem;
            }
            
            .sql-code {
                font-size: 0.9rem;
                padding: 15px;
            }
            
            .nav-tab, .func-link {
                padding: 10px 15px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">
           Back to Main
        </a>
        
        <header>
            <h1><?php echo $example['name']; ?> Function</h1>
            <div class="function-type"><?php echo $currentType['title']; ?></div>
        </header>
        
        <div class="nav-tabs">
            <a href="?type=string&func=<?php echo $func; ?>" class="nav-tab <?php echo $type == 'string' ? 'active' : ''; ?>">
                String
            </a>
            <a href="?type=numeric&func=<?php echo $func; ?>" class="nav-tab <?php echo $type == 'numeric' ? 'active' : ''; ?>">
                 Numeric
            </a>
            <a href="?type=date&func=<?php echo $func; ?>" class="nav-tab <?php echo $type == 'date' ? 'active' : ''; ?>">
                 Date
            </a>
            <a href="?type=advance&func=<?php echo $func; ?>" class="nav-tab <?php echo $type == 'advance' ? 'active' : ''; ?>">
                 Advanced
            </a>
        </div>
        
        <div class="function-card">
            <div class="function-header">
                <div class="function-name"><?php echo $example['name']; ?>()</div>
                <div class="function-type-badge"><?php echo $currentType['title']; ?></div>
            </div>
            
            <div class="function-description">
                <?php echo $example['description']; ?>
            </div>
            
             <div class="example-section">
                <h3 class="example-title">
                    Example 1
                </h3>
                
                <div class="sql-label">
                   SQL Query:
                </div>
                <div class="sql-code"><?php echo htmlspecialchars($example['sql']); ?></div>
                
                <div class="sql-label">
                    Result:
                    <?php
                    $result = $conn->query($example['sql']);
                    $rowCount = $result ? $result->num_rows : 0;
                    ?>
                    <span class="result-count"><?php echo $rowCount; ?> rows</span>
                </div>
                
                <?php
                if ($result) {
                    if ($rowCount > 0) {
                        echo "<table>";
                         $fields = $result->fetch_fields();
                        echo "<tr>";
                        foreach ($fields as $field) {
                            echo "<th>" . htmlspecialchars($field->name) . "</th>";
                        }
                        echo "</tr>";
                        
                         $result->data_seek(0);
                        
                         while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            foreach ($row as $value) {
                                echo "<td>" . htmlspecialchars($value) . "</td>";
                            }
                            echo "</tr>";
                        }
                        echo "</table>";
                    } else {
                        echo "<div style='padding: 20px; background: #f1f8e9; border-radius: 8px; color: #558b2f; text-align: center;'>No results returned from the query.</div>";
                    }
                } else {
                    echo "<div style='padding: 20px; background: #ffebee; border-radius: 8px; color: #c62828;'>Error in query: " . htmlspecialchars($conn->error) . "</div>";
                }
                ?>
            </div>
            
             <?php if (isset($example['sql2'])): ?>
            <div class="example-section">
                <h3 class="example-title">
                  Example 2
                </h3>
                
                <div class="sql-label">
                  SQL Query:
                </div>
                <div class="sql-code"><?php echo htmlspecialchars($example['sql2']); ?></div>
                
                <div class="sql-label">
                    Result:
                    <?php
                    $result2 = $conn->query($example['sql2']);
                    $rowCount2 = $result2 ? $result2->num_rows : 0;
                    ?>
                    <span class="result-count"><?php echo $rowCount2; ?> rows</span>
                </div>
                
                <?php
                if ($result2) {
                    if ($rowCount2 > 0) {
                        echo "<table>";
                        $fields = $result2->fetch_fields();
                        echo "<tr>";
                        foreach ($fields as $field) {
                            echo "<th>" . htmlspecialchars($field->name) . "</th>";
                        }
                        echo "</tr>";
                        
                        
                        while($row = $result2->fetch_assoc()) {
                            echo "<tr>";
                            foreach ($row as $value) {
                                echo "<td>" . htmlspecialchars($value) . "</td>";
                            }
                            echo "</tr>";
                        }
                        echo "</table>";
                    } else {
                        echo "<div style='padding: 20px; background: #f1f8e9; border-radius: 8px; color: #558b2f; text-align: center;'>No results returned from the query.</div>";
                    }
                } else {
                    echo "<div style='padding: 20px; background: #ffebee; border-radius: 8px; color: #c62828;'>Error in query: " . htmlspecialchars($conn->error) . "</div>";
                }
                ?>
            </div>
            <?php endif; ?>
            
            <?php if (isset($example['notes'])): ?>
            <div class="notes-box">
                <div class="notes-label">
                     Notes & Tips:
                </div>
                <div class="notes-content">
                    <?php echo $example['notes']; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="other-functions">
            <h3 class="other-title">
               Other <?php echo ucfirst($type); ?> Functions
            </h3>
            <div class="func-links">
                <?php
                foreach ($examples[$type] as $key => $funcData) {
                    if ($key != $func) {
                        echo '<a href="?type=' . $type . '&func=' . $key . '" class="func-link">' . $funcData['name'] . '</a> ';
                    }
                }
                ?>
            </div>
        </div>
        
         <div class="other-functions">
            <h3 class="other-title">
            Try Functions in Other Categories
            </h3>
            <div class="func-links">
                <?php
                $otherCategories = [
                    'string' => ' String Functions',
                    'numeric' => ' Numeric Functions',
                    'date' => ' Date Functions',
                    'advance' => ' Advanced Functions'
                ];
                
                foreach ($otherCategories as $catKey => $catName) {
                    if ($catKey != $type) {
                         $firstFunc = array_key_first($examples[$catKey]);
                        echo '<a href="?type=' . $catKey . '&func=' . $firstFunc . '" class="func-link">' . $catName . '</a> ';
                    }
                }
                ?>
                <a href="functions.php" class="func-link" style="background: #4caf50; color: white; border-color: #2e7d32;">
                   View All Functions
                </a>
            </div>
        </div>
        
        <footer>
            <p style="margin-bottom: 15px; font-size: 1.1rem;">
                  SQL Functions Demo 
            </p>
            <p style="color: #81c784; margin-bottom: 20px;">
                Showing live examples with actual database output from the employees table.
            </p>
            <div>
                <a href="index.php" style="padding: 12px 25px; background: #66bb6a; color: white; text-decoration: none; border-radius: 25px; margin: 0 10px; display: inline-block;">
                     Back to Main
                </a>
                <a href="#top" style="padding: 12px 25px; background: white; color: #2e7d32; text-decoration: none; border-radius: 25px; margin: 0 10px; display: inline-block; border: 2px solid #c8e6c9;">
                     Back to Top
                </a>
            </div>
        </footer>
    </div>
    
    <script>
         const currentType = '<?php echo $type; ?>';
        document.querySelectorAll('.nav-tab').forEach(tab => {
            if (tab.href.includes('type=' + currentType)) {
                tab.classList.add('active');
            }
        });
        
         document.querySelectorAll('table').forEach((table, index) => {
            table.style.opacity = '0';
            table.style.transform = 'translateY(20px)';
            table.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            
            setTimeout(() => {
                table.style.opacity = '1';
                table.style.transform = 'translateY(0)';
            }, 300 + (index * 100));
        });
        
         document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                if (this.getAttribute('href') === '#top') {
                    e.preventDefault();
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
         document.querySelectorAll('.sql-code').forEach((codeBlock, index) => {
            const copyButton = document.createElement('button');
            copyButton.innerHTML = ' Copy';
            copyButton.style.cssText = `
                position: absolute;
                right: 10px;
                top: 10px;
                background: #66bb6a;
                color: white;
                border: none;
                padding: 5px 10px;
                border-radius: 5px;
                cursor: pointer;
                font-size: 0.8rem;
                transition: background 0.3s ease;
            `;
            copyButton.onmouseover = () => copyButton.style.background = '#4caf50';
            copyButton.onmouseout = () => copyButton.style.background = '#66bb6a';
            
            copyButton.onclick = () => {
                const text = codeBlock.textContent;
                navigator.clipboard.writeText(text).then(() => {
                    const originalText = copyButton.innerHTML;
                    copyButton.innerHTML = ' Copied!';
                    setTimeout(() => {
                        copyButton.innerHTML = originalText;
                    }, 2000);
                });
            };
            
             codeBlock.style.position = 'relative';
            codeBlock.style.paddingTop = '40px';
            codeBlock.appendChild(copyButton);
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>