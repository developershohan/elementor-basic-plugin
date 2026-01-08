<?php

namespace Shohan\PluginAddon\widgets;

use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;

class BasicWidget extends Widget_Base
{
    use \Shohan\PluginAddon\App\Traits\Singleton;
    public function get_name(): string
    {
        return 'hello_world_widget_2';
    }

    public function get_title(): string
    {
        return esc_html__('Hello World 2', 'elementor-addon');
    }

    public function get_icon(): string
    {
        return 'eicon-code';
    }

    public function get_categories(): array
    {
        return ['basic'];
    }

    public function get_keywords(): array
    {
        return ['hello', 'world'];
    }

    protected function register_controls(): void
    {

        $this->register_content();
        $this->register_styles();
    }

    protected function register_content()
    {
        $this->start_controls_section(
            'section_title',
            [
                'label' => esc_html__('Title', 'elementor-addon'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'elementor-addon'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('Hello world', 'elementor-addon'),
            ]
        );

        $this->end_controls_section();
    }

    protected function register_styles()
    {

        $this->start_controls_section(
            'section_title_style',
            [
                'label' => esc_html__('Title', 'elementor-addon'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Text Color', 'elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pa-heading-wrapper .title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }
    protected function render(): void
    {
        $settings = $this->get_settings_for_display();

        if (empty($settings['title'])) {
            return;
        }
?>

        <div class="pa-heading-wrapper">
            <h1 class="title"><?php echo $settings['title']; ?></h1>
        </div>

<?php
    }
}
