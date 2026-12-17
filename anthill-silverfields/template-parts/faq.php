<section class="section luxury-faq" id="faq">

    <!-- EDITABLE SECTION HEADING -->

    <h2 class="normal-case">

        <?php echo esc_html(get_theme_mod(
            'anthill_faq_heading',
            'FAQs'
        )); ?>

    </h2>


    <!-- EDITABLE SECTION DESCRIPTION -->

    <p class="intro faq-intro">

        <?php echo esc_html(get_theme_mod(
            'anthill_faq_description',
            'Everything you need to know about Silverfields.'
        )); ?>

    </p>


    <!-- FAQ ACCORDION -->

    <div class="luxury-faq-list">

        <?php

        $faqItems = [

            [
                'Where is Anthill Silverfields located?',
                'Anthill Silverfields is located at Bellikere, off Varthur',
                'map-pin'
            ],

            [
                'What approvals does the project have?',
                'Please contact the project team for confirmed approval details.',
                'shield-check'
            ],

            [
                'What are the available plot sizes?',
                'Please request the latest plot availability.',
                'ruler'
            ],

            [
                'What are the amenities offered?',
                'See the amenities section above.',
                'trees'
            ],

            [
                'How can I book a plot?',
                'Use the enquiry form to request booking information.',
                'calendar-check'
            ]

        ];


        foreach ($faqItems as $index => [
            $defaultQuestion,
            $defaultAnswer,
            $icon
        ]):

            $item = $index + 1;

            $question = get_theme_mod(
                'anthill_faq_' . $item . '_question',
                $defaultQuestion
            );

            $answer = get_theme_mod(
                'anthill_faq_' . $item . '_answer',
                $defaultAnswer
            );

        ?>


            <details class="luxury-faq-item"
                     name="silverfields-faq"
                     <?php echo $index === 0 ? 'open' : ''; ?>>


                <summary class="faq-question">

                    <!-- FAQ NUMBER -->

                    <span class="faq-number">

                        <?php echo esc_html(
                            str_pad(
                                $item,
                                2,
                                '0',
                                STR_PAD_LEFT
                            )
                        ); ?>

                    </span>


                    <span class="faq-separator"></span>


                    <!-- FAQ ICON -->

                    <span class="faq-icon">

                        <i data-lucide="<?php echo esc_attr($icon); ?>"
                           aria-hidden="true"></i>

                    </span>


                    <!-- EDITABLE QUESTION -->

                    <span class="faq-question-text">

                        <?php echo esc_html($question); ?>

                    </span>


                    <!-- ACCORDION TOGGLE -->

                    <span class="faq-toggle"
                          aria-hidden="true"></span>

                </summary>


                <!-- EDITABLE ANSWER -->

                <div class="faq-native-answer">

                    <p>

                        <?php echo nl2br(
                            esc_html($answer)
                        ); ?>

                    </p>

                </div>

            </details>

        <?php endforeach; ?>

    </div>

</section>