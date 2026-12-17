# Anthill Silverfields --- WordPress Landing Page

**Technical Assessment \| Akriveia Tech**\
**Developed by:** Monisha Sathyanarayanan

View Live Website:
https://1343110.eu9.myftpupload.com/

Hosting: GoDaddy Managed WordPress – 7-day trial. The live demo is temporarily available.

## 1. Project Overview

Anthill Silverfields is a responsive real estate landing page developed using a custom WordPress theme, based on the supplied assessment design. The project combines a premium visual experience, interactive property information, dashboard-managed content and enquiry management.

The theme is built from scratch using WordPress APIs rather than Elementor or a third-party page builder.

## 2. Technology Stack

  Technology                Purpose
  ------------------------- -------------------------------------------------
  WordPress                 Content management and administration
  PHP                       Theme templates, Customizer and form processing
  HTML5 and CSS3            Semantic markup, responsive layout and styling
  JavaScript                Interactive components and animations
  MySQL / MariaDB           WordPress content and enquiry storage
  Lucide and Font Awesome   Interface icons
  XAMPP                     Local development environment

## 3. Key Features

-   Custom classic WordPress theme with modular template parts.
-   Responsive desktop, tablet and mobile layouts.
-   Dashboard-editable main headings, descriptions, images and CTA links through the WordPress Customizer API.
-   Reusable typography, color variables, button styles and section layouts.
-   Interactive plot configuration selector and cost sheet request dialog.
-   Location accordion, map zoom and interactive master plan viewer.
-   Clubhouse gallery, sustainability visualization and FAQ accordion.
-   Hero enquiry, contact enquiry, cost sheet and site visit request forms.
-   Private enquiry records and administrator-only enquiry management.
-   Animated success and error notifications.

## 4. Theme Structure

``` text
anthill-silverfields/
├── assets/
│   ├── css/style.css
│   ├── js/script.js
│   └── images/
├── inc/
│   ├── customizer.php
│   ├── enquiry-handler.php
│   └── enquiry-admin.php
├── template-parts/
│   ├── hero.php
│   ├── overview.php
│   ├── configurations.php
│   ├── location.php
│   ├── amenities.php
│   ├── master-plan.php
│   ├── clubhouse.php
│   ├── sustainability.php
│   ├── about.php
│   ├── faq.php
│   └── contact.php
├── functions.php
├── header.php
├── footer.php
├── front-page.php
├── index.php
├── style.css
└── README.md
```

The root `style.css` contains WordPress theme metadata. The main visual styles are maintained in `assets/css/style.css`. Theme setup and asset loading are handled in `functions.php`.

## 5. Local Installation and Setup

### Requirements

-   A working WordPress installation on a compatible PHP and MySQL/MariaDB environment.
-   XAMPP or an equivalent local web server.
-   Internet access for externally hosted icon libraries.

### Option A --- Install the custom theme

1.  Start Apache and MySQL from the XAMPP Control Panel.
2.  Install WordPress in a folder under `C:/xampp/htdocs/` and complete its database configuration.
3.  Sign in to the WordPress dashboard.
4.  Navigate to **Appearance → Themes → Add New → Upload Theme**.
5.  Upload the `anthill-silverfields.zip` theme archive, install and activate it. Alternatively, copy the extracted theme folder into `wp-content/themes/` and activate it from the dashboard.
6.  Open the website homepage. The landing page is rendered by `front-page.php`.
7.  Navigate to **Appearance → Customize → Anthill Landing Page Settings** to edit and publish content.

Example local URL (adjust to your installation): `http://localhost/akriveia-wp/`

### Option B --- Restore the complete website backup

If a full website backup is supplied, restore it using the corresponding backup or migration tool. For a manual backup, restore the WordPress files and import the SQL database into a local database, configure `wp-config.php` with local credentials, and update the site URLs using a WordPress-aware migration tool that preserves serialized data. Activate the custom theme if required.

A theme-only installation uses the bundled default content. Restoring the database and uploaded media is necessary to reproduce saved Customizer settings and media changes from the original installation.

## 6. Dashboard Content Management

Navigate to **Appearance → Customize → Anthill Landing Page Settings**.

  -----------------------------------------------------------------------------------------------------------------------------------------
  Section                             Editable content
  ----------------------------------- -----------------------------------------------------------------------------------------------------
  Header                              Logo, brand name, navigation labels and URLs, CTA

  Hero & Enquiry                      Background image, headings, description, location and CTA labels/links

  Project Overview                    Heading, description, highlights image, statistics and brochure CTA

  Configurations                      Headings, descriptions, plot dimensions and popup content

  Location Advantages                 Map image, captions, category headings and descriptions

  Amenities                           Section headings, description and amenity labels

  Master Plan                         Plan image, headings, description and viewer labels

  Clubhouse                           Headings, description, gallery images and card content

  Rooted in Responsibility            Main image, headings, description and control labels

  About Us                            Image, headings, company description and legacy statistics

  FAQs                                Section heading, description and five questions and answers

  Contact                             Map image, address, directions link, form headings, tabs and button labels

  Footer                              Logo, description, social URLs, quick links, office details, CTA, disclaimer, RERA and privacy link
  -----------------------------------------------------------------------------------------------------------------------------------------

Changes are saved using WordPress theme modifications. Some structural elements, icons, form field labels and sustainability SVG/JavaScript text remain fixed in the theme.

## 7. Animations and Interactive Components

-   Sticky header, navigation hover effects and responsive hamburger menu.
-   Hero entrance effects, floating form labels and button transitions.
-   Scroll-triggered reveal effects and animated project statistics.
-   Interactive plot selection and cost sheet popup.
-   Location map hover zoom and expandable location categories.
-   Amenity icon line-drawing animations.
-   Master plan zoom, pan, reset and fullscreen controls.
-   Clubhouse gallery navigation and automatic rotation.
-   Interactive sustainability visualization and FAQ accordion.
-   Contact enquiry and site visit tabs, with animated submission feedback.

## 8. Form Submission and Database Management

  ----------------------------------------------------------------------------------------
  Form                                Stored information
  ----------------------------------- ----------------------------------------------------
  Hero Enquiry                        Name, phone and email

  Cost Sheet Request                  Customer details, selected plot dimension and area

  Contact Enquiry                     Customer details and message

  Site Visit Request                  Customer details, preferred date and time
  ----------------------------------------------------------------------------------------

Forms submit through WordPress `admin-post.php`. The backend supports logged-in users and public visitors, verifies WordPress nonces, sanitizes input and validates required fields before creating a private `anthill_enquiry` custom post type record.

Data is stored in the existing WordPress posts and post metadata tables (typically `wp_posts` and `wp_postmeta`). No separate database or custom SQL table is required.

### Administrator workflow

1.  Sign in to WordPress as an administrator.
2.  Open **Anthill Enquiries** in the dashboard sidebar.
3.  View submitted enquiries and customer details.
4.  Open an individual enquiry and update its status: **New**, **Contacted** or **Completed**.
5.  Save the status change.

Site visit submissions are requests for confirmation, not confirmed bookings.

## 9. Accessibility and Responsive Design

The theme includes semantic HTML, accessible control labels, alternative text for key images, keyboard focus styles, native disclosure elements, dialog controls and CSS support for `prefers-reduced-motion`. Responsive layouts adapt to different viewport sizes. These measures are not a claim of full WCAG compliance.

## 10. Verification Checklist

-   Activate the theme and verify all landing page sections.
-   Test desktop, tablet and mobile layouts and navigation.
-   Edit a heading, image and CTA link in the Customizer; publish and reload.
-   Test plot selection, map controls, gallery, accordions and contact tabs.
-   Submit each of the four forms using dummy details in a logged-out browser.
-   Verify stored customer details and update an enquiry status in the dashboard.
-   Check keyboard navigation, focus visibility and reduced-motion behavior.
-   Compare the final layout against the supplied Figma design.

## 11. Known Limitations and Future Enhancements

-   Email notifications and production-grade spam prevention are not implemented.
-   Submitted plot dimensions and areas require additional server-side verification against configured plot options before production use.
-   Production deployment should include privacy disclosures, data retention controls and secure hosting configuration.
-   Social media and privacy policy links require verified destination URLs.
-   Project claims, approval information and RERA details should be verified before public deployment.
-   External icon libraries require network access.
-   Full accessibility auditing and exact Figma design verification are not independently certified.

## 12. Conclusion

The project demonstrates custom WordPress theme development, reusable frontend styling, interactive JavaScript components, dashboard-managed content and database-backed enquiry processing in a single real estate landing page.

Developed for the Akriveia Tech WordPress and Custom PHP Landing Page Development technical assessment.
