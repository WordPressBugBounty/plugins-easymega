<?php
if (! defined('ABSPATH')) exit; // Exit if accessed directly

class EasyMega_Settings
{

    function __construct()
    {
        add_action('customize_register', array($this, 'customize_register'), 93);
    }

    function customize_register($wp_customize)
    {
        $support = get_theme_support('easymega');
        $wp_customize->add_section('easymega_settings', array(
            'title'      => esc_html__('Mega Menu Settings', 'easymega'),
            'priority'   => 3,
            'panel' => 'nav_menus'
        ));

        $wp_customize->add_setting('easymega_disable_css', array(
            'default'           => get_theme_mod('mega_disable_css', ''),
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control('easymega_disable_css', array(
            'label'       => esc_html__('Disable auto css', 'easymega'),
            'section'     => 'easymega_settings',
            'type'        => 'checkbox',
            'description' => esc_html__('Disable auto css and use your custom css.', 'easymega'),
        ));

        if (false === EasyMega::get_theme_support('parent_level')) {
            $wp_customize->add_setting('easymega_parent_level', array(
                'default' => get_theme_mod('mega_parent_level', 0),
                'sanitize_callback' => 'sanitize_text_field',
            ));

            $parent_levels = array();
            $parent_levels[0] = esc_html__('Auto', 'easymega');
            for ($i = 1; $i <= 20; $i++) {
                $parent_levels[$i] = sprintf(
                    /* translators: 1: Number of levels. */
                    _n('%s Level', '%s Levels', $i, 'easymega'),
                    $i
                );
            }

            $wp_customize->add_control('easymega_parent_level', array(
                'label' => esc_html__('Mega Wrapper', 'easymega'),
                'section' => 'easymega_settings',
                'description' => esc_html__('The width of mega content may get incorrect so you can switch to each parent level until it get correct.', 'easymega'),
                'type' => 'select',
                'choices' => $parent_levels
            ));
        }

        if (false === EasyMega::get_theme_support('mobile_mod')) {
            $wp_customize->add_setting('easymega_mobile_break_points', array(
                'default' => get_theme_mod('mega_mobile_break_points', 720),
                'sanitize_callback' => 'sanitize_text_field',
            ));
            $wp_customize->add_control('easymega_mobile_break_points', array(
                'label' => esc_html__('Mobile break points', 'easymega'),
                'section' => 'easymega_settings',
                'description' => esc_html__('Screen pixels to enter mobile mod.', 'easymega'),
            ));
        }

        if (false === EasyMega::get_theme_support('margin_top')) {
            $wp_customize->add_setting('easymega_content_margin_top', array(
                'default' => get_theme_mod('mega_content_margin_top', ''),
                'sanitize_callback' => 'sanitize_text_field',
            ));
            $wp_customize->add_control('easymega_content_margin_top', array(
                'label' => esc_html__('Mega content margin top (px)', 'easymega'),
                'description' => '',
                'section' => 'easymega_settings',
            ));
        }
    }

}

new EasyMega_Settings;
