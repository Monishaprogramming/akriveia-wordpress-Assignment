

console.log("Anthill JavaScript Loaded Successfully");


//const menuToggle = document.querySelector(".menu-toggle");
//const navigation = document.querySelector(".navigation");
const menuToggle = document.querySelector(".menu");
const navigation = document.getElementById("nav");

function closeMenu() {
    navigation.classList.remove("active");
    menuToggle.setAttribute("aria-expanded", "false");
}

if (menuToggle && navigation) {

    menuToggle.addEventListener("click", () => {

        const isOpen = navigation.classList.toggle("active");

        menuToggle.setAttribute(
            "aria-expanded",
            String(isOpen)
        );

    });

}

navigation.querySelectorAll("a").forEach(link => {
    link.addEventListener("click", closeMenu);
});

document.addEventListener("keydown", event => {
    if (event.key === "Escape" &&
        navigation.classList.contains("active")) {
        closeMenu();
        menuToggle.focus();
    }
});


//animation

document.addEventListener("DOMContentLoaded", function () {

    if (
        !("IntersectionObserver" in window) ||
        window.matchMedia("(prefers-reduced-motion: reduce)").matches
    ) {
        return;
    }

    const elements = document.querySelectorAll(".reveal");

    const observer = new IntersectionObserver(
        function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {
                    entry.target.classList.add("active");
                    observer.unobserve(entry.target);
                }

            });

        },
        {
            threshold: 0.1
        }
    );

    elements.forEach(function (element) {
        observer.observe(element);
    });

    document.documentElement.classList.add("motion-ready");

});

//masterpla-map-zoom

// Cursor Based Map Zoom

document.querySelectorAll(".map-zoom").forEach(map => {

    const image = map.querySelector("img");

    map.addEventListener("mousemove", function (e) {

        const rect = map.getBoundingClientRect();

        const x = ((e.clientX - rect.left) / rect.width) * 100;
        const y = ((e.clientY - rect.top) / rect.height) * 100;

        image.style.transformOrigin = `${x}% ${y}%`;

    });

    map.addEventListener("mouseleave", function () {

        image.style.transformOrigin = "center center";

    });

});

//SVG Line Drawing animation
/* =================================
   AMENITIES SCROLL DRAW ANIMATION
================================= */

document.addEventListener("DOMContentLoaded", function () {

    if (
        !("IntersectionObserver" in window) ||
        window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches
    ) {
        return;
    }

    const amenityItems = document.querySelectorAll(
        ".amenity-draw"
    );

    if (!amenityItems.length) {
        return;
    }

    const drawObserver = new IntersectionObserver(
        function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    entry.target.classList.add(
                        "draw-active"
                    );

                    drawObserver.unobserve(
                        entry.target
                    );

                }

            });

        },
        {
            threshold: 0.15
        }
    );

    amenityItems.forEach(function (item) {

        drawObserver.observe(item);

    });

    document.documentElement.classList.add(
        "draw-ready"
    );

});

/*scroll down*/
/* =================================
   SHRINKING STICKY HEADER
================================= */

document.addEventListener("DOMContentLoaded", function () {

    const header = document.querySelector(".header");

    if (!header) return;

    function updateHeader() {

        if (window.scrollY > 80) {

            header.classList.add("header-scrolled");

        } else {

            header.classList.remove("header-scrolled");

        }

    }

    window.addEventListener("scroll", updateHeader, {
        passive: true
    });

    updateHeader();

});

//floating animation

/* =================================
   ENQUIRY FLOATING LABEL ANIMATION
================================= */

function initEnquiryFloatingLabels() {

    const inputs = document.querySelectorAll(
        "#enquiry form input[placeholder]"
    );

    inputs.forEach((input, index) => {

        if (input.type === "hidden") return;

        if (input.closest(".floating-field")) return;

        const text = input.getAttribute("placeholder");

        if (!text || !text.trim()) return;

        const wrapper = document.createElement("div");

        wrapper.className = "floating-field";

        input.before(wrapper);

        wrapper.appendChild(input);

        if (!input.id) {
            input.id = "enquiry-input-" + index;
        }

        const label = document.createElement("label");

        label.textContent = text;

        label.htmlFor = input.id;

        input.setAttribute("placeholder", " ");

        wrapper.appendChild(label);

    });

}

if (document.readyState === "loading") {

    document.addEventListener(
        "DOMContentLoaded",
        initEnquiryFloatingLabels
    );

} else {

    initEnquiryFloatingLabels();

}

/* =========================================
   INTERACTIVE EARTH EXPERIENCE
========================================= */

(() => {

    const earth = document.querySelector(
        '#eco-earth .earth-experience'
    );

    if (!earth) return;

    const buttons = earth.querySelectorAll(
        '.earth-option'
    );

    const description = earth.querySelector(
        '.earth-description'
    );

    const descriptions = {

        all: 'Explore sustainable living above and below the earth.',

        water: 'Rainwater harvesting and efficient water grids support responsible water management.',

        utility: 'Thoughtfully planned underground utilities keep infrastructure beneath the surface.'

    };

    function selectEarthMode(mode) {

        earth.dataset.mode = mode;

        buttons.forEach(button => {

            const selected =
                button.dataset.earthMode === mode;

            button.classList.toggle(
                'active',
                selected
            );

            button.setAttribute(
                'aria-pressed',
                String(selected)
            );

        });

        description.textContent = descriptions[mode];

    }

    buttons.forEach(button => {

        button.addEventListener('click', () => {

            selectEarthMode(
                button.dataset.earthMode
            );

        });

    });

    /* Scroll Reveal */

    if ('IntersectionObserver' in window) {

        const earthObserver = new IntersectionObserver(

            entries => {

                entries.forEach(entry => {

                    if (entry.isIntersecting) {

                        entry.target.classList.add(
                            'eco-reveal'
                        );

                        earthObserver.unobserve(
                            entry.target
                        );

                    }

                });

            },

            {
                threshold: 0.15
            }

        );

        earthObserver.observe(earth);

    }

})();

/* =========================================
   ABOUT US CINEMATIC PARALLAX
========================================= */

(() => {

    const about = document.querySelector(
        '#about.cinematic-about'
    );

    if (!about) return;

    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    /* Scroll Reveal */

    if ('IntersectionObserver' in window) {

        const observer = new IntersectionObserver(

            entries => {

                entries.forEach(entry => {

                    if (entry.isIntersecting) {

                        about.classList.add(
                            'about-visible'
                        );

                        observer.unobserve(about);

                    }

                });

            },

            {
                threshold: 0.15
            }

        );

        observer.observe(about);

    } else {

        about.classList.add('about-visible');

    }

    /* Smooth Background Parallax */

    let ticking = false;

    function updateParallax() {

        const rect = about.getBoundingClientRect();

        const viewportHeight = window.innerHeight;

        if (
            !reducedMotion.matches &&
            rect.top < viewportHeight &&
            rect.bottom > 0
        ) {

            const offset =
                viewportHeight / 2 -
                (rect.top + rect.height / 2);

            const movement = Math.max(
                -35,
                Math.min(35, offset * 0.12)
            );

            about.style.setProperty(
                '--about-parallax',
                `${movement}px`
            );

        }

        ticking = false;

    }

    function requestParallax() {

        if (!ticking) {

            requestAnimationFrame(updateParallax);

            ticking = true;

        }

    }

    window.addEventListener(
        'scroll',
        requestParallax,
        { passive: true }
    );

    window.addEventListener(
        'resize',
        requestParallax
    );

    requestParallax();

})();

/* =========================================
   INTERACTIVE JOURNEY CONTACT
========================================= */

(() => {

    function initJourneyContact() {

        const section = document.querySelector(
            '#contact.journey-contact'
        );

        if (!section) return;

        if (section.dataset.initialized === 'true') return;

        section.dataset.initialized = 'true';

        const tabs = Array.from(
            section.querySelectorAll('.journey-tab')
        );

        const panels = section.querySelectorAll(
            '.journey-panel'
        );

        /* Activate Selected Tab */

        function activateTab(selectedTab) {

            const target = selectedTab.dataset.panel;

            tabs.forEach(tab => {

                const isActive = tab === selectedTab;

                tab.classList.toggle('active', isActive);

                tab.setAttribute(
                    'aria-selected',
                    String(isActive)
                );

                tab.tabIndex = isActive ? 0 : -1;

            });

            panels.forEach(panel => {

                const isActive = panel.id === target;

                panel.hidden = !isActive;

                panel.classList.toggle('active', isActive);

            });

        }

        /* Tab Click */

        tabs.forEach((tab, index) => {

            tab.addEventListener('click', () => {

                activateTab(tab);

            });

            /* Keyboard Accessibility */

            tab.addEventListener('keydown', event => {

                let nextIndex;

                if (event.key === 'ArrowRight') {

                    nextIndex = (index + 1) % tabs.length;

                } else if (event.key === 'ArrowLeft') {

                    nextIndex =
                        (index - 1 + tabs.length) % tabs.length;

                } else if (event.key === 'Home') {

                    nextIndex = 0;

                } else if (event.key === 'End') {

                    nextIndex = tabs.length - 1;

                } else {

                    return;

                }

                event.preventDefault();

                activateTab(tabs[nextIndex]);

                tabs[nextIndex].focus();

            });

        });

        /* Form Submission Loading */

        section.querySelectorAll('.journey-form')
            .forEach(form => {

                form.addEventListener('submit', () => {

                    const button = form.querySelector(
                        '.journey-submit'
                    );

                    if (!button) return;

                    button.disabled = true;

                    button.querySelector('span').textContent =
                        'Submitting...';

                });

            });

        /* Scroll Reveal */

        if ('IntersectionObserver' in window) {

            const observer = new IntersectionObserver(

                entries => {

                    entries.forEach(entry => {

                        if (entry.isIntersecting) {

                            section.classList.add(
                                'journey-visible'
                            );

                            observer.unobserve(section);

                        }

                    });

                },

                {
                    threshold: 0.15
                }

            );

            observer.observe(section);

        }

    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initJourneyContact
        );

    } else {

        initJourneyContact();

    }

})();


/* =========================================
   FOOTER SITE VISIT BUTTON
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const footerVisit = document.getElementById(
        "footerSiteVisit"
    );

    const contactSection = document.getElementById(
        "contact"
    );

    if (!footerVisit || !contactSection) return;

    footerVisit.addEventListener("click", function (event) {

        event.preventDefault();

        const tabs = contactSection.querySelectorAll(
            ".journey-tab"
        );

        const siteVisitTab = Array.from(tabs).find(function (tab) {

            return tab.textContent
                .trim()
                .toLowerCase()
                .includes("site visit");

        });

        if (siteVisitTab) {
            siteVisitTab.click();
        }

        const reducedMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches;

        contactSection.scrollIntoView({
            behavior: reducedMotion ? "auto" : "smooth",
            block: "start"
        });

    });

});


/* =========================================
   HERO SITE VISIT BUTTON
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const heroVisit = document.getElementById(
        "heroSiteVisit"
    );

    const contactSection = document.getElementById(
        "contact"
    );

    if (!heroVisit || !contactSection) return;

    heroVisit.addEventListener("click", function (event) {

        event.preventDefault();

        const tabs = contactSection.querySelectorAll(
            ".journey-tab"
        );

        const siteVisitTab = Array.from(tabs).find(
            function (tab) {

                return tab.textContent
                    .trim()
                    .toLowerCase()
                    .includes("site visit");

            }
        );

        if (siteVisitTab) {
            siteVisitTab.click();
        }

        const reducedMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches;

        contactSection.scrollIntoView({
            behavior: reducedMotion ? "auto" : "smooth",
            block: "start"
        });

    });

});



/* =========================================
   PROJECT OVERVIEW COUNTER ANIMATION
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const sections = document.querySelectorAll(
        ".cinematic-highlights"
    );

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches;

    if (reducedMotion) return;

    function animateCounter(counter) {

        const target = Number(counter.dataset.target);

        if (!Number.isFinite(target)) return;

        const suffix = counter.dataset.suffix || "";
        const decimals = Number.isInteger(target) ? 0 : 2;
        const duration = 1800;

        let startTime = null;

        function updateCounter(timestamp) {

            if (startTime === null) {
                startTime = timestamp;
            }

            const progress = Math.min(
                (timestamp - startTime) / duration,
                1
            );

            const easedProgress =
                1 - Math.pow(1 - progress, 3);

            const currentValue = target * easedProgress;

            counter.textContent =
                currentValue.toFixed(decimals) + suffix;

            if (progress < 1) {

                requestAnimationFrame(updateCounter);

            } else {

                counter.textContent =
                    target.toFixed(decimals) + suffix;

            }

        }

        requestAnimationFrame(updateCounter);

    }

    if (!("IntersectionObserver" in window)) return;

    const observer = new IntersectionObserver(

        function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    const section = entry.target;

                    section.classList.add(
                        "highlights-visible"
                    );

                    const counters = section.querySelectorAll(
                        ".highlight-counter"
                    );

                    counters.forEach(function (counter, index) {

                        setTimeout(function () {

                            animateCounter(counter);

                        }, index * 100);

                    });

                    observer.unobserve(section);

                }

            });

        },

        {
            threshold: 0.15
        }

    );

    sections.forEach(function (section) {

        section.classList.add("highlights-ready");

        observer.observe(section);

    });

});


document.addEventListener("DOMContentLoaded", function () {

    const explorer = document.querySelector(".plot-explorer");

    if (!explorer) return;

    const options = explorer.querySelectorAll(".plot-option");

    const drawing = document.getElementById("plotDrawing");

    const modal = document.getElementById("plotPriceModal");

    const openButton = document.getElementById("openPricePopup");

    const closeButton = document.getElementById("closePricePopup");

    if (!options.length || !drawing || !modal ||
        !openButton || !closeButton) return;

    let selectedWidth = 30;
    let selectedLength = 40;

    // Format square feet

    function formatArea(area) {

        return area.toLocaleString("en-IN");

    }

    // =================================
    // DYNAMIC ARCHITECTURAL DRAWING
    // =================================

    function drawPlot(width, length) {

        const area = width * length;

        // Maintain actual dimension ratio

        const scale = Math.min(
            190 / width,
            190 / length
        );

        const rectWidth = width * scale;
        const rectHeight = length * scale;

        const x = 180 - rectWidth / 2;
        const y = 155 - rectHeight / 2;

        const right = x + rectWidth;
        const bottom = y + rectHeight;

        drawing.setAttribute(
            "aria-label",
            `${width} by ${length} feet, ${area} square feet`
        );

        drawing.innerHTML = `

            <defs>

                <pattern id="architecturalGrid"
                         width="12"
                         height="12"
                         patternUnits="userSpaceOnUse">

                    <path d="M12 0 H0 V12"
                          fill="none"
                          stroke="#b3c0a8"
                          stroke-width="0.5"/>

                </pattern>

            </defs>

            <!-- Grid Background -->

            <rect width="360"
                  height="320"
                  fill="url(#architecturalGrid)"/>

            <!-- Plot Background -->

            <rect x="${x}"
                  y="${y}"
                  width="${rectWidth}"
                  height="${rectHeight}"
                  fill="#c9d6bf"/>

            <!-- Animated Plot Outline -->

            <rect class="plot-draw-outline"
                  pathLength="100"
                  x="${x}"
                  y="${y}"
                  width="${rectWidth}"
                  height="${rectHeight}"
                  fill="none"
                  stroke="#53665b"
                  stroke-width="2"/>

            <!-- Inner Decorative Border -->

            <rect x="${x + 9}"
                  y="${y + 9}"
                  width="${rectWidth - 18}"
                  height="${rectHeight - 18}"
                  fill="none"
                  stroke="#788b78"
                  stroke-dasharray="4 4"/>

            <!-- Horizontal Measurement -->

            <g stroke="#53665b"
               stroke-width="1"
               fill="none">

                <path d="
                    M${x} ${y - 18}
                    H${right}

                    M${x} ${y - 24}
                    V${y - 12}

                    M${right} ${y - 24}
                    V${y - 12}
                "/>

            </g>

            <!-- Width Label -->

            <text x="180"
                  y="${y - 28}"
                  fill="#354b3e"
                  font-size="14"
                  font-weight="500"
                  text-anchor="middle"
                  class="plot-drawing-label">

                ${width} ft.

            </text>

            <!-- Vertical Measurement -->

            <g stroke="#53665b"
               stroke-width="1"
               fill="none">

                <path d="
                    M${right + 18} ${y}
                    V${bottom}

                    M${right + 12} ${y}
                    H${right + 24}

                    M${right + 12} ${bottom}
                    H${right + 24}
                "/>

            </g>

            <!-- Length Label -->

            <text x="${right + 34}"
                  y="155"
                  transform="rotate(
                      90 ${right + 34} 155
                  )"
                  fill="#354b3e"
                  font-size="14"
                  font-weight="500"
                  text-anchor="middle"
                  class="plot-drawing-label">

                ${length} ft.

            </text>

            <!-- Center Area Text -->

            <text x="180"
                  y="150"
                  fill="#354b3e"
                  font-family="Georgia, serif"
                  font-size="27"
                  text-anchor="middle"
                  class="plot-drawing-label">

                ${formatArea(area)}

            </text>

            <text x="180"
                  y="171"
                  fill="#354b3e"
                  font-size="12"
                  letter-spacing="2"
                  text-anchor="middle">

                SQ. FT.

            </text>

            <!-- Frontage Line -->

            <path d="
                M${x} ${bottom + 18}
                H${right}
            "
            stroke="#788b78"
            stroke-width="1"
            stroke-dasharray="5 4"/>

            <text x="180"
                  y="${bottom + 34}"
                  fill="#53665b"
                  font-size="10"
                  text-anchor="middle">

                ILLUSTRATIVE PLOT FRONTAGE

            </text>

        `;

    }

    // =================================
    // UPDATE SELECTED CONFIGURATION
    // =================================

    function selectPlot(option) {

        selectedWidth = Number(option.dataset.width);

        selectedLength = Number(option.dataset.length);

        const index = Number(option.dataset.index);

        const area = selectedWidth * selectedLength;

        options.forEach(function (item) {

            const active = item === option;

            item.classList.toggle("selected", active);

            item.setAttribute(
                "aria-pressed",
                String(active)
            );

            const arrow = item.querySelector(
                ".plot-option-arrow"
            );

            arrow.innerHTML = active
                ? '<i data-lucide="circle-check"></i>'
                : '<i data-lucide="chevron-right"></i>';

        });

        document.getElementById("plotNumber").textContent =

            String(index + 1).padStart(2, "0") +
            " / " +
            String(options.length).padStart(2, "0");

        document.getElementById(
            "selectedPlotArea"
        ).textContent = formatArea(area) + " sq. ft.";

        document.getElementById(
            "selectedPlotDimension"
        ).textContent =

            selectedWidth + " × " +
            selectedLength + " ft.";

        drawPlot(selectedWidth, selectedLength);

        if (window.lucide) {

            lucide.createIcons();

        }

    }

    // Plot option click

    options.forEach(function (option) {

        option.addEventListener("click", function () {

            selectPlot(option);

        });

    });

    // =================================
    // OPEN GET PRICE POPUP
    // =================================

    openButton.addEventListener("click", function () {

        const area = selectedWidth * selectedLength;

        const dimension =

            selectedWidth + " × " +
            selectedLength + " ft.";

        document.getElementById(
            "popupPlotDimension"
        ).textContent = dimension;

        document.getElementById(
            "popupPlotArea"
        ).textContent = formatArea(area) + " sq. ft.";

        // Hidden form values

        document.getElementById(
            "formPlotDimension"
        ).value = dimension;

        document.getElementById(
            "formPlotArea"
        ).value = area;

        if (!modal.open) {

            modal.showModal();

            document.body.classList.add(
                "plot-modal-open"
            );

            document.getElementById(
                "plotCustomerName"
            ).focus();

        }

    });

    // =================================
    // CLOSE POPUP
    // =================================

    closeButton.addEventListener("click", function () {

        modal.close();

    });

    // Close when clicking outside popup

    modal.addEventListener("click", function (event) {

        if (event.target === modal) {

            modal.close();

        }

    });

    // Restore page scrolling after closing

    modal.addEventListener("close", function () {

        document.body.classList.remove(
            "plot-modal-open"
        );

        openButton.focus();

    });

    // Escape key works automatically
    // with the native dialog element.

    // Initial plot selection

    selectPlot(options[0]);

});

document.addEventListener("DOMContentLoaded", function () {

    const amenities = document.querySelectorAll(
        ".animated-amenities .amenity-draw"
    );

    // Normalize SVG path lengths for drawing animation

    amenities.forEach(function (card) {

        const shapes = card.querySelectorAll(
            ".draw-icon path, .draw-icon circle, " +
            ".draw-icon rect, .draw-icon line, " +
            ".draw-icon polyline, .draw-icon polygon, " +
            ".draw-icon ellipse"
        );

        shapes.forEach(function (shape) {

            shape.setAttribute("pathLength", "100");

        });

    });

    if (window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches) return;

    if (!("IntersectionObserver" in window)) return;

    const amenityObserver = new IntersectionObserver(
        function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    entry.target.classList.add("amenity-visible");

                    amenityObserver.unobserve(entry.target);

                }

            });

        },
        {
            threshold: 0.2
        }
    );

    amenities.forEach(function (card) {

        amenityObserver.observe(card);

    });

});

document.addEventListener("DOMContentLoaded", function () {

    const viewer = document.getElementById("masterViewer");
    const viewport = document.getElementById("masterViewport");

    if (!viewer || !viewport) return;

    const image = viewport.querySelector("img");

    if (!image) return;

    const zoomIn = document.getElementById("masterZoomIn");
    const zoomOut = document.getElementById("masterZoomOut");
    const reset = document.getElementById("masterReset");
    const fullscreen = document.getElementById("masterFullscreen");
    const zoomLevel = document.getElementById("masterZoomLevel");

    let scale = 1;
    let positionX = 0;
    let positionY = 0;

    let isDragging = false;
    let startX = 0;
    let startY = 0;

    const minScale = 1;
    const maxScale = 4;
    const zoomStep = 0.25;

    // Prevent image from moving outside its limits

    function clampPosition() {

        const maxX =
            viewport.clientWidth * (scale - 1) / 2;

        const maxY =
            viewport.clientHeight * (scale - 1) / 2;

        positionX = Math.max(
            -maxX, Math.min(maxX, positionX)
        );

        positionY = Math.max(
            -maxY, Math.min(maxY, positionY)
        );

    }

    // Update image position and zoom

    function updateImage() {

        clampPosition();

        image.style.transform =
            `translate(${positionX}px, ${positionY}px)
             scale(${scale})`;

        zoomLevel.textContent =
            Math.round(scale * 100) + "%";

        viewport.classList.toggle(
            "is-zoomed", scale > 1
        );

        zoomIn.disabled = scale >= maxScale;
        zoomOut.disabled = scale <= minScale;

    }

    // Zoom In

    zoomIn.addEventListener("click", function () {

        scale = Math.min(maxScale, scale + zoomStep);

        updateImage();

    });

    // Zoom Out

    zoomOut.addEventListener("click", function () {

        scale = Math.max(minScale, scale - zoomStep);

        updateImage();

    });

    // Reset

    reset.addEventListener("click", function () {

        scale = 1;
        positionX = 0;
        positionY = 0;

        updateImage();

    });

    // Start dragging

    viewport.addEventListener("pointerdown", function (e) {

        if (scale <= 1 || e.button !== 0) return;

        isDragging = true;

        startX = e.clientX - positionX;
        startY = e.clientY - positionY;

        viewport.classList.add("is-dragging");

        viewport.setPointerCapture(e.pointerId);

    });

    // Drag image

    viewport.addEventListener("pointermove", function (e) {

        if (!isDragging) return;

        positionX = e.clientX - startX;
        positionY = e.clientY - startY;

        updateImage();

    });

    // Stop dragging

    function stopDragging() {

        isDragging = false;

        viewport.classList.remove("is-dragging");

    }

    viewport.addEventListener("pointerup", stopDragging);
    viewport.addEventListener("pointercancel", stopDragging);
    viewport.addEventListener("lostpointercapture", stopDragging);

    // Full Screen

    if (!viewer.requestFullscreen ||
        !document.fullscreenEnabled) {

        fullscreen.disabled = true;

    }

    fullscreen.addEventListener("click", async function () {

        try {

            if (document.fullscreenElement === viewer) {

                await document.exitFullscreen();

            } else {

                await viewer.requestFullscreen();

            }

        } catch (error) {

            console.warn("Fullscreen unavailable:", error);

        }

    });

    // Update fullscreen icon

    document.addEventListener("fullscreenchange", function () {

        const active = document.fullscreenElement === viewer;

        fullscreen.innerHTML = active
            ? '<i data-lucide="minimize"></i>'
            : '<i data-lucide="maximize"></i>';

        fullscreen.title = active
            ? "Exit Full Screen"
            : "Full Screen";

        fullscreen.setAttribute(
            "aria-label", fullscreen.title
        );

        if (window.lucide) {

            lucide.createIcons();

        }

        requestAnimationFrame(updateImage);

    });

    // Handle window resizing

    window.addEventListener("resize", updateImage);

    // Initial state

    updateImage();

});

document.addEventListener("DOMContentLoaded", function () {

    const gallery = document.getElementById("socialGallery");

    if (!gallery) return;

    const section = document.getElementById("clubhouse");

    const cards = gallery.querySelectorAll(".social-card");

    const dots = section.querySelectorAll(".social-dot");

    const prevButton = document.getElementById("socialPrev");

    const nextButton = document.getElementById("socialNext");

    const counter = document.getElementById("socialCount");

    if (!cards.length) return;

    let currentIndex = 0;
    let timer = null;

    let isHovered = false;
    let isFocused = false;
    let isVisible = false;

    const duration = 4000;

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    );

    // =================================
    // STOP AUTOMATIC EXPANSION
    // =================================

    function stopAutoExpand() {

        clearTimeout(timer);
        timer = null;

        gallery.classList.add("is-paused");

    }

    // =================================
    // RESTART PROGRESS BAR
    // =================================

    function restartProgress() {

        const progress = cards[currentIndex].querySelector(
            ".social-progress > span"
        );

        if (!progress) return;

        progress.style.animation = "none";

        void progress.offsetWidth;

        progress.style.animation = "";

    }

    // =================================
    // START AUTOMATIC EXPANSION
    // =================================

    function startAutoExpand() {

        stopAutoExpand();

        if (
            isHovered ||
            isFocused ||
            !isVisible ||
            document.hidden ||
            reducedMotion.matches
        ) return;

        gallery.classList.remove("is-paused");

        restartProgress();

        timer = setTimeout(function () {

            showCard(currentIndex + 1);

        }, duration);

    }

    // =================================
    // ACTIVATE SELECTED CARD
    // =================================

    function showCard(index) {

        currentIndex =
            (index + cards.length) % cards.length;

        cards.forEach(function (card, i) {

            const active = i === currentIndex;

            card.classList.toggle("active", active);

            card.setAttribute(
                "aria-pressed",
                String(active)
            );

        });

        dots.forEach(function (dot, i) {

            const active = i === currentIndex;

            dot.classList.toggle("active", active);

            dot.setAttribute(
                "aria-pressed",
                String(active)
            );

        });

        counter.textContent = String(
            currentIndex + 1
        ).padStart(2, "0");

        restartProgress();

        startAutoExpand();

    }

    // =================================
    // HOVER AND CLICK INTERACTION
    // =================================

    cards.forEach(function (card, index) {

        card.addEventListener("pointerenter", function (event) {

            if (event.pointerType !== "mouse") return;

            isHovered = true;

            showCard(index);

        });

        card.addEventListener("click", function () {

            showCard(index);

        });

    });

    gallery.addEventListener("pointerleave", function (event) {

        if (event.pointerType !== "mouse") return;

        isHovered = false;

        startAutoExpand();

    });

    // =================================
    // KEYBOARD ACCESSIBILITY
    // =================================

    section.addEventListener("focusin", function () {

        isFocused = true;

        stopAutoExpand();

    });

    section.addEventListener("focusout", function () {

        requestAnimationFrame(function () {

            isFocused = section.contains(
                document.activeElement
            );

            startAutoExpand();

        });

    });

    // =================================
    // PREVIOUS AND NEXT BUTTONS
    // =================================

    prevButton.addEventListener("click", function () {

        showCard(currentIndex - 1);

    });

    nextButton.addEventListener("click", function () {

        showCard(currentIndex + 1);

    });

    // =================================
    // PAGINATION DOTS
    // =================================

    dots.forEach(function (dot, index) {

        dot.addEventListener("click", function () {

            showCard(index);

        });

    });

    // =================================
    // START ONLY WHEN GALLERY IS VISIBLE
    // =================================

    const observer = new IntersectionObserver(
        function (entries) {

            entries.forEach(function (entry) {

                isVisible = entry.isIntersecting;

                if (isVisible) {

                    startAutoExpand();

                } else {

                    stopAutoExpand();

                }

            });

        },
        {
            threshold: 0.3
        }
    );

    observer.observe(gallery);

    // Pause when browser tab is inactive

    document.addEventListener(
        "visibilitychange",
        function () {

            if (document.hidden) {

                stopAutoExpand();

            } else {

                startAutoExpand();

            }

        }
    );

    reducedMotion.addEventListener(
        "change",
        startAutoExpand
    );

    // Initial card

    showCard(0);

});

/* =====================================
   FORM SUBMISSION NOTIFICATION
===================================== */

document.addEventListener("DOMContentLoaded", function () {

    const notification = document.querySelector(
        ".anthill-notification"
    );

    if (!notification) return;


    const closeButton = notification.querySelector(
        ".notification-close"
    );


    if (closeButton) {

        closeButton.addEventListener("click", function () {

            notification.remove();

        });

    }


    /* Remove notification parameters from URL */

    const currentUrl = new URL(window.location.href);

    currentUrl.searchParams.delete("enquiry_status");

    currentUrl.searchParams.delete("enquiry_kind");


    window.history.replaceState(
        window.history.state,
        "",
        currentUrl.toString()
    );

});