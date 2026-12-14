<?php

require_once 'function.php';
require_once 'data.php';


echo "<h2>Format Duration</h2>";
echo formatDuration(6);



echo "<h2>Beginner Courses</h2>";

$beginner = getCoursesByLevel($resources, "Beginner");

foreach ($beginner as $course) {
    echo $course["title"] . "<br>";
}




echo "<h2>Course Summaries</h2>";

$summaries = getCourseSummaries($resources);

foreach ($summaries as $summary) {
    echo $summary . "<br>";
}




echo "<h2>Total Study Time</h2>";

$total = getTotalWeeks($resources);

echo "Total study time: " . $total . " weeks";

?>