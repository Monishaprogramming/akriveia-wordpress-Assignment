<?php

if (!defined('ABSPATH')) {
    exit;
}

/* =========================================
   WORDPRESS THEME SETUP
========================================= */

function anthill_theme_setup() {

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');

    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'anthill-silverfields'),
        'footer'  => __('Footer Menu', 'anthill-silverfields')
    ));
}

add_action('after_setup_theme', 'anthill_theme_setup');


/* =========================================
   LOAD CSS AND JAVASCRIPT
========================================= */

function anthill_enqueue_assets() {

    $theme_uri = get_template_directory_uri();
    $theme_dir = get_template_directory();

    /* WordPress Theme Stylesheet */

    wp_enqueue_style(
        'anthill-theme',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('Version')
    );

    /* Main Website CSS */

    if (file_exists($theme_dir . '/assets/css/style.css')) {

        wp_enqueue_style(
            'anthill-main',
            $theme_uri . '/assets/css/style.css',
            array('anthill-theme'),
            filemtime($theme_dir . '/assets/css/style.css')
        );
    }

    /* Font Awesome Icons */

    wp_enqueue_style(
        'anthill-font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css',
        array(),
        '6.7.2'
    );

    /* Lucide Icons */

    wp_enqueue_script(
        'anthill-lucide',
        'https://unpkg.com/lucide@latest',
        array(),
        null,
        true
    );

    /* Main Website JavaScript */

    if (file_exists($theme_dir . '/assets/js/script.js')) {

        wp_enqueue_script(
            'anthill-main-js',
            $theme_uri . '/assets/js/script.js',
            array('anthill-lucide'),
            filemtime($theme_dir . '/assets/js/script.js'),
            true
        );
    }

    /* Initialize Lucide Icons */

    wp_add_inline_script(
        'anthill-lucide',
        'document.addEventListener("DOMContentLoaded", function () {
            if (window.lucide) {
                lucide.createIcons();
            }
        });'
    );
}

add_action('wp_enqueue_scripts', 'anthill_enqueue_assets');


/* =========================================
   REUSABLE IMAGE FUNCTION
========================================= */

function anthill_asset($file, $alt = '') {

    $relative_path = 'assets/images/' . $file;

    $file_path = get_template_directory()
                 . '/' . $relative_path;

    $file_url = get_template_directory_uri()
                . '/' . $relative_path;

    if (is_file($file_path)) {

        echo '<img src="' . esc_url($file_url) . '"
                   alt="' . esc_attr($alt) . '">';

    } else {

        echo '<span class="placeholder">'
             . esc_html($alt)
             . '</span>';
    }
}

// Location Advantages Accordion

function anthill_accordion($items, $open = 0)
{
    $icons = [
        'Business Parks' => 'building-2',
        'Shopping & Leisure' => 'shopping-bag',
        'Hospitals' => 'hospital',
        'Education' => 'graduation-cap',
        'Connectivity' => 'route'
    ];

    foreach ($items as $i => $item) {

        $title = $item[0];

        $icon = $icons[$title] ?? null;

        $class = $icon ? 'location-card' : '';

        echo '<details class="' . esc_attr($class) . '" '
            . ($icon ? 'name="location-category" ' : '')
            . ($i === $open ? 'open' : '') . '>';

        echo '<summary>';

        if ($icon) {
            echo '<i data-lucide="' . esc_attr($icon) . '"
                     class="location-icon"></i>';
        }

        echo '<span>' . esc_html($title) . '</span>';

        echo '</summary>';

        echo '<div class="answer">'
            . nl2br(esc_html($item[1])) .
            '</div>';

        echo '</details>';
    }
}

// Contact and Site Visit Form Fields

function anthill_journey_form_fields($kind)
{
    $prefix = $kind === 'site_visit'
        ? 'visit'
        : 'contact';

    $today = new DateTimeImmutable(
        'today',
        new DateTimeZone('Asia/Kolkata')
    );
?>

    <input type="hidden"
           name="action"
           value="anthill_enquiry">

    <?php wp_nonce_field(
        'anthill_enquiry_submit',
        'anthill_nonce'
    ); ?>

    <input type="hidden"
           name="kind"
           value="<?php echo esc_attr($kind); ?>">

    <!-- NAME -->

    <div class="journey-field">

        <i data-lucide="user"></i>

        <input type="text"
               id="<?php echo esc_attr($prefix); ?>-name"
               name="name"
               placeholder=" "
               autocomplete="name"
               maxlength="100"
               required>

        <label for="<?php echo esc_attr($prefix); ?>-name">
            Your name
        </label>

    </div>

    <!-- PHONE -->

    <div class="journey-field">

        <i data-lucide="phone"></i>

        <input type="tel"
               id="<?php echo esc_attr($prefix); ?>-phone"
               name="phone"
               placeholder=" "
               autocomplete="tel"
               maxlength="25"
               required>

        <label for="<?php echo esc_attr($prefix); ?>-phone">
            Phone number
        </label>

    </div>

    <!-- EMAIL -->

    <div class="journey-field">

        <i data-lucide="mail"></i>

        <input type="email"
               id="<?php echo esc_attr($prefix); ?>-email"
               name="email"
               placeholder=" "
               autocomplete="email"
               maxlength="254"
               required>

        <label for="<?php echo esc_attr($prefix); ?>-email">
            Email address
        </label>

    </div>

    <?php if ($kind === 'site_visit'): ?>

        <!-- VISIT DATE AND TIME -->

        <div class="journey-date-time">

            <div class="journey-choice">

                <label for="visit-date">
                    Preferred date
                </label>

                <div class="journey-choice-input">

                    <i data-lucide="calendar-days"></i>

                    <input type="date"
                           id="visit-date"
                           name="visit_date"
                           min="<?php echo esc_attr($today->format('Y-m-d')); ?>"
                           required>

                </div>

            </div>

            <div class="journey-choice">

                <label for="visit-time">
                    Preferred time
                </label>

                <div class="journey-choice-input">

                    <i data-lucide="clock"></i>

                    <select id="visit-time"
                            name="visit_time"
                            required>

                        <option value="">Select time</option>

                        <option value="morning">
                            9 AM - 12 PM
                        </option>

                        <option value="afternoon">
                            12 PM - 3 PM
                        </option>

                        <option value="evening">
                            3 PM - 6 PM
                        </option>

                    </select>

                </div>

            </div>

        </div>

    <?php else: ?>

        <!-- MESSAGE -->

        <div class="journey-field journey-message">

            <i data-lucide="message-square"></i>

            <textarea id="<?php echo esc_attr($prefix); ?>-message"
                      name="message"
                      placeholder=" "
                      maxlength="2000"
                      required></textarea>

            <label for="<?php echo esc_attr($prefix); ?>-message">
                Your message
            </label>

        </div>

    <?php endif; ?>

    <!-- SUBMIT BUTTON -->

    <button type="submit"
            class="btn journey-submit">

        <span>
            <?php

echo esc_html(

    $kind === 'site_visit'

        ? get_theme_mod(
            'anthill_contact_visit_button',
            'Request Site Visit'
        )

        : get_theme_mod(
            'anthill_contact_enquiry_button',
            'Submit Enquiry'
        )

);

?>
        </span>

        <i data-lucide="arrow-right"></i>

    </button>

<?php
}

// Load Anthill Customizer Settings

require_once get_template_directory()
    . '/inc/customizer.php';

    /* Enquiry Backend */

require_once get_template_directory() . '/inc/enquiry-handler.php';

require_once get_template_directory() . '/inc/enquiry-admin.php';