<?php
$currentPage = 'currentRegistration'; 
include("./common/header.php"); 

if(!isset($_SESSION["isValid"])) {
    header("Location: Login.php");
    exit();
}

// Retrieve all semesters and the registered courses for the student
$semesters = getAllSemesters();
$registeredCourses = getRegisteredCourses($_SESSION["studentId"]);  // Function to retrieve registered courses for the student

// Group courses by semester
$groupedCourses = [];
foreach ($registeredCourses as $course) {
    $semesterCode = $course['SCode'];
    if (!isset($groupedCourses[$semesterCode])) {
        $groupedCourses[$semesterCode] = [
            'semester' => $course['SCode'],
            'year' => $course['Year'],
            'term' => $course['Term'],
            'courses' => [],
            'totalHours' => 0
        ];
    }
    $groupedCourses[$semesterCode]['courses'][] = $course;
    $groupedCourses[$semesterCode]['totalHours'] += $course['WeeklyHours'];  // Add the weekly hours for the course
}

// Sorting the grouped courses first by Year in ascending order, then by custom Term order
$termOrder = ['Winter' => 1, 'Summer' => 2, 'Fall' => 3];

// Sort the semesters
uasort($groupedCourses, function($a, $b) use ($termOrder) {
    // Compare by Year first
    if ($a['year'] != $b['year']) {
        return $a['year'] <=> $b['year'];
    }
    // If years are the same, compare by Term
    return $termOrder[$a['term']] <=> $termOrder[$b['term']];
});

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['selectedCourses'])) {
        foreach ($_POST['selectedCourses'] as $selectedCourse) {
            // Retrieve semester code for the selected course
            $courseParts = explode('|', $selectedCourse); // `courseCode|semesterCode`
            $courseCode = $courseParts[0];
            $semesterCode = $courseParts[1];

            deleteRegistration($_SESSION["studentId"], $courseCode, $semesterCode);
        }

        header("Location: currentRegistration.php");
        exit();
    }
}



?>

<main class="container w-75">
    <h1 class="text-center my-3">Course Registration</h1>
    <p>Hello, <b><?php echo htmlspecialchars($_SESSION["Name"]); ?></b>! (Not you? Change user <a href="logout.php">here</a>)</p>
    
    <form action="" method="POST" onsubmit="return confirmDeleteSelected()">
    <?php if (!empty($groupedCourses)): ?>
        <p>Your current registrations are listed as follows:</p>
        <?php foreach ($groupedCourses as $semesterCode => $semesterData): ?>
            <table class="table" style="table-layout: fixed;">
                <thead>
                    <tr>
                        <th style="width: 100px;">Year</th>
                        <th style="width: 100px;">Term</th>
                        <th style="width: 150px;">Course Code</th>
                        <th style="width: 250px;">Course Title</th>
                        <th style="width: 100px;">Weekly Hours</th>
                        <th style="width: 50px;">Select</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($semesterData['courses'] as $course): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($semesterData['year']); ?></td>
                            <td><?php echo htmlspecialchars($semesterData['term']); ?></td>
                            <td><?php echo htmlspecialchars($course['CCode']); ?></td>
                            <td><?php echo htmlspecialchars($course['Title']); ?></td>
                            <td><?php echo htmlspecialchars($course['WeeklyHours']); ?></td>
                            <td>
                                <input type="checkbox" name="selectedCourses[]" value="<?php echo htmlspecialchars($course['CCode'] . '|' . $semesterCode); ?>" class="courseCheckbox">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p style="text-align: right;"><strong>Total Weekly Hours for <?php echo htmlspecialchars($semesterData['semester']); ?>: <?php echo htmlspecialchars($semesterData['totalHours']); ?> hours</strong></p>
        <?php endforeach; ?>
            <div class="row justify-content-end">
                <button type="submit" class="btn btn-primary col-2 mx-2">Delete Selected</button>
                <button type="reset" class="btn btn-secondary col-1 mx-2">Clear</button>
            </div>
        </form>
    <?php else: ?>
        <p>No courses registered yet.</p>
    <?php endif; ?>



<script>
function confirmDeleteSelected() {
    const checkboxes = document.querySelectorAll('.courseCheckbox');
    const confirmDelete = confirm("Are you sure you want to delete the selected registrations?");
    
    if (!confirmDelete) {
        // Uncheck all checkboxes if the user cancels
        checkboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
    }
    
    return confirmDelete;  // Return true if OK is clicked, false if Cancel is clicked
}
</script>


    
    
</main>

<?php include('./common/footer.php'); ?>
