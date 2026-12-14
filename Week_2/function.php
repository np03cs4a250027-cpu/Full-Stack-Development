<?php
function formatDuration($weeks) {

    if ($weeks == 1) {
        return "1 week";
    } 
    else {
        return $weeks . " weeks";
    }

}



function getCoursesByLevel($resources, $level) {

    $filteredCourses = [];

    foreach ($resources as $resource) {

        if ($resource["Beginner_Courses"] == $level) {

            $filteredCourses[] = $resource;

        }

    }

    return $filteredCourses;

}

function getCourseSummaries($resources) {

    $courseSummaries = [];

    foreach ($resources as $resource) {

        $title = $resource["title"];

        $weeks = $resource["category"]["length"];

        $duration = formatDuration($weeks);

        $summary = $title . " (" . $duration . ")";

        $courseSummaries[] = $summary;

    }

    return $courseSummaries;

}

function getTotalWeeks($resources) {

    $totalWeeks = 0;

    foreach ($resources as $resource) {

        $weeks = (int) $resource["category"]["length"];

        $totalWeeks = $totalWeeks + $weeks;

    }

    return $totalWeeks;

}

?>
