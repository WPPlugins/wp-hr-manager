<?php
/**
 * Setup wizard class
 *
 * Walkthrough to the basic setup upon installation
 *
 * @package WP-wphr\Admin
 */

namespace WPHR\HR_MANAGER\Admin;

/**
 * The class
 */
class Setup_Wizard {

    /** @var string Currenct Step */
    private $step   = '';

    /** @var array Steps for the setup wizard */
    private $steps  = array();

    /**
     * Hook in tabs.
     */
    public function __construct() {

        // if we are here, we assume we don't need to run the wizard again
        // and the user doesn't need to be redirected here
        update_option( 'wphr_setup_wizard_ran', '1' );

        if ( apply_filters( 'wphr_enable_setup_wizard', true ) && current_user_can( 'manage_options' ) ) {
            add_action( 'admin_menu', array( $this, 'admin_menus' ) );
            add_action( 'admin_init', array( $this, 'setup_wizard' ) );
        }
    }

    /**
     * Add admin menus/screens.
     */
    public function admin_menus() {
        add_dashboard_page( '', '', 'manage_options', 'wphr-setup', '' );
    }

    /**
     * Show the setup wizard
     */
    public function setup_wizard() {
        if ( empty( $_GET['page'] ) || 'wphr-setup' !== sanitize_text_field( $_GET['page'] ) ) {
            return;
        }

        $this->steps = array(
            'introduction' => array(
                'name'    =>  __( 'Introduction', 'wp-hr-manager' ),
                'view'    => array( $this, 'setup_step_introduction' ),
                'handler' => ''
            ),
            'basic' => array(
                'name'    =>  __( 'Basic Settings', 'wp-hr-manager' ),
                'view'    => array( $this, 'setup_step_basic' ),
                'handler' => array( $this, 'setup_step_basic_save' )
            ),
            'department' => array(
                'name'    =>  __( 'Departments', 'wp-hr-manager' ),
                'view'    => array( $this, 'setup_step_departments' ),
                'handler' => array( $this, 'setup_step_departments_save' )
            ),
            'designation' => array(
                'name'    =>  __( 'Roles', 'wp-hr-manager' ),
                'view'    => array( $this, 'setup_step_designation' ),
                'handler' => array( $this, 'setup_step_designation_save' ),
            ),
            'workdays' => array(
                'name'    =>  __( 'Work Days', 'wp-hr-manager' ),
                'view'    => array( $this, 'setup_step_workdays' ),
                'handler' => array( $this, 'setup_step_workdays_save' ),
            ),
            'next_steps' => array(
                'name'    =>  __( 'Ready!', 'wp-hr-manager' ),
                'view'    => array( $this, 'setup_step_ready' ),
                'handler' => ''
            )
        );

        $this->step = isset( $_GET['step'] ) ? sanitize_key( $_GET['step'] ) : current( array_keys( $this->steps ) );
        $suffix     = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '';

        wp_enqueue_style( 'jquery-ui', WPHR_ASSETS . '/vendor/jquery-ui/jquery-ui-1.9.1.custom.css' );
        wp_enqueue_style( 'wphr-setup', WPHR_ASSETS . '/css/setup.css', array( 'dashicons', 'install' ) );

        wp_register_script( 'wphr-select2', WPHR_ASSETS . '/vendor/select2/select2.full.min.js', false, false, true );
        wp_register_script( 'wphr-setup', WPHR_ASSETS . "/js/wphr$suffix.js", array( 'jquery', 'jquery-ui-datepicker', 'wphr-select2' ), date( 'Ymd' ), true );

        if ( ! empty( $_POST['save_step'] ) && isset( $this->steps[ $this->step ]['handler'] ) ) {
            call_user_func( $this->steps[ $this->step ]['handler'] );
        }

        ob_start();
        $this->setup_wizard_header();
        $this->setup_wizard_steps();
        $this->setup_wizard_content();
        $this->setup_wizard_footer();
        exit;
    }

    public function get_next_step_link() {
        $keys = array_keys( $this->steps );
        return add_query_arg( 'step', $keys[ array_search( $this->step, array_keys( $this->steps ) ) + 1 ], remove_query_arg( 'translation_updated' ) );
    }

    /**
     * Setup Wizard Header
     */
    public function setup_wizard_header() {
        ?>
        <!DOCTYPE html>
        <html xmlns="http://www.w3.org/1999/xhtml" <?php language_attributes(); ?>>
        <head>
            <meta name="viewport" content="width=device-width" />
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
            <title><?php echo esc_html__( 'WPHR Manager &rsaquo; Setup Wizard', 'wp-hr-manager' ); ?></title>
            <?php wp_print_scripts( 'wphr-setup' ); ?>
            <?php do_action( 'admin_print_styles' ); ?>
            <?php do_action( 'admin_head' ); ?>
        </head>
        <body class="wphr-setup wp-core-ui">
            <h1 class="wphr-logo"><a href="http://wphrmanager.com/">WPHR Manager</a></h1>
        <?php
    }

    /**
     * Setup Wizard Footer
     */
    public function setup_wizard_footer() {
        ?>
            <?php if ( 'next_steps' === $this->step ) : ?>
                <a class="wphr-return-to-dashboard" href="<?php echo esc_url( admin_url() ); ?>"><?php echo esc_html__( 'Return to the WordPress Dashboard', 'wp-hr-manager' ); ?></a>
            <?php endif; ?>
            </body>
        </html>
        <?php
    }

    /**
     * Output the steps
     */
    public function setup_wizard_steps() {
        $ouput_steps = $this->steps;
        array_shift( $ouput_steps );
        ?>
        <ol class="wphr-setup-steps">
            <?php foreach ( $ouput_steps as $step_key => $step ) : ?>
                <li class="<?php
                    if ( $step_key === $this->step ) {
                        echo 'active';
                    } elseif ( array_search( $this->step, array_keys( $this->steps ) ) > array_search( $step_key, array_keys( $this->steps ) ) ) {
                        echo 'done';
                    }
                ?>"><?php echo esc_html( $step['name'] ); ?></li>
            <?php endforeach; ?>
        </ol>
        <?php
    }

    /**
     * Output the content for the current step
     */
    public function setup_wizard_content() {
        echo '<div class="wphr-setup-content">';
        call_user_func( $this->steps[ $this->step ]['view'] );
        echo '</div>';
    }

    public function next_step_buttons() {
        ?>
        <p class="wphr-setup-actions step">
            <input type="submit" class="button-primary button button-large button-next" value="<?php esc_attr_e( 'Continue', 'wp-hr-manager' ); ?>" name="save_step" />
            <a href="<?php echo esc_url( $this->get_next_step_link() ); ?>" class="button button-large button-next"><?php echo esc_html__( 'Skip this step', 'wp-hr-manager' ); ?></a>
            <?php wp_nonce_field( 'wphr-setup' ); ?>
        </p>
        <?php
    }

    /**
     * Introduction step
     */
    public function setup_step_introduction() {
        ?>
        <h1><?php echo esc_html__( 'Welcome to WPHR Manager!', 'wp-hr-manager' ); ?></h1>
        <p><?php echo esc_html__( 'Thank you for choosing WPHR Manager. An easier way to manage your company! This quick setup wizard will help you configure the basic settings. <strong>It’s completely optional and shouldn’t take longer than three minutes.</strong>', 'wp-hr-manager' ); ?></p>
        <p><?php echo esc_html__( 'No time right now? If you don’t want to go through the wizard, you can skip and return to the WordPress dashboard. Come back anytime if you change your mind!', 'wp-hr-manager' ); ?></p>
        <p class="wphr-setup-actions step">
            <a href="<?php echo esc_url( $this->get_next_step_link() ); ?>" class="button-primary button button-large button-next"><?php echo esc_html__( 'Let\'s Go!', 'wp-hr-manager' ); ?></a>
            <a href="<?php echo esc_url( wp_get_referer() ? wp_get_referer() : admin_url( 'plugins.php' ) ); ?>" class="button button-large"><?php echo esc_html__( 'Not right now', 'wp-hr-manager' ); ?></a>
        </p>
        <?php
    }

    public function setup_step_basic() {
        $general         = get_option( 'wphr_settings_general', array() );
        $accounting         = get_option( 'wphr_settings_accounting', array() );

        $financial_month = isset( $general['gen_financial_month'] ) ? $general['gen_financial_month'] : '1';
        $company_started = isset( $general['gen_com_start'] ) ? $general['gen_com_start'] : '';
        ?>
        <h1><?php echo esc_html__( 'Basic Settings', 'wp-hr-manager' ); ?></h1>

        <form method="post">

            <table class="form-table">
                <tr>
                    <th scope="row"><label for="gen_financial_month"><?php echo esc_html__( 'Financial Year Starts', 'wp-hr-manager' ); ?></label></th>
                    <td>
                        <?php wphr_html_form_input([
                            'name'    => 'gen_financial_month',
                            'id'      => 'gen_financial_month',
                            'type'    => 'select',
                            'value'   => $financial_month,
                            'options' => wphr_months_dropdown(),
                            'help'    => __( 'Financial and tax calculation starts from this month of every year.', 'wp-hr-manager' ),
                        ]); ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="gen_com_start"><?php echo esc_html__( 'Company Start Date', 'wp-hr-manager' ); ?></label></th>
                    <td>
                        <?php wphr_html_form_input([
                            'name'        => 'gen_com_start',
                            'type'        => 'text',
                            'value'       => $company_started,
                            'help'        => __( 'The date the company officially started.', 'wp-hr-manager' ),
                            'class'       => 'wphr-date-field',
                            'placeholder' => 'YYYY-MM-DD'
                        ]); ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="base_currency"><?php echo esc_html__( 'Currency', 'wp-hr-manager' ); ?></label></th>
                    <td>
                        <?php wphr_html_form_input([
                            'name'    => 'base_currency',
                            'type'    => 'select',
                            'value'   => 'USD',
                            'options' => wphr_get_currencies(),
                            'desc'    => __( 'Format of date to show accross the system.', 'wp-hr-manager' ),
                        ]); ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="date_format"><?php echo esc_html__( 'Date Format', 'wp-hr-manager' ); ?></label></th>
                    <td>
                        <?php wphr_html_form_input([
                            'name'    => 'date_format',
                            'type'    => 'select',
                            'value'   => 'd-m-Y',
                            'options' => [
                                'm-d-Y' => 'mm-dd-yyyy',
                                'd-m-Y' => 'dd-mm-yyyy',
                                'm/d/Y' => 'mm/dd/yyyy',
                                'd/m/Y' => 'dd/mm/yyyy',
                                'Y-m-d' => 'yyyy-mm-dd',
                            ],
                            'help' => __( 'Format of date to show accross the system.', 'wp-hr-manager' ),
                        ]); ?>
                    </td>
                </tr>
            </table>

            <?php $this->next_step_buttons(); ?>
        </form>
        <?php
    }

    public function setup_step_basic_save() {
        check_admin_referer( 'wphr-setup' );

        $financial_month = sanitize_text_field( $_POST['gen_financial_month'] );
        $company_started = sanitize_text_field( $_POST['gen_com_start'] );
        $base_currency   = sanitize_text_field( $_POST['base_currency'] );
        $date_format     = sanitize_text_field( $_POST['date_format'] );

        update_option( 'wphr_settings_general', [
            'gen_financial_month' => $financial_month,
            'gen_com_start'       => $company_started,
            'date_format'         => $date_format,
            'wphr_debug_mode'      => 0
        ] );

        update_option( 'wphr_settings_accounting', [
            'base_currency' => $base_currency,
        ] );

        wp_redirect( esc_url_raw( $this->get_next_step_link() ) );
        exit;
    }

    public function setup_step_departments() {
        ?>
        <h1><?php echo esc_html__( 'Departments Setup', 'wp-hr-manager' ); ?></h1>
        <form method="post" class="form-table">

            <div class="two-col">
                <div class="col-first">
                    <p><?php echo esc_html__( 'Create some departments for your company. e.g. HR, Engineering, Marketing, Support, etc. ', 'wp-hr-manager' ); ?></p>
                    <p><?php echo esc_html__( 'Leave empty for not to create any departments.', 'wp-hr-manager' ); ?></p>
                </div>

                <div class="col-last">
                    <ul class="unstyled">
                        <li>
                            <input type="text" name="departments[]" class="regular-text" placeholder="<?php esc_attr_e( 'Department name', 'wp-hr-manager' ); ?>">
                        </li>
                        <li>
                            <input type="text" name="departments[]" class="regular-text" placeholder="<?php esc_attr_e( 'Department name', 'wp-hr-manager' ); ?>">
                        </li>
                        <li class="add-new"><a href="#" class="button"><?php echo esc_html__( 'Add New', 'wp-hr-manager' ); ?></a></li>
                    </ul>
                </div>
            </div>

            <?php $this->next_step_buttons(); ?>
        </form>
        <?php

        $this->script_input_duplicator();
    }

    public function script_input_duplicator() {
        ?>
        <script type="text/javascript">
            jQuery(function($) {
                $('.add-new').on('click', 'a', function(e) {
                    e.preventDefault();

                    var self = $(this),
                        parent = self.closest('li');

                    parent.prev().clone().insertBefore( parent ).find('input').val('');
                });
            });
        </script>
        <?php
    }

    public function setup_step_departments_save() {
        check_admin_referer( 'wphr-setup' );

        $departments = custom_sanitize_array( $_POST['departments'] );

        if ( $departments ) {
            foreach ($departments as $department) {
                if ( ! empty( $department ) ) {
                    wphr_hr_create_department([
                        'title' => $department
                    ]);
                }
            }
        }

        wp_redirect( esc_url_raw( $this->get_next_step_link() ) );
        exit;
    }

    public function setup_step_designation() {
        ?>
        <h1><?php echo esc_html__( 'Role Setup', 'wp-hr-manager' ); ?></h1>
        <form method="post" class="form-table">

            <div class="two-col">
                <div class="col-first">
                    <p><?php echo esc_html__( 'Create some roles for your organisation. e.g. Manager, Senior Developer, Marketing Manager, Support Executive, etc. ', 'wp-hr-manager' ); ?></p>
                    <p><?php echo esc_html__( 'If you do not wish to create roles at this time, Leave empty.', 'wp-hr-manager' ); ?></p>
                </div>

                <div class="col-last">
                    <ul class="unstyled">
                        <li>
                            <input type="text" name="designations[]" class="regular-text" placeholder="<?php esc_attr_e( 'Role name', 'wp-hr-manager' ); ?>">
                        </li>
                        <li>
                            <input type="text" name="designations[]" class="regular-text" placeholder="<?php esc_attr_e( 'Role name', 'wp-hr-manager' ); ?>">
                        </li>
                        <li class="add-new"><a href="#" class="button"><?php echo esc_html__( 'Add New', 'wp-hr-manager' ); ?></a></li>
                    </ul>
                </div>
            </div>

            <?php $this->next_step_buttons(); ?>
        </form>
        <?php

        $this->script_input_duplicator();
    }

    public function setup_step_designation_save() {
        check_admin_referer( 'wphr-setup' );

        $designations = array_map( 'sanitize_text_field', $_POST['designations'] );

        if ( $designations ) {
            foreach ($designations as $designation) {
                if ( ! empty( $designation ) ) {
                    wphr_hr_create_designation([
                        'title' => $designation
                    ]);
                }
            }
        }

        wp_redirect( esc_url_raw( $this->get_next_step_link() ) );
        exit;
    }

    public function setup_step_workdays() {
        $working_days = wphr_company_get_working_days();
        $options = array(
            '8' => __( 'Full Day', 'wp-hr-manager' ),
            '4' => __( 'Half Day', 'wp-hr-manager' ),
            '0' => __( 'Non-working Day', 'wp-hr-manager' )
        );
        $days = array(
            'mon' => __( 'Monday', 'wp-hr-manager' ),
            'tue' => __( 'Tuesday', 'wp-hr-manager' ),
            'wed' => __( 'Wednesday', 'wp-hr-manager' ),
            'thu' => __( 'Thursday', 'wp-hr-manager' ),
            'fri' => __( 'Friday', 'wp-hr-manager' ),
            'sat' => __( 'Saturday', 'wp-hr-manager' ),
            'sun' => __( 'Sunday', 'wp-hr-manager' )
        );
        ?>
        <h1><?php echo esc_html__( 'Workdays Setup', 'wp-hr-manager' ); ?></h1>
        <form method="post">

            <table class="form-table">

                <?php
                foreach( $days as $key => $day ) {
                    ?>
                    <tr>
                        <th scope="row"><label for="gen_financial_month"><?php echo esc_html__($day); ?></label></th>
                        <td>
                            <?php wphr_html_form_input( array(
                                'name'     => 'day[' . $key . ']',
                                'value'    => $working_days[ $key ],
                                'type'     => 'select',
                                'options'  => $options
                            ) ); ?>
                        </td>
                    </tr>
                <?php } ?>

            </table>

            <?php $this->next_step_buttons(); ?>
        </form>
        <?php
    }

    /**
     * Save company working days data
     *
     * @since 1.0.0
     * @since 1.1.14 Saving data in sun, mon etc keys, instead of `wphr_settings_wphr-hr_workdays`
     *               since wphr Settings saves data with these keys
     *
     * @return void
     */
    public function setup_step_workdays_save() {
        check_admin_referer( 'wphr-setup' );

        if ( 7 === count( $_POST['day'] ) ) {
            $days = custom_sanitize_array( $_POST['day'] );
            foreach ( $days as $day => $hour_limit ) {
                update_option( $day, $hour_limit );
            }
        }

        wp_redirect( esc_url_raw( $this->get_next_step_link() ) );
        exit;
    }

    public function setup_step_ready() {
        ?>

        <div class="final-step">
            <h1><?php echo esc_html__( 'Your Site is Ready!', 'wp-hr-manager' ); ?></h1>

            <div class="wphr-setup-next-steps">
                <div class="wphr-setup-next-steps-first">
                    <h2><?php echo esc_html__( 'Next Steps &rarr;', 'wp-hr-manager' ); ?></h2>

                    <a class="button button-primary button-large" href="<?php echo esc_url( admin_url( 'admin.php?page=wphr-hr-employee' ) ); ?>"><?php echo esc_html__( 'Add your employees!', 'wp-hr-manager' ); ?></a>
                </div>
            </div>
        </div>
        <?php
    }
}

return new Setup_Wizard();
