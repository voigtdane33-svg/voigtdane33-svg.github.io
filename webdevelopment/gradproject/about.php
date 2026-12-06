<!DOCTYPE html>

<html lang="en">
<!--
    Name:Danelia Voigt
    Date: October 17, 2026
    File: about.html
    Course: Introduction to Web Design and Development 
    Description: Reusable HTML Template
    -->

<head>
    <!--Sets the character encoding -->

    <meta charset="UTF-8">

    <!--Sets the viewport to ensure proper scaling on different devices -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!--Sets the title of the webpage browser tab -->

    <title>About Me | Energy and Matter in Ecosystems</title>

    <!-- Website Favicon-->
    <link rel="icon" type="image/x-icon" href="favicon.ico?v=3">

    <!-- Custom font used here -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet">



    <!--Links to an external CSS stylesheet for styling the webpage -->

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="nav.css">
</head>

<body class="about-page">
  <?php include 'header.php'; ?>

    <main>
        <section class="about">
            <h1>Danelia Voigt</h1>
            <!-- Grid container for bio and education-->
            <div class="about-grid">

                <div class="about-intro">
                    <img src="images/teacher-headshot.jpeg" alt="Portrait of Mrs. Voigt, science teacher"
                        class="teacher-photo">
                    <div class="about-text">


                        <p>Hello! My name is Danelia Voigt and I am a science teacher at Belleville West High School in
                            Southern
                            Illinois, where I teach Biology/Ecology and Human Biology. I have been teaching science for
                            three
                            years and currently teach the ecology concepts highlighted on this website.</p>

                        <p>I design much of my own instructional material, focusing on making science accessible,
                            understandable, and connected to students' everyday lives. My interest in instructional
                            design
                            and
                            educational technology influences how I develop and present content to support students with
                            different learning needs.</p>

                        <a href="documents/Voigt%20Resume.pdf" class="resume-link">Download Resume</a>
                    </div> <!--Closes about-text-->
                </div> <!--Closes about-intro-->
                <div class="education">
                    <h2>Education &amp; Background</h2>
                    <ul class="education-list">
                        <li>University of Missouri - Educational Specialist (Ed.S.)
                            in Learning technologies and Design (in progress)
                        </li>
                        <li>Mississippi State University - Master's Degree
                            in Secondary Education
                        </li>
                        <li>Troy University - bachelor's Degree
                            in Social Science
                        </li>
                        <li>United States Air Force Veteran</li>
                    </ul>
                </div> <!--Closes education-->
            </div> <!--Closes about-grid-->

        </section> <!--Closes about-->
        <section class="about-media">


            <h2>Explore Energy and Matter in Ecosystems</h2>
            <p>Watch this short introduction to our website.</p>
            <video class="ecosystem-video" controls>
                <source src="videos/ecosystems-video.mp4" type="video/mp4">
                Your browser does not support HTML video.
            </video>
        </section>
    </main>

    <!--Footer contains my name,current date, and contact information-->
    <?php include 'footer.php'; ?>

</body>

</html>