<?php

if (!defined('ABSPATH')) {
    exit;
}

/* =========================================
   REUSABLE CUSTOMIZER CONTROL
========================================= */

function anthill_add_control(
    $wp_customize,
    $id,
    $section,
    $label,
    $default = '',
    $type = 'text'
) {

    $sanitizers = [
        'text'     => 'sanitize_text_field',
        'textarea' => 'sanitize_textarea_field',
        'url'      => 'esc_url_raw',
        'image'    => 'esc_url_raw',
        'email'    => 'sanitize_email'
    ];

    $wp_customize->add_setting($id, [

        'default' => $default,
        'type' => 'theme_mod',
        'transport' => 'refresh',
        'sanitize_callback' =>
            $sanitizers[$type] ?? 'sanitize_text_field'

    ]);

    if ($type === 'image') {

        $wp_customize->add_control(
            new WP_Customize_Image_Control(
                $wp_customize,
                $id,
                [
                    'label' => $label,
                    'section' => $section,
                    'settings' => $id
                ]
            )
        );

    } else {

        $wp_customize->add_control($id, [

            'label' => $label,
            'section' => $section,
            'type' => $type

        ]);

    }

}


/* =========================================
   REUSABLE DYNAMIC IMAGE FUNCTION
========================================= */

function anthill_custom_image($id, $fallback, $alt = '')
{

    $image = get_theme_mod($id, '');

    if (!empty($image)) {

        echo '<img src="' . esc_url($image) . '"
                   alt="' . esc_attr($alt) . '">';

    } else {

        anthill_asset($fallback, $alt);

    }

}


/* =========================================
   REGISTER CUSTOMIZER
========================================= */

function anthill_customize_register($wp_customize)
{

    $wp_customize->add_panel('anthill_landing_panel', [

        'title' => 'Anthill Landing Page Settings',

        'description' =>
            'Customize landing page content, images and links.',

        'priority' => 30

    ]);


    // Landing Page Sections

    $sections = [

        'header'         => 'Header Settings',
        'hero'           => 'Hero Section',
        'overview'       => 'Project Overview',
        'configurations' => 'Configurations',
        'location'       => 'Location Advantages',
        'amenities'      => 'Amenities',
        'master_plan'    => 'Master Plan',
        'clubhouse'      => 'Clubhouse',
        'sustainability' => 'Rooted in Responsibility',
        'about'          => 'About Us',
        'faq'            => 'FAQs',
        'contact'        => 'Contact Section',
        'footer'         => 'Footer Settings'

    ];

    $priority = 10;

    foreach ($sections as $id => $title) {

        $wp_customize->add_section(

            'anthill_' . $id . '_section',

            [
                'title' => $title,
                'panel' => 'anthill_landing_panel',
                'priority' => $priority
            ]

        );

        $priority += 10;

    }


    /* =====================================
       HEADER SETTINGS
    ===================================== */

    $section = 'anthill_header_section';


    // Brand Logo

    anthill_add_control(
        $wp_customize,
        'anthill_header_logo',
        $section,
        'Brand Logo',
        '',
        'image'
    );


    // Brand Name

    anthill_add_control(
        $wp_customize,
        'anthill_header_brand_name',
        $section,
        'Brand Name',
        'anthill'
    );


    // Logo Link

    anthill_add_control(
        $wp_customize,
        'anthill_header_logo_link',
        $section,
        'Logo Link',
        home_url('/#home'),
        'url'
    );


    // Navigation Links

    $navItems = [

        'home'     => ['Home', '#home'],
        'about'    => ['About Us', '#about'],
        'story'    => ['Our Story', '#story'],
        'projects' => ['Projects', '#projects'],
        'contact'  => ['Contact', '#contact']

    ];

    foreach ($navItems as $key => [$label, $link]) {

        anthill_add_control(
            $wp_customize,
            'anthill_nav_' . $key . '_label',
            $section,
            $label . ' - Menu Label',
            $label
        );

        anthill_add_control(
            $wp_customize,
            'anthill_nav_' . $key . '_link',
            $section,
            $label . ' - Menu Link',
            home_url('/' . $link),
            'url'
        );

    }


    // Header CTA Text

    anthill_add_control(
        $wp_customize,
        'anthill_header_cta_text',
        $section,
        'CTA Button Text',
        'Get Cost Sheet'
    );


    // Header CTA Link

    anthill_add_control(
        $wp_customize,
        'anthill_header_cta_link',
        $section,
        'CTA Button Link',
        home_url('/#enquiry'),
        'url'
    );






    /* =====================================
   HERO SECTION SETTINGS
===================================== */

$section = 'anthill_hero_section';

$heroFields = [

    [
        'anthill_hero_image',
        'Hero Background Image',
        '',
        'image'
    ],

    [
        'anthill_hero_welcome',
        'Welcome Text',
        'WELCOME TO ANTHILL SILVERFIELDS',
        'text'
    ],

    [
        'anthill_hero_title_one',
        'Heading - First Line',
        'Your Land.',
        'text'
    ],

    [
        'anthill_hero_title_two',
        'Heading - Second Line',
        'Your Legacy.',
        'text'
    ],

    [
        'anthill_hero_description',
        'Hero Description',
        'Premium plotted living, thoughtfully wrapped in nature.',
        'textarea'
    ],

    [
        'anthill_hero_location',
        'Project Location',
        'Bellikere, off Varthur, Bangalore',
        'text'
    ],

    [
        'anthill_hero_explore_text',
        'Explore Button Text',
        'Explore Project',
        'text'
    ],

    [
        'anthill_hero_explore_link',
        'Explore Button Link',
        home_url('/#projects'),
        'url'
    ],

    [
        'anthill_hero_visit_text',
        'Site Visit Button Text',
        'Book a Site Visit',
        'text'
    ],

    [
        'anthill_hero_visit_link',
        'Site Visit Button Link',
        home_url('/#contact'),
        'url'
    ],

    [
        'anthill_enquiry_eyebrow',
        'Enquiry Small Heading',
        'BEGIN YOUR JOURNEY',
        'text'
    ],

    [
        'anthill_enquiry_heading',
        'Enquiry Main Heading',
        'Discover Your Future Address',
        'text'
    ],

    [
        'anthill_enquiry_button',
        'Enquiry Button Text',
        'Get Cost Sheet',
        'text'
    ]

];

foreach ($heroFields as [$id, $label, $default, $type]) {

    anthill_add_control(
        $wp_customize,
        $id,
        $section,
        $label,
        $default,
        $type
    );

}

/* =====================================
   PROJECT OVERVIEW SETTINGS
===================================== */

$section = 'anthill_overview_section';

$overviewFields = [

    [
        'anthill_overview_heading',
        'Section Heading',
        'Project Overview',
        'text'
    ],

    [
        'anthill_overview_description',
        'Project Description',
        'Anthill Silverfields is a premium plotted community where modern living is seamlessly wrapped in nature. Nestled near Bellikere, it blends thoughtful planning, lush landscapes, and future-ready infrastructure to create a serene yet well-connected place to build your forever home.',
        'textarea'
    ],

    [
        'anthill_highlights_image',
        'Highlights Background Image',
        '',
        'image'
    ],

    [
        'anthill_highlights_heading',
        'Highlights Heading',
        'Highlights',
        'text'
    ],

    [
        'anthill_brochure_text',
        'Brochure Button Text',
        'Request Brochure',
        'text'
    ],

    [
        'anthill_brochure_link',
        'Brochure Button Link',
        home_url('/#enquiry'),
        'url'
    ]

];

foreach ($overviewFields as [$id, $label, $default, $type]) {

    anthill_add_control(
        $wp_customize,
        $id,
        $section,
        $label,
        $default,
        $type
    );

}


/* =====================================
   EDITABLE HIGHLIGHT CARDS
===================================== */

$highlightItems = [

    [210, '', 'Premium Villas'],

    [45, '%', 'Open Space'],

    [15, '+', 'Amenities'],

    [12.65, '', 'Area Sanctuary'],

    [10, ' mins', 'From Varthur'],

    [15, ' mins', 'From Sarjapur Metro']

];

foreach ($highlightItems as $index => [$number, $suffix, $label]) {

    $item = $index + 1;

    // Highlight Number

    $numberId = 'anthill_highlight_' . $item . '_number';

    $wp_customize->add_setting($numberId, [

        'default' => $number,

        'type' => 'theme_mod',

        'transport' => 'refresh',

        'sanitize_callback' => function ($value) use ($number) {

            return is_numeric($value) && (float) $value >= 0
                ? (float) $value
                : $number;

        }

    ]);

    $wp_customize->add_control($numberId, [

        'label' => 'Highlight ' . $item . ' - Number',

        'section' => $section,

        'type' => 'number',

        'input_attrs' => [
            'min' => 0,
            'step' => 'any'
        ]

    ]);


    // Highlight Suffix

    anthill_add_control(
        $wp_customize,
        'anthill_highlight_' . $item . '_suffix',
        $section,
        'Highlight ' . $item . ' - Suffix',
        $suffix
    );


    // Highlight Label

    anthill_add_control(
        $wp_customize,
        'anthill_highlight_' . $item . '_label',
        $section,
        'Highlight ' . $item . ' - Label',
        $label
    );

}


/* =====================================
   CONFIGURATIONS SETTINGS
===================================== */

$section = 'anthill_configurations_section';

$configurationFields = [

    ['anthill_config_eyebrow',
     'Eyebrow Text',
     'Configurations',
     'text'],

    ['anthill_config_heading_one',
     'Heading - First Line',
     'Spaces that fit',
     'text'],

    ['anthill_config_heading_two',
     'Heading - Second Line',
     'your life plans',
     'text'],

    ['anthill_config_description',
     'Section Description',
     'Explore plot dimensions and find your perfect space.',
     'textarea'],

    ['anthill_config_preview',
     'Preview Heading',
     'ARCHITECTURAL PREVIEW',
     'text'],

    ['anthill_config_button',
     'Get Price Button Text',
     'Get Price',
     'text'],

    ['anthill_plot_popup_heading',
     'Price Popup Heading',
     'Get Your Cost Sheet',
     'text'],

    ['anthill_plot_popup_description',
     'Price Popup Description',
     'Discover pricing for your preferred plot. Fill in your details and our team will contact you.',
     'textarea']

];

foreach ($configurationFields as [$id, $label, $default, $type]) {

    anthill_add_control(
        $wp_customize,
        $id,
        $section,
        $label,
        $default,
        $type
    );

}


/* EDITABLE PLOT DIMENSIONS */

$plots = [

    [30, 40],
    [30, 50],
    [33, 40],
    [40, 50]

];

foreach ($plots as $index => [$width, $length]) {

    $item = $index + 1;

    $dimensions = [

        'width' => $width,
        'length' => $length

    ];

    foreach ($dimensions as $dimension => $default) {

        $id = 'anthill_plot_' . $item . '_' . $dimension;

        $wp_customize->add_setting($id, [

            'default' => $default,

            'type' => 'theme_mod',

            'transport' => 'refresh',

            'sanitize_callback' => function ($value) use ($default) {

                return is_numeric($value) && (float) $value > 0
                    ? (float) $value
                    : $default;

            }

        ]);

        $wp_customize->add_control($id, [

            'label' => 'Plot ' . $item . ' - ' .
                       ucfirst($dimension) . ' (ft)',

            'section' => $section,

            'type' => 'number',

            'input_attrs' => [
                'min' => 0.1,
                'step' => 'any'
            ]

        ]);

    }

}

/* =====================================
   LOCATION ADVANTAGES SETTINGS
===================================== */

$section = 'anthill_location_section';

$locationFields = [

    [
        'anthill_location_heading',
        'Section Heading',
        'Location Advantages',
        'text'
    ],

    [
        'anthill_location_image',
        'Location Map Image',
        '',
        'image'
    ],

    [
        'anthill_location_caption',
        'Map Caption',
        'ANTHILL SILVERFIELDS',
        'text'
    ],

    [
        'anthill_location_subtitle',
        'Map Subtitle',
        'Perfectly Connected Living',
        'text'
    ]

];

foreach ($locationFields as [$id, $label, $default, $type]) {

    anthill_add_control(
        $wp_customize,
        $id,
        $section,
        $label,
        $default,
        $type
    );

}


/* EDITABLE LOCATION ACCORDION */

$locationItems = [

    [
        'business',
        'Business Parks',
        'Details to be confirmed.'
    ],

    [
        'shopping',
        'Shopping & Leisure',
        'Details to be confirmed.'
    ],

    [
        'hospitals',
        'Hospitals',
        'Details to be confirmed.'
    ],

    [
        'education',
        'Education',
        'Details to be confirmed.'
    ],

    [
        'connectivity',
        'Connectivity',
        "Varthur - 10 Mins\nSarjapura - 10 Mins\nSarjapur Metro (Proposed) - 15 Mins\nWhitefield - 30 Mins\nCarmelaram Railway Station - 30 Mins"
    ]

];

foreach ($locationItems as [$key, $title, $description]) {

    anthill_add_control(
        $wp_customize,
        'anthill_location_' . $key . '_title',
        $section,
        $title . ' - Heading',
        $title
    );

    anthill_add_control(
        $wp_customize,
        'anthill_location_' . $key . '_description',
        $section,
        $title . ' - Description',
        $description,
        'textarea'
    );

}


/* =====================================
   AMENITIES SETTINGS
===================================== */

$section = 'anthill_amenities_section';

$amenityFields = [

    ['anthill_amenities_eyebrow',
     'Eyebrow Text',
     'Amenities',
     'text'],

    ['anthill_amenities_heading_one',
     'Heading - First Line',
     'Under the greens of',
     'text'],

    ['anthill_amenities_heading_two',
     'Heading - Second Line',
     'Tranquissa and Serenia',
     'text'],

    ['anthill_amenities_description',
     'Section Description',
     'Thoughtfully curated open spaces designed for movement, connection, and quiet retreat — where leisure feels effortless and every moment extends beyond the walls of home.',
     'textarea'],

    ['anthill_amenities_activities',
     'Activities Group Heading',
     'Activities',
     'text'],

    ['anthill_amenities_parks',
     'Parks & Gardens Group Heading',
     'Parks & Gardens',
     'text']

];

foreach ($amenityFields as [$id, $label, $default, $type]) {

    anthill_add_control(
        $wp_customize,
        $id,
        $section,
        $label,
        $default,
        $type
    );

}


/* EDITABLE AMENITY NAMES */

$amenityGroups = [

    'activities' => [

        'Children’s play areas',
        'Jogging & walking tracks',
        'Outdoor gym (Torque)',
        'Yoga deck',
        'Basketball court',
        'Skating rink'

    ],

    'parks' => [

        'Pet zones',
        'Multipurpose lawn',
        'Gazebo',
        'Amphitheatre (Ragaa)',
        'Plaza (Windchimes)',
        'Landscaped parks & gardens',
        'Water features & fountain',
        'Sensory garden',
        'Discovery garden',
        'Miyawaki forest',
        'Senior citizen park & seating areas',
        'Tree-lined wide internal roads'

    ]

];

foreach ($amenityGroups as $group => $items) {

    foreach ($items as $index => $name) {

        anthill_add_control(
            $wp_customize,
            'anthill_amenity_' . $group . '_' . ($index + 1),
            $section,
            ucfirst($group) . ' - Amenity ' . ($index + 1),
            $name
        );

    }

}


/* =====================================
   MASTER PLAN SETTINGS
===================================== */

$section = 'anthill_master_plan_section';

$masterPlanFields = [

    [
        'anthill_master_heading',
        'Section Heading',
        'The Master Plan',
        'text'
    ],

    [
        'anthill_master_description',
        'Section Description',
        'A thoughtfully designed masterplan that balances architecture, landscape, and lifestyle in seamless harmony. Every pathway, green pocket, and shared space is intentionally placed to create flow, privacy, and a sense of belonging throughout the community.',
        'textarea'
    ],

    [
        'anthill_master_image',
        'Master Plan Image',
        '',
        'image'
    ],

    [
        'anthill_master_toolbar',
        'Toolbar Heading',
        'Explore Master Plan',
        'text'
    ],

    [
        'anthill_master_instruction',
        'Zoom Instruction Text',
        'Zoom and drag to explore',
        'text'
    ],

    [
        'anthill_master_project_name',
        'Project Name',
        'Anthill Silverfields',
        'text'
    ]

];

foreach ($masterPlanFields as [$id, $label, $default, $type]) {

    anthill_add_control(
        $wp_customize,
        $id,
        $section,
        $label,
        $default,
        $type
    );

}

/* =====================================
   CLUBHOUSE SETTINGS
===================================== */

$section = 'anthill_clubhouse_section';

$clubhouseFields = [

    [
        'anthill_clubhouse_eyebrow',
        'Eyebrow Text',
        'Clubhouse',
        'text'
    ],

    [
        'anthill_clubhouse_heading',
        'Section Heading',
        'The Social',
        'text'
    ],

    [
        'anthill_clubhouse_description',
        'Section Description',
        'Your elegant clubhouse. Evenings here turn into effortless gatherings, where conversations flow over soft music, laughter glows under amber lights, and memories take root in every corner. A place that nurtures connections and lets you create your own circle of belonging.',
        'textarea'
    ],

    [
        'anthill_clubhouse_caption',
        'Gallery Bottom Caption',
        'EXPLORE THE SOCIAL',
        'text'
    ]

];

foreach ($clubhouseFields as [$id, $label, $default, $type]) {

    anthill_add_control(
        $wp_customize,
        $id,
        $section,
        $label,
        $default,
        $type
    );

}


/* EDITABLE CLUBHOUSE GALLERY */

$clubhouseItems = [

    [
        'Badminton Court',
        'Play, compete and embrace an active lifestyle.'
    ],

    [
        'Gymnasium',
        'Move, strengthen and make wellness a daily ritual.'
    ],

    [
        'Multipurpose Hall',
        'Celebrate special moments in a welcoming space.'
    ]

];

foreach ($clubhouseItems as $index => [$title, $description]) {

    $item = $index + 1;

    anthill_add_control(
        $wp_customize,
        'anthill_clubhouse_' . $item . '_image',
        $section,
        $title . ' - Image',
        '',
        'image'
    );

    anthill_add_control(
        $wp_customize,
        'anthill_clubhouse_' . $item . '_title',
        $section,
        $title . ' - Title',
        $title
    );

    anthill_add_control(
        $wp_customize,
        'anthill_clubhouse_' . $item . '_description',
        $section,
        $title . ' - Description',
        $description,
        'textarea'
    );

}

/* =====================================
   SUSTAINABILITY SETTINGS
===================================== */

$section = 'anthill_sustainability_section';

$sustainabilityFields = [

    [
        'anthill_eco_eyebrow',
        'Eyebrow Text',
        'ROOTED IN RESPONSIBILITY',
        'text'
    ],

    [
        'anthill_eco_heading',
        'Section Heading',
        'Homes that honour tomorrow',
        'text'
    ],

    [
        'anthill_eco_description',
        'Section Description',
        'Every detail is designed with care for the earth, so your home feels as good for the planet as it does for you. Built on a foundation of responsibility, Silverfields ensures that tomorrow is nurtured while you enjoy today.',
        'textarea'
    ],

    [
        'anthill_eco_image',
        'Landscape Background Image',
        '',
        'image'
    ],

    [
        'anthill_eco_above_label',
        'Above Earth Label',
        'ABOVE THE EARTH',
        'text'
    ],

    [
        'anthill_eco_surface_heading',
        'Landscape Heading',
        'Living in Harmony with Nature',
        'text'
    ],

    [
        'anthill_eco_surface_description',
        'Landscape Description',
        'Beautiful above. Responsible beneath.',
        'textarea'
    ],

    [
        'anthill_eco_below_label',
        'Below Earth Label',
        'BELOW THE EARTH',
        'text'
    ],

    [
        'anthill_eco_all_button',
        'Complete View Button',
        'Complete View',
        'text'
    ],

    [
        'anthill_eco_water_button',
        'Water Conservation Button',
        'Water Conservation',
        'text'
    ],

    [
        'anthill_eco_utility_button',
        'Underground Utilities Button',
        'Underground Utilities',
        'text'
    ],

    [
        'anthill_eco_disclaimer',
        'Illustration Disclaimer',
        'Conceptual infrastructure illustration.',
        'textarea'
    ]

];

foreach ($sustainabilityFields as [$id, $label, $default, $type]) {

    anthill_add_control(
        $wp_customize,
        $id,
        $section,
        $label,
        $default,
        $type
    );

}

/* =====================================
   ABOUT US SETTINGS
===================================== */

$section = 'anthill_about_section';

$aboutFields = [

    [
        'anthill_about_image',
        'Background Image',
        '',
        'image'
    ],

    [
        'anthill_about_eyebrow',
        'Eyebrow Text',
        'About Us',
        'text'
    ],

    [
        'anthill_about_heading_one',
        'Heading - First Line',
        'Where passion',
        'text'
    ],

    [
        'anthill_about_heading_two',
        'Heading - Second Line',
        'drives delivery',
        'text'
    ],

    [
        'anthill_about_description',
        'Company Description',
        'AntHill is a Bangalore-based real estate development firm established in 2016, rooted in a five-decade legacy of civil engineering expertise. With a strong understanding of the city’s evolving landscape, land dynamics, and regulatory frameworks, AntHill specializes in premium-plotted developments that integrate thoughtful design, functional planning, and long-term value.',
        'textarea'
    ],

    [
        'anthill_about_story',
        'Our Story Description',
        'The company draws inspiration from its namesake- the anthill- symbolizing collective strength, resilience, and purposeful construction. These values guide our approach to development: grounded, collaborative, and impact-driven.',
        'textarea'
    ],

    [
        'anthill_about_established_year',
        'Established Year',
        '2016',
        'text'
    ],

    [
        'anthill_about_established_label',
        'Established Label',
        'Established',
        'text'
    ],

    [
        'anthill_about_legacy_value',
        'Engineering Legacy Value',
        '5 Decades',
        'text'
    ],

    [
        'anthill_about_legacy_label',
        'Engineering Legacy Label',
        'Engineering Legacy',
        'text'
    ]

];

foreach ($aboutFields as [$id, $label, $default, $type]) {

    anthill_add_control(
        $wp_customize,
        $id,
        $section,
        $label,
        $default,
        $type
    );

}

/* =====================================
   FAQ SETTINGS
===================================== */

$section = 'anthill_faq_section';

$faqFields = [

    [
        'anthill_faq_heading',
        'Section Heading',
        'FAQs',
        'text'
    ],

    [
        'anthill_faq_description',
        'Section Description',
        'Everything you need to know about Silverfields.',
        'textarea'
    ]

];

foreach ($faqFields as [$id, $label, $default, $type]) {

    anthill_add_control(
        $wp_customize,
        $id,
        $section,
        $label,
        $default,
        $type
    );

}


/* EDITABLE FAQ QUESTIONS AND ANSWERS */

$faqItems = [

    [
        'Where is Anthill Silverfields located?',
        'Anthill Silverfields is located at Bellikere, off Varthur'
    ],

    [
        'What approvals does the project have?',
        'Please contact the project team for confirmed approval details.'
    ],

    [
        'What are the available plot sizes?',
        'Please request the latest plot availability.'
    ],

    [
        'What are the amenities offered?',
        'See the amenities section above.'
    ],

    [
        'How can I book a plot?',
        'Use the enquiry form to request booking information.'
    ]

];

foreach ($faqItems as $index => [$question, $answer]) {

    $item = $index + 1;

    anthill_add_control(
        $wp_customize,
        'anthill_faq_' . $item . '_question',
        $section,
        'FAQ ' . $item . ' - Question',
        $question
    );

    anthill_add_control(
        $wp_customize,
        'anthill_faq_' . $item . '_answer',
        $section,
        'FAQ ' . $item . ' - Answer',
        $answer,
        'textarea'
    );

}


/* =====================================
   CONTACT SECTION SETTINGS
===================================== */

$section = 'anthill_contact_section';

$contactFields = [

    [
        'anthill_contact_heading_one',
        'Heading - First Line',
        'Your sanctuary,',
        'text'
    ],

    [
        'anthill_contact_heading_two',
        'Heading - Second Line',
        'your story',
        'text'
    ],

    [
        'anthill_contact_description',
        'Section Description',
        'Anthill Silverfields is where legacy meets luxury, where modern comforts are wrapped in nature’s embrace, and where every home becomes a timeless sanctuary. Your future wrapped in bliss.',
        'textarea'
    ],

    [
        'anthill_contact_image',
        'Contact Map Image',
        '',
        'image'
    ],

    [
        'anthill_contact_map_caption',
        'Map Caption',
        'ANTHILL SILVERFIELDS',
        'text'
    ],

    [
        'anthill_contact_map_subtitle',
        'Map Subtitle',
        'Discover Your New Address',
        'text'
    ],

    [
        'anthill_contact_project_name',
        'Project Name',
        'Anthill Silverfields',
        'text'
    ],

    [
        'anthill_contact_address',
        'Project Address',
        'Bellikere, off Varthur',
        'textarea'
    ],

    [
        'anthill_contact_direction_link',
        'Google Maps Directions Link',
        'https://www.google.com/maps/search/?api=1&query=Anthill+Silverfields+Bellikere',
        'url'
    ],

    [
        'anthill_contact_enquiry_tab',
        'Enquiry Tab Name',
        'Enquiry',
        'text'
    ],

    [
        'anthill_contact_visit_tab',
        'Site Visit Tab Name',
        'Site Visit',
        'text'
    ],

    [
        'anthill_contact_enquiry_heading',
        'Enquiry Form Heading',
        "Let's Connect",
        'text'
    ],

    [
        'anthill_contact_enquiry_subtitle',
        'Enquiry Form Subtitle',
        'Your dream home begins with a conversation.',
        'textarea'
    ],

    [
        'anthill_contact_visit_heading',
        'Site Visit Form Heading',
        'Schedule Your Visit',
        'text'
    ],

    [
        'anthill_contact_visit_subtitle',
        'Site Visit Form Subtitle',
        'Experience Silverfields in person.',
        'textarea'
    ],

    [
        'anthill_contact_enquiry_button',
        'Enquiry Submit Button',
        'Submit Enquiry',
        'text'
    ],

    [
        'anthill_contact_visit_button',
        'Site Visit Submit Button',
        'Request Site Visit',
        'text'
    ]

];

foreach ($contactFields as [$id, $label, $default, $type]) {

    anthill_add_control(
        $wp_customize,
        $id,
        $section,
        $label,
        $default,
        $type
    );

}

/* =====================================
   FOOTER SETTINGS
===================================== */

$section = 'anthill_footer_section';

$footerFields = [

    ['anthill_footer_logo',
     'Footer Logo',
     '',
     'image'],

    ['anthill_footer_logo_link',
     'Footer Logo Link',
     home_url('/#home'),
     'url'],

    ['anthill_footer_description',
     'Brand Description',
     "Thoughtfully planned spaces.\nTimeless living.",
     'textarea'],

    ['anthill_footer_social_heading',
     'Social Media Heading',
     'FOLLOW US',
     'text'],

    ['anthill_footer_instagram',
     'Instagram URL',
     '',
     'url'],

    ['anthill_footer_facebook',
     'Facebook URL',
     '',
     'url'],

    ['anthill_footer_linkedin',
     'LinkedIn URL',
     '',
     'url'],

    ['anthill_footer_youtube',
     'YouTube URL',
     '',
     'url'],

    ['anthill_footer_quick_heading',
     'Quick Links Heading',
     'Quick Links',
     'text'],

    ['anthill_footer_office_heading',
     'Office Address Heading',
     'Office Address',
     'text'],

    ['anthill_footer_address',
     'Office Address',
     "#227, 4th Cross, 10th Main,\nHAL 2nd Stage, Indiranagar,\nBangalore - 38.",
     'textarea'],

    ['anthill_footer_email',
     'Office Email',
     'info@anthillprojects.com',
     'email'],

    ['anthill_footer_connect_heading',
     'Connect Heading',
     "Let's Connect",
     'text'],

    ['anthill_footer_connect_description',
     'Connect Description',
     'Your journey towards a better tomorrow begins here.',
     'textarea'],

    ['anthill_footer_cta_text',
     'CTA Button Text',
     'Book a Site Visit',
     'text'],

    ['anthill_footer_cta_link',
     'CTA Button Link',
     home_url('/#contact'),
     'url'],

    ['anthill_footer_disclaimer_heading',
     'Disclaimer Heading',
     'Disclaimer:',
     'text'],

    ['anthill_footer_disclaimer',
     'Disclaimer Content',
     'The images, illustrations, plans, and specifications contained herein are artistic impressions and are for representational purposes only.',
     'textarea'],

    ['anthill_footer_rera',
     'RERA Number',
     'ACK/KA/RERA/1250/304/PR/220325/009061',
     'text'],

    ['anthill_footer_copyright',
     'Copyright Text',
     'All Rights Reserved. Anthill Projects',
     'text'],

    ['anthill_footer_privacy_text',
     'Privacy Policy Text',
     'Privacy Policy',
     'text'],

    ['anthill_footer_privacy_link',
     'Privacy Policy URL',
     '',
     'url']

];

foreach ($footerFields as [$id, $label, $default, $type]) {

    anthill_add_control(
        $wp_customize,
        $id,
        $section,
        $label,
        $default,
        $type
    );

}


/* EDITABLE FOOTER QUICK LINKS */

$footerLinks = [

    ['home', 'Home'],
    ['about', 'About Us'],
    ['story', 'Our Story'],
    ['projects', 'Projects'],
    ['contact', 'Contact']

];

foreach ($footerLinks as [$key, $label]) {

    anthill_add_control(
        $wp_customize,
        'anthill_footer_nav_' . $key . '_label',
        $section,
        $label . ' - Link Text',
        $label
    );

    anthill_add_control(
        $wp_customize,
        'anthill_footer_nav_' . $key . '_url',
        $section,
        $label . ' - URL',
        home_url('/#' . $key),
        'url'
    );

}

/* =====================================
       NEXT SECTION SETTINGS ADD HERE
    ===================================== */


}

add_action(
    'customize_register',
    'anthill_customize_register'
);