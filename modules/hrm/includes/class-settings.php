<?php
namespace WPHR\HR_MANAGER\HRM;

use WPHR\HR_MANAGER\Framework\WPHR_Settings_Page;

/**
 * Settings class
 */
class Settings extends WPHR_Settings_Page {
    
    public array $sections = []; // Explicitly declare the property

    /**
     * [__construct description]
     */
    public function __construct() {
        $this->id            = 'wphr-hr';
        $this->label         = __( 'HR', 'wp-hr-manager' );
        $this->single_option = true;
        $this->sections      = $this->get_sections();
    }

    /**
     * Get registered tabs
     *
     * @return array
     */
    public function get_sections() {
        $sections = array(
            'workdays' => __( 'Workdays', 'wp-hr-manager' ),
        );

        return apply_filters( 'wphr_settings_hr_sections', $sections );
    }

    /**
     * Get sections fields
     *
     * @return array
     */
    public function get_section_fields( $section = '' ) {
        $options = array(
            '8' => __( 'Full Day', 'wp-hr-manager' ),
            '4' => __( 'Half Day', 'wp-hr-manager' ),
            '0' => __( 'Non-working Day', 'wp-hr-manager' )
        );

        $week_days = array(
            'mon' => __( 'Monday', 'wp-hr-manager' ),
            'tue' => __( 'Tuesday', 'wp-hr-manager' ),
            'wed' => __( 'Wednesday', 'wp-hr-manager' ),
            'thu' => __( 'Thursday', 'wp-hr-manager' ),
            'fri' => __( 'Friday', 'wp-hr-manager' ),
            'sat' => __( 'Saturday', 'wp-hr-manager' ),
            'sun' => __( 'Sunday', 'wp-hr-manager' )
        );

        $fields = [];

        $fields['workdays'][] = [
            'title' => __( 'Work Days', 'wp-hr-manager' ),
            'type'  => 'title',
            'desc'  => __( 'Week day settings for this company.', 'domain' ),
            'id'    => 'general_options'
        ];

        foreach ($week_days as $key => $day) {
            $fields['workdays'][] = [
                'title'   => $day,
                'id'      => $key,
                'type'    => 'select',
                'options' => $options,
            ];
        }

        $fields['workdays'][] = [
            'type'  => 'sectionend',
            'id'    => 'script_styling_options'
        ];

        $fields = apply_filters( 'wphr_settings_hr_section_fields', $fields, $section );

        $section = $section === false ? $fields['workdays'] : $fields[$section];

        return $section;
    }
}

return new Settings();
