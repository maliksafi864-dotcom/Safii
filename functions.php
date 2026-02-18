<?php

$conn = new mysqli('localhost', 'root', '', 'db_rujiiin');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Complete SQL Functions List</title>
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
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            text-align: center;
            padding: 40px 0;
            background: linear-gradient(135deg, #4caf50 0%, #2e7d32 100%);
            color: white;
            border-radius: 15px;
            margin-bottom: 40px;
            box-shadow: 0 10px 20px rgba(76, 175, 80, 0.2);
        }
        
        h1 {
            font-size: 2.8rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .matcha-badge {
            display: inline-block;
            background: #81c784;
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 0.9rem;
            margin-top: 15px;
            font-weight: 500;
        }
        
        .category-section {
            margin-bottom: 40px;
        }
        
        .category-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(135deg, #66bb6a 0%, #43a047 100%);
            color: white;
            padding: 20px 30px;
            border-radius: 12px 12px 0 0;
            margin-bottom: 0;
        }
        
        .category-title {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 1.4rem;
            font-weight: 600;
        }
        
        .category-count {
            background: white;
            color: #2e7d32;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }
        
        .functions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            background: white;
            padding: 30px;
            border-radius: 0 0 12px 12px;
            box-shadow: 0 5px 15px rgba(129, 199, 132, 0.1);
            border: 2px solid #c8e6c9;
            border-top: none;
        }
        
        .function-item {
            background: #f1f8e9;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid #c8e6c9;
            cursor: pointer;
        }
        
        .function-item:hover {
            background: #66bb6a;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(102, 187, 106, 0.3);
            border-color: #4caf50;
        }
        
        .function-name {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .function-desc {
            font-size: 0.85rem;
            color: #558b2f;
            opacity: 0.8;
        }
        
        .function-item:hover .function-desc {
            color: white;
            opacity: 0.9;
        }
        
        .quick-nav {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .nav-btn {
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
        
        .nav-btn:hover {
            background: linear-gradient(135deg, #66bb6a 0%, #43a047 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.2);
            border-color: #4caf50;
        }
        
        .nav-btn.main {
            background: linear-gradient(135deg, #66bb6a 0%, #43a047 100%);
            color: white;
            border-color: #4caf50;
        }
        
        .database-stats {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin: 40px 0;
            box-shadow: 0 5px 15px rgba(129, 199, 132, 0.1);
            border: 2px solid #c8e6c9;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .stat-item {
            text-align: center;
            padding: 20px;
            background: #f1f8e9;
            border-radius: 10px;
            border: 1px solid #c8e6c9;
        }
        
        .stat-item h4 {
            color: #2e7d32;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        
        .stat-value {
            font-size: 2rem;
            color: #4caf50;
            font-weight: bold;
        }
        
        footer {
            text-align: center;
            margin-top: 50px;
            padding: 30px;
            color: #558b2f;
            border-top: 2px solid #c8e6c9;
        }
        
        .icon {
            font-size: 1.2rem;
        }
        
        @media (max-width: 768px) {
            .functions-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }
            
            .quick-nav {
                justify-content: center;
            }
            
            h1 {
                font-size: 2.2rem;
            }
        }
        
        @media (max-width: 480px) {
            .functions-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .category-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1> Complete SQL Functions List</h1>
            <p class="subtitle">Browse all 138 SQL functions organized by category with descriptions</p>
            <span class="matcha-badge"> Updated <?php echo date('M d, Y'); ?></span>
        </header>
        
        <div class="quick-nav">
            <a href="index.php" class="nav-btn main">
                 Back to Main
            </a>
            <a href="#string" class="nav-btn">
               String Functions
            </a>
            <a href="#numeric" class="nav-btn">
               Numeric Functions
            </a>
            <a href="#date" class="nav-btn">
                Date Functions
            </a>
            <a href="#advance" class="nav-btn">
                Advanced Functions
            </a>
        </div>
        
        <section id="string" class="category-section">
            <div class="category-header">
                <div class="category-title">
                    
                    String Functions
                </div>
                <div class="category-count">33 Functions</div>
            </div>
            <div class="functions-grid">
                <?php
                $stringFunctions = [
                    ['name' => 'CONCAT()', 'desc' => 'Combine strings', 'link' => 'examples.php?type=string&func=concat'],
                    ['name' => 'UPPER()', 'desc' => 'Convert to uppercase', 'link' => 'examples.php?type=string&func=upper'],
                    ['name' => 'LOWER()', 'desc' => 'Convert to lowercase', 'link' => 'examples.php?type=string&func=upper'],
                    ['name' => 'SUBSTRING()', 'desc' => 'Extract part of string', 'link' => 'examples.php?type=string&func=substring'],
                    ['name' => 'TRIM()', 'desc' => 'Remove spaces', 'link' => '#'],
                    ['name' => 'LENGTH()', 'desc' => 'String length', 'link' => 'examples.php?type=string&func=length'],
                    ['name' => 'REPLACE()', 'desc' => 'Replace text', 'link' => '#'],
                    ['name' => 'REVERSE()', 'desc' => 'Reverse string', 'link' => '#'],
                    ['name' => 'LEFT()', 'desc' => 'Left part of string', 'link' => '#'],
                    ['name' => 'RIGHT()', 'desc' => 'Right part of string', 'link' => '#'],
                    ['name' => 'LOCATE()', 'desc' => 'Find position', 'link' => '#'],
                    ['name' => 'INSERT()', 'desc' => 'Insert into string', 'link' => '#'],
                    ['name' => 'REPEAT()', 'desc' => 'Repeat string', 'link' => '#'],
                    ['name' => 'SPACE()', 'desc' => 'Return spaces', 'link' => '#'],
                    ['name' => 'FORMAT()', 'desc' => 'Format string', 'link' => '#'],
                    ['name' => 'ASCII()', 'desc' => 'ASCII value', 'link' => '#'],
                    ['name' => 'CHAR()', 'desc' => 'Character from code', 'link' => '#'],
                    ['name' => 'CHAR_LENGTH()', 'desc' => 'Character length', 'link' => '#'],
                    ['name' => 'CONCAT_WS()', 'desc' => 'Concat with separator', 'link' => '#'],
                    ['name' => 'FIELD()', 'desc' => 'Index of value', 'link' => '#'],
                    ['name' => 'FIND_IN_SET()', 'desc' => 'Find in set', 'link' => '#'],
                    ['name' => 'INSTR()', 'desc' => 'Position of substring', 'link' => '#'],
                    ['name' => 'LCASE()', 'desc' => 'Alias for LOWER', 'link' => '#'],
                    ['name' => 'UCASE()', 'desc' => 'Alias for UPPER', 'link' => '#'],
                    ['name' => 'LPAD()', 'desc' => 'Left pad string', 'link' => '#'],
                    ['name' => 'RPAD()', 'desc' => 'Right pad string', 'link' => '#'],
                    ['name' => 'MID()', 'desc' => 'Extract substring', 'link' => '#'],
                    ['name' => 'POSITION()', 'desc' => 'Position in string', 'link' => '#'],
                    ['name' => 'QUOTE()', 'desc' => 'Escape string', 'link' => '#'],
                    ['name' => 'SOUNDEX()', 'desc' => 'Soundex code', 'link' => '#'],
                    ['name' => 'STRCMP()', 'desc' => 'Compare strings', 'link' => '#'],
                    ['name' => 'SUBSTR()', 'desc' => 'Alias for SUBSTRING', 'link' => '#'],
                    ['name' => 'WEIGHT_STRING()', 'desc' => 'Weight string', 'link' => '#']
                ];
                
                foreach ($stringFunctions as $func) {
                    echo '<a href="' . $func['link'] . '" class="function-item" style="text-decoration: none; color: inherit;">';
                    echo '<div class="function-name">' . $func['name'] . '</div>';
                    echo '<div class="function-desc">' . $func['desc'] . '</div>';
                    echo '</a>';
                }
                ?>
            </div>
        </section>
        
        <section id="numeric" class="category-section">
            <div class="category-header">
                <div class="category-title">
                    
                    Numeric Functions
                </div>
                <div class="category-count">36 Functions</div>
            </div>
            <div class="functions-grid">
                <?php
                $numericFunctions = [
                    ['name' => 'ROUND()', 'desc' => 'Round number', 'link' => 'examples.php?type=numeric&func=round'],
                    ['name' => 'CEIL()', 'desc' => 'Round up', 'link' => 'examples.php?type=numeric&func=ceil'],
                    ['name' => 'FLOOR()', 'desc' => 'Round down', 'link' => 'examples.php?type=numeric&func=ceil'],
                    ['name' => 'ABS()', 'desc' => 'Absolute value', 'link' => 'examples.php?type=numeric&func=abs'],
                    ['name' => 'MOD()', 'desc' => 'Remainder', 'link' => 'examples.php?type=numeric&func=mod'],
                    ['name' => 'POWER()', 'desc' => 'Raise to power', 'link' => 'examples.php?type=numeric&func=power'],
                    ['name' => 'SQRT()', 'desc' => 'Square root', 'link' => 'examples.php?type=numeric&func=sqrt'],
                    ['name' => 'RAND()', 'desc' => 'Random number', 'link' => 'examples.php?type=numeric&func=rand'],
                    ['name' => 'PI()', 'desc' => 'Pi constant', 'link' => '#'],
                    ['name' => 'SIN()', 'desc' => 'Sine', 'link' => '#'],
                    ['name' => 'COS()', 'desc' => 'Cosine', 'link' => '#'],
                    ['name' => 'TAN()', 'desc' => 'Tangent', 'link' => '#'],
                    ['name' => 'ASIN()', 'desc' => 'Arc sine', 'link' => '#'],
                    ['name' => 'ACOS()', 'desc' => 'Arc cosine', 'link' => '#'],
                    ['name' => 'ATAN()', 'desc' => 'Arc tangent', 'link' => '#'],
                    ['name' => 'COT()', 'desc' => 'Cotangent', 'link' => '#'],
                    ['name' => 'DEGREES()', 'desc' => 'Radians to degrees', 'link' => '#'],
                    ['name' => 'RADIANS()', 'desc' => 'Degrees to radians', 'link' => '#'],
                    ['name' => 'SIGN()', 'desc' => 'Sign of number', 'link' => 'examples.php?type=numeric&func=sign'],
                    ['name' => 'CONV()', 'desc' => 'Convert bases', 'link' => '#'],
                    ['name' => 'BIN()', 'desc' => 'Binary', 'link' => '#'],
                    ['name' => 'OCT()', 'desc' => 'Octal', 'link' => '#'],
                    ['name' => 'HEX()', 'desc' => 'Hexadecimal', 'link' => '#'],
                    ['name' => 'FORMAT()', 'desc' => 'Format number', 'link' => 'examples.php?type=numeric&func=format'],
                    ['name' => 'GREATEST()', 'desc' => 'Maximum value', 'link' => '#'],
                    ['name' => 'LEAST()', 'desc' => 'Minimum value', 'link' => '#'],
                    ['name' => 'DIV()', 'desc' => 'Integer division', 'link' => '#'],
                    ['name' => 'EXP()', 'desc' => 'Exponential', 'link' => '#'],
                    ['name' => 'LOG()', 'desc' => 'Natural logarithm', 'link' => '#'],
                    ['name' => 'LOG10()', 'desc' => 'Base-10 logarithm', 'link' => '#'],
                    ['name' => 'LOG2()', 'desc' => 'Base-2 logarithm', 'link' => '#'],
                    ['name' => 'AVG()', 'desc' => 'Average', 'link' => 'examples.php?type=numeric&func=avg'],
                    ['name' => 'SUM()', 'desc' => 'Sum', 'link' => 'examples.php?type=numeric&func=avg'],
                    ['name' => 'COUNT()', 'desc' => 'Count rows', 'link' => '#'],
                    ['name' => 'MAX()', 'desc' => 'Maximum', 'link' => 'examples.php?type=numeric&func=max'],
                    ['name' => 'MIN()', 'desc' => 'Minimum', 'link' => 'examples.php?type=numeric&func=max']
                ];
                
                foreach ($numericFunctions as $func) {
                    echo '<a href="' . $func['link'] . '" class="function-item" style="text-decoration: none; color: inherit;">';
                    echo '<div class="function-name">' . $func['name'] . '</div>';
                    echo '<div class="function-desc">' . $func['desc'] . '</div>';
                    echo '</a>';
                }
                ?>
            </div>
        </section>
        
         <section id="date" class="category-section">
            <div class="category-header">
                <div class="category-title">
                   
                    Date Functions
                </div>
                <div class="category-count">50 Functions</div>
            </div>
            <div class="functions-grid">
                <?php
                $dateFunctions = [
                    ['name' => 'NOW()', 'desc' => 'Current datetime', 'link' => 'examples.php?type=date&func=now'],
                    ['name' => 'CURDATE()', 'desc' => 'Current date', 'link' => 'examples.php?type=date&func=now'],
                    ['name' => 'CURTIME()', 'desc' => 'Current time', 'link' => 'examples.php?type=date&func=now'],
                    ['name' => 'DATE()', 'desc' => 'Extract date', 'link' => '#'],
                    ['name' => 'TIME()', 'desc' => 'Extract time', 'link' => '#'],
                    ['name' => 'YEAR()', 'desc' => 'Year part', 'link' => 'examples.php?type=date&func=year'],
                    ['name' => 'MONTH()', 'desc' => 'Month part', 'link' => 'examples.php?type=date&func=year'],
                    ['name' => 'DAY()', 'desc' => 'Day part', 'link' => 'examples.php?type=date&func=year'],
                    ['name' => 'HOUR()', 'desc' => 'Hour part', 'link' => '#'],
                    ['name' => 'MINUTE()', 'desc' => 'Minute part', 'link' => '#'],
                    ['name' => 'SECOND()', 'desc' => 'Second part', 'link' => '#'],
                    ['name' => 'DAYNAME()', 'desc' => 'Name of day', 'link' => 'examples.php?type=date&func=dayname'],
                    ['name' => 'MONTHNAME()', 'desc' => 'Name of month', 'link' => '#'],
                    ['name' => 'EXTRACT()', 'desc' => 'Extract part', 'link' => '#'],
                    ['name' => 'DATE_ADD()', 'desc' => 'Add to date', 'link' => 'examples.php?type=date&func=date_add'],
                    ['name' => 'DATE_SUB()', 'desc' => 'Subtract from date', 'link' => 'examples.php?type=date&func=date_add'],
                    ['name' => 'DATEDIFF()', 'desc' => 'Difference in days', 'link' => 'examples.php?type=date&func=datediff'],
                    ['name' => 'TIMEDIFF()', 'desc' => 'Difference in time', 'link' => '#'],
                    ['name' => 'DATE_FORMAT()', 'desc' => 'Format date', 'link' => 'examples.php?type=date&func=date_format'],
                    ['name' => 'STR_TO_DATE()', 'desc' => 'String to date', 'link' => 'examples.php?type=date&func=str_to_date'],
                    ['name' => 'LAST_DAY()', 'desc' => 'Last day of month', 'link' => 'examples.php?type=date&func=last_day'],
                    ['name' => 'MAKEDATE()', 'desc' => 'Make date', 'link' => '#'],
                    ['name' => 'ADDDATE()', 'desc' => 'Add to date', 'link' => '#'],
                    ['name' => 'SUBDATE()', 'desc' => 'Subtract date', 'link' => '#'],
                    ['name' => 'ADDTIME()', 'desc' => 'Add time', 'link' => '#'],
                    ['name' => 'SUBTIME()', 'desc' => 'Subtract time', 'link' => '#'],
                    ['name' => 'FROM_DAYS()', 'desc' => 'Days to date', 'link' => '#'],
                    ['name' => 'TO_DAYS()', 'desc' => 'Date to days', 'link' => '#'],
                    ['name' => 'FROM_UNIXTIME()', 'desc' => 'Unix to datetime', 'link' => '#'],
                    ['name' => 'UNIX_TIMESTAMP()', 'desc' => 'Datetime to Unix', 'link' => '#'],
                    ['name' => 'WEEK()', 'desc' => 'Week number', 'link' => '#'],
                    ['name' => 'WEEKDAY()', 'desc' => 'Weekday index', 'link' => '#'],
                    ['name' => 'WEEKOFYEAR()', 'desc' => 'Week of year', 'link' => '#'],
                    ['name' => 'YEARWEEK()', 'desc' => 'Year and week', 'link' => '#'],
                    ['name' => 'QUARTER()', 'desc' => 'Quarter of year', 'link' => '#'],
                    ['name' => 'MICROSECOND()', 'desc' => 'Microseconds', 'link' => '#'],
                    ['name' => 'SEC_TO_TIME()', 'desc' => 'Seconds to time', 'link' => '#'],
                    ['name' => 'TIME_TO_SEC()', 'desc' => 'Time to seconds', 'link' => '#'],
                    ['name' => 'MAKETIME()', 'desc' => 'Make time', 'link' => '#'],
                    ['name' => 'TIMESTAMP()', 'desc' => 'Timestamp', 'link' => '#'],
                    ['name' => 'TIMESTAMPDIFF()', 'desc' => 'Difference', 'link' => 'examples.php?type=date&func=timestampdiff'],
                    ['name' => 'UTC_DATE()', 'desc' => 'UTC date', 'link' => '#'],
                    ['name' => 'UTC_TIME()', 'desc' => 'UTC time', 'link' => '#'],
                    ['name' => 'UTC_TIMESTAMP()', 'desc' => 'UTC timestamp', 'link' => '#'],
                    ['name' => 'SYSDATE()', 'desc' => 'System date', 'link' => '#'],
                    ['name' => 'DAYOFMONTH()', 'desc' => 'Day of month', 'link' => '#'],
                    ['name' => 'DAYOFWEEK()', 'desc' => 'Day of week', 'link' => '#'],
                    ['name' => 'DAYOFYEAR()', 'desc' => 'Day of year', 'link' => '#'],
                    ['name' => 'PERIOD_ADD()', 'desc' => 'Add periods', 'link' => '#'],
                    ['name' => 'PERIOD_DIFF()', 'desc' => 'Difference periods', 'link' => '#']
                ];
                
                foreach ($dateFunctions as $func) {
                    echo '<a href="' . $func['link'] . '" class="function-item" style="text-decoration: none; color: inherit;">';
                    echo '<div class="function-name">' . $func['name'] . '</div>';
                    echo '<div class="function-desc">' . $func['desc'] . '</div>';
                    echo '</a>';
                }
                ?>
            </div>
        </section>
        
        <section id="advance" class="category-section">
            <div class="category-header">
                <div class="category-title">
                  
                    Advanced Functions
                </div>
                <div class="category-count">19 Functions</div>
            </div>
            <div class="functions-grid">
                <?php
                $advanceFunctions = [
                    ['name' => 'CASE', 'desc' => 'Conditional logic', 'link' => 'examples.php?type=advance&func=case'],
                    ['name' => 'IF()', 'desc' => 'Conditional', 'link' => 'examples.php?type=advance&func=if'],
                    ['name' => 'IFNULL()', 'desc' => 'If null', 'link' => 'examples.php?type=advance&func=ifnull'],
                    ['name' => 'NULLIF()', 'desc' => 'Null if equal', 'link' => 'examples.php?type=advance&func=nullif'],
                    ['name' => 'COALESCE()', 'desc' => 'First non-null', 'link' => 'examples.php?type=advance&func=coalesce'],
                    ['name' => 'CAST()', 'desc' => 'Type conversion', 'link' => 'examples.php?type=advance&func=cast'],
                    ['name' => 'CONVERT()', 'desc' => 'Type conversion', 'link' => 'examples.php?type=advance&func=cast'],
                    ['name' => 'VERSION()', 'desc' => 'MySQL version', 'link' => 'examples.php?type=advance&func=version'],
                    ['name' => 'DATABASE()', 'desc' => 'Current database', 'link' => 'examples.php?type=advance&func=database'],
                    ['name' => 'USER()', 'desc' => 'Current user', 'link' => 'examples.php?type=advance&func=user'],
                    ['name' => 'CURRENT_USER()', 'desc' => 'Current user', 'link' => '#'],
                    ['name' => 'LAST_INSERT_ID()', 'desc' => 'Last insert ID', 'link' => '#'],
                    ['name' => 'BIN_TO_UUID()', 'desc' => 'Binary to UUID', 'link' => '#'],
                    ['name' => 'UUID_TO_BIN()', 'desc' => 'UUID to binary', 'link' => '#'],
                    ['name' => 'UUID()', 'desc' => 'Generate UUID', 'link' => 'examples.php?type=advance&func=uuid'],
                    ['name' => 'ROW_COUNT()', 'desc' => 'Affected rows', 'link' => 'examples.php?type=advance&func=row_count'],
                    ['name' => 'SESSION_USER()', 'desc' => 'Session user', 'link' => '#'],
                    ['name' => 'SYSTEM_USER()', 'desc' => 'System user', 'link' => '#'],
                    ['name' => 'BENCHMARK()', 'desc' => 'Benchmark', 'link' => '#']
                ];
                
                foreach ($advanceFunctions as $func) {
                    echo '<a href="' . $func['link'] . '" class="function-item" style="text-decoration: none; color: inherit;">';
                    echo '<div class="function-name">' . $func['name'] . '</div>';
                    echo '<div class="function-desc">' . $func['desc'] . '</div>';
                    echo '</a>';
                }
                ?>
            </div>
        </section>
        
        <div class="database-stats">
            <h3 style="color: #2e7d32; text-align: center; margin-bottom: 25px; font-size: 1.4rem;">
               Function Statistics
            </h3>
            <div class="stats-grid">
                <div class="stat-item">
                    <h4>Total Functions</h4>
                    <div class="stat-value">138</div>
                </div>
                <div class="stat-item">
                    <h4>String Functions</h4>
                    <div class="stat-value">33</div>
                </div>
                <div class="stat-item">
                    <h4>Numeric Functions</h4>
                    <div class="stat-value">36</div>
                </div>
                <div class="stat-item">
                    <h4>Date Functions</h4>
                    <div class="stat-value">50</div>
                </div>
                <div class="stat-item">
                    <h4>Advanced Functions</h4>
                    <div class="stat-value">19</div>
                </div>
                <div class="stat-item">
                    <h4>Example Queries</h4>
                    <div class="stat-value">20+</div>
                </div>
            </div>
        </div>
        
        <footer>
            <h3 style="color: #2e7d32; margin-bottom: 15px; font-size: 1.2rem;"> SQL Functions Demo</h3>
            <p style="margin-bottom: 10px; color: #558b2f;">
                This page lists all 138 SQL functions categorized by type with brief descriptions.
            </p>
            <p style="color: #81c784; font-size: 0.9rem;">
                Each function is clickable to view live examples with actual database output.
            </p>
            <div style="margin-top: 20px;">
                <a href="index.php" style="padding: 10px 25px; background: #66bb6a; color: white; text-decoration: none; border-radius: 25px; margin: 0 10px;">
                     Back to Main
                </a>
                <a href="#top" style="padding: 10px 25px; background: white; color: #2e7d32; text-decoration: none; border-radius: 25px; margin: 0 10px; border: 2px solid #c8e6c9;">
                     Back to Top
                </a>
            </div>
        </footer>
    </div>
    
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        function highlightCurrentSection() {
            const sections = document.querySelectorAll('.category-section');
            const navLinks = document.querySelectorAll('.nav-btn');
            
            let currentSection = '';
            
            sections.forEach(section => {
                const rect = section.getBoundingClientRect();
                if (rect.top <= 150 && rect.bottom >= 150) {
                    currentSection = section.id;
                }
            });
            
            navLinks.forEach(link => {
                const href = link.getAttribute('href');
                if (href === '#' + currentSection) {
                    link.style.background = 'linear-gradient(135deg, #66bb6a 0%, #43a047 100%)';
                    link.style.color = 'white';
                    link.style.borderColor = '#4caf50';
                } else if (!link.classList.contains('main')) {
                    link.style.background = 'white';
                    link.style.color = '#2e7d32';
                    link.style.borderColor = '#c8e6c9';
                }
            });
        }
        
        window.addEventListener('scroll', highlightCurrentSection);
        
        highlightCurrentSection();
    </script>
</body>
</html>
<?php $conn->close(); ?>