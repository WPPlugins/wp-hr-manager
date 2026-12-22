<?php

use WPHR\HR_MANAGER\Framework\WPHR_Settings_Page;

/**
 * Email settings class
 */
class WPHR_Email_Settings extends WPHR_Settings_Page {

    public array $sections = []; // Explicitly declare the property

    function __construct() {
        $this->id       = 'wphr-email';
        $this->label    = __( 'Emails', 'wp-hr-manager' );
        $this->sections = $this->get_sections();

        add_action( 'wphr_admin_field_notification_emails', [ $this, 'notification_emails' ] );
        add_action( 'wphr_admin_field_smtp_test_connection', [ $this, 'smtp_test_connection' ] );
        add_action( 'wphr_admin_field_imap_test_connection', [ $this, 'imap_test_connection' ] );
        add_action( 'wphr_admin_field_imap_status', [ $this, 'imap_status' ] );

        add_action( 'wphr_update_option', [ $this, 'cron_schedule' ] );
    }

    /**
     * Get registered tabs
     *
     * @return array
     */
    public function get_sections() {
        $sections = [
            'general' => __( 'General', 'wp-hr-manager' ),
            'smtp'    => __( 'SMTP', 'wp-hr-manager' ),
            'imap'    => __( 'IMAP/POP3', 'wp-hr-manager' ),
        ];

        return apply_filters( 'wphr_settings_email_sections', $sections );
    }

    /**
     * Get sections fields
     *
     * @return array
     */
    public function get_section_fields( $section = '' ) {

        $fields['general'][] = [
            'title' => __( 'Email Sender Options', 'wp-hr-manager' ),
            'type'  => 'title',
            'desc'  => __( 'Email notification settings for wphr. Customize the look and feel of outgoing emails.', 'wp-hr-manager' )
        ];

        $fields['general'][] = [
            'title'   => __( '"From" Name', 'wp-hr-manager' ),
            'id'      => 'from_name',
            'type'    => 'text',
            'default' => get_bloginfo( 'name' ),
            'tooltip' => true,
            'desc' => __( 'The senders name appears on the outgoing emails', 'wp-hr-manager' )
        ];

        $fields['general'][] = [
            'title'   => __( '"From" Address', 'wp-hr-manager' ),
            'id'      => 'from_email',
            'type'    => 'text',
            'default' => get_option( 'admin_email' ),
            'tooltip' => true,
            'desc'    => __( 'The senders email appears on the outgoing emails', 'wp-hr-manager' )
        ];

        $fields['general'][] = [
            'title'             => __( 'Header Image', 'wp-hr-manager' ),
            'id'                => 'header_image',
            'type'              => 'text',
            'desc'              => __( 'Upload a logo/banner and provide the URL here.', 'wp-hr-manager' ),
            'tooltip'           => true,
            'custom_attributes' => [
                'placeholder' => 'http://example.com/path/to/logo.png'
            ]
        ];

        $fields['general'][] = [
            'title'   => __( 'Footer Text', 'wp-hr-manager' ),
            'id'      => 'footer_text',
            'type'    => 'textarea',
            'css'     => 'min-width:300px;',
            'tooltip' => true,
            'default' => sprintf( '%s  - Powered by WPHR Manager', get_bloginfo( 'name' ) ),
            'desc'    => __( 'The text apears on each emails footer area.', 'wp-hr-manager' )
        ];

        $fields['general'][] = [
            'type' => 'sectionend', 'id' => 'script_styling_options'
        ];

        $fields['general'][] = [
            'title' => __( 'Notification Emails', 'wp-hr-manager' ),
            'desc'  => __( 'Email notifications sent from WPHR Manager are listed below. Click on an email to configure it.', 'wp-hr-manager' ),
            'type'  => 'title',
            'id'    => 'email_notification_settings'
        ];

        $fields['general'][] = [
            'type' => 'notification_emails'
        ];

        $fields['general'][] = [
            'type' => 'sectionend',
            'id'   => 'script_styling_options'
        ];
        // End general settings

        $fields['smtp'][] = [
            'title' => __( 'SMTP Options', 'wp-hr-manager' ),
            'type'  => 'title',
            'desc'  => __( 'Email outgoing settings for wphr.', 'wp-hr-manager' )
        ];

        $fields['smtp'][] = [
            'title'   => __( 'Enable SMTP', 'wp-hr-manager' ),
            'id'      => 'enable_smtp',
            'type'    => 'radio',
            'options' => [ 'yes' => 'Yes', 'no' => 'No' ],
            'default' => 'no'
        ];

        $fields['smtp'][] = [
            'title'             => __( 'Mail Server', 'wp-hr-manager' ),
            'id'                => 'mail_server',
            'type'              => 'text',
            'custom_attributes' => [
                'placeholder'   => 'smtp.gmail.com'
            ],
            'desc'              => __( 'SMTP host address.', 'wp-hr-manager' ),
        ];

        $fields['smtp'][] = [
            'title' => __( 'Port', 'wp-hr-manager' ),
            'id'    => 'port',
            'type'  => 'text',
            'desc'  => __( 'SSL: 465<br> TLS: 587', 'wp-hr-manager' ),
        ];

        $fields['smtp'][] = [
            'title'   => __( 'Authentication', 'wp-hr-manager' ),
            'id'      => 'authentication',
            'type'    => 'select',
            'desc'    => __( 'Authentication type.', 'wp-hr-manager' ),
            'options' => [ '' => __( 'None', 'wp-hr-manager' ), 'ssl' => __( 'SSL', 'wp-hr-manager' ), 'tls' => __( 'TLS', 'wp-hr-manager' ) ],
        ];

        $fields['smtp'][] = [
            'title'             => __( 'Username', 'wp-hr-manager' ),
            'id'                => 'username',
            'type'              => 'text',
            'custom_attributes' => [
                'placeholder'   => 'email@example.com'
            ],
            'desc'              => __( 'Your email id.', 'wp-hr-manager' ),
        ];

        $fields['smtp'][] = [
            'title' => __( 'Password', 'wp-hr-manager' ),
            'id'    => 'password',
            'type'  => 'password',
            'desc'  => __( 'Your email password.', 'wp-hr-manager' )
        ];

        $fields['smtp'][] = [
            'title'   => __( 'Debug', 'wp-hr-manager' ),
            'id'      => 'debug',
            'type'    => 'radio',
            'options' => [ 'yes' => 'Yes', 'no' => 'No' ],
            'default' => 'no'
        ];

        $fields['smtp'][] = [
            'type' => 'smtp_test_connection',
        ];

        $fields['smtp'][] = [
            'type' => 'sectionend',
            'id'   => 'script_styling_options'
        ];
        // End SMTP settings

        $fields['imap'] = $this->get_imap_settings_fields();
        // End IMAP settings

        $fields = apply_filters( 'wphr_settings_email_section_fields', $fields, $section );

        $section = $section === false ? $fields['general'] : $fields[$section];

        return $section;
    }

    function notification_emails() {
        $email_templates = wphr()->emailer->get_emails();
        ?>
        <tr valign="top">
            <td class="wphr-settings-table-wrapper" colspan="2">
                <table class="wphr-settings-table widefat" cellspacing="0">
                    <thead>
                        <tr>
                            <?php
                                $columns = apply_filters( 'wphr_email_setting_columns', array(
                                    'name'        => __( 'Email', 'wp-hr-manager' ),
                                    'description' => __( 'Description', 'wp-hr-manager' ),
                                    'actions'     => ''
                                ) );

                                foreach ( $columns as $key => $column ) {
                                    echo '<th class="wphr-settings-table-' . esc_attr( $key ) . '">' . esc_html( $column ) . '</th>';
                                }
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ( $email_templates as $email_key => $email ) {
                            echo '<tr>';

                            foreach ( $columns as $key => $column ) {
                                switch ( $key ) {
                                    case 'name' :
                                        echo '<td class="wphr-settings-table-' . esc_attr( $key ) . '">
                                            <a href="' . esc_attr(admin_url( 'admin.php?page=wphr-settings&tab=wphr-email&section=general&sub_section=' . strtolower( $email_key ) )) . '">' . esc_html($email->get_title()) . '</a>
                                        </td>';
                                        break;

                                    case 'status':
                                    case 'module':
                                    case 'recipient':
                                        echo '<td class="wphr-settings-table-' . esc_attr( $key ) . '">

                                        </td>';
                                        break;

                                    case 'description':
                                        echo '<td class="wphr-settings-table-' . esc_attr( $key ) . '">
                                            <span class="help">' . esc_html($email->get_description()) . '</span>
                                        </td>';
                                        break;

                                    case 'actions' :
                                        echo '<td class="wphr-settings-table-' . esc_attr( $key ) . '">
                                            <a class="button alignright" href="' . esc_attr(admin_url( 'admin.php?page=wphr-settings&tab=wphr-email&section=general&sub_section=' . strtolower( $email_key ) ) ) . '">' . esc_html__( 'Configure', 'wp-hr-manager' ) . '</a>
                                        </td>';
                                        break;

                                    default :
                                        do_action( 'wphr_email_setting_column_' . $key, $email );
                                    break;
                                }
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </td>
        </tr>
        <?php
    }

    /**
     * Display imap test connection button.
     *
     * @return void
     */
    public function smtp_test_connection() {
        ?>
        <tr valign="top">
            <th scope="row" class="titledesc">
                &nbsp;
            </th>
            <td class="forminp forminp-text">
                <input type="email" id="smtp_test_email_address" class="regular-text" value="<?php echo esc_attr(get_option( 'admin_email' )); ?>" /><br>
                <p class="description"><?php echo esc_html__( 'An email address to test the connection.', 'wp-hr-manager' ); ?></p>
                <a id="smtp-test-connection" class="button-secondary"><?php esc_attr_e( 'Send Test Email', 'wp-hr-manager' ); ?></a>
                <span class="wphr-loader" style="display: none;"></span>
                <p class="description"><?php echo esc_html__( 'Click on the above button before saving the settings.', 'wp-hr-manager' ); ?></p>
            </td>
        </tr>
        <?php
    }

    /**
     * Display imap test connection button.
     *
     * @return void
     */
    public function imap_test_connection() {
        ?>
        <tr valign="top">
            <th scope="row" class="titledesc">
                &nbsp;
            </th>
            <td class="forminp forminp-text">
                <a id="imap-test-connection" class="button-secondary"><?php esc_attr_e( 'Test Connection', 'wp-hr-manager' ); ?></a>
                <span class="wphr-loader" style="display: none;"></span>
                <p class="description"><?php echo esc_html__( 'Click on the above button before saving the settings.', 'wp-hr-manager' ); ?></p>
            </td>
        </tr>
        <?php
    }

    /**
     * Imap connection status.
     *
     * @return void
     */
    public function imap_status() {
        $options     = get_option( 'wphr_settings_wphr-email_imap', [] );
        $imap_status = (boolean) isset( $options['imap_status'] ) ? $options['imap_status'] : 0;
        ?>
        <tr valign="top">
            <th scope="row" class="titledesc">
                <?php echo esc_html__( 'Status', 'wp-hr-manager' ); ?>
            </th>
            <td class="forminp forminp-text">
                <span class="dashicons dashicons-<?php echo esc_attr(( $imap_status ) ? 'yes green' : 'no red' )?>"></span><?php echo esc_html__(( $imap_status ) ? __( 'Connected', 'wp-hr-manager' ) : __( 'Not Connected', 'wp-hr-manager' )); ?>
            </td>
        </tr>
        <?php
    }

    /**
     * Get IMAP Settings Fields.
     *
     * @return array
     */
    protected function get_imap_settings_fields() {
        if ( ! extension_loaded( 'imap' ) || ! function_exists( 'imap_open' ) ) {
            $fields[] = [
                'title' => __( 'IMAP/POP3 Options', 'wp-hr-manager' ),
                'type'  => 'title',
                'desc'  => sprintf(
                    '%s' . esc_html__( 'Your server does not have PHP IMAP extension loaded. To enable this feature, please contact your hosting provider and ask to enable PHP IMAP extension.', 'wp-hr-manager' ) . '%s',
                    '<section class="notice notice-warning"><p>',
                    '</p></section>'
                )
            ];

            return $fields;
        }

        $fields[] = [
            'title' => __( 'IMAP/POP3 Options', 'wp-hr-manager' ),
            'type'  => 'title',
            'desc'  => __( 'Email incoming settings for wphr.', 'wp-hr-manager' )
        ];

        $fields[] = [
            'type' => 'imap_status',
        ];

        $fields[] = [
            'title'   => __( 'Enable IMAP', 'wp-hr-manager' ),
            'id'      => 'enable_imap',
            'type'    => 'radio',
            'options' => [ 'yes' => 'Yes', 'no' => 'No' ],
            'default' => 'no'
        ];

        $schedules = wp_get_schedules();

        $cron_schedules = [];
        foreach( $schedules as $key => $value ) {
            $cron_schedules[$key] = $value['display'];
        }

        $fields[] = [
            'title'   => __( 'Cron Schedule', 'wp-hr-manager' ),
            'id'      => 'schedule',
            'type'    => 'select',
            'desc'    => __( 'Interval time to run cron.', 'wp-hr-manager' ),
            'options' => $cron_schedules,
            'default' => 'hourly',
        ];

        $fields[] = [
            'title'             => __( 'Mail Server', 'wp-hr-manager' ),
            'id'                => 'mail_server',
            'type'              => 'text',
            'custom_attributes' => [
                'placeholder'   => 'imap.gmail.com'
            ],
            'desc'              => __( 'IMAP/POP3 host address.', 'wp-hr-manager' ),
        ];

        $fields[] = [
            'title'             => __( 'Username', 'wp-hr-manager' ),
            'id'                => 'username',
            'type'              => 'text',
            'desc'              => __( 'Your email id.', 'wp-hr-manager' ),
            'custom_attributes' => [
                'placeholder'   => 'email@example.com'
            ]
        ];

        $fields[] = [
            'title' => __( 'Password', 'wp-hr-manager' ),
            'id'    => 'password',
            'type'  => 'password',
            'desc'  => __( 'Your email password.', 'wp-hr-manager' )
        ];

        $fields[] = [
            'title'   => __( 'Protocol', 'wp-hr-manager' ),
            'id'      => 'protocol',
            'type'    => 'select',
            'desc'    => __( 'Protocol type.', 'wp-hr-manager' ),
            'options' => [ 'imap' => __( 'IMAP', 'wp-hr-manager' ), 'pop3' => __( 'POP3', 'wp-hr-manager' ) ],
            'default' =>  'imap',
        ];

        $fields[] = [
            'title' => __( 'Port', 'wp-hr-manager' ),
            'id'    => 'port',
            'type'  => 'text',
            'desc'  => __( 'IMAP: 993<br> POP3: 995', 'wp-hr-manager' ),
        ];

        $fields[] = [
            'title'   => __( 'Authentication', 'wp-hr-manager' ),
            'id'      => 'authentication',
            'type'    => 'select',
            'options' => [ 'ssl' => __( 'SSL', 'wp-hr-manager' ), 'tls' => __( 'TLS', 'wp-hr-manager' ), 'notls' => __( 'None', 'wp-hr-manager' ) ],
            'default' =>  'ssl',
            'desc'    => __( 'Authentication type.', 'wp-hr-manager' ),
        ];

        $fields[] = [
            'type' => 'imap_test_connection',
        ];

        $fields[] = [
            'id'      => 'imap_status',
            'type'    => 'hidden',
            'default' => 0,
        ];

        $fields[] = [
            'type' => 'sectionend',
            'id'   => 'script_styling_options'
        ];

        return $fields;
    }

    /**
     * Set cron schedule event to check new inbound emails
     *
     * @return void
     */
    public function cron_schedule( $value ) {
        if ( ! isset( $_GET['section'] ) || ( sanitize_text_field( $_GET['section'] ) != 'imap' ) ) {
            return;
        }

        if ( ! isset( $value['id'] ) || ( $value['id'] != 'schedule' ) ) {
            return;
        }

        $recurrence = isset( $_POST['schedule'] ) ? sanitize_text_field($_POST['schedule']) : 'hourly';
        wp_clear_scheduled_hook( 'wphr_crm_inbound_email_scheduled_events' );
        wp_schedule_event( time(), $recurrence, 'wphr_crm_inbound_email_scheduled_events' );
    }

    /**
     * Output the settings.
     */
    public function output( $section = false ) {
        if ( ! isset( $_GET['sub_section'] ) ) {
            parent::output( $section );

            return;
        }

        $current_section = isset( $_GET['sub_section'] ) ? sanitize_key( $_GET['sub_section'] ) : false;

        // Define emails that can be customised here
        $email_templates = wphr()->emailer->get_emails();

        if ( $current_section ) {
            foreach ( $email_templates as $email_key => $email ) {
                if ( strtolower( $email_key ) == $current_section ) {
                    $email->admin_options();
                    break;
                }
            }
        } else {
            parent::output();
        }
    }

    function save( $section = false ) {
        if ( isset( $_POST['_wpnonce']) && wp_verify_nonce( sanitize_text_field( $_POST['_wpnonce'] ), 'wphr-settings-nonce' ) && current_user_can( 'manage_options' ) ) {

            if ( ! isset( $_GET['sub_section'] ) ) {
                parent::save( $section );

                return;
            }

            $current_section = isset( $_GET['sub_section'] ) ? sanitize_key( $_GET['sub_section'] ) : false;


            // saving individual email settings
            if ( $current_section ) {
                $email_templates = wphr()->emailer->get_emails();

                foreach ( $email_templates as $email_key => $email ) {
                    if ( strtolower( $email_key ) == $current_section ) {

                        $settings       = $email->get_form_fields();
                        $update_options = array();

                        if ( $settings) {
                            foreach ($settings as $field) {
                                if ( ! isset( $field['id'] ) || ! isset( $_POST[ $field['id'] ] ) ) {
                                    continue;
                                }

                                $option_value = $this->parse_option_value( $field );

                                if ( ! is_null( $option_value ) ) {
                                    $update_options[ $field['id'] ] = $option_value;
                                }
                            }
                        }

                        update_option( $email->get_option_id(), $update_options );

                        break;
                    }
                }

            } else {
                parent::save();
            }
        }
    }
}

return new WPHR_Email_Settings();
