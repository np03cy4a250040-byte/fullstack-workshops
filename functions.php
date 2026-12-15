<?php

// 1. Turns a number into text: 6 -> "6 weeks", 1 -> "1 week"
function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// 2. Keeps only the courses at one level (array_filter = keep some)
//    Week 4: rows now come from the database, so the keys are flat
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["LevelName"] === $level
  );
}

// 3. Builds the "Title (Length)" lines (array_map = change each one)
function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["Title"] . " (" . $course["LengthWeeks"] . ")",
    $courses
  );
}

// 4. Adds up all the course lengths (array_reduce = add up into one value)
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["LengthWeeks"],
    0
  );
}
