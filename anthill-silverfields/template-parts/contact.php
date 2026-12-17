<section class="section contact journey-contact"
         id="contact">

    <!-- EDITABLE SECTION HEADING -->

    <h2>

        <?php echo esc_html(get_theme_mod(
            'anthill_contact_heading_one',
            'Your sanctuary,'
        )); ?>

        <br>

        <?php echo esc_html(get_theme_mod(
            'anthill_contact_heading_two',
            'your story'
        )); ?>

    </h2>


    <!-- EDITABLE DESCRIPTION -->

    <p class="intro narrow">

        <?php echo esc_html(get_theme_mod(
            'anthill_contact_description',
            'Anthill Silverfields is where legacy meets luxury, where modern comforts are wrapped in nature’s embrace, and where every home becomes a timeless sanctuary. Your future wrapped in bliss.'
        )); ?>

    </p>


    <div class="journey-layout">

        <!-- LEFT SIDE - MAP CARD -->

        <div class="journey-map-card">

            <div class="map-zoom premium-map journey-map">

                <?php anthill_custom_image(
                    'anthill_contact_image',
                    'location.jpg',
                    'Contact reference map'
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
                            'anthill_contact_map_caption',
                            'ANTHILL SILVERFIELDS'
                        )); ?>

                    </span>

                    <small>

                        <?php echo esc_html(get_theme_mod(
                            'anthill_contact_map_subtitle',
                            'Discover Your New Address'
                        )); ?>

                    </small>

                </div>

            </div>


            <!-- PROJECT LOCATION DETAILS -->

            <div class="journey-map-info">

                <div class="journey-location-icon">

                    <i data-lucide="map-pin"
                       aria-hidden="true"></i>

                </div>


                <div class="journey-address">

                    <strong>

                        <?php echo esc_html(get_theme_mod(
                            'anthill_contact_project_name',
                            'Anthill Silverfields'
                        )); ?>

                    </strong>

                    <span>

                        <?php echo nl2br(esc_html(get_theme_mod(
                            'anthill_contact_address',
                            'Bellikere, off Varthur'
                        ))); ?>

                    </span>

                </div>


                <!-- EDITABLE DIRECTIONS LINK -->

                <a class="journey-direction"

                   href="<?php echo esc_url(get_theme_mod(
                       'anthill_contact_direction_link',
                       'https://www.google.com/maps/search/?api=1&query=Anthill+Silverfields+Bellikere'
                   )); ?>"

                   target="_blank"

                   rel="noopener noreferrer"

                   aria-label="Get directions">

                    <i data-lucide="navigation"
                       aria-hidden="true"></i>

                </a>

            </div>

        </div>


        <!-- RIGHT SIDE - FORM CARD -->

        <div class="journey-form-card">


            <!-- ENQUIRY AND SITE VISIT TABS -->

            <div class="journey-tabs"
                 role="tablist"
                 aria-label="Contact options">


                <button type="button"
                        class="journey-tab active"
                        id="enquiry-tab"
                        data-panel="journey-enquiry"
                        role="tab"
                        aria-controls="journey-enquiry"
                        aria-selected="true"
                        tabindex="0">

                    <i data-lucide="message-square"
                       aria-hidden="true"></i>

                    <?php echo esc_html(get_theme_mod(
                        'anthill_contact_enquiry_tab',
                        'Enquiry'
                    )); ?>

                </button>


                <button type="button"
                        class="journey-tab"
                        id="visit-tab"
                        data-panel="journey-visit"
                        role="tab"
                        aria-controls="journey-visit"
                        aria-selected="false"
                        tabindex="-1">

                    <i data-lucide="calendar-days"
                       aria-hidden="true"></i>

                    <?php echo esc_html(get_theme_mod(
                        'anthill_contact_visit_tab',
                        'Site Visit'
                    )); ?>

                </button>

            </div>


            <!-- ENQUIRY FORM PANEL -->

            <div class="journey-panel active"
                 id="journey-enquiry"
                 role="tabpanel"
                 aria-labelledby="enquiry-tab">


                <h3>

                    <?php echo esc_html(get_theme_mod(
                        'anthill_contact_enquiry_heading',
                        "Let's Connect"
                    )); ?>

                </h3>


                <p class="journey-subtitle">

                    <?php echo esc_html(get_theme_mod(
                        'anthill_contact_enquiry_subtitle',
                        'Your dream home begins with a conversation.'
                    )); ?>

                </p>


                <form class="contact-form journey-form"

                      action="<?php echo esc_url(
                          admin_url('admin-post.php')
                      ); ?>"

                      method="post">

                    <?php anthill_journey_form_fields(
                        'contact'
                    ); ?>

                </form>

            </div>


            <!-- SITE VISIT FORM PANEL -->

            <div class="journey-panel"
                 id="journey-visit"
                 role="tabpanel"
                 aria-labelledby="visit-tab"
                 hidden>


                <h3>

                    <?php echo esc_html(get_theme_mod(
                        'anthill_contact_visit_heading',
                        'Schedule Your Visit'
                    )); ?>

                </h3>


                <p class="journey-subtitle">

                    <?php echo esc_html(get_theme_mod(
                        'anthill_contact_visit_subtitle',
                        'Experience Silverfields in person.'
                    )); ?>

                </p>


                <form class="contact-form journey-form"

                      action="<?php echo esc_url(
                          admin_url('admin-post.php')
                      ); ?>"

                      method="post">

                    <?php anthill_journey_form_fields(
                        'site_visit'
                    ); ?>

                </form>

            </div>

        </div>

    </div>

</section>