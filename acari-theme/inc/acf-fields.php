<?php
/**
 * ACF field group registration
 *
 * Registers all field groups via PHP so they work without ACF JSON sync.
 * Uses ACF Free — no repeater fields. When ACF Pro is available, migrate
 * Features, Packages, Included, and Add-Ons to repeater fields.
 *
 * @package Acari_Theme
 */

if ( ! function_exists( 'acf_add_local_field_group' ) ) {
    return;
}

// ─── Hero Section ───────────────────────────────────────────────────────────

acf_add_local_field_group( array(
    'key'      => 'group_hero',
    'title'    => 'Hero Section',
    'fields'   => array(
        array(
            'key'   => 'field_hero_headline',
            'label' => 'Headline',
            'name'  => 'hero_headline',
            'type'  => 'text',
            'default_value' => 'websites built simply.',
        ),
        array(
            'key'   => 'field_hero_subheadline',
            'label' => 'Subheadline',
            'name'  => 'hero_subheadline',
            'type'  => 'text',
            'default_value' => 'So You Can Focus on Growing Your Business.',
        ),
        array(
            'key'   => 'field_hero_image',
            'label' => 'Hero Image',
            'name'  => 'hero_image',
            'type'  => 'image',
            'return_format' => 'array',
            'preview_size'  => 'medium',
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'page_type',
                'operator' => '==',
                'value'    => 'front_page',
            ),
        ),
    ),
    'menu_order' => 0,
) );

// ─── Introduction Section ───────────────────────────────────────────────────

acf_add_local_field_group( array(
    'key'      => 'group_introduction',
    'title'    => 'Introduction Section',
    'fields'   => array(
        array(
            'key'   => 'field_intro_headline',
            'label' => 'Left Headline',
            'name'  => 'intro_headline',
            'type'  => 'textarea',
            'rows'  => 4,
            'default_value' => "In today's digital-first world, your website is often the first impression your business makes.",
        ),
        array(
            'key'   => 'field_intro_body',
            'label' => 'Right Body Text',
            'name'  => 'intro_body',
            'type'  => 'textarea',
            'rows'  => 8,
            'default_value' => "Customers expect to find you online, understand what you offer quickly, and trust that you are credible and established. We create clean, custom websites that make that process easy, without unnecessary complexity or inflated costs.\n\nOur website packages are designed to give growing businesses a professional online presence with a clear path from launch to long-term success.",
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'page_type',
                'operator' => '==',
                'value'    => 'front_page',
            ),
        ),
    ),
    'menu_order' => 1,
) );

// ─── Features Section (x4, ACF Free — no repeater) ─────────────────────────

acf_add_local_field_group( array(
    'key'      => 'group_features',
    'title'    => 'Features Section',
    'fields'   => array(
        array(
            'key'   => 'field_feature_1_title',
            'label' => 'Feature 1 Title',
            'name'  => 'feature_1_title',
            'type'  => 'text',
            'default_value' => 'Designed to build credibility and trust',
        ),
        array(
            'key'   => 'field_feature_1_description',
            'label' => 'Feature 1 Description',
            'name'  => 'feature_1_description',
            'type'  => 'text',
        ),
        array(
            'key'   => 'field_feature_2_title',
            'label' => 'Feature 2 Title',
            'name'  => 'feature_2_title',
            'type'  => 'text',
            'default_value' => 'Built on WordPress for easy content updates',
        ),
        array(
            'key'   => 'field_feature_2_description',
            'label' => 'Feature 2 Description',
            'name'  => 'feature_2_description',
            'type'  => 'text',
        ),
        array(
            'key'   => 'field_feature_3_title',
            'label' => 'Feature 3 Title',
            'name'  => 'feature_3_title',
            'type'  => 'text',
            'default_value' => 'Optimized for search visibility from day one',
        ),
        array(
            'key'   => 'field_feature_3_description',
            'label' => 'Feature 3 Description',
            'name'  => 'feature_3_description',
            'type'  => 'text',
        ),
        array(
            'key'   => 'field_feature_4_title',
            'label' => 'Feature 4 Title',
            'name'  => 'feature_4_title',
            'type'  => 'text',
            'default_value' => 'Secure, hosted, and maintained for you',
        ),
        array(
            'key'   => 'field_feature_4_description',
            'label' => 'Feature 4 Description',
            'name'  => 'feature_4_description',
            'type'  => 'text',
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'page_type',
                'operator' => '==',
                'value'    => 'front_page',
            ),
        ),
    ),
    'menu_order' => 2,
) );

// ─── Brand Statement Section ────────────────────────────────────────────────

acf_add_local_field_group( array(
    'key'      => 'group_brand_statement',
    'title'    => 'Brand Statement Section',
    'fields'   => array(
        array(
            'key'   => 'field_brand_headline',
            'label' => 'Headline',
            'name'  => 'brand_headline',
            'type'  => 'textarea',
            'rows'  => 4,
            'default_value' => 'We specialize in building <strong>straightforward</strong>, <strong>well-designed</strong> websites for small & growing businesses that need to get online, or level up, without the headache of managing technical details.',
        ),
        array(
            'key'   => 'field_brand_approach_title',
            'label' => 'Approach Title',
            'name'  => 'brand_approach_title',
            'type'  => 'text',
            'default_value' => 'Our approach is simple:',
        ),
        array(
            'key'   => 'field_brand_approach_body',
            'label' => 'Approach Body',
            'name'  => 'brand_approach_body',
            'type'  => 'textarea',
            'rows'  => 6,
            'default_value' => "Create a site that looks professional, works reliably, and supports your business goals. From domain setup to design, hosting, and ongoing maintenance, we handle the behind-the-scenes work so you can stay focused on running your business.\n\nThis isn't about flashy trends or overbuilt solutions: it's about clarity, usability, and long-term value.",
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'page_type',
                'operator' => '==',
                'value'    => 'front_page',
            ),
        ),
    ),
    'menu_order' => 3,
) );

// ─── Pricing Header Section ────────────────────────────────────────────────

acf_add_local_field_group( array(
    'key'      => 'group_pricing_header',
    'title'    => 'Pricing Header Section',
    'fields'   => array(
        array(
            'key'   => 'field_pricing_headline',
            'label' => 'Headline',
            'name'  => 'pricing_headline',
            'type'  => 'text',
            'default_value' => 'Website packages designed around your needs',
        ),
        array(
            'key'   => 'field_pricing_description',
            'label' => 'Description',
            'name'  => 'pricing_description',
            'type'  => 'textarea',
            'rows'  => 4,
            'default_value' => 'We offer three website solutions depending on your business size, content needs, and growth goals. Each package includes design, development, hosting, security, and maintenance… everything required to launch and sustain a professional website!',
        ),
        array(
            'key'   => 'field_pricing_cta_text',
            'label' => 'CTA Button Text',
            'name'  => 'pricing_cta_text',
            'type'  => 'text',
            'default_value' => 'Get a Quote',
        ),
        array(
            'key'   => 'field_pricing_cta_url',
            'label' => 'CTA Button URL',
            'name'  => 'pricing_cta_url',
            'type'  => 'url',
            'default_value' => '#contact',
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'page_type',
                'operator' => '==',
                'value'    => 'front_page',
            ),
        ),
    ),
    'menu_order' => 4,
) );

// ─── Pricing Cards (x3 packages, ACF Free — no repeater) ───────────────────

acf_add_local_field_group( array(
    'key'      => 'group_pricing_cards',
    'title'    => 'Pricing Cards Section',
    'fields'   => array(
        // Package 1
        array(
            'key'   => 'field_package_1_title',
            'label' => 'Package 1 Title',
            'name'  => 'package_1_title',
            'type'  => 'text',
            'default_value' => 'Basic Website Package',
        ),
        array(
            'key'   => 'field_package_1_subtitle',
            'label' => 'Package 1 Subtitle',
            'name'  => 'package_1_subtitle',
            'type'  => 'textarea',
            'rows'  => 2,
            'default_value' => 'Best for small businesses needing a clean, professional online presence',
        ),
        array(
            'key'           => 'field_package_1_features',
            'label'         => 'Package 1 Features (one per line)',
            'name'          => 'package_1_features',
            'type'          => 'textarea',
            'rows'          => 6,
            'default_value' => "3-page custom website (Homepage, About or Services, Contact)\nWordPress content management system\nSearch-friendly page titles and metadata\nDedicated hosting and SSL security\nOngoing monthly website maintenance",
        ),
        array(
            'key'   => 'field_package_1_timeline',
            'label' => 'Package 1 Timeline',
            'name'  => 'package_1_timeline',
            'type'  => 'text',
            'default_value' => '~2 months from kickoff',
        ),
        // Package 2
        array(
            'key'   => 'field_package_2_title',
            'label' => 'Package 2 Title',
            'name'  => 'package_2_title',
            'type'  => 'text',
            'default_value' => 'Standard Website Package',
        ),
        array(
            'key'   => 'field_package_2_subtitle',
            'label' => 'Package 2 Subtitle',
            'name'  => 'package_2_subtitle',
            'type'  => 'textarea',
            'rows'  => 2,
            'default_value' => 'Ideal for businesses that need more room to explain services',
        ),
        array(
            'key'           => 'field_package_2_features',
            'label'         => 'Package 2 Features (one per line)',
            'name'          => 'package_2_features',
            'type'          => 'textarea',
            'rows'          => 6,
            'default_value' => "4–5 page custom website\nWordPress CMS for easy updates\nSEO-ready page titles and metadata\nDedicated hosting and SSL security\nOngoing monthly website maintenance",
        ),
        array(
            'key'   => 'field_package_2_timeline',
            'label' => 'Package 2 Timeline',
            'name'  => 'package_2_timeline',
            'type'  => 'text',
            'default_value' => '~3 months from kickoff',
        ),
        // Package 3
        array(
            'key'   => 'field_package_3_title',
            'label' => 'Package 3 Title',
            'name'  => 'package_3_title',
            'type'  => 'text',
            'default_value' => 'Custom Website Solutions',
        ),
        array(
            'key'   => 'field_package_3_subtitle',
            'label' => 'Package 3 Subtitle',
            'name'  => 'package_3_subtitle',
            'type'  => 'textarea',
            'rows'  => 2,
            'default_value' => 'For organizations needing flexibility, scale, or advanced design',
        ),
        array(
            'key'           => 'field_package_3_features',
            'label'         => 'Package 3 Features (one per line)',
            'name'          => 'package_3_features',
            'type'          => 'textarea',
            'rows'          => 6,
            'default_value' => "Fully custom website with unlimited pages\nTailored design and structure\nWordPress CMS\nSEO-ready setup\nSecure hosting and ongoing maintenance",
        ),
        array(
            'key'   => 'field_package_3_timeline',
            'label' => 'Package 3 Timeline',
            'name'  => 'package_3_timeline',
            'type'  => 'text',
            'default_value' => 'Determined based on scope',
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'page_type',
                'operator' => '==',
                'value'    => 'front_page',
            ),
        ),
    ),
    'menu_order' => 5,
) );

// ─── What's Included & Add-Ons Section ─────────────────────────────────────

acf_add_local_field_group( array(
    'key'      => 'group_included_addons',
    'title'    => "What's Included & Add-Ons Section",
    'fields'   => array(
        array(
            'key'           => 'field_included_items',
            'label'         => 'Included Items (one per line)',
            'name'          => 'included_items',
            'type'          => 'textarea',
            'rows'          => 8,
            'default_value' => "Custom design aligned to your business\nWordPress CMS access\nSecure hosting environment\nSSL certificates\nOngoing maintenance and support\nFoundational SEO setup for visibility",
        ),
        array(
            'key'           => 'field_addon_items',
            'label'         => 'Add-On Items (one per line)',
            'name'          => 'addon_items',
            'type'          => 'textarea',
            'rows'          => 8,
            'default_value' => "Logo design or refinement\nContent writing and page copy support\nAnalytics setup and reporting\nEmail marketing support\nSocial media marketing\nCreative services such as business cards or branded materials",
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'page_type',
                'operator' => '==',
                'value'    => 'front_page',
            ),
        ),
    ),
    'menu_order' => 6,
) );

// ─── Contact CTA Section ───────────────────────────────────────────────────

acf_add_local_field_group( array(
    'key'      => 'group_contact',
    'title'    => 'Contact CTA Section',
    'fields'   => array(
        array(
            'key'   => 'field_contact_headline',
            'label' => 'Headline',
            'name'  => 'contact_headline',
            'type'  => 'text',
            'default_value' => 'Ready to Get Your Website Off the Ground?',
        ),
        array(
            'key'   => 'field_contact_description',
            'label' => 'Description',
            'name'  => 'contact_description',
            'type'  => 'textarea',
            'rows'  => 4,
            'default_value' => "Whether you need a simple website or a fully custom solution, we make the process clear, manageable, and efficient. Our goal is to deliver a website that works for your business today, and continues to support your growth tomorrow.\n\nLet's talk about the right website solution for you.",
        ),
        array(
            'key'   => 'field_contact_gravity_form_id',
            'label' => 'Gravity Form ID',
            'name'  => 'contact_gravity_form_id',
            'type'  => 'number',
            'instructions' => 'Enter the Gravity Forms form ID to display. Leave empty to show default HTML form.',
        ),
    ),
    'location' => array(
        array(
            array(
                'param'    => 'page_type',
                'operator' => '==',
                'value'    => 'front_page',
            ),
        ),
    ),
    'menu_order' => 7,
) );
