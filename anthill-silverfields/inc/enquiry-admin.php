<?php

if (!defined('ABSPATH')) {
    exit;
}


/* =====================================
   ENQUIRY ADMIN TABLE COLUMNS
===================================== */

function anthill_enquiry_columns($columns) {

    return [

        'cb' => $columns['cb'],

        'title' => 'Enquiry',

        'customer_name' => 'Customer Name',

        'customer_phone' => 'Phone',

        'customer_email' => 'Email',

        'enquiry_type' => 'Type',

        'enquiry_status' => 'Status',

        'date' => 'Submitted Date'

    ];

}

add_filter(
    'manage_anthill_enquiry_posts_columns',
    'anthill_enquiry_columns'
);


/* =====================================
   DISPLAY COLUMN VALUES
===================================== */

function anthill_enquiry_column_content(
    $column,
    $postId
) {

    $fields = [

        'customer_name' => '_anthill_name',

        'customer_phone' => '_anthill_phone',

        'customer_email' => '_anthill_email',

        'enquiry_type' => '_anthill_kind',

        'enquiry_status' => '_anthill_status'

    ];

    if (!isset($fields[$column])) {
        return;
    }

    $value = get_post_meta(
        $postId,
        $fields[$column],
        true
    );


    $types = [

        'hero' => 'Hero Enquiry',

        'plot' => 'Cost Sheet Request',

        'contact' => 'Contact Enquiry',

        'site_visit' => 'Site Visit Request'

    ];


    if ($column === 'enquiry_type') {

        echo esc_html(
            $types[$value] ?? $value
        );

        return;

    }


    if ($column === 'enquiry_status') {

        $colors = [

            'New' => '#2271b1',

            'Contacted' => '#996800',

            'Completed' => '#287d3c'

        ];

        $color = $colors[$value] ?? '#555555';

        echo '<span style="display:inline-block;
            padding:5px 10px;
            border-radius:4px;
            color:#ffffff;
            background:' . esc_attr($color) . ';">';

        echo esc_html($value ?: 'New');

        echo '</span>';

        return;

    }


    echo esc_html($value);

}

add_action(
    'manage_anthill_enquiry_posts_custom_column',
    'anthill_enquiry_column_content',
    10,
    2
);


/* =====================================
   ENQUIRY DETAILS META BOX
===================================== */

function anthill_enquiry_meta_box() {

    add_meta_box(

        'anthill_enquiry_details',

        'Customer Enquiry Details',

        'anthill_render_enquiry_details',

        'anthill_enquiry',

        'normal',

        'high'

    );

}

add_action(
    'add_meta_boxes_anthill_enquiry',
    'anthill_enquiry_meta_box'
);


/* =====================================
   DISPLAY CUSTOMER DETAILS
===================================== */

function anthill_render_enquiry_details($post) {

    wp_nonce_field(
        'anthill_update_status',
        'anthill_status_nonce'
    );


    $fields = [

        'Enquiry Type' => '_anthill_kind',

        'Customer Name' => '_anthill_name',

        'Phone Number' => '_anthill_phone',

        'Email Address' => '_anthill_email',

        'Message' => '_anthill_message',

        'Plot Dimension' => '_anthill_plot_dimension',

        'Plot Area' => '_anthill_plot_area',

        'Preferred Visit Date' => '_anthill_visit_date',

        'Preferred Visit Time' => '_anthill_visit_time'

    ];


    $labels = [

        'hero' => 'Hero Enquiry',

        'plot' => 'Cost Sheet Request',

        'contact' => 'Contact Enquiry',

        'site_visit' => 'Site Visit Request',

        'morning' => '9 AM - 12 PM',

        'afternoon' => '12 PM - 3 PM',

        'evening' => '3 PM - 6 PM'

    ];


    echo '<table class="widefat striped">';

    foreach ($fields as $label => $key) {

        $value = get_post_meta(
            $post->ID,
            $key,
            true
        );

        if ($value === '') {
            continue;
        }

        if (
            $key === '_anthill_kind' ||
            $key === '_anthill_visit_time'
        ) {
            $value = $labels[$value] ?? $value;
        }

        echo '<tr>';

        echo '<th style="width:220px;">'
            . esc_html($label)
            . '</th>';

        echo '<td>'
            . nl2br(esc_html($value))
            . '</td>';

        echo '</tr>';

    }

    echo '</table>';


    /* ENQUIRY STATUS DROPDOWN */

    $currentStatus = get_post_meta(
        $post->ID,
        '_anthill_status',
        true
    ) ?: 'New';

    ?>

    <p style="margin-top:20px;">

        <label for="anthill_status">

            <strong>Enquiry Status:</strong>

        </label>

        <select name="anthill_status"
                id="anthill_status">

            <?php foreach (
                ['New', 'Contacted', 'Completed']
                as $status
            ): ?>

                <option
                    value="<?php echo esc_attr($status); ?>"
                    <?php selected($currentStatus, $status); ?>>

                    <?php echo esc_html($status); ?>

                </option>

            <?php endforeach; ?>

        </select>

    </p>

    <?php

}


/* =====================================
   UPDATE ENQUIRY STATUS
===================================== */

function anthill_save_enquiry_status($postId) {

    if (
        defined('DOING_AUTOSAVE') &&
        DOING_AUTOSAVE
    ) {
        return;
    }

    if (wp_is_post_revision($postId)) {
        return;
    }

    if (!current_user_can('manage_options')) {
        return;
    }

    $nonce = sanitize_text_field(
        anthill_post_value('anthill_status_nonce')
    );

    if (!wp_verify_nonce(
        $nonce,
        'anthill_update_status'
    )) {
        return;
    }

    $status = sanitize_text_field(
        anthill_post_value('anthill_status')
    );

    $allowedStatuses = [

        'New',

        'Contacted',

        'Completed'

    ];

    if (in_array(
        $status,
        $allowedStatuses,
        true
    )) {

        update_post_meta(
            $postId,
            '_anthill_status',
            $status
        );

    }

}

add_action(
    'save_post_anthill_enquiry',
    'anthill_save_enquiry_status'
);