<section class="section ruled" id="eco-earth">

<p class="eco-eyebrow">

    <?php echo esc_html(get_theme_mod(
        'anthill_eco_eyebrow',
        'ROOTED IN RESPONSIBILITY'
    )); ?>

</p>
<h2>

    <?php echo esc_html(get_theme_mod(
        'anthill_eco_heading',
        'Homes that honour tomorrow'
    )); ?>

</h2>
    <p class="intro">

    <?php echo esc_html(get_theme_mod(
        'anthill_eco_description',
        'Every detail is designed with care for the earth, so your home feels as good for the planet as it does for you. Built on a foundation of responsibility, Silverfields ensures that tomorrow is nurtured while you enjoy today.'
    )); ?>

</p>

    <div class="earth-experience" data-mode="all">

        <!-- ABOVE THE EARTH -->
        <div class="earth-surface">

<?php anthill_custom_image(
    'anthill_eco_image',
    'Aerial_2_final.jpg',
    'Green infrastructure'
); ?>
            <div class="earth-shade"></div>

            <div class="earth-surface-label">
                <i data-lucide="leaf"></i>
<?php echo esc_html(get_theme_mod(
    'anthill_eco_above_label',
    'ABOVE THE EARTH'
)); ?>            </div>

            <!-- Rain Animation -->
            <div class="eco-rain" aria-hidden="true">

    <?php for ($i = 0; $i < 30; $i++): ?>

        <span style="
            --x: <?php echo esc_attr(($i * 37) % 100); ?>%;
            --delay: <?php echo esc_attr(($i % 10) * 0.18); ?>s;
            --speed: <?php echo esc_attr(0.8 + ($i % 5) * 0.2); ?>s;
        "></span>

    <?php endfor; ?>

</div>

            <div class="earth-surface-copy">
<h3>

    <?php echo esc_html(get_theme_mod(
        'anthill_eco_surface_heading',
        'Living in Harmony with Nature'
    )); ?>

</h3>
<p>

    <?php echo esc_html(get_theme_mod(
        'anthill_eco_surface_description',
        'Beautiful above. Responsible beneath.'
    )); ?>

</p>            </div>

        </div>

        <!-- GROUND DIVIDER -->
        <div class="earth-divider">
            <span></span>
            <div>
                <i data-lucide="layers"></i>
<?php echo esc_html(get_theme_mod(
    'anthill_eco_below_label',
    'BELOW THE EARTH'
)); ?>            </div>
            <span></span>
        </div>

        <!-- UNDERGROUND INFRASTRUCTURE -->
        <div class="earth-underground">

            <svg viewBox="0 0 1000 210"
                 xmlns="http://www.w3.org/2000/svg"
                 role="img"
                 aria-label="Conceptual rainwater harvesting and underground utilities illustration">

                <defs>

                    <linearGradient id="ecoSoil"
                                    x1="0" y1="0"
                                    x2="0" y2="1">
                        <stop offset="0%" stop-color="#85765e"/>
                        <stop offset="100%" stop-color="#514b3e"/>
                    </linearGradient>

                    <linearGradient id="ecoWater"
                                    x1="0" y1="0"
                                    x2="0" y2="1">
                        <stop offset="0%" stop-color="#a4d7df"/>
                        <stop offset="100%" stop-color="#548d9e"/>
                    </linearGradient>

                    <pattern id="ecoSoilTexture"
                             width="65" height="45"
                             patternUnits="userSpaceOnUse">
                        <circle cx="12" cy="15" r="2"
                                fill="#ffffff" opacity=".08"/>
                        <circle cx="42" cy="32" r="3"
                                fill="#ffffff" opacity=".06"/>
                    </pattern>

                </defs>

                <!-- Soil Layers -->

                <rect width="1000" height="210"
                      fill="url(#ecoSoil)"/>

                <rect width="1000" height="210"
                      fill="url(#ecoSoilTexture)"/>

                <path d="M0 30 Q250 55 500 30 T1000 30"
                      fill="none"
                      stroke="#c6b79a"
                      stroke-width="2"
                      opacity=".3"/>

                <path d="M0 160 Q250 135 500 160 T1000 160"
                      fill="none"
                      stroke="#c6b79a"
                      stroke-width="2"
                      opacity=".2"/>

                <!-- WATER HARVESTING SYSTEM -->

                <g class="eco-water-system">

                    <!-- Collection Pipe -->

                    <path d="M100 0 V45 H240 V75"
                          fill="none"
                          stroke="#b8c8c4"
                          stroke-width="14"
                          stroke-linejoin="round"/>

                    <path class="eco-water-flow"
                          d="M100 0 V45 H240 V75"
                          fill="none"
                          stroke="#8ce2ef"
                          stroke-width="5"/>

                    <!-- Water Storage Tank -->

                    <rect x="120" y="75"
                          width="240" height="85"
                          rx="15"
                          fill="#536e70"
                          stroke="#c7d7d2"
                          stroke-width="3"/>

                    <!-- Animated Water -->

                    <path class="eco-water-wave"
                          d="M132 110
                             Q160 100 188 110
                             T244 110
                             T300 110
                             T348 110
                             V148 H132 Z"
                          fill="url(#ecoWater)"/>

                    <!-- Distribution Pipe -->

                    <path d="M360 120 H440 V0"
                          fill="none"
                          stroke="#b8c8c4"
                          stroke-width="14"
                          stroke-linejoin="round"/>

                    <path class="eco-water-flow"
                          d="M360 120 H440 V0"
                          fill="none"
                          stroke="#8ce2ef"
                          stroke-width="5"/>

                    <text x="240" y="137"
                          fill="#ffffff"
                          font-size="14"
                          text-anchor="middle">
                        WATER STORAGE
                    </text>

                    <text x="250" y="190"
                          fill="#e1f4f5"
                          font-size="15"
                          letter-spacing="1"
                          text-anchor="middle">
                        RAINWATER HARVESTING
                    </text>

                </g>

                <!-- UNDERGROUND UTILITIES -->

                <g class="eco-utility-system">

                    <!-- Outer Pipelines -->

                    <path d="M540 65 H900 V0"
                          fill="none"
                          stroke="#414b44"
                          stroke-width="16"
                          stroke-linejoin="round"/>

                    <path d="M540 105 H820 V0"
                          fill="none"
                          stroke="#414b44"
                          stroke-width="16"
                          stroke-linejoin="round"/>

                    <path d="M540 145 H740 V0"
                          fill="none"
                          stroke="#414b44"
                          stroke-width="16"
                          stroke-linejoin="round"/>

                    <!-- Animated Utility Lines -->

                    <path class="eco-utility-flow"
                          d="M540 65 H900 V0"
                          fill="none"
                          stroke="#efd18c"
                          stroke-width="4"/>

                    <path class="eco-utility-flow"
                          d="M540 105 H820 V0"
                          fill="none"
                          stroke="#a4d5ce"
                          stroke-width="4"/>

                    <path class="eco-utility-flow"
                          d="M540 145 H740 V0"
                          fill="none"
                          stroke="#dcae93"
                          stroke-width="4"/>

                    <circle cx="540" cy="65" r="7"
                            fill="#efd18c"/>

                    <circle cx="540" cy="105" r="7"
                            fill="#a4d5ce"/>

                    <circle cx="540" cy="145" r="7"
                            fill="#dcae93"/>

                    <text x="750" y="190"
                          fill="#f4eee1"
                          font-size="15"
                          letter-spacing="1"
                          text-anchor="middle">
                        UNDERGROUND UTILITIES
                    </text>

                </g>

            </svg>

        </div>

        <!-- INTERACTIVE CONTROLS -->

        <div class="earth-controls">

            <button type="button"
                    class="earth-option active"
                    data-earth-mode="all"
                    aria-pressed="true">

                <i data-lucide="layers"></i>
<?php echo esc_html(get_theme_mod(
    'anthill_eco_all_button',
    'Complete View'
)); ?>
            </button>

            <button type="button"
                    class="earth-option"
                    data-earth-mode="water"
                    aria-pressed="false">

                <i data-lucide="droplets"></i>
<?php echo esc_html(get_theme_mod(
    'anthill_eco_water_button',
    'Water Conservation'
)); ?>
            </button>

            <button type="button"
                    class="earth-option"
                    data-earth-mode="utility"
                    aria-pressed="false">

                <i data-lucide="cable"></i>
<?php echo esc_html(get_theme_mod(
    'anthill_eco_utility_button',
    'Underground Utilities'
)); ?>
            </button>

        </div>

        <p class="earth-description" aria-live="polite">
            Explore sustainable living above and below the earth.
        </p>

        <p class="earth-disclaimer">
<?php echo esc_html(get_theme_mod(
    'anthill_eco_disclaimer',
    'Conceptual infrastructure illustration.'
)); ?>        </p>

    </div>

</section>