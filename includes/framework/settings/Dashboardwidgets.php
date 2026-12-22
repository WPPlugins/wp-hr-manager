<?php

use  WPHR\HR_MANAGER\Framework\WPHR_Settings_Page ;
/**
 * General class
 */


class WPHR_Settings_widget extends WPHR_Settings_Page
{
    public function __construct()
    {
        $this->id = 'widget';
        $this->label = __( 'Dashboard Widget', 'wp-hr-manager' );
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
            'title' => __( 'DashBoard Options', 'wp-hr-manager' ),
            'type'  => 'title',
            'desc'  => '',
            'id'    => 'widget_options',
        ),
            array(
            'title'   => __( 'Birthday', 'wp-hr-manager' ),
            'id'      => 'birthday_id',
            'type'    => 'checkbox',
            'tooltip' => true,
        ),
             array(
            'title'   => __( 'Work Anniversary', 'wp-hr-manager' ),
            'id'      => 'work_id',
            'type'    => 'checkbox',
            'tooltip' => true,
        ),
              array(
            'title'   => __( 'In/Out of Office', 'wp-hr-manager' ),
            'id'      => 'office_id',
            'type'    => 'checkbox',
            'tooltip' => true,
        ),
            
                  array(
            'title' => __( 'All Employee Opt Out', 'wp-hr-manager' ),
            'type'  => 'title2',
            'desc'  => '',
            'id'    => 'widget_options',
        ),   array(
            'title'   => __( 'Birthday', 'wp-hr-manager' ),
            'id'      => 'ebirthday_id',
            'type'    => 'checkbox',
            'tooltip' => true,
        ),
                array(
            'title'   => __( ' Work Anniversary', 'wp-hr-manager' ),
            'id'      => 'ework_id',
            'type'    => 'checkbox',
            'tooltip' => true,
        ),
                  array(
            'title'   => __( 'In/Out of Office', 'wp-hr-manager' ),
            'id'      => 'inout_id',
            'type'    => 'checkbox',
            'tooltip' => true,
        ),
            
            array(
            'type' => 'sectionend',
            'id'   => 'script_styling_options',
        )
        );
        return apply_filters( 'wphr_settings_widget', $fields );
    }

}
return new WPHR_Settings_widget();
?>
