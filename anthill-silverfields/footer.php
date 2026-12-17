<footer class="footer luxury-footer">

    <div class="luxury-footer-grid">

        <!-- COLUMN 1 - BRAND -->

        <div class="lf-brand">

            <a class="lf-logo"

               href="<?php echo esc_url(get_theme_mod(
                   'anthill_footer_logo_link',
                   home_url('/#home')
               )); ?>">

                <?php anthill_custom_image(
                    'anthill_footer_logo',
                    'logo.png',
                    'Anthill'
                ); ?>

            </a>


            <p>

                <?php echo nl2br(esc_html(get_theme_mod(
                    'anthill_footer_description',
                    "Thoughtfully planned spaces.\nTimeless living."
                ))); ?>

            </p>


            <span class="lf-social-title">

                <?php echo esc_html(get_theme_mod(
                    'anthill_footer_social_heading',
                    'FOLLOW US'
                )); ?>

            </span>


            <!-- EDITABLE SOCIAL MEDIA LINKS -->

            <?php

            $socialLinks = [

                ['Instagram', 'instagram'],
                ['Facebook', 'facebook'],
                ['LinkedIn', 'linkedin'],
                ['YouTube', 'youtube']

            ];

            ?>


            <div class="lf-socials">

                <?php foreach ($socialLinks as [$name, $icon]):

                    $url = get_theme_mod(
                        'anthill_footer_' . $icon,
                        ''
                    );

                ?>

                    <?php if (!empty($url)): ?>

                        <a href="<?php echo esc_url($url); ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="<?php echo esc_attr($name); ?>"
                           title="<?php echo esc_attr($name); ?>">

                            <i class="fa-brands fa-<?php echo esc_attr($icon); ?>"
                               aria-hidden="true"></i>

                        </a>

                    <?php else: ?>

                        <span class="lf-social-placeholder"
                              role="img"
                              title="<?php echo esc_attr($name . ' - Coming soon'); ?>"
                              aria-label="<?php echo esc_attr($name . ' - Coming soon'); ?>">

                            <i class="fa-brands fa-<?php echo esc_attr($icon); ?>"
                               aria-hidden="true"></i>

                        </span>

                    <?php endif; ?>

                <?php endforeach; ?>

            </div>

        </div>


        <!-- COLUMN 2 - QUICK LINKS -->

        <div class="lf-column">

            <h3>

                <?php echo esc_html(get_theme_mod(
                    'anthill_footer_quick_heading',
                    'Quick Links'
                )); ?>

            </h3>


            <nav class="lf-links"
                 aria-label="Footer navigation">

                <?php

                $footerLinks = [

                    ['home', 'Home'],
                    ['about', 'About Us'],
                    ['story', 'Our Story'],
                    ['projects', 'Projects'],
                    ['contact', 'Contact']

                ];

                foreach ($footerLinks as [$key, $defaultLabel]):

                    $label = get_theme_mod(
                        'anthill_footer_nav_' . $key . '_label',
                        $defaultLabel
                    );

                    $url = get_theme_mod(
                        'anthill_footer_nav_' . $key . '_url',
                        home_url('/#' . $key)
                    );

                ?>

                    <a href="<?php echo esc_url($url); ?>">

                        <i data-lucide="chevron-right"
                           aria-hidden="true"></i>

                        <?php echo esc_html($label); ?>

                    </a>

                <?php endforeach; ?>

            </nav>

        </div>


        <!-- COLUMN 3 - OFFICE ADDRESS -->

        <div class="lf-column">

            <h3>

                <?php echo esc_html(get_theme_mod(
                    'anthill_footer_office_heading',
                    'Office Address'
                )); ?>

            </h3>


            <div class="lf-contact-item">

                <i data-lucide="map-pin"
                   aria-hidden="true"></i>

                <p>

                    <?php echo nl2br(esc_html(get_theme_mod(
                        'anthill_footer_address',
                        "#227, 4th Cross, 10th Main,\nHAL 2nd Stage, Indiranagar,\nBangalore - 38."
                    ))); ?>

                </p>

            </div>


            <?php

            $footerEmail = sanitize_email(get_theme_mod(
                'anthill_footer_email',
                'info@anthillprojects.com'
            ));

            ?>


            <?php if (!empty($footerEmail)): ?>

                <a class="lf-contact-item"
                   href="<?php echo esc_url('mailto:' . $footerEmail); ?>">

                    <i data-lucide="mail"
                       aria-hidden="true"></i>

                    <span>

                        <?php echo esc_html($footerEmail); ?>

                    </span>

                </a>

            <?php endif; ?>

        </div>


        <!-- COLUMN 4 - CONNECT -->

        <div class="lf-column">

            <h3>

                <?php echo esc_html(get_theme_mod(
                    'anthill_footer_connect_heading',
                    "Let's Connect"
                )); ?>

            </h3>


            <p>

                <?php echo esc_html(get_theme_mod(
                    'anthill_footer_connect_description',
                    'Your journey towards a better tomorrow begins here.'
                )); ?>

            </p>


            <?php

            $footerCtaLink = get_theme_mod(
                'anthill_footer_cta_link',
                home_url('/#contact')
            );

            ?>


            <a class="lf-visit-btn"

               <?php if (in_array(
                   $footerCtaLink,
                   [home_url('/#contact'), '#contact'],
                   true
               )): ?>

                   id="footerSiteVisit"

               <?php endif; ?>

               href="<?php echo esc_url($footerCtaLink); ?>">

                <i data-lucide="calendar-days"
                   aria-hidden="true"></i>


                <span>

                    <?php echo esc_html(get_theme_mod(
                        'anthill_footer_cta_text',
                        'Book a Site Visit'
                    )); ?>

                </span>


                <i data-lucide="arrow-up-right"
                   aria-hidden="true"></i>

            </a>

        </div>

    </div>


    <!-- EDITABLE DISCLAIMER -->

    <div class="lf-disclaimer">

        <p>

            <strong>

                <?php echo esc_html(get_theme_mod(
                    'anthill_footer_disclaimer_heading',
                    'Disclaimer:'
                )); ?>

            </strong>

            <?php echo esc_html(get_theme_mod(
                'anthill_footer_disclaimer',
                'The images, illustrations, plans, and specifications contained herein are artistic impressions and are for representational purposes only.'
            )); ?>

        </p>

    </div>


    <!-- FOOTER BOTTOM -->

    <div class="lf-bottom">

        <!-- EDITABLE RERA NUMBER -->

        <span>

            RERA No:

            <?php echo esc_html(get_theme_mod(
                'anthill_footer_rera',
                'ACK/KA/RERA/1250/304/PR/220325/009061'
            )); ?>

        </span>


        <!-- AUTOMATIC COPYRIGHT YEAR -->

        <span>

            &copy; <?php echo esc_html(wp_date('Y')); ?>

            <?php echo esc_html(get_theme_mod(
                'anthill_footer_copyright',
                'All Rights Reserved. Anthill Projects'
            )); ?>

        </span>


        <!-- EDITABLE PRIVACY POLICY -->

        <?php

        $privacyText = get_theme_mod(
            'anthill_footer_privacy_text',
            'Privacy Policy'
        );

        $privacyLink = get_theme_mod(
            'anthill_footer_privacy_link',
            ''
        );

        ?>


        <?php if (!empty($privacyLink)): ?>

            <a href="<?php echo esc_url($privacyLink); ?>">

                <?php echo esc_html($privacyText); ?>

            </a>

        <?php else: ?>

            <span>

                <?php echo esc_html($privacyText); ?>

            </span>

        <?php endif; ?>

    </div>

</footer>
<!-- GET PRICE POPUP -->

<dialog class="plot-price-modal"
        id="plotPriceModal"
        aria-labelledby="plotPopupTitle">

    <div class="plot-modal-content">

        <button type="button"
                class="plot-modal-close"
                id="closePricePopup"
                aria-label="Close popup">

            <i data-lucide="x"></i>

        </button>

        <p class="plot-modal-eyebrow">
            ANTHILL SILVERFIELDS
        </p>

        <h2 id="plotPopupTitle">

    <?php echo esc_html(get_theme_mod(
        'anthill_plot_popup_heading',
        'Get Your Cost Sheet'
    )); ?>

</h2>

        <p class="plot-modal-description">

    <?php echo esc_html(get_theme_mod(
        'anthill_plot_popup_description',
        'Discover pricing for your preferred plot. Fill in your details and our team will contact you.'
    )); ?>

</p>

        <!-- Selected Plot Details -->

        <div class="plot-modal-selection">

            <i data-lucide="land-plot"></i>

            <div>

                <small>YOUR SELECTED CONFIGURATION</small>

                <strong id="popupPlotDimension">
                    30 × 40 ft.
                </strong>

                <span id="popupPlotArea">
                    1,200 sq. ft.
                </span>

            </div>

        </div>

        <!-- Enquiry Form -->

        <form class="plot-price-form"
      action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
      method="post">

    <input type="hidden"
           name="action"
           value="anthill_enquiry">

    <input type="hidden"
           name="kind"
           value="plot">

    <?php wp_nonce_field(
        'anthill_enquiry_submit',
        'anthill_nonce'
    ); ?>

    <input type="hidden"
           name="plot_dimension"
           id="formPlotDimension">

    <input type="hidden"
           name="plot_area"
           id="formPlotArea">

            <div class="plot-form-field">

                <label for="plotCustomerName">
                    Full Name
                </label>

                <input type="text"
                       id="plotCustomerName"
                       name="name"
                       placeholder="Enter your name"
                       autocomplete="name"
                       maxlength="100"
                       required>

            </div>

            <div class="plot-form-field">

                <label for="plotCustomerPhone">
                    Phone Number
                </label>

                <input type="tel"
                       id="plotCustomerPhone"
                       name="phone"
                       placeholder="Enter your mobile number"
                       autocomplete="tel"
                       maxlength="25"
                       required>

            </div>

            <div class="plot-form-field">

                <label for="plotCustomerEmail">
                    Email Address
                </label>

                <input type="email"
                       id="plotCustomerEmail"
                       name="email"
                       placeholder="Enter your email address"
                       autocomplete="email"
                       maxlength="254"
                       required>

            </div>

            <button type="submit"
        class="plot-price-btn">

                Request Price
                <i data-lucide="arrow-right"></i>

            </button>

        </form>

    </div>

</dialog>


<?php wp_footer(); ?>

</body>
</html>