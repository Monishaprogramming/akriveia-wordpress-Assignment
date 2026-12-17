<section class="section reveal project-overview"
         id="projects">

    <!-- SECTION HEADING -->

    <h1>

        <?php echo esc_html(
            get_theme_mod(
                'anthill_overview_heading',
                'Project Overview'
            )
        ); ?>

    </h1>


    <!-- PROJECT DESCRIPTION -->

    <p class="intro">

        <?php echo esc_html(
            get_theme_mod(
                'anthill_overview_description',
                'Anthill Silverfields is a premium plotted community where modern living is seamlessly wrapped in nature. Nestled near Bellikere, it blends thoughtful planning, lush landscapes, and future-ready infrastructure to create a serene yet well-connected place to build your forever home.'
            )
        ); ?>

    </p>


    <!-- CINEMATIC HIGHLIGHTS -->

    <div class="cinematic-highlights">

        <div class="highlights-background">

            <?php anthill_custom_image(
                'anthill_highlights_image',
                'highlights.jpg',
                'Aerial view of Silverfields'
            ); ?>

        </div>


        <div class="highlights-content">

            <h2>

                <?php echo esc_html(
                    get_theme_mod(
                        'anthill_highlights_heading',
                        'Highlights'
                    )
                ); ?>

            </h2>


            <div class="highlights-grid">

                <?php

                $highlightItems = [

                    [210, '', 'Premium Villas', 'house'],

                    [45, '%', 'Open Space', 'leaf'],

                    [15, '+', 'Amenities', 'sparkles'],

                    [12.65, '', 'Area Sanctuary', 'land-plot'],

                    [10, ' mins', 'From Varthur', 'route'],

                    [15, ' mins', 'From Sarjapur Metro', 'train-front']

                ];

                foreach ($highlightItems as $index => [
                    $defaultNumber,
                    $defaultSuffix,
                    $defaultLabel,
                    $icon
                ]):

                    $item = $index + 1;

                    $number = get_theme_mod(
                        'anthill_highlight_' . $item . '_number',
                        $defaultNumber
                    );

                    $suffix = trim(get_theme_mod(
                        'anthill_highlight_' . $item . '_suffix',
                        $defaultSuffix
                    ));

                    if ($suffix !== '' &&
                        !in_array($suffix, ['%', '+'], true)) {

                        $suffix = ' ' . $suffix;

                    }

                    $label = get_theme_mod(
                        'anthill_highlight_' . $item . '_label',
                        $defaultLabel
                    );

                ?>


                <div class="highlight-card"
                     style="--card-delay: <?php echo esc_attr($index * 100); ?>ms">

                    <i data-lucide="<?php echo esc_attr($icon); ?>"
                       class="highlight-icon"
                       aria-hidden="true"></i>


                    <strong class="highlight-counter"
                            data-target="<?php echo esc_attr($number); ?>"
                            data-suffix="<?php echo esc_attr($suffix); ?>">

                        <?php echo esc_html($number . $suffix); ?>

                    </strong>


                    <span class="highlight-label">

                        <?php echo esc_html($label); ?>

                    </span>

                    <span class="highlight-line"></span>

                </div>

                <?php endforeach; ?>

            </div>


            <!-- EDITABLE BROCHURE BUTTON -->

            <a class="btn highlight-brochure"
               href="<?php echo esc_url(
                   get_theme_mod(
                       'anthill_brochure_link',
                       home_url('/#enquiry')
                   )
               ); ?>">

                <i data-lucide="file-text"></i>

                <?php echo esc_html(
                    get_theme_mod(
                        'anthill_brochure_text',
                        'Request Brochure'
                    )
                ); ?>

            </a>

        </div>

    </div>

</section>