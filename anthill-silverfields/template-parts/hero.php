<section id="home" class="hero luxury-hero">

    <!-- HERO BACKGROUND -->

    <div class="luxury-hero-bg">

        <?php anthill_custom_image(
            'anthill_hero_image',
            'hero.jpg',
            'Anthill Silverfields entrance'
        ); ?>

    </div>

    <div class="luxury-hero-overlay"></div>

    <div class="hero-frame">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>


    <!-- HERO CONTENT -->

    <div class="luxury-hero-content">

        <p class="hero-welcome">

            <?php echo esc_html(
                get_theme_mod(
                    'anthill_hero_welcome',
                    'WELCOME TO ANTHILL SILVERFIELDS'
                )
            ); ?>

        </p>


        <h1 class="luxury-hero-title">

            <span>

                <?php echo esc_html(
                    get_theme_mod(
                        'anthill_hero_title_one',
                        'Your Land.'
                    )
                ); ?>

            </span>

            <span>

                <?php echo esc_html(
                    get_theme_mod(
                        'anthill_hero_title_two',
                        'Your Legacy.'
                    )
                ); ?>

            </span>

        </h1>


        <div class="hero-gold-line"></div>


        <p class="hero-description">

            <?php echo esc_html(
                get_theme_mod(
                    'anthill_hero_description',
                    'Premium plotted living, thoughtfully wrapped in nature.'
                )
            ); ?>

        </p>


        <div class="hero-location">

            <i data-lucide="map-pin"></i>

            <span>

                <?php echo esc_html(
                    get_theme_mod(
                        'anthill_hero_location',
                        'Bellikere, off Varthur, Bangalore'
                    )
                ); ?>

            </span>

        </div>


        <!-- HERO BUTTONS -->

        <div class="luxury-hero-actions">

            <a href="<?php echo esc_url(
                get_theme_mod(
                    'anthill_hero_explore_link',
                    home_url('/#projects')
                )
            ); ?>"
               class="hero-explore-btn">

                <?php echo esc_html(
                    get_theme_mod(
                        'anthill_hero_explore_text',
                        'Explore Project'
                    )
                ); ?>

                <i data-lucide="arrow-right"></i>

            </a>


            <?php
            $visitLink = get_theme_mod(
                'anthill_hero_visit_link',
                home_url('/#contact')
            );
            ?>

            <a href="<?php echo esc_url($visitLink); ?>"
               class="hero-visit-btn"
               <?php if (
                   $visitLink === home_url('/#contact') ||
                   $visitLink === '#contact'
               ): ?>
                   id="heroSiteVisit"
               <?php endif; ?>>

                <i data-lucide="calendar-days"></i>

                <?php echo esc_html(
                    get_theme_mod(
                        'anthill_hero_visit_text',
                        'Book a Site Visit'
                    )
                ); ?>

                <i data-lucide="arrow-up-right"></i>

            </a>

        </div>

    </div>


    <!-- ENQUIRY SECTION -->

    <section id="enquiry" class="enquiry luxury-enquiry">

        <div class="luxury-enquiry-heading">

            <span class="enquiry-small-title">

                <?php echo esc_html(
                    get_theme_mod(
                        'anthill_enquiry_eyebrow',
                        'BEGIN YOUR JOURNEY'
                    )
                ); ?>

            </span>


            <h2>

                <?php echo esc_html(
                    get_theme_mod(
                        'anthill_enquiry_heading',
                        'Discover Your Future Address'
                    )
                ); ?>

            </h2>

        </div>


        <form action="<?php echo esc_url(
            admin_url('admin-post.php')
        ); ?>"
              method="post">

           <input type="hidden"
       name="action"
       value="anthill_enquiry">

<input type="hidden"
       name="kind"
       value="hero">

<?php wp_nonce_field(
    'anthill_enquiry_submit',
    'anthill_nonce'
); ?>


            <!-- NAME -->

            <div class="floating-field">

                <input type="text"
                       id="enquiry-name"
                       name="name"
                       placeholder=" "
                       autocomplete="name"
                       maxlength="100"
                       required>

                <label for="enquiry-name">
                    Name
                </label>

            </div>


            <!-- PHONE -->

            <div class="floating-field">

                <input type="tel"
                       id="enquiry-phone"
                       name="phone"
                       placeholder=" "
                       autocomplete="tel"
                       maxlength="25"
                       required>

                <label for="enquiry-phone">
                    Phone Number
                </label>

            </div>


            <!-- EMAIL -->

            <div class="floating-field">

                <input type="email"
                       id="enquiry-email"
                       name="email"
                       placeholder=" "
                       autocomplete="email"
                       maxlength="254"
                       required>

                <label for="enquiry-email">
                    Email
                </label>

            </div>


            <!-- SUBMIT BUTTON -->

            <button class="btn"
                    type="submit"
                    disabled>

                <?php echo esc_html(
                    get_theme_mod(
                        'anthill_enquiry_button',
                        'Get Cost Sheet'
                    )
                ); ?>

            </button>

        </form>

    </section>

</section>