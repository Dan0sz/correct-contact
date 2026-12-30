<?php
/**
 * Correct Contact - Email validation for WordPress
 *
 * @package   daandev/correct-contact
 * @author    Daan van den Bergh
 *            https://daan.dev
 * @copyright © 2023-2026 Daan van den Bergh
 */

namespace CorrectContact\Admin;

use CorrectContact\Options;

class Settings {
    const OPTION_NAME = Options::OPTION_NAME;

    const FIELD_SELECTORS = 'field_selectors';

    const ONE_CLICK_INTEGRATIONS = 'pro_integrations';

    const BLOCK_SUBMIT = 'pro_block_submit';

    const BLOCKED_DOMAINS = 'blocked_domains';

    const SETTINGS_FIELD_GENERAL = 'cc-general-settings';

    const SETTINGS_FIELD_ADVANCED = 'cc-advanced-settings';

    const SETTINGS_FIELD_BULK_VALIDATION = 'cc-bulk-validation-settings';

    const SCAN_SOURCES = 'scan_sources';

    const ONLY_INVALID = 'pro_only_invalid';

    const VALIDATION_RESULTS = 'validation_results';

    /**
     * The version of Select2 in assets/lib/select2.
     */
    const SELECT2_VERSION = '4.1.0-rc.0';

    /** @var string */
    private $active_tab = '';

    /**
     * Settings constructor.
     */
    public function __construct() {
        $this->active_tab = isset( $_GET['tab'] ) ? sanitize_text_field( $_GET['tab'] ) : self::SETTINGS_FIELD_GENERAL;

        add_action( 'admin_menu', [ $this, 'add_menu' ] );
        add_action( 'admin_init', [ $this, 'register_settings' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );

        // Tabs
        add_action( 'cc_settings_tab', [ $this, 'general_settings_tab' ], 1 );
        add_action( 'cc_settings_tab', [ $this, 'advanced_settings_tab' ], 2 );
        add_action( 'cc_settings_tab', [ $this, 'bulk_validate_tab' ], 3 );

        // Content
        add_action( 'cc_settings_content', [ $this, 'general_settings_content' ], 1 );
        add_action( 'cc_settings_content', [ $this, 'advanced_settings_content' ], 2 );
        add_action( 'cc_settings_content', [ $this, 'bulk_validate_content' ], 3 );
    }

    /**
     * Add the settings menu.
     */
    public function add_menu() {
        add_options_page(
                /* translators: %s: the plugin's name. */
                sprintf( __( '%s | Email Validation for WordPress', 'correct-contact' ), self::get_plugin_name() ),
                self::get_plugin_name(),
                'manage_options',
                'correct-contact',
                [ $this, 'render_settings_page' ]
        );
    }

    /**
     * Register settings.
     */
    public function register_settings() {
        $settings_config = [
                self::SETTINGS_FIELD_GENERAL         => [
                        'section_id'    => 'cc_general_section',
                        'section_title' => __( 'General Settings', 'correct-contact' ),
                        'settings'      => [
                                self::FIELD_SELECTORS        => [
                                        'label'             => __( 'Fields to Validate', 'correct-contact' ),
                                        'callback'          => [ $this, 'render_selectors_field' ],
                                        'desc'              => __( 'Add the CSS selectors (classes or IDs) of the email fields you want to validate. Press enter after each entry.', 'correct-contact' ),
                                        'sanitize_callback' => [ $this, 'sanitize_selectors' ],
                                ],
                                self::ONE_CLICK_INTEGRATIONS => [
                                        'label'             => __( 'One-click integrations (Pro)', 'correct-contact' ),
                                        'callback'          => [ $this, 'render_integrations_field' ],
                                        'desc'              => __( 'Automatically enable email validation for supported plugins. No manual configuration required — just enable and go.', 'correct-contact' ) . $this->get_pro_notice(),
                                        'sanitize_callback' => null,
                                ],
                                self::BLOCK_SUBMIT           => [
                                        'label'             => __( 'Prevent Submit on Failure (Pro)', 'correct-contact' ),
                                        'callback'          => [ $this, 'render_checkbox_field' ],
                                        'desc'              => __( 'If enabled, users won’t be able to submit a form or complete a purchase when using one-click integrations if the email address fails validation. Timeouts fail silently.', 'correct-contact' ) . $this->get_pro_notice(),
                                        'sanitize_callback' => null,
                                        'disabled'          => ! defined( 'CORRECT_CONTACT_PRO' ),
                                ],
                        ],
                ],
                self::SETTINGS_FIELD_ADVANCED        => [
                        'section_id'    => 'cc_advanced_section',
                        'section_title' => __( 'Advanced Settings', 'correct-contact' ),
                        'intro'         => '<p>' . sprintf(
                                        /* translators: %s: the plugin's name. */
                                        __( '%s validates email addresses on your own server: it checks that an address is spelled correctly, that its domain isn\'t a known typo (e.g. gmial.com) and that its domain can receive email.', 'correct-contact' ),
                                        self::get_plugin_name()
                                ) . '</p><p>' . __( 'Email addresses never leave your site.', 'correct-contact' ) . '</p>',
                        'settings'      => [
                                self::BLOCKED_DOMAINS => [
                                        'label'             => __( 'Blocked Domains', 'correct-contact' ),
                                        'callback'          => [ $this, 'render_textarea_field' ],
                                        'desc'              => __( 'Email addresses on these domains are rejected, in addition to common typos of free email providers\' domains. One domain per line.', 'correct-contact' ),
                                        'sanitize_callback' => null,
                                ],
                        ],
                ],
                self::SETTINGS_FIELD_BULK_VALIDATION => [
                        'section_id'    => 'cc_bulk_validation_section',
                        'section_title' => __( 'Bulk Email Validation (Pro)', 'correct-contact' ),
                        'intro'         => '<p>' . __( 'Bulk Validation highlights potential issues. Scan email addresses used by WordPress and enabled one-click integrations and validate them in bulk. Editing or deleting records can be done in their original view. Your data is never removed.', 'correct-contact' ) . '</p>',
                        'settings'      => [
                                self::SCAN_SOURCES       => [
                                        'label'             => __( 'Scan Sources (Pro)', 'correct-contact' ),
                                        'callback'          => [ $this, 'render_scan_sources_field' ],
                                        'desc'              => __( 'Select which integrations you want to scan.', 'correct-contact' ) . $this->get_pro_notice(),
                                        'sanitize_callback' => null,
                                ],
                                self::ONLY_INVALID       => [
                                        'label'             => __( 'Only Show Invalid Results (Pro)', 'correct-contact' ),
                                        'callback'          => [ $this, 'render_checkbox_field' ],
                                        'desc'              => __( 'Only list the email addresses that failed validation.', 'correct-contact' ) . $this->get_pro_notice(),
                                        'sanitize_callback' => null,
                                        'disabled'          => ! defined( 'CORRECT_CONTACT_PRO' ),
                                ],
                                self::VALIDATION_RESULTS => [
                                        'label'             => __( 'Validation Results', 'correct-contact' ),
                                        'callback'          => [ $this, 'render_validation_results_field' ],
                                        'desc'              => '',
                                        'sanitize_callback' => null,
                                ],
                        ],
                ],
        ];

        // Register all settings
        register_setting( self::SETTINGS_FIELD_GENERAL, self::OPTION_NAME, [ 'sanitize_callback' => [ $this, 'sanitize', ], ] );
        register_setting( self::SETTINGS_FIELD_ADVANCED, self::OPTION_NAME, [ 'sanitize_callback' => [ $this, 'sanitize', ], ] );
        register_setting( self::SETTINGS_FIELD_BULK_VALIDATION, self::OPTION_NAME, [ 'sanitize_callback' => [ $this, 'sanitize', ], ] );

        // Add sections and fields for the active tab
        if ( isset( $settings_config[ $this->active_tab ] ) ) {
            $config = $settings_config[ $this->active_tab ];

            // Create callback for section intro if it exists
            $section_callback = null;
            if ( isset( $config['intro'] ) && ! empty( $config['intro'] ) ) {
                $section_callback = function () use ( $config ) {
                    echo '<p>' . wp_kses_post( $config['intro'] ) . '</p>';
                };
            }

            add_settings_section( $config['section_id'], $config['section_title'], $section_callback, $this->active_tab );

            foreach ( $config['settings'] as $setting_id => $setting ) {
                add_settings_field(
                        $setting_id,
                        $setting['label'],
                        $setting['callback'],
                        $this->active_tab,
                        $config['section_id'],
                        [
                                'id'       => $setting_id,
                                'desc'     => $setting['desc'],
                                'name'     => self::OPTION_NAME . "[$setting_id]",
                                'disabled' => isset( $setting['disabled'] ) && $setting['disabled'],
                        ]
                );
            }
        }
    }

    /**
     * The plugin's name, as shown in the admin.
     *
     * @return string
     */
    public static function get_plugin_name() {
        /**
         * The plugin's name, as shown in the admin, e.g. "Correct Contact Pro" once Pro is active.
         *
         * @param string $name
         */
        return apply_filters( 'correct_contact_plugin_name', __( 'Correct Contact', 'correct-contact' ) );
    }

    /**
     * The notice after the descriptions of Pro features.
     *
     * @return string
     */
    private function get_pro_notice() {
        /**
         * The notice after the descriptions of Pro features, e.g. empty once Pro is active.
         *
         * @param string $notice
         */
        return apply_filters( 'correct_contact_pro_notice', ' ' . __( 'Available in CorrectContact Pro.', 'correct-contact' ) );
    }

    /**
     * Enqueue Select2 and admin styles for the settings page.
     */
    public function enqueue_assets( $hook ) {
        if ( $hook !== 'settings_page_correct-contact' ) {
            return;
        }

        // Enqueue admin styles
        wp_enqueue_style( 'cc-admin', plugin_dir_url( CC_PLUGIN_FILE ) . 'assets/css/cc-admin.css', [], filemtime( plugin_dir_path( CC_PLUGIN_FILE ) . 'assets/css/cc-admin.css' ) );

        // A handle for the inline scripts below.
        wp_register_script( 'cc-admin', false, [], false, true );
        wp_enqueue_script( 'cc-admin' );

        // Select2 is bundled, so the settings page doesn't load anything from a third party. Its own handle: WooCommerce
        // registers an older Select2 as "select2".
        wp_enqueue_style( 'correct-contact-select2', plugin_dir_url( CC_PLUGIN_FILE ) . 'assets/lib/select2/select2.min.css', [], self::SELECT2_VERSION );
        wp_enqueue_script( 'correct-contact-select2', plugin_dir_url( CC_PLUGIN_FILE ) . 'assets/lib/select2/select2.min.js', [ 'jquery' ], self::SELECT2_VERSION, true );

        // A Select2 loaded before it (e.g. by another plugin) would stop the bundled one from installing itself, or lend it
        // its module loader: set it aside while the bundled one loads, use the bundled one for the selectors field, and
        // give the other one back for its own fields.
        wp_add_inline_script(
            'correct-contact-select2',
            "window.ccOtherSelect2 = jQuery.fn.select2;
            delete jQuery.fn.select2;",
            'before'
        );

        wp_add_inline_script( 'correct-contact-select2', "
			(function() {
                var select2 = jQuery.fn.select2;

                if (window.ccOtherSelect2) {
                    jQuery.fn.select2 = window.ccOtherSelect2;
                }

                delete window.ccOtherSelect2;

                document.addEventListener('DOMContentLoaded', function() {
                    select2.call(jQuery('#field_selectors'), {
                        tags: true,
                        tokenSeparators: [',', ' '],
                        placeholder: '" . esc_js( __( 'Add selectors...', 'correct-contact' ) ) . "'
                    });
                });
			})();
		" );

        // The results table is inside the settings table, whose tbody WordPress also gives its row toggle: stop the click
        // at the results table, or the row is expanded and collapsed again.
        wp_add_inline_script( 'cc-admin', "
			document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('.cc-validation-results').forEach(function(table) {
                    table.addEventListener('click', function(e) {
                        if (e.target.closest('.toggle-row')) {
                            e.stopPropagation();
                        }
                    });
                });
			});
		" );

        // Add "Select all" functionality for scan sources
        wp_add_inline_script( 'cc-admin', "
			document.addEventListener('DOMContentLoaded', function() {
                var selectAllCheckbox = document.getElementById('cc-scan-sources-select-all');
                if (selectAllCheckbox) {
                    var sourceCheckboxes = document.querySelectorAll('.cc-scan-source-checkbox:not([disabled])');
                    
                    // Update select all state on page load
                    function updateSelectAllState() {
                        var allChecked = true;
                        sourceCheckboxes.forEach(function(checkbox) {
                            if (!checkbox.checked) {
                                allChecked = false;
                            }
                        });
                        selectAllCheckbox.checked = allChecked && sourceCheckboxes.length > 0;
                    }
                    
                    updateSelectAllState();
                    
                    // Handle select all checkbox click
                    selectAllCheckbox.addEventListener('change', function() {
                        sourceCheckboxes.forEach(function(checkbox) {
                            checkbox.checked = selectAllCheckbox.checked;
                        });
                    });
                    
                    // Handle individual checkbox clicks
                    sourceCheckboxes.forEach(function(checkbox) {
                        checkbox.addEventListener('change', function() {
                            updateSelectAllState();
                        });
                    });
                }
			});
		" );
    }

    /**
     * Render text field.
     */
    public function render_text_field( $args ) {
        $value    = Options::get( $args['id'] );
        $disabled = isset( $args['disabled'] ) && $args['disabled'] ? ' disabled ' : '';

        echo '<input type="text" id="' . esc_attr( $args['id'] ) . '"' . $disabled . 'name="' . esc_attr( $args['name'] ) . '" value="' . esc_attr( $value ) . '" class="regular-text">';
        echo '<p class="description">' . esc_html( $args['desc'] ) . '</p>';
    }

    /**
     * Render checkbox field.
     */
    public function render_checkbox_field( $args ) {
        $value    = Options::get( $args['id'] );
        $disabled = isset( $args['disabled'] ) && $args['disabled'] ? ' disabled ' : '';

        echo '<label for="' . esc_attr( $args['id'] ) . '">';
        echo '<input type="checkbox" id="' . esc_attr( $args['id'] ) . '"' . $disabled . 'name="' . esc_attr( $args['name'] ) . '" value="1" ' . checked( 1, $value, false ) . '>';
        echo esc_html( $args['desc'] );
        echo '</label>';
    }

    /**
     * Render selectors field using Select2.
     */
    public function render_selectors_field( $args ) {
        $value     = Options::get( $args['id'], [] );
        $selectors = is_array( $value ) ? $value : explode( ',', $value );
        echo '<select id="' . esc_attr( $args['id'] ) . '" name="' . esc_attr( $args['name'] ) . '[]" class="regular-text" multiple="multiple" style="width: 100%;">';
        foreach ( $selectors as $selector ) {
            $selector = trim( $selector );
            if ( ! empty( $selector ) ) {
                echo '<option value="' . esc_attr( $selector ) . '" selected="selected">' . esc_html( $selector ) . '</option>';
            }
        }
        echo '</select>';
        echo '<p class="description">' . esc_html( $args['desc'] ) . '</p>';
    }

    /**
     * Render textarea field.
     */
    public function render_textarea_field( $args ) {
        $value = Options::get( $args['id'] );

        echo '<textarea id="' . esc_attr( $args['id'] ) . '" name="' . esc_attr( $args['name'] ) . '" rows="6" class="regular-text code">' . esc_textarea( $value ) . '</textarea>';
        echo '<p class="description">' . esc_html( $args['desc'] ) . '</p>';
    }

    /**
     * Render one-click integrations field with checkboxes.
     */
    public function render_integrations_field( $args ) {
        $saved_values = Options::get( self::ONE_CLICK_INTEGRATIONS );
        $saved_values = is_array( $saved_values ) ? $saved_values : [];

        $this->render_checkbox_list( $this->get_integrations_list(), $args, $saved_values );
    }

    /**
     * Render integration checkboxes.
     *
     * @param array $args Field arguments.
     * @param array $saved_values Currently saved values.
     * @param string $checkbox_class CSS class for checkboxes.
     * @param bool $show_select_all Whether to show "Select all" checkbox.
     * @param string $select_all_id ID for "Select all" checkbox.
     * @param array|null $enabled_list The keys that can be selected (scan sources); null for the one-click integrations.
     */
    private function render_checkbox_list( $list, $args, $saved_values, $checkbox_class = '', $show_select_all = false, $select_all_id = '', $enabled_list = null ) {
        echo '<div class="cc-checkbox-list">';

        // Add "Select all" checkbox if requested
        if ( $show_select_all ) {
            echo '<div style="margin-bottom: 15px;">';
            echo '<label>';
            echo '<input type="checkbox" id="' . esc_attr( $select_all_id ) . '"> ';
            echo '<strong>' . esc_html__( 'Select all', 'correct-contact' ) . '</strong>';
            echo '</label>';
            echo '</div>';
        }

        foreach ( $list as $category => $plugins ) {
            echo '<div class="cc-checkbox-list-sub-heading">';
            echo '<strong>' . esc_html( $category ) . '</strong>';
            echo '<ul style="margin: 5px 0 15px 0;">';

            foreach ( $plugins as $plugin_key => $plugin_label ) {
                if ( is_array( $enabled_list ) ) {
                    // For scan sources: disable if not in enabled list
                    $disabled = in_array( $plugin_key, $enabled_list, true ) ? '' : 'disabled';
                } else {
                    // For integrations: disable if Pro is not active
                    $disabled = defined( 'CORRECT_CONTACT_PRO' ) ? '' : 'disabled';
                }

                $checked    = in_array( $plugin_key, $saved_values, true ) ? 'checked' : '';
                $class_attr = ! empty( $checkbox_class ) ? ' class="' . esc_attr( $checkbox_class ) . '"' : '';

                echo '<li style="margin: 3px 0;">';
                echo '<label>';
                echo '<input type="checkbox"' . $class_attr . ' name="' . esc_attr( $args['name'] ) . '[]" value="' . esc_attr( $plugin_key ) . '" ' . $disabled . ' ' . $checked . '> ';
                echo esc_html( $plugin_label );
                echo '</label>';
                echo '</li>';
            }

            echo '</ul>';
            echo '</div>';
        }

        echo '</div>';
        echo '<p class="description">' . esc_html( $args['desc'] ) . '</p>';
    }

    /**
     * Get integrations list.
     *
     * @return array
     */
    private function get_integrations_list() {
        return [
                __( 'Ecommerce', 'correct-contact' ) => [
                        'woocommerce'            => 'WooCommerce',
                        'easy-digital-downloads' => 'Easy Digital Downloads',
                        'surecart'               => 'SureCart',
                ],
                __( 'Forms', 'correct-contact' )     => [
                        'contact-form-7'   => 'Contact Form 7',
                        'formidable-forms' => 'Formidable Forms',
                        'gravity-forms'    => 'Gravity Forms',
                        'ninja-forms'      => 'Ninja Forms',
                        'wpforms'          => 'WPForms',
                ],
                __( 'Affiliate', 'correct-contact' ) => [
                        'affiliate-wp'         => 'AffiliateWP',
                        'easy-affiliate'       => 'Easy Affiliate',
                        'slice-wp'             => 'SliceWP',
                        'wp-affiliate-manager' => 'WP Affiliate Manager',
                ],
        ];
    }

    /**
     * Get the list of sources Bulk Validation can scan: WordPress' users and the one-click integrations.
     *
     * @return array
     */
    private function get_scan_sources_list() {
        return apply_filters(
                'correct_contact_scan_sources',
                array_merge( [ __( 'WordPress', 'correct-contact' ) => [ 'wordpress-users' => __( 'Users', 'correct-contact' ) ] ], $this->get_integrations_list() )
        );
    }

    /**
     * The sources of a Bulk Validation result, each linked to its record.
     *
     * @param array $row     A result: with 'sources', or with a single 'source' and 'edit_url'.
     * @param array $sources Scan source labels, by key.
     *
     * @return string HTML.
     */
    private function get_source_links( $row, $sources ) {
        $row_sources = $row['sources'] ?? [ [ 'source' => $row['source'] ?? '', 'edit_url' => $row['edit_url'] ?? '' ] ];
        $positions   = array_flip( array_keys( $sources ) );

        // In the order of the scan sources list, so e.g. Users always comes first.
        usort( $row_sources, function ( $source, $other ) use ( $positions ) {
            return ( $positions[ $source['source'] ] ?? PHP_INT_MAX ) <=> ( $positions[ $other['source'] ] ?? PHP_INT_MAX );
        } );

        return implode( ', ', array_map( function ( $source ) use ( $sources ) {
            $label = esc_html( $sources[ $source['source'] ] ?? $source['source'] );

            return empty( $source['edit_url'] ) ? $label : '<a href="' . esc_url( $source['edit_url'] ) . '">' . $label . '</a>';
        }, $row_sources ) );
    }

    /**
     * Render scan sources field with checkboxes for enabled integrations.
     */
    public function render_scan_sources_field( $args ) {
        /**
         * The scan sources that can be selected. Bulk Validation is a Pro feature, so none by default.
         *
         * @param string[] $enabled_sources Scan source keys.
         */
        $enabled_sources = apply_filters( 'correct_contact_enabled_scan_sources', [] );

        // Get saved scan sources
        $saved_values = Options::get( self::SCAN_SOURCES );
        $saved_values = is_array( $saved_values ) ? $saved_values : [];

        $this->render_checkbox_list(
                $this->get_scan_sources_list(),
                $args,
                $saved_values,
                'cc-scan-source-checkbox',
                true,
                'cc-scan-sources-select-all',
                $enabled_sources
        );
    }

    /**
     * Render validation results table.
     */
    public function render_validation_results_field( $args ) {
        // Get current URL for sorting links
        $current_url = set_url_scheme( 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] );
        $current_url = remove_query_arg( 'paged', $current_url );

        // Get current orderby and order from URL
        $current_orderby = isset( $_GET['orderby'] ) ? sanitize_text_field( $_GET['orderby'] ) : '';
        $current_orderby = in_array( $current_orderby, [ 'email', 'source', 'status' ], true ) ? $current_orderby : '';
        $current_order   = isset( $_GET['order'] ) && 'desc' === $_GET['order'] ? 'desc' : 'asc';
        $paged           = isset( $_GET['paged'] ) ? max( 1, (int) $_GET['paged'] ) : 1;
        $per_page        = 20;

        /**
         * The results of the last Bulk Validation, provided by CorrectContact Pro.
         *
         * @param null|array $results null if there's no Bulk Validation, else [ 'rows' => [ [ 'email' => string,
         *                            'status' => 'valid'|'invalid'|'unknown', 'sources' => [ [ 'source' => string (a
         *                            scan source key), 'edit_url' => string ], … ] ], … ], 'total' => int ]: one row per
         *                            email address. A row with a single 'source' and 'edit_url' instead of 'sources'
         *                            works too. An optional 'message' replaces the text shown when there are no rows.
         * @param array      $args    [ 'orderby' => 'email'|'source'|'status'|'', 'order' => 'asc'|'desc', 'paged' => int,
         *                            'per_page' => int ].
         */
        $results = apply_filters(
                'correct_contact_validation_results',
                null,
                [ 'orderby' => $current_orderby, 'order' => $current_order, 'paged' => $paged, 'per_page' => $per_page ]
        );

        // Define columns with their orderby values
        $columns = [
                'email'  => __( 'Email address', 'correct-contact' ),
                'source' => __( 'Source', 'correct-contact' ),
                'status' => __( 'Status', 'correct-contact' ),
        ];

        ?>
        <table class="wp-list-table widefat fixed striped table-view-list cc-validation-results">
            <thead>
            <tr>
                <?php
                $is_first = true;
                foreach ( $columns as $column_key => $column_name ) {
                    // Determine classes
                    $classes = [ 'manage-column', 'column-' . $column_key ];
                    if ( $is_first ) {
                        $classes[] = 'column-primary';
                        $is_first  = false;
                    }

                    // Check if this column is currently sorted
                    if ( $current_orderby === $column_key ) {
                        $classes[] = 'sorted';
                        $classes[] = $current_order;
                        $order     = ( 'asc' === $current_order ) ? 'desc' : 'asc';
                        $aria_sort = ( 'asc' === $current_order ) ? ' aria-sort="ascending"' : ' aria-sort="descending"';
                    } else {
                        $classes[] = 'sortable';
                        $classes[] = 'desc';
                        $order     = 'asc';
                        $aria_sort = '';

                        /* translators: Hidden accessibility text. */
                        $order_text = ' <span class="screen-reader-text">' . __( 'Sort ascending.' ) . '</span>';
                    }

                    // Build the sortable link
                    $column_display_name = sprintf(
                            '<a href="%1$s">' .
                            '<span>%2$s</span>' .
                            '<span class="sorting-indicators">' .
                            '<span class="sorting-indicator asc" aria-hidden="true"></span>' .
                            '<span class="sorting-indicator desc" aria-hidden="true"></span>' .
                            '</span>' .
                            '%3$s' .
                            '</a>',
                            esc_url( add_query_arg( [ 'orderby' => $column_key, 'order' => $order ], $current_url ) ),
                            $column_name,
                            isset( $order_text ) ? $order_text : ''
                    );

                    printf(
                            '<th scope="col" id="%1$s" class="%2$s"%3$s>%4$s</th>',
                            esc_attr( $column_key ),
                            esc_attr( implode( ' ', $classes ) ),
                            $aria_sort,
                            $column_display_name
                    );

                    unset( $order_text );
                }
                ?>
            </tr>
            </thead>
            <tbody id="the-list">
            <?php if ( ! is_array( $results ) || empty( $results['rows'] ) ) : ?>
                <tr>
                    <td colspan="3" style="text-align: center; padding: 20px;">
                        <?php
                        if ( ! is_array( $results ) ) {
                            esc_html_e( 'Bulk Validation scans email addresses used by WordPress and one-click integrations. Available in CorrectContact Pro.', 'correct-contact' );
                        } else {
                            echo esc_html( $results['message'] ?? __( 'No results yet. Select the sources to scan and run the validation.', 'correct-contact' ) );
                        }
                        ?>
                    </td>
                </tr>
            <?php else : ?>
                <?php
                $sources  = array_merge( ...array_values( $this->get_scan_sources_list() ) );
                $statuses = [
                        'valid'   => __( 'Valid', 'correct-contact' ),
                        'invalid' => __( 'Invalid', 'correct-contact' ),
                        'unknown' => __( 'Couldn\'t check', 'correct-contact' ),
                ];

                foreach ( $results['rows'] as $row ) :
                    ?>
                    <tr>
                        <td class="column-email column-primary">
                            <?php echo esc_html( $row['email'] ); ?>
                            <?php // On narrow screens, WordPress hides the other columns until this is clicked. ?>
                            <button type="button" class="toggle-row"><span class="screen-reader-text"><?php esc_html_e( 'Show more details' ); ?></span></button>
                        </td>
                        <td class="column-source" data-colname="<?php echo esc_attr( $columns['source'] ); ?>"><?php echo wp_kses_post( $this->get_source_links( $row, $sources ) ); ?></td>
                        <td class="column-status cc-status-<?php echo esc_attr( $row['status'] ); ?>" data-colname="<?php echo esc_attr( $columns['status'] ); ?>"><?php echo esc_html( $statuses[ $row['status'] ] ?? $row['status'] ); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
        <?php
        if ( is_array( $results ) && ! empty( $results['total'] ) && $results['total'] > $per_page ) {
            echo '<div class="tablenav bottom"><div class="tablenav-pages">';
            echo wp_kses_post(
                    paginate_links(
                            [
                                    'base'    => add_query_arg( 'paged', '%#%', $current_url ),
                                    'format'  => '',
                                    'current' => $paged,
                                    'total'   => (int) ceil( $results['total'] / $per_page ),
                            ]
                    )
            );
            echo '</div></div>';
        }
    }

    /**
     * Sanitize all settings.
     */
    public function sanitize( $input ) {
        // Saved by code (Options::update()), not by a settings form: nothing to sanitize.
        if ( ! isset( $_POST['option_page'] ) && is_array( $input ) ) {
            return $input;
        }

        // Get existing options to merge with new input
        $existing = get_option( self::OPTION_NAME, [] );

        // Merge existing options with new input to preserve settings from other tabs
        $output = is_array( $existing ) ? $existing : [];

        if ( isset( $input[ self::FIELD_SELECTORS ] ) ) {
            $output[ self::FIELD_SELECTORS ] = $this->sanitize_selectors( $input[ self::FIELD_SELECTORS ] );
        }

        if ( isset( $input[ self::BLOCKED_DOMAINS ] ) ) {
            $output[ self::BLOCKED_DOMAINS ] = $this->sanitize_domains( $input[ self::BLOCKED_DOMAINS ] );
        }

        // Checkboxes that are unchecked aren't posted, so only reset them when their own tab was saved.
        $tab = isset( $_POST['option_page'] ) ? sanitize_key( wp_unslash( $_POST['option_page'] ) ) : '';

        if ( $tab === self::SETTINGS_FIELD_GENERAL ) {
            $output[ self::BLOCK_SUBMIT ]           = empty( $input[ self::BLOCK_SUBMIT ] ) ? '' : 1;
            $output[ self::ONE_CLICK_INTEGRATIONS ] = isset( $input[ self::ONE_CLICK_INTEGRATIONS ] ) && is_array( $input[ self::ONE_CLICK_INTEGRATIONS ] )
                    ? array_map( 'sanitize_text_field', $input[ self::ONE_CLICK_INTEGRATIONS ] ) : [];
        }

        if ( $tab === self::SETTINGS_FIELD_BULK_VALIDATION ) {
            $output[ self::ONLY_INVALID ] = empty( $input[ self::ONLY_INVALID ] ) ? '' : 1;
            $output[ self::SCAN_SOURCES ] = self::merge_scan_sources(
                    isset( $input[ self::SCAN_SOURCES ] ) && is_array( $input[ self::SCAN_SOURCES ] ) ? array_map( 'sanitize_text_field', $input[ self::SCAN_SOURCES ] ) : []
            );
        }

        return $output;
    }

    /**
     * The selected scan sources, plus the saved ones that can't be selected right now (e.g. their plugin is inactive):
     * a disabled checkbox isn't posted, but the source should stay selected for when it's available again.
     *
     * @param string[] $selected The posted scan sources.
     *
     * @return string[]
     */
    public static function merge_scan_sources( $selected ) {
        $saved   = Options::get( self::SCAN_SOURCES );
        $saved   = is_array( $saved ) ? $saved : [];
        $enabled = apply_filters( 'correct_contact_enabled_scan_sources', [] );

        return array_values( array_unique( array_merge( array_diff( $saved, $enabled ), array_intersect( $selected, $enabled ) ) ) );
    }

    /**
     * Sanitize domains: lowercase, in ASCII (punycode), one per line, without duplicates. Entries that aren't domains are
     * dropped, with a notice.
     */
    public function sanitize_domains( $input ) {
        $entries = preg_split( '/[\s,]+/', strtolower( (string) $input ), - 1, PREG_SPLIT_NO_EMPTY );
        $domains = [];
        $dropped = [];

        foreach ( $entries as $entry ) {
            $domain = rtrim( ltrim( $entry, '@' ), '.' );

            if ( preg_match( '/[^\x00-\x7F]/', $domain ) && function_exists( 'idn_to_ascii' ) ) {
                $domain = idn_to_ascii( $domain, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46 );
            }

            if ( $domain && preg_match( '/^[a-z0-9-]+(\.[a-z0-9-]+)+$/', $domain ) ) {
                $domains[] = $domain;
            } else {
                $dropped[] = $entry;
            }
        }

        if ( $dropped ) {
            add_settings_error(
                    self::OPTION_NAME,
                    self::BLOCKED_DOMAINS,
                    /* translators: %s: comma-separated list of entries. */
                    sprintf( __( 'These entries aren\'t domains and weren\'t saved: %s', 'correct-contact' ), implode( ', ', $dropped ) ),
                    'warning'
            );
        }

        return implode( "\n", array_unique( $domains ) );
    }

    /**
     * Sanitize selectors.
     */
    public function sanitize_selectors( $input ) {
        if ( is_array( $input ) ) {
            return implode( ',', array_map( 'sanitize_text_field', $input ) );
        }

        return sanitize_text_field( $input );
    }

    /**
     * Render settings page.
     */
    public function render_settings_page() {
        // Show Settings page
        ?>
        <div class="wrap cc-admin">
            <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
            <div class="settings-column">
                <h2 class="cc-nav nav-tab-wrapper">
                    <?php do_action( 'cc_settings_tab' ); ?>
                </h2>
                <?php do_action( 'cc_settings_content' ); ?>
            </div>
        </div>

        <?php
    }

    /**
     * General Settings tab.
     */
    public function general_settings_tab() {
        $this->generate_tab(
                self::SETTINGS_FIELD_GENERAL,
                'dashicons-admin-settings',
                __( 'General', 'correct-contact' )
        );
    }

    /**
     * Generate a tab.
     *
     * @param string $id
     * @param string $icon
     * @param string $label
     */
    private function generate_tab( $id, $icon, $label ) {
        $active = $this->active_tab === $id ? 'nav-tab-active' : '';
        ?>
        <a class="nav-tab dashicons-before <?php echo esc_attr( $icon ); ?> <?php echo esc_attr( $active ); ?>"
           href="<?php echo esc_url( admin_url( 'options-general.php?page=correct-contact&tab=' . $id ) ); ?>">
            <?php echo esc_html( $label ); ?>
        </a>
        <?php
    }

    /**
     * Advanced Settings tab.
     */
    public function advanced_settings_tab() {
        $this->generate_tab(
                self::SETTINGS_FIELD_ADVANCED,
                'dashicons-admin-generic',
                __( 'Advanced', 'correct-contact' )
        );
    }

    /**
     * General Settings content.
     */
    public function general_settings_content() {
        $this->render_settings_content( self::SETTINGS_FIELD_GENERAL );
    }

    /**
     * Render settings content for a specific tab.
     *
     * @param string $tab_id The tab ID to render.
     */
    private function render_settings_content( $tab_id ) {
        if ( $this->active_tab !== $tab_id ) {
            return;
        }
        ?>
        <form action="options.php" method="post">
            <div class="cc-settings-container">
                <?php
                settings_fields( $tab_id );
                do_settings_sections( $tab_id );
                ?>
            </div>
            <?php
            // Customize the submit button for the Bulk Validation tab
            if ( $tab_id === self::SETTINGS_FIELD_BULK_VALIDATION ) {
                $disabled = defined( 'CORRECT_CONTACT_PRO' ) ? [] : [ 'disabled' => 'disabled' ];
                submit_button(
                        /**
                         * The Run Validation button's label.
                         *
                         * @param string $label
                         */
                        apply_filters( 'correct_contact_run_validation_label', __( 'Run Validation (Pro)', 'correct-contact' ) ),
                        'primary',
                        'submit',
                        false,
                        array_merge( $disabled, [ 'id' => 'cc-run-validation' ] )
                );
            } else {
                submit_button( '', 'primary', 'submit', false );
            }
            ?>
        </form>
        <?php
    }

    /**
     * Advanced Settings content.
     */
    public function advanced_settings_content() {
        $this->render_settings_content( self::SETTINGS_FIELD_ADVANCED );
    }

    /**
     * Bulk Validate tab.
     */
    public function bulk_validate_tab() {
        $this->generate_tab(
                self::SETTINGS_FIELD_BULK_VALIDATION,
                'dashicons-yes-alt',
                __( 'Bulk Validation (Pro)', 'correct-contact' )
        );
    }

    /**
     * Bulk Validate content.
     */
    public function bulk_validate_content() {
        $this->render_settings_content( self::SETTINGS_FIELD_BULK_VALIDATION );
    }
}
