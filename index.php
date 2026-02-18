<?php
$conn = new mysqli('localhost', 'root', '', 'db_rujiiin');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SQL Functions Demo</title>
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
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            text-align: center;
            padding: 40px 0;
            background: linear-gradient(135deg, #4caf50 0%, #2e7d32 100%);
            color: white;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 20px rgba(76, 175, 80, 0.2);
        }
        
        h1 {
            font-size: 2.8rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .matcha-badge {
            display: inline-block;
            background: #81c784;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-top: 10px;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin: 30px 0;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(129, 199, 132, 0.1);
            transition: all 0.3s ease;
            border: 2px solid #c8e6c9;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(129, 199, 132, 0.2);
            border-color: #4caf50;
        }
        
        .stat-card h3 {
            color: #2e7d32;
            font-size: 2.2rem;
            margin-bottom: 5px;
        }
        
        .stat-card p {
            color: #558b2f;
            font-weight: 500;
        }
        
        .functions-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin: 30px 0;
        }
        
        .func-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(129, 199, 132, 0.1);
            transition: all 0.3s ease;
            border: 2px solid #c8e6c9;
        }
        
        .func-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(129, 199, 132, 0.2);
        }
        
        .func-header {
            background: linear-gradient(135deg, #66bb6a 0%, #43a047 100%);
            color: white;
            padding: 20px;
            font-size: 1.2rem;
            font-weight: 600;
        }
        
        .func-content {
            padding: 20px;
        }
        
        .func-content p {
            color: #558b2f;
            margin-bottom: 15px;
            line-height: 1.5;
        }
        
        .matcha-btn {
            display: inline-block;
            background: linear-gradient(135deg, #66bb6a 0%, #43a047 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            width: 100%;
        }
        
        .matcha-btn:hover {
            background: linear-gradient(135deg, #57a05a 0%, #388e3c 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(129, 199, 132, 0.1);
        }
        
        th {
            background: linear-gradient(135deg, #66bb6a 0%, #43a047 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #e8f5e9;
            color: #2e7d32;
        }
        
        tr:hover {
            background-color: #f1f8e9;
        }
        
        .sql-code {
            background: #1e3a28;
            color: #a5d6a7;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            margin: 15px 0;
            border-left: 4px solid #66bb6a;
            overflow-x: auto;
        }
        
        .example-section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin: 25px 0;
            box-shadow: 0 5px 15px rgba(129, 199, 132, 0.1);
            border: 2px solid #c8e6c9;
        }
        
        .example-section h3 {
            color: #2e7d32;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e8f5e9;
        }
        
        footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            color: #558b2f;
            border-top: 2px solid #c8e6c9;
        }
        
        .leaf-icon {
            color: #4caf50;
            margin-right: 8px;
        }
        
        .database-info {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin: 30px 0;
            box-shadow: 0 5px 15px rgba(129, 199, 132, 0.1);
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 20px;
        }
        
        .info-item {
            text-align: center;
            padding: 20px;
            background: #f1f8e9;
            border-radius: 8px;
        }
        
        .info-item h4 {
            color: #2e7d32;
            margin-bottom: 10px;
        }
        
        @media (max-width: 768px) {
            .stats,
            .functions-grid,
            .info-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 480px) {
            .stats,
            .functions-grid,
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1> SQL Functions Demo</h1>
            <p class="subtitle">A demonstration of SQL functions</p>
            <span class="matcha-badge">138 Functions | 1 Table | 8 Records</span>
        </header>
        
        <div class="stats">
            <div class="stat-card">
                <h3>33</h3>
                <p>String Functions</p>
            </div>
            <div class="stat-card">
                <h3>36</h3>
                <p>Numeric Functions</p>
            </div>
            <div class="stat-card">
                <h3>50</h3>
                <p>Date Functions</p>
            </div>
            <div class="stat-card">
                <h3>19</h3>
                <p>Advanced Functions</p>
            </div>
        </div>
        
        <h2 style="color: #2e7d32; margin: 30px 0 20px 0;">
           Sample Data from employees Table
        </h2>
        
        <?php
        $result = $conn->query("SELECT * FROM employees LIMIT 5");
        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Salary</th>
                    <th>Hire Date</th>
                  </tr>";
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['email'] . "</td>";
                echo "<td>" . $row['department'] . "</td>";
                echo "<td>$" . number_format($row['salary'], 2) . "</td>";
                echo "<td>" . $row['hire_date'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        ?>
        
        <h2 style="color: #2e7d32; margin: 30px 0 20px 0;">
             Try SQL Functions
        </h2>
        
        <div class="functions-grid">
            <div class="func-card">
                <div class="func-header">
                     String Functions
                </div>
                <div class="func-content">
                    <p>Work with text data: combine, extract, modify strings</p>
                    <a href="examples.php?type=string&func=concat" class="matcha-btn">Try CONCAT</a>
                    <div style="margin-top: 15px;">
                        <a href="examples.php?type=string&func=upper" style="color: #4caf50; display: block; margin: 5px 0;">UPPER()</a>
                        <a href="examples.php?type=string&func=substring" style="color: #4caf50; display: block; margin: 5px 0;">SUBSTRING()</a>
                        <a href="examples.php?type=string&func=length" style="color: #4caf50; display: block; margin: 5px 0;">LENGTH()</a>
                    </div>
                </div>
            </div>
            
             <div class="func-card">
                <div class="func-header">
                     Numeric Functions
                </div>
                <div class="func-content">
                    <p>Mathematical operations: round, average, sum, etc.</p>
                    <a href="examples.php?type=numeric&func=round" class="matcha-btn">Try ROUND</a>
                    <div style="margin-top: 15px;">
                        <a href="examples.php?type=numeric&func=ceil" style="color: #4caf50; display: block; margin: 5px 0;">CEIL()</a>
                        <a href="examples.php?type=numeric&func=avg" style="color: #4caf50; display: block; margin: 5px 0;">AVG()</a>
                        <a href="examples.php?type=numeric&func=max" style="color: #4caf50; display: block; margin: 5px 0;">MAX()</a>
                    </div>
                </div>
            </div>
            
             <div class="func-card">
                <div class="func-header">
                     Date Functions
                </div>
                <div class="func-content">
                    <p>Date calculations: format, extract, compare dates</p>
                    <a href="examples.php?type=date&func=now" class="matcha-btn">Try NOW()</a>
                    <div style="margin-top: 15px;">
                        <a href="examples.php?type=date&func=year" style="color: #4caf50; display: block; margin: 5px 0;">YEAR()</a>
                        <a href="examples.php?type=date&func=datediff" style="color: #4caf50; display: block; margin: 5px 0;">DATEDIFF()</a>
                        <a href="examples.php?type=date&func=date_format" style="color: #4caf50; display: block; margin: 5px 0;">DATE_FORMAT()</a>
                    </div>
                </div>
            </div>
            
             <div class="func-card">
                <div class="func-header">
                     Advanced Functions
                </div>
                <div class="func-content">
                    <p>Conditional logic, type conversion, special functions</p>
                    <a href="examples.php?type=advance&func=case" class="matcha-btn">Try CASE</a>
                    <div style="margin-top: 15px;">
                        <a href="examples.php?type=advance&func=coalesce" style="color: #4caf50; display: block; margin: 5px 0;">COALESCE()</a>
                        <a href="examples.php?type=advance&func=ifnull" style="color: #4caf50; display: block; margin: 5px 0;">IFNULL()</a>
                        <a href="examples.php?type=advance&func=cast" style="color: #4caf50; display: block; margin: 5px 0;">CAST()</a>
                    </div>
                </div>
            </div>
        </div>
        
        <h2 style="color: #2e7d32; margin: 30px 0 20px 0;">
            Quick Examples
        </h2>
        
        
        <div class="example-section">
            <h3> CONCAT Function</h3>
            <div class="sql-code">SELECT CONCAT(name, ' - ', department) AS employee_info FROM employees LIMIT 3;</div>
            <?php
            $result = $conn->query("SELECT CONCAT(name, ' - ', department) AS employee_info FROM employees LIMIT 3");
            if ($result->num_rows > 0) {
                echo "<table>";
                echo "<tr><th>Employee Info</th></tr>";
                while($row = $result->fetch_assoc()) {
                    echo "<tr><td>" . $row['employee_info'] . "</td></tr>";
                }
                echo "</table>";
            }
            ?>
        </div>
        
         <div class="example-section">
            <h3> ROUND Function</h3>
            <div class="sql-code">SELECT name, salary, ROUND(salary, -3) AS rounded_salary FROM employees LIMIT 3;</div>
            <?php
            $result = $conn->query("SELECT name, salary, ROUND(salary, -3) AS rounded_salary FROM employees LIMIT 3");
            if ($result->num_rows > 0) {
                echo "<table>";
                echo "<tr><th>Name</th><th>Salary</th><th>Rounded Salary</th></tr>";
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td>$" . number_format($row['salary'], 2) . "</td>";
                    echo "<td>$" . number_format($row['rounded_salary'], 2) . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            }
            ?>
        </div>
        
         <div class="example-section">
            <h3> DATE_FORMAT Function</h3>
            <div class="sql-code">SELECT name, hire_date, DATE_FORMAT(hire_date, '%M %d, %Y') AS formatted_date FROM employees LIMIT 3;</div>
            <?php
            $result = $conn->query("SELECT name, hire_date, DATE_FORMAT(hire_date, '%M %d, %Y') AS formatted_date FROM employees LIMIT 3");
            if ($result->num_rows > 0) {
                echo "<table>";
                echo "<tr><th>Name</th><th>Hire Date</th><th>Formatted Date</th></tr>";
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td>" . $row['hire_date'] . "</td>";
                    echo "<td>" . $row['formatted_date'] . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            }
            ?>
        </div>
        
         <div class="database-info">
            <h3 style="color: #2e7d32; margin-bottom: 20px;">
                Database Information
            </h3>
            <div class="info-grid">
                <div class="info-item">
                    <h4>Table Name</h4>
                    <p>employees</p>
                </div>
                <div class="info-item">
                    <h4>Total Records</h4>
                    <p>
                        <?php
                        $result = $conn->query("SELECT COUNT(*) as total FROM employees");
                        $row = $result->fetch_assoc();
                        echo $row['total'];
                        ?>
                    </p>
                </div>
                <div class="info-item">
                    <h4>Columns</h4>
                    <p>9 Columns</p>
                </div>
                <div class="info-item">
                    <h4>Export</h4>
                    <a href="database.sql" download class="matcha-btn" style="padding: 8px 16px; font-size: 0.9rem;">Download SQL</a>
                </div>
            </div>
        </div>
        
        <footer>
            <p> SQL Functions Demo </p>
            <p>Demonstrating 138 SQL functions</p>
            <p style="margin-top: 10px;">
                <a href="functions.php" style="color: #4caf50; text-decoration: none; margin: 0 10px;">View All Functions</a> | 
                <a href="#top" style="color: #4caf50; text-decoration: none; margin: 0 10px;">Back to Top</a>
            </p>
        </footer>
    </div>
</body>
</html>
<?php $conn->close(); ?>