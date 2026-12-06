<!DOCTYPE html>

<html lang="en">
<!--
    Name:Danelia Voigt
    Date: November 14, 2026
    Course: Introduction to Web Design and Development 
    Description: Contact page for the Energy and Matter in Ecosystems website. Includes the contact form.
    -->

<head>
    <link rel="stylesheet" href="nav.css">
    <!--Sets the character encoding -->

    <meta charset="UTF-8">

    <!--Sets the viewport to ensure proper scaling on different devices -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!--Sets the title of the webpage browser tab -->

    <title>Contact Me | Energy and Matter in Ecosystems</title>
    <link rel="icon" type="image/png" href="images/ecosystem-logo.png?v=4">

    <!-- Custom font used here -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet">


    <!--Links to an external CSS stylesheet for styling the webpage -->

    <link rel="stylesheet" href="style.css">
</head>

<body class="contact-page">

    <!--section that contains logo and navigation -->
    <?php include 'header.php'; ?>

    <!-- Main content for the Contact page -->
    <main>
        <!-- Contact Me banner -->
        <section class="contact-banner">
            <h1>Contact Me</h1>
        </section>

        <!--Contact Form -->
        <form class="contact-form">
            <label for="title">Title:</label>
            <select id="title" name="title" required>
                <option value="" disabled selected>Select your title</option>

                <option value="Mr.">Mr.</option>
                <option value="Ms.">Ms.</option>
                <option value="Mrs.">Mrs.</option>
                <option value="Dr">Dr.</option>
            </select>

            <!--Name field-->
            <label for="fullname">Full Name:</label>
            <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" required>

            <!--Email address field-->

            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email address" required>

            <!-- Subject Selection meue -->
            <label for="subject">Subject:</label>
            <select id="subject" name="subject" required>
                <option value="" disabled selected> Select a subject</option>
                <option value="general">General Question</option>
                <option value="feedback">Website Feedback</option>
                <option value="ecosystems">Question About Ecosystems</option>
                <option value="other">Other</option>
            </select>
            <!-- Message field-->
            <label for="message">Message:</label>
            <textarea id="message" name="message" rows="5" placeholder="Enter your message here" required></textarea>
            <!-- Contact form submit button-->
            <button type="submit">Send</button>
        </form>
    </main>


    <!--Footer contains my name and current date -->
<?php include 'footer.php'; ?>

</body>

</html>