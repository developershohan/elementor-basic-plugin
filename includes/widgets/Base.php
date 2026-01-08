<?php

namespace Shohan\PluginAddon\widgets;

if (!defined("ABSPATH")) {
    exit;
}
class Base
{
    use \Shohan\PluginAddon\App\Traits\Singleton;

    public function init()
    {
        add_action('elementor/widgets/register', [$this, 'register_widgets']);
        add_action('wp_enqueue_scripts', [$this, 'register_scripts']);
        add_action('elementor/frontend/after_enqueue_styles', [$this, 'enqueue_frontend_stylesheets']);
        add_action('elementor/frontend/after_enqueue_scripts', [$this, 'enqueue_frontend_scripts']);
    }

    function register_widgets($widgets_manager)
    {

        $widgets_manager->register(BasicWidget::instance());
    }
    public function register_scripts()
    {
        wp_register_style('pa-main-css', PLUGIN_ADDON_URL . 'assets/css/main.css', [], PLUGIN_ADDON_VERSION, 'all');
        wp_register_script(
            'pa-main-js',
            PLUGIN_ADDON_URL . 'assets/js/main.js',
            ['jquery', 'elementor-frontend'],
            PLUGIN_ADDON_VERSION,
            true
        );
    }
    public function enqueue_frontend_stylesheets()
    {
        wp_enqueue_style('pa-main-css');
    }
    public function enqueue_frontend_scripts()
    {
        wp_enqueue_script('pa-main-js');
    }
}
