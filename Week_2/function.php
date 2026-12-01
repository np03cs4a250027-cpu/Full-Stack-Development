<?php

function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

function getCoursesByLevel($resources, $level) {
    return array_filter(
        $resources,
        fn($resource) => $resource["Beginner_Courses"] === $level
    );
}

function getCourseSummaries($resources) {
    return array_map(
        fn($resource) => $resource["title"] . " (" .
        formatDuration($resource["category"]["title_length"]) . ")",
        $resources
    );
}

function getTotalWeeks($resources) {
    return array_reduce(
        $resources,
        fn($total, $resource) => $total +
        (int) $resource["category"]["title_length"],
        0
    );
}

?>