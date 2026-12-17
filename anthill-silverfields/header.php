<!DOCTYPE html>

<html <?php language_attributes(); ?>>

<head>

    <meta charset="<?php bloginfo('charset'); ?>">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<header class="header">

    <!-- EDITABLE LOGO -->

    <a class="logo"
       href="<?php echo esc_url(
           get_theme_mod(
               'anthill_header_logo_link',
               home_url('/#home')
           )
       ); ?>">

        <?php anthill_custom_image(
            'anthill_header_logo',
            'logo.png',
            'Anthill'
        ); ?>

        <span class="logo-text">

            <?php echo esc_html(
                get_theme_mod(
                    'anthill_header_brand_name',
                    'anthill'
                )
            ); ?>

        </span>

    </a>


    <!-- MOBILE HAMBURGER -->

    <button class="menu"
            aria-controls="nav"
            aria-expanded="false"
            aria-label="Toggle navigation"
            type="button">

        <span class="hamburger-icon" aria-hidden="true">

            <span></span>
            <span></span>
            <span></span>

        </span>

    </button>


    <!-- EDITABLE NAVIGATION -->

    <nav id="nav" aria-label="Main navigation">

        <?php

        $navItems = [

            'home'     => ['Home', '#home'],
            'about'    => ['About Us', '#about'],
            'story'    => ['Our Story', '#story'],
            'projects' => ['Projects', '#projects'],
            'contact'  => ['Contact', '#contact']

        ];

        foreach ($navItems as $key => [$label, $link]):

        ?>

            <a href="<?php echo esc_url(
                get_theme_mod(
                    'anthill_nav_' . $key . '_link',
                    home_url('/' . $link)
                )
            ); ?>">

                <?php echo esc_html(
                    get_theme_mod(
                        'anthill_nav_' . $key . '_label',
                        $label
                    )
                ); ?>

            </a>

        <?php endforeach; ?>


        <!-- EDITABLE CTA BUTTON -->

        <a class="btn"
           href="<?php echo esc_url(
               get_theme_mod(
                   'anthill_header_cta_link',
                   home_url('/#enquiry')
               )
           ); ?>">

            <?php echo esc_html(
                get_theme_mod(
                    'anthill_header_cta_text',
                    'Get Cost Sheet'
                )
            ); ?>

        </a>

    </nav>

</header>