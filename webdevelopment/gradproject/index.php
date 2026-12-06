<!DOCTYPE html>

<html lang="en">
<!--
    Name:Danelia Voigt
    File: index.html
    Date: November 14, 2026
    Course: Introduction to Web Design and Development
    Homepage for Energy and Matter in Ecosystems website. Includes a hero section, introduction, and links to the main topics.

    -->

<head>
    <!--Sets the character encoding -->

    <meta charset="UTF-8">

    <!--Sets the viewport to ensure proper scaling on different devices -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!--Sets the title of the webpage browser tab -->

    <title>Energy and Matter in Ecosystems</title>



    <!--Links to an external CSS stylesheet for styling the webpage -->

    <!--Custome font used here -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="nav.css">
</head>

<body>
    <!--section that contains logo and navigation -->
    <?php include 'header.php'; ?>
    <main>
        <section class="hero">

            <h1 class="hero-title">Energy and Matter in Ecosystems</h1>
            <p class="hero-description">
                Discover how energy flows and matter cycles through ecosystems.
            </p>

            <a class="hero-button" href="#topics"> Explore Topics</a>


            <img class="hero-image" src="images/ecosystem-hero.jpg" alt="Deer drinking water in a forest ecosystem">

        </section>

        <!--Hero image attribution -->
        <p class="photo-credit">
            Photo by <a href="https://unsplash.com/@allbeck">Jan Allbeck</a>
            on
            <a
                href="https://unsplash.com/photos/a-deer-and-two-fawns-drink-water-by-green-trees-MrYHvotoPE">Unsplash</a>
        </p>


        <section class="introduction">



            <!--section that contains: heading  -->

            <h2>Energy flows through an ecosystem. Matter keeps recycling. Why?</h2>

            <p>This website is a resource for learning how energy flows through ecosystems.
                and how matter is recycled through nutrient cycles. We will explore how food
                chains and food webs show the movement of energy between organisms, why
                less energy is available as you move up a trophic level, and the roles of
                scavengers, detritivores, and decomposers. We will also learn how important
                nutrients, including carbon, nitrogen, and phosphorus, move between living organisms and the
                environment.
                This
                website is organized in short sections with visuals and examples to make the concepts easy to follow and
                understand.
            </p>



        </section>



        <section id="topics">
            <div class="topic-card">
                <img src="images/food-web.png" alt="Food web showing feeding relationships among organisms">
                <h3>Food Chains and Food Webs</h3>
                <a href="project.html#food-webs">Explore</a>
            </div>
            <div class="topic-card">
                <img src="images/energy-pyramid.png" alt="Energy pyramid showing trophic levels and energy transfer">
                <h3>Trophic Levels</h3>
                <a href="project.html#energy-pyramids">Explore</a>
            </div>
            <div class="topic-card">
                <img src="images/decomposers-diagram.png"
                    alt="Diagram illustrating organisms involved in decomposition">
                <h3>Scavengers, Detritivores, and Decomposers</h3>
                <a href="project.html#decomposers">Explore</a>
            </div>
            <div class="topic-card">
                <img src="images/nutrient-cycles.png"
                    alt="Diagram illustrating how nutrients cycle through an ecosystem">
                <h3>Nutrient Cycles</h3>
                <a href="project.html#nutrient-cycles">Explore</a>
            </div>


            <blockquote>Energy flows. Matter cycles.</blockquote>

        </section>

    </main>

    <!--Footer contains my name and current date -->
    <?php include 'footer.php'; ?>
</body>

</html>