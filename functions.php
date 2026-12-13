<?php

// 6 becomes "6 weeks"
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// keep courses of one level
function getCoursesByLevel($courses, $level) {
    return array_filter($courses, fn($c) => $c["category"]["Level"] === $level);
}

// make "Title (Length)" lines
function getCourseSummaries($courses) {
    return array_map(fn($c) => $c["title"] . " (" . formatDuration((int) $c["category"]["Length"]) . ")", $courses);
}

// add all the weeks
function getTotalWeeks($courses) {
    return array_reduce($courses, fn($total, $c) => $total + (int) $c["category"]["Length"], 0);
}