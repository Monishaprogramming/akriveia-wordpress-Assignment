<section class="section ruled location-section"
         id="location">

    <!-- EDITABLE SECTION HEADING -->

    <h2>

        <?php echo esc_html(get_theme_mod(
            'anthill_location_heading',
            'Location Advantages'
        )); ?>

    </h2>


    <div class="split location">

        <!-- EDITABLE LOCATION MAP -->

        <div class="map-zoom premium-map">

            <?php anthill_custom_image(
                'anthill_location_image',
                'location.jpg',
                'Location reference map'
            ); ?>


            <!-- MAP CORNERS -->

            <span class="map-corner top-left"></span>

            <span class="map-corner top-right"></span>

            <span class="map-corner bottom-left"></span>

            <span class="map-corner bottom-right"></span>


            <!-- EDITABLE MAP CAPTION -->

            <div class="map-caption">

                <span>

                    <?php echo esc_html(get_theme_mod(
                        'anthill_location_caption',
                        'ANTHILL SILVERFIELDS'
                    )); ?>

                </span>


                <small>

                    <?php echo esc_html(get_theme_mod(
                        'anthill_location_subtitle',
                        'Perfectly Connected Living'
                    )); ?>

                </small>

            </div>

        </div>


        <!-- EDITABLE LOCATION ACCORDION -->

        <div class="location-list">

            <?php

            $locationItems = [

                [
                    'business',
                    'Business Parks',
                    'Details to be confirmed.',
                    'building-2'
                ],

                [
                    'shopping',
                    'Shopping & Leisure',
                    'Details to be confirmed.',
                    'shopping-bag'
                ],

                [
                    'hospitals',
                    'Hospitals',
                    'Details to be confirmed.',
                    'hospital'
                ],

                [
                    'education',
                    'Education',
                    'Details to be confirmed.',
                    'graduation-cap'
                ],

                [
                    'connectivity',
                    'Connectivity',
                    "Varthur - 10 Mins\nSarjapura - 10 Mins\nSarjapur Metro (Proposed) - 15 Mins\nWhitefield - 30 Mins\nCarmelaram Railway Station - 30 Mins",
                    'route'
                ]

            ];

            foreach ($locationItems as $index => [
                $key,
                $defaultTitle,
                $defaultDescription,
                $icon
            ]):

                $title = get_theme_mod(
                    'anthill_location_' . $key . '_title',
                    $defaultTitle
                );

                $description = get_theme_mod(
                    'anthill_location_' . $key . '_description',
                    $defaultDescription
                );

            ?>


                <details class="location-card"
                         name="location-category"
                         <?php echo $index === 4 ? 'open' : ''; ?>>

                    <summary>

                        <i data-lucide="<?php echo esc_attr($icon); ?>"
                           class="location-icon"
                           aria-hidden="true"></i>


                        <span>

                            <?php echo esc_html($title); ?>

                        </span>

                    </summary>


                    <div class="answer">

                        <?php echo nl2br(
                            esc_html($description)
                        ); ?>

                    </div>

                </details>

            <?php endforeach; ?>

        </div>

    </div>

</section>