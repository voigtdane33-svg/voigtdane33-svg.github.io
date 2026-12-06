<!DOCTYPE html>

<html lang="en">
<!--
    Name:Danelia Voigt
    Date: November 14, 2026
    File: resources.html
    Course: Introduction to Web Design and Development
    Description: Ecosystem resources with citations and navigation
    -->

<head>
    <link rel="stylesheet" href="nav.css">
    <!--Sets the character encoding -->

    <meta charset="UTF-8">

    <!--Sets the viewport to ensure proper scaling on different devices -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!--Sets the title of the webpage browser tab -->

    <title>Resources | Energy and Matter in Ecosystems</title>

    <!-- Custom font used here -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet">



    <!--Links to an external CSS stylesheet for styling the webpage -->

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!--section that contains logo and navigation -->
    <?php include 'header.php'; ?>
    <main class="resources">
        <!-- Resources content  -->
        <h1>Ecosystem Resources</h1>
        <h2>Explore More About Ecosystems</h2>
        <!-- Introduction: first letter styled with a CSS pseudo-element-->
        <p class="intro">
            Explore these trusted resources to review key concepts and learn more
            about energy flow and matter cycling in ecosystems.

        </p>
        <div class="resource-grid">
            <!-- Resource 1: Food chains and food webs-->
            <article class="resource-card">

                <h3>Food Chains and Food Webs</h3>
                <p>
                    This is Khan Academy’s high school biology material. It explains producers, consumers, food chains,
                    food
                    webs, trophic levels, decomposers, and energy transfer using images and examples.
                </p>
                <p class="citation">
                    Khan Academy. (n.d.). <em>Food chains &amp; food webs.</em>
                    Khan Academy.
                </p>
                <a
                    href="https://www.khanacademy.org/science/how-we-interact-with-our-environment/x049400914d70a1b7:ecosystem/x049400914d70a1b7:energy-flow-through-ecosystems/a/food-chains-and-food-webs-article">

                    Explore Food Chains and Food Webs
                </a>
            </article>
            <!--Resource 2: Energy flow and the 10% Rule-->
            <article class="resource-card">
                <h3>Trophic Levels</h3>
                <p>
                    This resource explains the 10% rule, trophic levels, energy transfer, producers, and consumers. The
                    language
                    is student-friendly for those who need reading support.
                </p>
                <p class="citation">
                    National Geographic Society. (n.d.). <em>Energy flow and the 10% rule.</em> National
                    Geographic Education.

                </p>
                <a href="https://education.nationalgeographic.org/resource/energy-flow-and-10-percent-rule/">
                    Explore Trophic Levels
                </a>
            </article>
            <!--Resource 3: Decomposers-->
            <article class="resource-card">
                <h3>Scavengers, Detritivores, and Decomposers</h3>
                <p>
                    This resource explains the difference between decomposers and detritivores and focuses on how
                    decomposition
                    makes nutrients available to producers. It includes examples: earthworms, termites, and millipedes.

                </p>
                <p class="citation">
                    National Geographic Society. (n.d.). <em>Decomposers.</em>

                </p>
                <a href="https://education.nationalgeographic.org/resource/decomposers/">
                    Explore Decomposers
                </a>
            </article>
            <!--Resource 4: Introduction to biogeochemical cycles-->
            <article class="resource-card">

                <h3>Nutrient Cycles</h3>
                <p>
                    This website highlights how energy flows through ecosystems, while nutrients are recycled. It
                    introduces
                    carbon, nitrogen, phosphorus, and other cycles. It explains how matter moves between living and
                    nonliving
                    parts of an ecosystem.
                </p>
                <p class="citation">
                    Khan Academy. (n.d.). <em>Introduction to biogeochemical cycles.</em> Khan Academy.
                </p>
                <a
                    href="https://www.khanacademy.org/science/biology/ecology/biogeochemical-cycles/a/introduction-to-biogeochemical-cycles">

                    Nutrient Cycles
                </a>
            </article>
            <!--Resource 5: OpenStax biogeochemical cycles-->
            <article class="resource-card">
                <h3>OpenStax: Biogeochemical Cycles</h3>
                <p> This website explains how carbon, nitrogen, and phosphorus cycle through organisms and the
                    environment. It
                    includes diagrams showing how plants, animals, and decomposers help recycle matter in ecosystems.
                </p>
                <p class="citation">
                    Fowler, S., Roush, R., &amp; Wise, J. (2013).
                    Biogeochemical cycles. In <em>Concepts of Biology</em>.
                    OpenStax.

                </p>
                <a href="https://openstax.org/books/concepts-biology/pages/20-2-biogeochemical-cycles">


                    Explore Biogeochemical Cycles
                </a>
            </article>
        </div>
        <p class="citation">

        <blockquote>Energy flows. Matter cycles.</blockquote>

    </main>

    <!--Footer contains my name and current date -->
   <?php include 'footer.php'; ?>
</body>

</html>