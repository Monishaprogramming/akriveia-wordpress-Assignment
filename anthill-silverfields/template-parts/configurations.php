<?php

$defaultPlots = [
    [30, 40],
    [30, 50],
    [33, 40],
    [40, 50]
];

$plots = [];

foreach ($defaultPlots as $index => [$defaultWidth, $defaultLength]) {

    $item = $index + 1;

    $width = (float) get_theme_mod(
        'anthill_plot_' . $item . '_width',
        $defaultWidth
    );

    $length = (float) get_theme_mod(
        'anthill_plot_' . $item . '_length',
        $defaultLength
    );

    $plots[] = [
        $width > 0 ? $width : $defaultWidth,
        $length > 0 ? $length : $defaultLength
    ];

}

[$firstWidth, $firstLength] = $plots[0];

?>

<section class="section ruled plot-explorer-section"
         id="configurations">

    <p class="eyebrow">

        <?php echo esc_html(get_theme_mod(
            'anthill_config_eyebrow',
            'Configurations'
        )); ?>

    </p>


    <h2>

        <?php echo esc_html(get_theme_mod(
            'anthill_config_heading_one',
            'Spaces that fit'
        )); ?>

        <br>

        <?php echo esc_html(get_theme_mod(
            'anthill_config_heading_two',
            'your life plans'
        )); ?>

    </h2>


    <p class="plot-intro">

        <?php echo esc_html(get_theme_mod(
            'anthill_config_description',
            'Explore plot dimensions and find your perfect space.'
        )); ?>

    </p>


    <div class="plot-explorer">

        <div class="plot-layout">

            <!-- LEFT SIDE: Architectural Drawing -->

            <div class="plot-preview">

                <div class="plot-preview-header">

                    <span>

                        <?php echo esc_html(get_theme_mod(
                            'anthill_config_preview',
                            'ARCHITECTURAL PREVIEW'
                        )); ?>

                    </span>

                    <span id="plotNumber">
                        01 / 04
                    </span>

                </div>


                <svg id="plotDrawing"
                     viewBox="0 0 360 320"
                     role="img"
                     aria-label="Illustrative plot dimensions">
                </svg>


                <p class="plot-preview-note">
                    Illustrative plot layout · Dimensions in feet
                </p>

            </div>


            <!-- RIGHT SIDE: Dynamic Plot Options -->

            <div class="plot-options">

                <?php foreach ($plots as $index => [$width, $length]): ?>

                    <button type="button"
                            class="plot-option <?php echo $index === 0 ? 'selected' : ''; ?>"
                            data-width="<?php echo esc_attr($width); ?>"
                            data-length="<?php echo esc_attr($length); ?>"
                            data-index="<?php echo esc_attr($index); ?>"
                            aria-pressed="<?php echo $index === 0 ? 'true' : 'false'; ?>">

                        <i data-lucide="land-plot"
                           class="plot-option-icon"></i>


                        <div class="plot-option-info">

                            <small>

                                OPTION <?php echo esc_html(
                                    sprintf('%02d', $index + 1)
                                ); ?>

                            </small>


                            <strong>

                                <?php echo esc_html($width); ?> ×
                                <?php echo esc_html($length); ?> ft.

                            </strong>


                            <span>

                                <?php echo esc_html(
                                    number_format_i18n(
                                        $width * $length,
                                        2
                                    )
                                ); ?> sq. ft.

                            </span>

                        </div>


                        <span class="plot-option-arrow">

                            <i data-lucide="chevron-right"></i>

                        </span>

                    </button>

                <?php endforeach; ?>

            </div>

        </div>


        <!-- Selected Configuration -->

        <div class="plot-selection-bar">

            <div class="plot-selected-info">

                <small>
                    SELECTED PLOT CONFIGURATION
                </small>


                <strong id="selectedPlotArea">

                    <?php echo esc_html(
                        number_format_i18n(
                            $firstWidth * $firstLength,
                            2
                        )
                    ); ?> sq. ft.

                </strong>


                <span id="selectedPlotDimension">

                    <?php echo esc_html($firstWidth); ?> ×
                    <?php echo esc_html($firstLength); ?> ft.

                </span>

            </div>


            <!-- Editable Get Price Button -->

            <button type="button"
                    class="plot-price-btn"
                    id="openPricePopup">

                <?php echo esc_html(get_theme_mod(
                    'anthill_config_button',
                    'Get Price'
                )); ?>

                <i data-lucide="arrow-right"></i>

            </button>

        </div>

    </div>

</section>