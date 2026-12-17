<section class="section green cinematic-about"
         id="about">

    <!-- EDITABLE BACKGROUND IMAGE -->

    <div class="about-background"
         aria-hidden="true">

        <?php anthill_custom_image(
            'anthill_about_image',
            'Aerial_2_final.jpg',
            ''
        ); ?>

    </div>


    <!-- CINEMATIC OVERLAYS -->

    <div class="about-shade"></div>

    <div class="about-frame"></div>


    <!-- ABOUT CONTENT -->

    <div class="about-content">

        <!-- EDITABLE EYEBROW -->

        <p class="eyebrow">

            <?php echo esc_html(get_theme_mod(
                'anthill_about_eyebrow',
                'About Us'
            )); ?>

        </p>


        <!-- EDITABLE HEADING -->

        <h2>

            <?php echo esc_html(get_theme_mod(
                'anthill_about_heading_one',
                'Where passion'
            )); ?>

            <br>

            <?php echo esc_html(get_theme_mod(
                'anthill_about_heading_two',
                'drives delivery'
            )); ?>

        </h2>


        <!-- GLASS CONTENT CARD -->

        <div class="about-glass">

            <!-- EDITABLE COMPANY DESCRIPTION -->

            <p class="intro">

                <?php echo esc_html(get_theme_mod(
                    'anthill_about_description',
                    'AntHill is a Bangalore-based real estate development firm established in 2016, rooted in a five-decade legacy of civil engineering expertise. With a strong understanding of the city’s evolving landscape, land dynamics, and regulatory frameworks, AntHill specializes in premium-plotted developments that integrate thoughtful design, functional planning, and long-term value.'
                )); ?>

            </p>


            <div class="about-divider"></div>


            <!-- EDITABLE OUR STORY -->

            <p class="intro" id="story">

                <?php echo esc_html(get_theme_mod(
                    'anthill_about_story',
                    'The company draws inspiration from its namesake- the anthill- symbolizing collective strength, resilience, and purposeful construction. These values guide our approach to development: grounded, collaborative, and impact-driven.'
                )); ?>

            </p>


            <!-- EDITABLE LEGACY STATISTICS -->

            <div class="about-legacy">

                <div class="legacy-item">

                    <i data-lucide="landmark"
                       aria-hidden="true"></i>

                    <strong>

                        <?php echo esc_html(get_theme_mod(
                            'anthill_about_established_year',
                            '2016'
                        )); ?>

                    </strong>

                    <span>

                        <?php echo esc_html(get_theme_mod(
                            'anthill_about_established_label',
                            'Established'
                        )); ?>

                    </span>

                </div>


                <div class="legacy-separator"></div>


                <div class="legacy-item">

                    <i data-lucide="drafting-compass"
                       aria-hidden="true"></i>

                    <strong>

                        <?php echo esc_html(get_theme_mod(
                            'anthill_about_legacy_value',
                            '5 Decades'
                        )); ?>

                    </strong>

                    <span>

                        <?php echo esc_html(get_theme_mod(
                            'anthill_about_legacy_label',
                            'Engineering Legacy'
                        )); ?>

                    </span>

                </div>

            </div>

        </div>

    </div>

</section>