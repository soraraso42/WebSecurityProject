<?php
include_once 'EntityClassLib.php';

function getPDO()
{
    $dbConnection = parse_ini_file("Config/Lab5.ini");
    extract($dbConnection);
    return new PDO($dsn, $scriptUser, $scriptPassword);  
}

function getStudentById($studentId)
{
    $pdo = getPDO(); // Assume this function connects to the database
    
    // Use prepared statements to prevent SQL injection
    $sql = "SELECT StudentId, Name, Phone, Password FROM Student WHERE StudentId = :studentId";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['studentId' => $studentId]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        // Return a new Student object (ensure you store the hashed password)
        return new Student($row['StudentId'], $row['Name'], $row['Phone'], $row['Password']);
    } else {
        return null;
    }
}

function getStudentByIdAndPassword($studentId, $password)
{
    $pdo = getPDO();
    
    // Use prepared statements to prevent SQL injection
    $sql = "SELECT StudentId, Name, Phone, Password FROM Student WHERE StudentId = :studentId";
    
    // Prepare the statement
    $pdoStmt = $pdo->prepare($sql);
    
    // Bind the studentId parameter
    $pdoStmt->bindParam(':studentId', $studentId, PDO::PARAM_STR);
    
    // Execute the statement
    $pdoStmt->execute();
    
    // Fetch the result
    $row = $pdoStmt->fetch(PDO::FETCH_ASSOC);
    
    // If a student is found and password matches
    if ($row && password_verify($password, $row['Password'])) {
        // Create and return a Student object
        return new Student($row['StudentId'], $row['Name'], $row['Phone']);
    } else {
        // Return null if not found or password doesn't match
        return null;
    }
}


function addNewStudent($studentId, $name, $phoneNumber, $password)
{
    $pdo = getPDO();

    // Hash the password before storing it
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Use prepared statements to prevent SQL injection
    $sql = "INSERT INTO Student (StudentId, Name, Phone, Password) VALUES (:studentId, :name, :phoneNumber, :password)";
    $pdoStmt = $pdo->prepare($sql);

    // Bind parameters
    $pdoStmt->bindParam(':studentId', $studentId, PDO::PARAM_STR);
    $pdoStmt->bindParam(':name', $name, PDO::PARAM_STR);
    $pdoStmt->bindParam(':phoneNumber', $phoneNumber, PDO::PARAM_STR);
    $pdoStmt->bindParam(':password', $hashedPassword, PDO::PARAM_STR);

    // Execute the statement
    $pdoStmt->execute();
}


//function addNewStudent($studentId, $name, $phoneNumber, $password)
//{
//   $pdo = getPDO();
//     
//    $sql = "INSERT INTO Student (StudentId, Name, Phone, Password) VALUES( '$studentId', '$name', '$phoneNumber', '$password')";
//    $pdoStmt = $pdo->query($sql);
//}

function getAllCourses()
{
    $pdo = getPDO();
    
    $sql = "SELECT CourseCode, Title FROM Course";
        
    $resultSet = $pdo->query($sql);
    
    $courses = array();
    
    foreach($resultSet as $row)
    {
        $courses[] = $row["CourseCode"] . ' - ' .  $row["Title"];
    }
    return $courses;
}

function getAllSemesters()
{
    $pdo = getPDO();
    
    $sql = "SELECT SemesterCode, Term, Year FROM Semester";
    $resultSet = $pdo->query($sql);
    
    $semesters = array();
    foreach ($resultSet as $row) {
        $semesters[] = [
            "SemesterCode" => $row["SemesterCode"],
            "Term" => $row["Term"],
            "Year" => $row["Year"]
        ];
    }
    return $semesters;
}

function getAvailableCourses($semesterCode, $studentId)
{
    $pdo = getPDO();
    
    $sql = "SELECT Course.CourseCode, Title, WeeklyHours "
         . "FROM Course "
         . "INNER JOIN CourseOffer ON Course.CourseCode = CourseOffer.CourseCode "
         . "WHERE CourseOffer.SemesterCode = :semesterCode "
         . "AND Course.CourseCode NOT IN (SELECT CourseCode FROM Registration WHERE StudentId = :studentId)";
    
    // Prepare the SQL statement
    $stmt = $pdo->prepare($sql);
    
    // Bind the parameters
    $stmt->bindParam(':semesterCode', $semesterCode, PDO::PARAM_STR);
    $stmt->bindParam(':studentId', $studentId, PDO::PARAM_STR);
    
    // Execute the query
    $stmt->execute();
    
    // Fetch all results
    $courses = array();
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Store each course as an associative array
        $courses[] = array(
            'CourseCode' => $row['CourseCode'],
            'Title' => $row['Title'],
            'WeeklyHours' => $row['WeeklyHours']
        );
    }
    
    return $courses;
}

function getRegisteredCourses($studentId)
{
    $pdo = getPDO();
    
    $sql = "SELECT C.CourseCode AS CCode, C.Title AS Title, C.WeeklyHours AS WeeklyHours, "
         . "S.SemesterCode AS SCode, S.Year AS Year, S.Term AS Term "
         . "FROM Course C INNER JOIN Registration R ON C.CourseCode = R.CourseCode " 
         . "INNER JOIN Semester S ON R.SemesterCode = S.SemesterCode "
         . "WHERE R.StudentId = :studentId";
    
    // Prepare the SQL statement
    $stmt = $pdo->prepare($sql);
    
    // Bind the parameter
    $stmt->bindParam(':studentId', $studentId, PDO::PARAM_STR);
    
    // Execute the query
    $stmt->execute();
    
    // Fetch all results
    $courses = array();
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Store each course as an associative array
        $courses[] = array(
            'CCode' => $row['CCode'],
            'Title' => $row['Title'],
            'WeeklyHours' => $row['WeeklyHours'],
            'SCode' => $row['SCode'],
            'Year' => $row['Year'],
            'Term' => $row['Term']
        );
    }
    
    return $courses;
}

function addNewRegistration($studentId, $courseCode, $semesterCode)
{
    $pdo = getPDO();

    $sql = "INSERT INTO Registration (StudentId, CourseCode, SemesterCode) VALUES (:studentId, :courseCode, :semesterCode)";
    $stmt = $pdo->prepare($sql);
    
    // Bind parameters
    $stmt->bindParam(':studentId', $studentId, PDO::PARAM_STR);  // Change to PDO::PARAM_STR
    $stmt->bindParam(':courseCode', $courseCode, PDO::PARAM_STR);
    $stmt->bindParam(':semesterCode', $semesterCode, PDO::PARAM_STR);
    
    // Execute the statement
    return $stmt->execute();
}


//function addNewRegistration($studentId, $courseCode, $semesterCode)
//{
//   $pdo = getPDO();
//     
//    $sql = "INSERT INTO Registration (StudentId, CourseCode, SemesterCode) VALUES( '$studentId', '$courseCode', '$semesterCode')";
//    $pdoStmt = $pdo->query($sql);
//}

function getRegisteredHours($studentId, $semesterCode)
{
    $pdo = getPDO();
    
    $sql = "SELECT C.CourseCode AS CCode, C.Title AS Title, C.WeeklyHours AS WeeklyHours, "
         . "S.SemesterCode AS SCode, S.Year AS Year, S.Term AS Term "
         . "FROM Course C INNER JOIN Registration R ON C.CourseCode = R.CourseCode " 
         . "INNER JOIN Semester S ON R.SemesterCode = S.SemesterCode "
         . "WHERE R.StudentId = :studentId AND S.SemesterCode = :semesterCode";
    
    // Prepare the SQL statement
    $stmt = $pdo->prepare($sql);
    
    // Bind the parameters
    $stmt->bindParam(':studentId', $studentId, PDO::PARAM_STR);
    $stmt->bindParam(':semesterCode', $semesterCode, PDO::PARAM_STR);
    
    // Execute the query
    $stmt->execute();
    
    // Initialize variables for courses and total weekly hours
    $courses = array();
    $totalWeeklyHours = 0;
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Store each course in the array
        $courses[] = array(
            'CCode' => $row['CCode'],
            'Title' => $row['Title'],
            'WeeklyHours' => $row['WeeklyHours'],
            'SCode' => $row['SCode'],
            'Year' => $row['Year'],
            'Term' => $row['Term']
        );
        
        // Add to total weekly hours
        $totalWeeklyHours += $row['WeeklyHours'];
    }
    
    // Return courses and the total weekly hours
    return [
        'courses' => $courses,
        'totalWeeklyHours' => $totalWeeklyHours
    ];
}

function deleteRegistration($studentId, $courseCode, $semesterCode)
{
    $pdo = getPDO();

    $sql = "DELETE FROM Registration WHERE StudentId = :studentId AND CourseCode = :courseCode AND SemesterCode = :semesterCode";
    $stmt = $pdo->prepare($sql);

    // Bind parameters
    $stmt->bindParam(':studentId', $studentId, PDO::PARAM_STR);
    $stmt->bindParam(':courseCode', $courseCode, PDO::PARAM_STR);
    $stmt->bindParam(':semesterCode', $semesterCode, PDO::PARAM_STR);

    // Execute the statement
    return $stmt->execute();
}
