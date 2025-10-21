<?php
$currentPage = 'courseSelection'; 
include("./common/header.php"); 

if(!isset($_SESSION["isValid"]))
{
    header("Location: Login.php");
    exit();
}

$semesters = getAllSemesters();

$semesterCode = isset($_GET['semesterCode']) ? $_GET['semesterCode'] : '17W';
$courses = getAvailableCourses($semesterCode, $_SESSION["studentId"]);
$registeredHours = getRegisteredHours($_SESSION["studentId"], $semesterCode)['totalWeeklyHours'];
$availableHours = 16 - $registeredHours;

$errorMessages = [];

// Define the custom term order for sorting
$termOrder = ['Winter' => 1, 'Summer' => 2, 'Fall' => 3];

// Sort the semesters by Year and then by Term (Winter > Summer > Fall)
usort($semesters, function($a, $b) use ($termOrder) {
    // First compare by Year
    if ($a['Year'] != $b['Year']) {
        return $a['Year'] <=> $b['Year'];
    }
    // If years are the same, compare by Term using the custom order
    return $termOrder[$a['Term']] <=> $termOrder[$b['Term']];
});

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST['selectedCourses'])) {
        $errorMessages[] = "Please select at least one course.";
    } else {
        $selectedCourses = $_POST['selectedCourses'];
        $selectedWeeklyHours = 0;

        foreach ($selectedCourses as $courseCode) {
            foreach ($courses as $course) {
                if ($course['CourseCode'] == $courseCode) {
                    $selectedWeeklyHours += $course['WeeklyHours'];
                }
            }
        }

        // Validate total hours do not exceed 16
        if ($selectedWeeklyHours + $registeredHours > 16) {
            $errorMessages[] = "The total weekly hours exceed the maximum of 16 hours. Please select fewer courses.";
        } else {
            foreach ($selectedCourses as $courseCode) {
                addNewRegistration($_SESSION["studentId"], $courseCode, $semesterCode);
            }

            // Refresh course data
            header("Location: courseSelection.php?semesterCode=" . urlencode($semesterCode));
            exit();
        }

    }
}
?>

<main class="container w-75">
    <h1 class="text-center my-3">Course Selection</h1>
    <p>Welcome, <b><?php echo htmlspecialchars($_SESSION["Name"]); ?></b>! (Not you? Change user <a href="logout.php">here</a>)</p>
    <p>You have registered <?php echo htmlspecialchars($registeredHours); ?> hours for the selected semester.</p>
    <p>You can register <?php echo htmlspecialchars($availableHours); ?> more hours of courses for the selected semester.</p>
    <p>Please note that the courses you have registered will not be displayed in the following list.</p>
    
    <?php if (!empty($errorMessages)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errorMessages as $message): ?>
                <p><?php echo htmlspecialchars($message); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="my-1 row">
        <form action="courseSelection.php" method="GET">
            <select name="semesterCode" class="form-select w-25" onchange="this.form.submit()">
                <?php foreach ($semesters as $semester): ?>
                    <option value="<?php echo htmlspecialchars($semester['SemesterCode']); ?>"
                        <?php echo $semester['SemesterCode'] == $semesterCode ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($semester['Year']) . " " . htmlspecialchars($semester['Term']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    
    <div class="row">
        <form action="" method="POST">
            <input type="hidden" name="semesterCode" value="<?php echo htmlspecialchars($semesterCode); ?>">
            <table class="table">
                <thead>
                    <tr>
                        <th>Course Code</th>
                        <th>Title</th>
                        <th>Weekly Hours</th>
                        <th>Select Course</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($courses as $course): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($course['CourseCode']); ?></td>
                            <td><?php echo htmlspecialchars($course['Title']); ?></td>
                            <td><?php echo htmlspecialchars($course['WeeklyHours']); ?></td>
                            <td>
                                <input type="checkbox" name="selectedCourses[]" value="<?php echo htmlspecialchars($course['CourseCode']); ?>">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="row justify-content-end">
                <button type="submit" class="btn btn-primary col-1 mx-2">Submit</button>
                <button type="reset" class="btn btn-secondary col-1 mx-2 me-5">Clear</button>
            </div>
        </form>
    </div>
</main>

<?php include('./common/footer.php'); ?>