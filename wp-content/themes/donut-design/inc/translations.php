
<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Donut Design theme strings.
 */
function donut_design_register_strings() {

    if (!function_exists('pll_register_string')) {
        return;
    }

    $strings = [

        // Navigation
        'Menu' => 'Menu',
        'Home' => 'Home',
        'About' => 'About',
        'Services' => 'Services',
        'Projects' => 'Projects',
        'Insights' => 'Insights',
        'Contact' => 'Contact',

        // Homepage
        'Selected Works' => 'Selected Works',
        'What We Do' => 'What We Do',
        'Why Donut' => 'Why Donut',
        'Our Process' => 'Our Process',
        'Testimonials' => 'Testimonials',

        // Buttons
        'View Project' => 'View Project',
        'View All Projects' => 'View All Projects',
        'Explore Service' => 'Explore Service',
        'Start a Project' => 'Start a Project',
        'Get in Touch' => 'Get in Touch',
        'Read More' => 'Read More',

        // Contact
        'Your Name' => 'Your Name',
        'Your Email' => 'Your Email',
        'Your Message' => 'Your Message',
        'Send Message' => 'Send Message',

        // Footer
        'All Rights Reserved.' => 'All Rights Reserved.',
        'Follow Us' => 'Follow Us',
    ];

    foreach ($strings as $name => $string) {

        pll_register_string(
            $name,
            $string,
            'Donut Design',
            false
        );
    }
}

add_action(
    'admin_init',
    'donut_design_register_strings'
);
