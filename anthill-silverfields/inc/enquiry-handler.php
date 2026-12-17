<?php

if (!defined('ABSPATH')) {
    exit;
}


/* =====================================
   REGISTER ENQUIRY POST TYPE
===================================== */

function anthill_register_enquiry_type() {

    register_post_type('anthill_enquiry', [

        'labels' => [
            'name' => 'Anthill Enquiries',
            'singular_name' => 'Enquiry',
            'menu_name' => 'Anthill Enquiries',
            'edit_item' => 'View Enquiry',
            'all_items' => 'All Enquiries'
        ],

        'public' => false,
        'publicly_queryable' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_rest' => false,
        'exclude_from_search' => true,
        'has_archive' => false,
        'rewrite' => false,

        'menu_icon' => 'dashicons-email-alt',
        'menu_position' => 25,

        'supports' => ['title'],

        'capability_type' => 'post',
        'map_meta_cap' => false,

        'capabilities' => [
            'edit_post' => 'manage_options',
            'read_post' => 'manage_options',
            'delete_post' => 'manage_options',
            'edit_posts' => 'manage_options',
            'edit_others_posts' => 'manage_options',
            'publish_posts' => 'manage_options',
            'read_private_posts' => 'manage_options',
            'delete_posts' => 'manage_options',
            'delete_private_posts' => 'manage_options',
            'delete_published_posts' => 'manage_options',
            'delete_others_posts' => 'manage_options',
            'edit_private_posts' => 'manage_options',
            'edit_published_posts' => 'manage_options',
            'create_posts' => 'do_not_allow'
        ]

    ]);

}

add_action(
    'init',
    'anthill_register_enquiry_type'
);


/* =====================================
   SAFE FORM VALUE
===================================== */

function anthill_post_value($key) {

    if (
        !isset($_POST[$key]) ||
        !is_string($_POST[$key])
    ) {
        return '';
    }

    return wp_unslash($_POST[$key]);

}


/* =====================================
   REDIRECT AFTER SUBMISSION
===================================== */

function anthill_enquiry_redirect($status, $kind) {

    $section = in_array(
        $kind,
        ['contact', 'site_visit'],
        true
    ) ? 'contact' : 'enquiry';

    $url = add_query_arg(
        [
            'enquiry_status' => $status,
            'enquiry_kind' => $kind
        ],
        home_url('/')
    );

    wp_safe_redirect($url . '#' . $section);

    exit;

}


/* =====================================
   FORM SUBMISSION HANDLER
===================================== */

function anthill_handle_enquiry() {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        wp_die('Invalid request.', '', [
            'response' => 405
        ]);
    }


    /* FORM TYPE */

    $kind = sanitize_key(
        anthill_post_value('kind')
    );

    $allowedKinds = [
        'hero',
        'plot',
        'contact',
        'site_visit'
    ];

    if (!in_array($kind, $allowedKinds, true)) {

        anthill_enquiry_redirect(
            'invalid',
            'hero'
        );

    }


    /* SECURITY VERIFICATION */

    $nonce = sanitize_text_field(
        anthill_post_value('anthill_nonce')
    );

    if (!wp_verify_nonce(
        $nonce,
        'anthill_enquiry_submit'
    )) {

        anthill_enquiry_redirect(
            'security',
            $kind
        );

    }


    /* SANITIZE FORM DATA */

    $name = sanitize_text_field(
        anthill_post_value('name')
    );

    $phone = sanitize_text_field(
        anthill_post_value('phone')
    );

    $email = sanitize_email(
        anthill_post_value('email')
    );

    $message = sanitize_textarea_field(
        anthill_post_value('message')
    );

    $plotDimension = sanitize_text_field(
        anthill_post_value('plot_dimension')
    );

    $plotArea = sanitize_text_field(
        anthill_post_value('plot_area')
    );

    $visitDate = sanitize_text_field(
        anthill_post_value('visit_date')
    );

    $visitTime = sanitize_key(
        anthill_post_value('visit_time')
    );


    /* VALIDATE REQUIRED FIELDS */

    $phoneDigits = preg_replace(
        '/\D/',
        '',
        $phone
    );

    if (
        empty($name) ||
        strlen($name) > 300 ||
        !is_email($email) ||
        strlen($email) > 254 ||
        strlen($phone) > 25 ||
        !preg_match('/^[0-9+()\s-]+$/', $phone) ||
        strlen($phoneDigits) < 10 ||
        strlen($phoneDigits) > 15 ||
        strlen($message) > 8000
    ) {

        anthill_enquiry_redirect(
            'invalid',
            $kind
        );

    }


    /* CONTACT MESSAGE VALIDATION */

    if (
        $kind === 'contact' &&
        empty($message)
    ) {

        anthill_enquiry_redirect(
            'invalid',
            $kind
        );

    }


    /* PLOT REQUEST VALIDATION */

    if ($kind === 'plot') {

        if (
            empty($plotDimension) ||
            empty($plotArea) ||
            strlen($plotDimension) > 100 ||
            strlen($plotArea) > 100
        ) {

            anthill_enquiry_redirect(
                'invalid',
                $kind
            );

        }

    }


    /* SITE VISIT VALIDATION */

    if ($kind === 'site_visit') {

        $allowedTimes = [
            'morning',
            'afternoon',
            'evening'
        ];

        $timezone = new DateTimeZone(
            'Asia/Kolkata'
        );

        $today = new DateTimeImmutable(
            'today',
            $timezone
        );

        $date = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $visitDate,
            $timezone
        );

        if (
            !$date ||
            $date->format('Y-m-d') !== $visitDate ||
            $date < $today ||
            !in_array(
                $visitTime,
                $allowedTimes,
                true
            )
        ) {

            anthill_enquiry_redirect(
                'invalid',
                $kind
            );

        }

    }


    /* ENQUIRY TYPE LABELS */

    $labels = [
        'hero' => 'Hero Enquiry',
        'plot' => 'Cost Sheet Request',
        'contact' => 'Contact Enquiry',
        'site_visit' => 'Site Visit Request'
    ];


    /* SAVE TO WORDPRESS DATABASE */

    $postId = wp_insert_post(

        [
            'post_type' => 'anthill_enquiry',

            'post_title' =>
                $labels[$kind] . ' - ' . $name,

            'post_status' => 'private',

            'meta_input' => [

                '_anthill_kind' => $kind,

                '_anthill_name' => $name,

                '_anthill_phone' => $phone,

                '_anthill_email' => $email,

                '_anthill_message' =>
                    $kind === 'contact' ? $message : '',

                '_anthill_plot_dimension' =>
                    $kind === 'plot' ? $plotDimension : '',

                '_anthill_plot_area' =>
                    $kind === 'plot' ? $plotArea : '',

                '_anthill_visit_date' =>
                    $kind === 'site_visit' ? $visitDate : '',

                '_anthill_visit_time' =>
                    $kind === 'site_visit' ? $visitTime : '',

                '_anthill_status' => 'New'

            ]

        ],

        true

    );


    /* CHECK DATABASE RESULT */

    if (is_wp_error($postId) || !$postId) {

        anthill_enquiry_redirect(
            'error',
            $kind
        );

    }


    /* SUCCESS */

    anthill_enquiry_redirect(
        'success',
        $kind
    );

}


/* LOGGED-IN USERS */

add_action(
    'admin_post_anthill_enquiry',
    'anthill_handle_enquiry'
);


/* WEBSITE VISITORS */

add_action(
    'admin_post_nopriv_anthill_enquiry',
    'anthill_handle_enquiry'
);


/* =====================================
   FORM SUBMISSION NOTIFICATION
===================================== */

function anthill_enquiry_notification() {

    $status = isset($_GET['enquiry_status'])
        && is_string($_GET['enquiry_status'])
        ? sanitize_key(wp_unslash($_GET['enquiry_status']))
        : '';

    $kind = isset($_GET['enquiry_kind'])
        && is_string($_GET['enquiry_kind'])
        ? sanitize_key(wp_unslash($_GET['enquiry_kind']))
        : '';

    $messages = [

        'success' =>
            'Thank you! Your request has been submitted successfully. Our team will contact you shortly.',

        'invalid' =>
            'Please enter valid details and try again.',

        'security' =>
            'Your session has expired. Please refresh and try again.',

        'error' =>
            'Something went wrong. Please try again later.'

    ];

    if (!isset($messages[$status])) {
        return;
    }

    $success = $status === 'success';

    $heading = $success
        ? 'Request Submitted!'
        : 'Submission Failed';

    $message = $messages[$status];


    if ($success && $kind === 'site_visit') {

        $heading = 'Site Visit Requested!';

        $message = 'Thank you! Our team will contact you to confirm your preferred visit date and time.';

    }


    if ($success && $kind === 'plot') {

        $heading = 'Cost Sheet Requested!';

        $message = 'Thank you for your interest. Our team will contact you with pricing details.';

    }

    ?>

    <div class="anthill-notification <?php echo $success
        ? 'notification-success'
        : 'notification-error'; ?>"

        role="<?php echo $success ? 'status' : 'alert'; ?>">

        <div class="notification-icon">

            <i data-lucide="<?php echo $success
                ? 'check-circle'
                : 'alert-circle'; ?>"
                aria-hidden="true"></i>

        </div>


        <div class="notification-content">

            <strong>
                <?php echo esc_html($heading); ?>
            </strong>

            <p>
                <?php echo esc_html($message); ?>
            </p>

        </div>


        <button type="button"
                class="notification-close"
                aria-label="Close notification">

            <i data-lucide="x"
               aria-hidden="true"></i>

        </button>

    </div>

    <?php

}

add_action(
    'wp_footer',
    'anthill_enquiry_notification'
);