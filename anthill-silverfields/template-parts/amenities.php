<section class="section green" id="amenities">

    <!-- EDITABLE EYEBROW -->

    <p class="eyebrow">

        <?php echo esc_html(get_theme_mod(
            'anthill_amenities_eyebrow',
            'Amenities'
        )); ?>

    </p>


    <!-- EDITABLE HEADING -->

    <h2>

        <?php echo esc_html(get_theme_mod(
            'anthill_amenities_heading_one',
            'Under the greens of'
        )); ?>

        <br>

        <?php echo esc_html(get_theme_mod(
            'anthill_amenities_heading_two',
            'Tranquissa and Serenia'
        )); ?>

    </h2>


    <!-- EDITABLE DESCRIPTION -->

    <p class="intro narrow">

        <?php echo esc_html(get_theme_mod(
            'anthill_amenities_description',
            'Thoughtfully curated open spaces designed for movement, connection, and quiet retreat — where leisure feels effortless and every moment extends beyond the walls of home.'
        )); ?>

    </p>


    <?php

    $amenityGroups = [

        'activities' => [

            'title' => 'Activities',

            'items' => [

                ['Children’s play areas', 'baby'],

                ['Jogging & walking tracks', 'footprints'],

                ['Outdoor gym (Torque)', 'dumbbell'],

                ['Yoga deck', 'person-standing'],

                ['Basketball court', 'basketball'],

                ['Skating rink', 'bike']

            ]

        ],

        'parks' => [

            'title' => 'Parks & Gardens',

            'items' => [

                ['Pet zones', 'paw-print'],

                ['Multipurpose lawn', 'leaf'],

                ['Gazebo', 'house'],

                ['Amphitheatre (Ragaa)', 'theater'],

                ['Plaza (Windchimes)', 'music'],

                ['Landscaped parks & gardens', 'trees'],

                ['Water features & fountain', 'waves'],

                ['Sensory garden', 'flower-2'],

                ['Discovery garden', 'sprout'],

                ['Miyawaki forest', 'tree-pine'],

                ['Senior citizen park & seating areas', 'armchair'],

                ['Tree-lined wide internal roads', 'route']

            ]

        ]

    ];


    foreach ($amenityGroups as $group => $data):

    ?>


        <!-- EDITABLE GROUP HEADING -->

        <div class="group-title">

            <span>

                <?php echo esc_html(get_theme_mod(
                    'anthill_amenities_' . $group,
                    $data['title']
                )); ?>

            </span>

        </div>


        <!-- ANIMATED AMENITIES GRID -->

        <div class="amenities animated-amenities">

            <?php

            foreach ($data['items'] as $index => [
                $defaultName,
                $icon
            ]):

                $name = get_theme_mod(
                    'anthill_amenity_' . $group . '_' . ($index + 1),
                    $defaultName
                );

            ?>


                <div class="amenity-draw"
                     style="--draw-delay: <?php echo esc_attr(($index % 6) * 150); ?>ms;">


                    <div class="amenity-icon-wrap">

                        <i data-lucide="<?php echo esc_attr($icon); ?>"
                           class="draw-icon"
                           aria-hidden="true"></i>

                    </div>


                    <span class="amenity-name">

                        <?php echo esc_html($name); ?>

                    </span>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endforeach; ?>

</section>