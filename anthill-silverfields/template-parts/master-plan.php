<section class="section reveal master-plan-section"
         id="master-plan">

    <!-- EDITABLE SECTION HEADING -->

    <h2>

        <?php echo esc_html(get_theme_mod(
            'anthill_master_heading',
            'The Master Plan'
        )); ?>

    </h2>


    <!-- EDITABLE DESCRIPTION -->

    <p class="intro narrow">

        <?php echo esc_html(get_theme_mod(
            'anthill_master_description',
            'A thoughtfully designed masterplan that balances architecture, landscape, and lifestyle in seamless harmony. Every pathway, green pocket, and shared space is intentionally placed to create flow, privacy, and a sense of belonging throughout the community.'
        )); ?>

    </p>


    <!-- INTERACTIVE MASTER PLAN VIEWER -->

    <div class="master-viewer" id="masterViewer">

        <div class="master-toolbar">

            <!-- EDITABLE TOOLBAR TITLE -->

            <div class="master-toolbar-title">

                <i data-lucide="map"></i>

                <span>

                    <?php echo esc_html(get_theme_mod(
                        'anthill_master_toolbar',
                        'Explore Master Plan'
                    )); ?>

                </span>

            </div>


            <!-- ZOOM CONTROLS -->

            <div class="master-controls">

                <button type="button"
                        id="masterZoomOut"
                        title="Zoom Out"
                        aria-label="Zoom Out">

                    <i data-lucide="minus"></i>

                </button>


                <span id="masterZoomLevel"
                      aria-live="polite">

                    100%

                </span>


                <button type="button"
                        id="masterZoomIn"
                        title="Zoom In"
                        aria-label="Zoom In">

                    <i data-lucide="plus"></i>

                </button>


                <button type="button"
                        id="masterReset"
                        title="Reset"
                        aria-label="Reset">

                    <i data-lucide="rotate-ccw"></i>

                </button>


                <button type="button"
                        id="masterFullscreen"
                        title="Full Screen"
                        aria-label="Full Screen">

                    <i data-lucide="maximize"></i>

                </button>

            </div>

        </div>


        <!-- EDITABLE MASTER PLAN IMAGE -->

        <div class="master-viewport"
             id="masterViewport">

            <?php anthill_custom_image(
                'anthill_master_image',
                'map2.jpg',
                'Silverfields master plan'
            ); ?>

        </div>


        <!-- EDITABLE BOTTOM CONTENT -->

        <div class="master-viewer-bottom">

            <span>

                <i data-lucide="hand"></i>

                <?php echo esc_html(get_theme_mod(
                    'anthill_master_instruction',
                    'Zoom and drag to explore'
                )); ?>

            </span>


            <span>

                <?php echo esc_html(get_theme_mod(
                    'anthill_master_project_name',
                    'Anthill Silverfields'
                )); ?>

            </span>

        </div>

    </div>

</section>