<?php

use  WPHR\HR_MANAGER\Framework\WPHR_Settings_Page ;
/**
 * General class
 */
class WPHR_Settings_General extends WPHR_Settings_Page
{
    public function __construct()
    {
        $this->id = 'general';
        $this->label = __( 'General', 'wp-hr-manager' );
    }
    
    /**
     * Get settings array
     *
     * @return array
     */
    public function get_settings()
    {
        $fields = array(
            array(
            'title' => __( 'General Options', 'wp-hr-manager' ),
            'type'  => 'title',
            'desc'  => '',
            'id'    => 'general_options',
        ),
            array(
            'title'   => __( 'Company Start Date', 'wp-hr-manager' ),
            'id'      => 'gen_com_start',
            'type'    => 'text',
            'desc'    => __( 'The date the company officially started.', 'wp-hr-manager' ),
            'class'   => 'wphr-date-field',
            'tooltip' => true,
        ),
            array(
            'title'   => __( 'Financial Year Starts', 'wp-hr-manager' ),
            'id'      => 'gen_financial_month',
            'type'    => 'select',
            'options' => wphr_months_dropdown(),
            'desc'    => __( 'Financial and tax calculation starts from this month of every year.', 'wp-hr-manager' ),
            'tooltip' => false,
        ),
            array(
            'title'   => __( 'Date Format', 'wp-hr-manager' ),
            'id'      => 'date_format',
            'desc'    => __( 'Format of date to show accross the system.', 'wp-hr-manager' ),
            'tooltip' => true,
            'type'    => 'select',
            'options' => [
            'm-d-Y' => 'mm-dd-yyyy',
            'd-m-Y' => 'dd-mm-yyyy',
            'm/d/Y' => 'mm/dd/yyyy',
            'd/m/Y' => 'dd/mm/yyyy',
            'Y-m-d' => 'yyyy-mm-dd',
        ],
        ),
            array(
            'title'   => __( 'Display Employee Leave Publicly?', 'wp-hr-manager' ),
            'id'      => 'employee_leave_public',
            'desc'    => __( 'All employees can see other employee\'s leave on their dashboard.', 'wp-hr-manager' ),
            'tooltip' => true,
            'type'    => 'select',
            'options' => [
            '0' => __( 'No', 'wp-hr-manager' ),
            '1' => __( 'Yes', 'wp-hr-manager' ),
        ],
        ),
            array(
            'title'   => __( 'Display Only Assigned Leave Publicly To The Employee?', 'wp-hr-manager' ),
            'id'      => 'employee_assigned_leave_policy',
            'desc'    => __( 'Under the employee’s profile, it can only show the assigned leave policies. The user can\'t see non-related policies.', 'wp-hr-manager' ),
            'tooltip' => true,
            'type'    => 'select',
            'options' => [
            '1' => __( 'Yes', 'wp-hr-manager' ),
            '0' => __( 'No', 'wp-hr-manager' ),
        ],
        ),
            array(
            'title'   => __( 'Line Manager Can See Employee Leaves On Calendar?', 'wp-hr-manager' ),
            'id'      => 'line_manager_show_leaves',
            'tooltip' => true,
            'type'    => 'select',
            'options' => [
            '1' => __( 'Yes', 'wp-hr-manager' ),
            '0' => __( 'No', 'wp-hr-manager' ),
        ],
        ),
            array(
            'title'   => __( 'Currency', 'wp-hr-manager' ),
            'id'      => 'wphr_currency',
            'type'    => 'select',
            'class'   => 'wphr-select2',
            'options' => wphr_get_currency_list_with_symbol(),
            'default' => 'USD',
        ),
            array(
            'title'   => __( 'Enable Debug Mode', 'wp-hr-manager' ),
            'id'      => 'wphr_debug_mode',
            'type'    => 'select',
            'options' => [
            1 => __( 'On', 'wp-hr-manager' ),
            0 => __( 'Off', 'wp-hr-manager' ),
        ],
            'desc'    => __( 'Switching testing or producting mode', 'wp-hr-manager' ),
            'tooltip' => true,
            'default' => 0,
        ),
            array(
            'type' => 'sectionend',
            'id'   => 'script_styling_options',
        )
        );
        return apply_filters( 'wphr_settings_general', $fields );
    }

}
return new WPHR_Settings_General();