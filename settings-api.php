<?php
/**
 * Exemple d'utilisation de la WordPress Settings API
 */

function my_plugin_register_settings() {
    register_setting('my_plugin_options_group', 'my_plugin_option_name');

    add_settings_section(
        'my_plugin_main_section',
        'Paramètres Généraux',
        'my_plugin_section_callback',
        'my-plugin-settings'
    );

    add_settings_field(
        'my_plugin_field_text',
        'Clé API',
        'my_plugin_field_callback',
        'my-plugin-settings',
        'my_plugin_main_section'
    );
}
add_action('admin_init', 'my_plugin_register_settings');

function my_plugin_section_callback() {
    echo '<p>Entrez vos paramètres ci-dessous :</p>';
}

function my_plugin_field_callback() {
    $value = get_option('my_plugin_option_name');
    echo '<input type="text" name="my_plugin_option_name" value="' . esc_attr($value) . '" />';
}

function my_plugin_add_admin_menu() {
    add_options_page(
        'Mon Plugin Settings',
        'Mon Plugin',
        'manage_options',
        'my-plugin-settings',
        'my_plugin_render_settings_page'
    );
}
add_action('admin_menu', 'my_plugin_add_admin_menu');

function my_plugin_render_settings_page() {
    ?>
    <div class="wrap">
        <h1>Paramètres de Mon Plugin</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('my_plugin_options_group');
            do_settings_sections('my-plugin-settings');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}
