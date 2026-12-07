<?php

require_once 'function.php';
require_once 'function.php';

$courses = [

    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and JavaScript.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600",
        "alt" => "Web development code",
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],

    [
        "title" => "Programming",
        "description" => "Understand coding fundamentals.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",
        "alt" => "Programming screen",
        "category" => [
            "Level" => "Intermediate",
            "Length" => 7
        ]
    ],

    [
        "title" => "Database Systems",
        "description" => "Learn SQL and database concepts.",
        "image" => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=600",
        "alt" => "Database concepts",
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ]
    ]

];

$beginnerCourses = getCoursesByLevel($courses, "Beginner");

$courseSummaries = getCourseSummaries($courses);

$totalWeeks = getTotalWeeks($courses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Learning Resource Platform</title>
    <link rel="stylesheet" href="ws1.css">
</head>

<body>

    <h1>Student Learning Resource Platform</h1>

    <p>Where students can learn and explore :)</p>

    <nav>
        <ul>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#resources">Resources</a></li>
            <li><a href="#multimedia">Multimedia</a></li>
            <li><a href="#news">News</a></li>
        </ul>
    </nav>

    <main class="container">

        <section class="content">

            <section id="courses">

                <h2>Beginner Courses</h2>

                <?php

                foreach ($beginnerCourses as $course) {

                    echo "<article class='course'>";
                    echo "<img src='" . $course['image'] . "' alt='" . $course['alt'] . "' width='300'>";
                    echo "<h3>" . $course['title'] . "</h3>";
                    echo "<p>" . $course['description'] . "</p>";
                    echo "<p>Level: " . $course['category']['Level'] . "</p>";
                    echo "<p>Length: " . formatDuration($course['category']['Length']) . "</p>";
                    echo "</article>";
                }

                ?>

            </section>

            <section id="resources">

                <h2>Learning Resources</h2>

                <figure>

                    <img
                        src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=1000"
                        alt="Students studying together"
                        width="700">

                    <figcaption>
                        Students using online learning resources.
                    </figcaption>

                </figure>

                <ul>
                    <li>E-books</li>
                    <li>Lecture Notes</li>
                    <li>Past Questions</li>
                    <li>Tutorial Videos</li>
                </ul>

            </section>

            <section>

                <h2>Course At A Glance</h2>

                <ul>

                    <?php

                    foreach ($courseSummaries as $summary) {
                        echo "<li>$summary</li>";
                    }

                    ?>

                </ul>

            </section>

            <section>

                <?php
                echo "<p>Total study time: " . $totalWeeks . " weeks</p>";
                ?>

            </section>

            <section id="multimedia">

                <h2>Learning Multimedia</h2>

                <h3>Educational Video</h3>

                <video controls width="100%">
                    <source src="sample-video.mp4" type="video/mp4">
                </video>

                <h3>Educational Podcast</h3>

                <audio controls>
                    <source src="sample-audio.mp3" type="audio/mpeg">
                </audio>

            </section>

            <section id="news">

                <h2>Latest Announcements</h2>

                <article>
                    <h3>Assignment Submission</h3>
                    <p>Submit Workshop 1 before Friday.</p>
                </article>

                <article>
                    <h3>Guest Lecture</h3>
                    <p>Join the web development seminar next week.</p>
                </article>

            </section>

        </section>

        <aside class="sidebar">

            <h2>Contact</h2>

            <p>Email: np03cs4a@heraldcollege.edu</p>

        </aside>

    </main>

    <footer>
        <p>© 2026 Student Learning Resource Platform</p>
    </footer>

</body>
</html>
90