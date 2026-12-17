<section class="section ruled social-section"
         id="clubhouse">

    <!-- EDITABLE EYEBROW -->

    <p class="eyebrow">

        <?php echo esc_html(get_theme_mod(
            'anthill_clubhouse_eyebrow',
            'Clubhouse'
        )); ?>

    </p>


    <!-- EDITABLE HEADING -->

    <h2>

        <?php echo esc_html(get_theme_mod(
            'anthill_clubhouse_heading',
            'The Social'
        )); ?>

    </h2>


    <!-- EDITABLE DESCRIPTION -->

    <p class="intro">

        <?php echo esc_html(get_theme_mod(
            'anthill_clubhouse_description',
            'Your elegant clubhouse. Evenings here turn into effortless gatherings, where conversations flow over soft music, laughter glows under amber lights, and memories take root in every corner. A place that nurtures connections and lets you create your own circle of belonging.'
        )); ?>

    </p>


    <!-- CLUBHOUSE GALLERY -->

    <div class="social-gallery-wrapper">

        <div class="social-gallery"
             id="socialGallery">

            <?php

            $clubhouseItems = [

                [
                    'badminton.png',
                    'Badminton Court',
                    'Play, compete and embrace an active lifestyle.',
                    'trophy'
                ],

                [
                    'gym.png',
                    'Gymnasium',
                    'Move, strengthen and make wellness a daily ritual.',
                    'dumbbell'
                ],

                [
                    'hall.png',
                    'Multipurpose Hall',
                    'Celebrate special moments in a welcoming space.',
                    'users'
                ]

            ];


            foreach ($clubhouseItems as $index => [
                $file,
                $defaultTitle,
                $defaultDescription,
                $icon
            ]):

                $item = $index + 1;

                $title = get_theme_mod(
                    'anthill_clubhouse_' . $item . '_title',
                    $defaultTitle
                );

                $description = get_theme_mod(
                    'anthill_clubhouse_' . $item . '_description',
                    $defaultDescription
                );

            ?>


                <button type="button"
                        class="social-card <?php echo $index === 0 ? 'active' : ''; ?>"
                        data-index="<?php echo esc_attr($index); ?>"
                        aria-pressed="<?php echo $index === 0 ? 'true' : 'false'; ?>">


                    <!-- EDITABLE GALLERY IMAGE -->

                    <?php anthill_custom_image(
                        'anthill_clubhouse_' . $item . '_image',
                        $file,
                        $title
                    ); ?>


                    <!-- CARD NUMBER -->

                    <span class="social-card-number">

                        <?php echo esc_html(
                            sprintf('%02d', $item)
                        ); ?>

                    </span>


                    <!-- EDITABLE CARD CONTENT -->

                    <div class="social-card-content">

                        <i data-lucide="<?php echo esc_attr($icon); ?>"
                           aria-hidden="true"></i>


                        <strong>

                            <?php echo esc_html($title); ?>

                        </strong>


                        <div class="social-card-description">

                            <span>

                                <?php echo esc_html($description); ?>

                            </span>

                        </div>

                    </div>


                    <!-- AUTOMATIC SLIDER PROGRESS -->

                    <div class="social-progress">

                        <span></span>

                    </div>

                </button>

            <?php endforeach; ?>

        </div>


        <!-- GALLERY CONTROLS -->

        <div class="social-controls">

            <button type="button"
                    id="socialPrev"
                    aria-label="Previous slide">

                <i data-lucide="chevron-left"></i>

            </button>


            <div class="social-dots">

                <?php foreach ($clubhouseItems as $index => $item): ?>

                    <button type="button"
                            class="social-dot <?php echo $index === 0 ? 'active' : ''; ?>"
                            data-slide="<?php echo esc_attr($index); ?>"
                            aria-label="Go to slide <?php echo esc_attr($index + 1); ?>"
                            aria-pressed="<?php echo $index === 0 ? 'true' : 'false'; ?>">

                    </button>

                <?php endforeach; ?>

            </div>


            <button type="button"
                    id="socialNext"
                    aria-label="Next slide">

                <i data-lucide="chevron-right"></i>

            </button>

        </div>


        <!-- EDITABLE GALLERY CAPTION -->

        <div class="social-gallery-caption">

            <span id="socialCount">
                01 / 03
            </span>

            —

            <?php echo esc_html(get_theme_mod(
                'anthill_clubhouse_caption',
                'EXPLORE THE SOCIAL'
            )); ?>

        </div>

    </div>

</section>