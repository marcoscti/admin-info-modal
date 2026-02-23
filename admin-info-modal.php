<?php
/*
Plugin Name: Admin Info Modal
Description: Exibe um modal informativo apenas no painel administrativo.
Version: 1.0.0
Author: Marcos
*/

if (!defined('ABSPATH')) exit;

add_action('admin_enqueue_scripts', function ($hook) {

    wp_enqueue_style(
        'admin-info-modal-css',
        plugin_dir_url(__FILE__) . 'assets/modal.css'
    );

    wp_enqueue_script(
        'admin-info-modal-js',
        plugin_dir_url(__FILE__) . 'assets/modal.js',
        ['jquery'],
        '1.0',
        true
    );
    $enabled = get_option('admin_info_modal_enabled', '1');
    wp_localize_script('admin-info-modal-js', 'adminInfoModal', array(
        'enabled' => $enabled,
    ));
});
add_action('admin_head', function () {
    $screen = get_current_screen();

    if ($screen->id !== 'settings_page_admin-info-modal') {
        return;
    }

    echo '<style>
        .wrap {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }

        #wpbody-content {
            padding-left: 0 !important;
        }
    </style>';
});
add_action('admin_footer', function () {
    if (!current_user_can('manage_options')) return;
    // Don't show modal on the plugin settings page
    if (function_exists('get_current_screen')) {
        $screen = get_current_screen();
        if ($screen && $screen->id === 'settings_page_admin-info-modal') return;
    }
    if (get_option('admin_info_modal_enabled', '1') !== '1') return;
?>
    <div id="admin-info-modal" class="aim-modal">
        <div class="aim-modal-content">
            <div class="modal-element">
                <?php echo wp_kses_post(get_option('admin_info_modal_content', '<h2>📢 Aviso Importante</h2><p>Este é um modal informativo exibido apenas no painel administrativo.</p>')); ?>
            </div>
            <br>
            <button id="aim-close" class="button button-primary">
                Entendi
            </button>
        </div>
    </div>
<?php
});

add_action('admin_menu', 'admin_info_modal_menu');

function admin_info_modal_menu()
{
    add_options_page('Admin Info Modal', 'Admin Info Modal', 'manage_options', 'admin-info-modal', 'admin_info_modal_page');
}

add_action('admin_init', 'admin_info_modal_settings');

function admin_info_modal_settings()
{
    register_setting('admin_info_modal_group', 'admin_info_modal_content');
    register_setting('admin_info_modal_group', 'admin_info_modal_enabled');
    add_settings_section('admin_info_modal_section', '', null, 'admin-info-modal');
    add_settings_field('admin_info_modal_content', '', 'admin_info_modal_content_callback', 'admin-info-modal', 'admin_info_modal_section');
    add_settings_field('admin_info_modal_enabled', '', 'admin_info_modal_enabled_callback', 'admin-info-modal', 'admin_info_modal_section');
}

function admin_info_modal_content_callback()
{
    $content = get_option('admin_info_modal_content', '');
    wp_editor($content, 'admin_info_modal_content', array('textarea_name' => 'admin_info_modal_content'));
}

function admin_info_modal_enabled_callback()
{
    $enabled = get_option('admin_info_modal_enabled', '1');
    $label = $enabled === '1' ? 'Desativar modal' : 'Ativar modal';
?>
    <input type="hidden" id="admin_info_modal_enabled_input" name="admin_info_modal_enabled" value="<?php echo esc_attr($enabled); ?>">
    <label class="aim-toggle">
        <input type="checkbox" id="admin_info_modal_enabled_checkbox" <?php checked($enabled, '1'); ?> aria-label="Ativar modal">
        <span class="aim-slider"></span>
    </label>
    <span id="aim-toggle-label"><?php echo $enabled === '1' ? 'Desativar modal' : 'Ativar modal'; ?></span>
    <script>
        (function() {
            var checkbox = document.getElementById('admin_info_modal_enabled_checkbox');
            var input = document.getElementById('admin_info_modal_enabled_input');
            var label = document.getElementById('aim-toggle-label');
            if (!checkbox || !input) return;
            checkbox.addEventListener('change', function() {
                input.value = checkbox.checked ? '1' : '0';
                if (label) label.textContent = checkbox.checked ? 'Desativar modal' : 'Ativar modal';
                var form = document.querySelector('form[action="options.php"]');
                if (form) form.submit();
            });
        })();
    </script>
<?php
}

function admin_info_modal_page()
{
    if (isset($_GET['settings-updated'])) {
        echo '<script>deleteCookie("admin_info_modal_accepted");</script>';
    }
?>
    <div class="wrap">
        <h1>Admin Info Modal</h1>
        <label for="">Configurações do modal</label>
        <form method="post" action="options.php">
            <?php
            settings_fields('admin_info_modal_group');
            do_settings_sections('admin-info-modal');
            submit_button();
            ?>
        </form>
    </div>
<?php
}
