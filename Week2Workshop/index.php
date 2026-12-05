<?php	$featuredCourses = [
    [
        "title" => "CyberShield Lab (Cybersecurity & Digital Defense)",
        "description" => "Covers network security, encryption basics, how phishing and SQL injection attacks work, and Linux command-line fundamentals.",
        "image" => "assets/cybersecurity.jpg",
        "alt" => "CyberShield",
        "figcaption" => "Learn Cybersecurity & Digital Defense.",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "AlgoVisual (Data Structures & Algorithms)",
        "description" => "Breaks down abstract computer science theory—like sorting algorithms, binary search trees, recursion, and Big-O notation—using visual step-by-step traces.",
        "image" => "assets/datastructure.jpg",
        "alt" => "Data Structures",
        "figcaption" => "Learn Data Structures & Algorithms.",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "AI & Data Atlas (Artificial Intelligence & Machine Learning)",
        "description" => "Explains how neural networks, large language models, and training datasets work in plain language, paired with AI ethics discussions.",
        "image" => "assets/ai.jpg",
        "alt" => "AI & Data",
        "figcaption" => "Learn Artificial Intelligence & Machine Learning.",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title" => "Systems & NetHub (Operating Systems, Hardware & Networking)",
        "description" => "Focuses on how computers actually work under the hood—CPU architecture, memory management, Git version control, and internet protocols.",
        "image" => "assets/nethub.jpg",
        "alt" => "Systems & NetHub",
        "figcaption" => "Learn Operating Systems, Hardware & Networking.",
        "category" => [
            "Level" => "Advanced",
            "Length" => "1 week"
        ]
    ]
];
$beginnerCourses = array_filter($featuredCourses,fn($course) => $course["category"]["Level"] === "Beginner");

$courseSummaries = array_map(fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",$featuredCourses);

$totalWeeks = array_reduce($featuredCourses,fn($total, $course) => $total + (int) $course["category"]["Length"],0);

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Student Learning Resource Platform</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<header>
		<nav>
			<h1 id="mainTitle">BitBase</h1>
			<ul class="navLinks">
			<li><a href="#about"> About Us</a></li>
			<li><a href="#course"> Enrolled Courses</a></li>
			<li><a href="#multimedia"> Lectures</a></li>
			<li><a href="#footer"> Contact</a></li>		
		    </ul>
		</nav>
		<h2 id="about">BitBase is an open-access Computer Science learning platform created for students. 
		Instead of digging through scattered lecture slides and dense textbooks, you get structured study guides, 
		interactive architecture diagrams, and bite-sized multimedia breakdowns in one place.
		</h2>
	</header>
<main>
	<div class="layout">
		<section id="course">
	<?php foreach ($featuredCourses as $course): ?>
					<article class="content">
						<h3><?= $course["title"] ?></h3>
						<p>
							<strong>Level:</strong> <?= $course["category"]["Level"] ?> | 
							<strong>Duration:</strong> <?= $course["category"]["Length"]?>
						</p>
						<p><?= $course["description"]?></p>
						<figure>
							<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>" style="width:100%"></figure>
							<figcaption><?= $course["figcaption"] ?></figcaption>
						</figure>
					</article>
	<?php  endforeach; ?>			
	</section>
	<div class="ClassSummaries">
		<h2>Course Summary</h2>
		<ul>
			<?php foreach($courseSummaries as $course): ?>
			<li><?=$course?></li>
		<?php endforeach; ?>
		</ul>
	<p><?= "Total study time: " . $totalWeeks . " weeks"?></p>
	</div>
<aside class="side">
	<div class="BeginnerClass">
		<h2>Beginner Courses</h2>
		<?php foreach ($beginnerCourses as $course): ?>
				<h3><?= $course["title"] ?></h3>
						<p>
							<strong>Level:</strong> <?= $course["category"]["Level"] ?> | 
							<strong>Duration:</strong> <?= $course["category"]["Length"]?>
						</p>
						<p><?= $course["description"]?></p>
						<figure>
							<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>" style="width:100%"></figure>
							<figcaption><?= $course["figcaption"] ?></figcaption>
		<?php  endforeach; ?>	
	</div>
	<div class="deadlines">
		<h3>Upcoming Deadlines</h3>
		<ul>
				<li><strong>Nov 30:</strong> CyberShield Linux Permissions Lab</li>
				<li><strong>Dec 04:</strong> AlgoVisual Binary Search Tree Trace</li>
				<li><strong>Dec 09:</strong> Systems &amp; NetHub Socket Programming Quiz</li>
				<li><strong>Dec 14:</strong> AI &amp; Data Atlas Ethics Case Study</li>
		</ul>
	</div>
	<div class="notice">
		<h3>Notice</h3>
		<ul>
					<li><strong>Peer Study Group:</strong> Meets every Friday at 4:00 PM in Lab 204.</li>
					<li><strong>New Notes Uploaded:</strong> OSI 7-Layer Cheat Sheet is now live.</li>
					<li><strong>Exam Prep:</strong> Practice problem sets release next Monday.</li>
		</ul>
	</div>
	</aside>
	</div>
	<section id="multimedia">
      <h2>Recorded Lectures &amp; Study Audio</h2>
      <article class="content">
        <h3>Lecture: AI & Machine Learning</h3>
        <video controls width="100%" preload="metadata">
          <source src="assets/AI_learning.mp4" type="video/mp4">
          Your browser does not support HTML5 video.
        </video>
        <h3>Audio Summary: TCP vs. UDP Networking</h3>
    <audio controls style="width: 100%;">
      <source src="assets/audio.mp3" type="audio/mpeg">
      Your browser does not support HTML5 audio.
    </audio>
      </article>
      </section>
  	</main>
	<footer id="footer">
		<p>&copy; 2026 Bit. All rights reserved</p>
		<h4>Contacts</h4>
			<p>9840217686</p>
			<p>herald@gmail.com</p>
	</footer>
</body>
</html>