<!DOCTYPE html>
<html>
<head>
    <title>About Me</title>
</head>
<body>
<?php
$name = "Mina Carbajal";
$studentType = "Graduate student";
$degreeProgram = "M.S. of Data Science";
$school = "Clayton State University";
$bookGenres = ["Fantasy", "Historical Fiction", "Mystery", "Romance", "Horror"];
$learnedLanguages = ["Spanish", "French", "Japanese"];
$targetLanguages = ["Mandarin Chinese", "PHP!"];

print "<h2>Introduction</h2>\n";
echo "<p>Hello! My name is <b>$name</b>.</p>\n";
echo "<p>I am a $studentType in my final semester of the $degreeProgram program here at $school.</p>\n";
print "<hr>\n";
print "<h2>Interests & Studies</h2>\n";
echo "<h3>Favorite Book Genres:</h3>\n";
echo "<p>I recently picked up reading again as a hobby. I used to read <i>so</i> much when I was younger and really wanted to go back to that. These are some of the genres that I enjoy reading at the moment!</p>\n";
echo "<ul>\n";
foreach ($bookGenres as $genre) {
    print "  <li>$genre</li>\n";
}
echo "</ul>\n";
print "<h3>Languages:</h3>\n";
echo "<p>I also love learning languages! Below are some that I've studied for multiple years already, as well as ones I have just started learning.</p>\n";
echo "<p><strong>Languages I've learned/practiced:</strong></p>\n";
echo "<ul>\n";
foreach ($learnedLanguages as $lang) {
    print "  <li>$lang</li>\n";
}
echo "</ul>\n";
print "<p><strong>Languages I am a beginner in:</strong></p>\n";
print "<ul>\n";
foreach ($targetLanguages as $lang) {
    echo "  <li>$lang</li>\n";
}
print "</ul>\n";
print "<p>That's all for now, thanks for stopping by!</p>\n";
?>
</body>
</html>