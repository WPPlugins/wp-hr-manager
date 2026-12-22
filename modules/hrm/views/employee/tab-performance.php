<div class="performance-tab-wrap">


    <?php $performance = $employee->get_performance( $employee->id );

    $fields = get_option( 'wphr-employee-fields');
$jobes = array();
$jobes1 = array();
$jobes2 = array();

if(!empty($fields))
{
foreach ($fields as $key => $field)
 {
   if($field['tab']=='Performance' && $field['section']=='review')
    {
   array_push($jobes, $field);
   }
   elseif ($field['tab']=='Performance' && $field['section']=='comments')
    {
    array_push($jobes1, $field);
       # code...
   }
   elseif ($field['tab']=='Performance' && $field['section']=='goal')
    {

    array_push($jobes2, $field);
   }
}

}
    ?>


    <?php $performance_rating = wphr_performance_rating(); ?>

    <h3><?php echo esc_html__( 'Performance Reviews', 'wp-hr-manager' ); ?></h3>
    <?php
    if ( current_user_can( 'wphr_create_review' ) ) {
        ?>
        <a href="#" id="wphr-empl-performance-reviews" class="action button" data-id="<?php echo esc_attr($employee->id); ?>" data-template="wphr-employment-performance-reviews" data-title="<?php echo esc_html__( 'Performance Reviews', 'wp-hr-manager' ); ?>"><span class="dashicons dashicons-plus wphr-performance-dashicon"></span> <?php echo esc_html__( 'Add Performance Reviews', 'wp-hr-manager' ); ?></a>
        <?php
    }
    ?>


<div class="inside">
    <table class="widefat">
        <thead>
            <tr>
                <th><?php echo esc_html__( 'Date', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Reporting To', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Job Knowledge', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Work Quality', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Attendance/Punctuality', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Communication/Listening', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Dependablity', 'wp-hr-manager' ) ?></th>
             <?php 
foreach ($jobes as $key => $value) {
    # code...
    ?>
<th><?php echo esc_html($value['label']); ?></th>
    <?php
}

?>






                <th>&nbsp;</th>
            </tr>
        </thead>

        <tbody>
        <?php
            if ( $performance['reviews'] ) {

                foreach ( $performance['reviews'] as $num => $row ) {
                    ?>
                    <tr class="<?php echo esc_attr($num % 2 == 0 ? 'alternate' : 'odd'); ?>">
                        <td>
                            <?php echo esc_html__(wphr_format_date( $row->performance_date )); ?>
                        </td>

                        <td>
                            <?php
                                $reporting_user = new \WPHR\HR_MANAGER\HRM\Employee( intval( $row->reporting_to ) );
                                echo esc_html($reporting_user->get_full_name());
                            ?>
                        </td>

                        <td><?php echo isset( $performance_rating[$row->job_knowledge] ) ? esc_html($performance_rating[$row->job_knowledge]) : '-'; ?></td>

                        <td><?php echo isset( $performance_rating[$row->work_quality] ) ? esc_html($performance_rating[$row->work_quality]) : '-'; ?></td>

                        <td><?php echo isset( $performance_rating[$row->attendance] ) ? esc_html($performance_rating[$row->attendance]) : '-'; ?></td>

                        <td><?php echo isset( $performance_rating[$row->communication] ) ? esc_html($performance_rating[$row->communication]) : '-'; ?></td>

                        <td><?php echo isset( $performance_rating[$row->dependablity] ) ? esc_html($performance_rating[$row->dependablity]) : '-'; ?></td>

                        <?php 
                foreach ($jobes as $keyr => $valuex)
                 {
                ?>
                        <td>
                        <?php

                        $additional = null;
                        if($row->additional)
                        {
                         $additional = unserialize($row->additional, array('allowed_classes' => false));  
                                            }
                                            if($additional)
                                             {
                        foreach ($additional as $kxey => $value) 
                        {
                           if($kxey==$valuex['name'])
                           {
                            echo esc_html( $value );
                           }
                        }
                    }
                    ?>

                    </td>
                        <?php
                    }

                    ?> 




                        <td class="action">
                            <?php if ( current_user_can( 'wphr_delete_review' ) ) { ?>
                                <a href="#" class="performance-remove" data-id="<?php echo esc_attr($row->id); ?>"><span class="dashicons dashicons-trash"></span></a>
                            <?php } ?>
                        </td>

                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr class="alternate">
                    <td colspan="8"><?php echo esc_html__( 'No performance reviews found!', 'wp-hr-manager' ); ?></td>
                </tr>
            <?php } ?>
        </tbody>
        <tbody>
            <tr><td><ul>
                <?php //do_action( 'wphr-hr-employee-single-performace-review', $employee ); ?></ul>
            </td></tr>
        </tbody>   
         </table>
</div>
    <h3><?php echo esc_html__( 'Performance Comments', 'wp-hr-manager' ); ?></h3>
    <?php if ( current_user_can( 'wphr_create_review' ) ) { ?>
        <a href="#" id="wphr-empl-performance-comments" class="action button" data-id="<?php echo esc_attr($employee->id); ?>" data-template="wphr-employment-performance-comments" data-title="<?php echo esc_html__( 'Performance Comments', 'wp-hr-manager' ); ?>">
            <span class="dashicons dashicons-plus wphr-performance-dashicon">
                
            </span> <?php echo esc_html__( 'Add Performance Comments', 'wp-hr-manager' ); ?></a>
    <?php } ?>
    <div class="inside">
    <table class="widefat">
        <thead>
            <tr>
                <th><?php echo esc_html__( 'Date', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Reviewer', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Comments', 'wp-hr-manager' ) ?></th>
                <?php 
                foreach ($jobes1 as $key => $value) {
                    # code...
                    ?>
                <th><?php echo esc_html($value['label']); ?></th>
                    <?php
                }

                ?>

                <th>&nbsp;</th>
            </tr>
        </thead>

        <tbody>
            <?php
            if ( $performance['comments'] ) {

                foreach ( $performance['comments'] as $num => $row ) {
                    ?>
                    <tr class="<?php echo esc_attr( $num % 2 == 0 ? 'alternate' : 'odd'); ?>">
                        <td>
                            <?php echo esc_html__(wphr_format_date( $row->performance_date )); ?>
                        </td>

                        <td>
                            <?php
                                $reporting_user = new \WPHR\HR_MANAGER\HRM\Employee( intval( $row->reviewer ) );
                                echo esc_html($reporting_user->get_full_name());
                            ?>
                        </td>

                        <td><?php echo esc_textarea( $row->comments ); ?></td>
                        <?php 
                     foreach ($jobes1 as $keyr => $valuex)
                 {
                ?>
                        <td>
                        <?php

                        $additional = null;
                        if($row->additional)
                        {
                         $additional = unserialize($row->additional, array('allowed_classes' => false));  
                                            }
                                            if($additional)
                                             {
                        foreach ($additional as $kxey => $value) 
                        {
                           if($kxey==$valuex['name'])
                           {
                            echo esc_html( $value );
                           }
                        }
                    }
                    ?>

                    </td>
                        <?php
                    }

                    ?> 

                        <td class="action">
                            <?php if ( current_user_can( 'wphr_delete_review' ) ) { ?>
                                <a href="#" class="performance-remove" data-id="<?php echo esc_attr($row->id); ?>"><span class="dashicons dashicons-trash"></span></a>
                            <?php } ?>
                        </td>

                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr class="alternate">
                    <td colspan="4"><?php echo esc_html__( 'No performance comments found!', 'wp-hr-manager' ); ?></td>
                </tr>
            <?php } ?>
        </tbody>
        <tbody>
            <tr><td><ul>
                 <?php //do_action( 'wphr-hr-employee-single-performance-comments', $employee ); ?></ul>
            </td></tr>
        </tbody>   
         </table>
    </table>
    </div>
    <h3><?php echo esc_html__( 'Performance Goals', 'wp-hr-manager' ); ?></h3>
    <?php if ( current_user_can( 'wphr_create_review' ) ) { ?>
        <a href="#" id="wphr-empl-performance-goals" class="action button" data-id="<?php echo esc_attr($employee->id); ?>" data-template="wphr-employment-performance-goals" data-title="<?php echo esc_html__( 'Performance Goals', 'wp-hr-manager' ); ?>"><span class="dashicons dashicons-plus wphr-performance-dashicon"></span> <?php echo esc_html__( 'Add Performance Goals', 'wp-hr-manager' ); ?></a>
    <?php } ?>
    <div class="inside">
    <table class="widefat">
        <thead>
            <tr>
                <th><?php echo esc_html__( 'Set Date', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Completion Date', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Goal Description', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Employee Assessment', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Supervisor', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Supervisor Assessment', 'wp-hr-manager' ) ?></th>

                 <?php 
                foreach ($jobes2 as $key => $value) {
                    # code...
                    ?>
                <th><?php echo esc_html($value['label']); ?></th>
                    <?php
                }

                ?>
                <th>&nbsp;</th>
            </tr>
        </thead>

        <tbody>
            <?php
            if ( $performance['goals'] ) {

                foreach ( $performance['goals'] as $num => $row ) {
                    ?>
                    <tr class="<?php echo esc_attr( $num % 2 == 0 ? 'alternate' : 'odd'); ?>">
                        <td><?php echo esc_html__(wphr_format_date( $row->performance_date )); ?></td>
                        <td><?php echo esc_html__(wphr_format_date( $row->completion_date )); ?></td>
                        <td><?php echo esc_textarea( $row->goal_description ); ?></td>
                        <td><?php echo esc_textarea( $row->employee_assessment ); ?></td>
                        <td>
                            <?php
                                $reporting_user = new \WPHR\HR_MANAGER\HRM\Employee( intval( $row->supervisor ) );
                                echo esc_html($reporting_user->get_full_name());
                            ?>
                        </td>
                        <td><?php echo esc_textarea( $row->supervisor_assessment ); ?></td>


                           <?php 
                     foreach ($jobes2 as $keyr => $valuex)
                 {
                ?>
                        <td>
                        <?php

                        $additional = null;
                        if($row->additional)
                        {
                         $additional = unserialize($row->additional, array('allowed_classes' => false));  
                                            }
                                            if($additional)
                                             {
                        foreach ($additional as $kxey => $value) 
                        {
                           if($kxey==$valuex['name'])
                           {
                            echo esc_html( $value );
                           }
                        }
                    }
                    ?>

                    </td>
                        <?php
                    }

                    ?> 

                        <td class="action">
                            <?php if ( current_user_can( 'wphr_delete_review' ) ) { ?>
                                <a href="#" class="performance-remove" data-id="<?php echo esc_attr($row->id); ?>"><span class="dashicons dashicons-trash"></span></a>
                            <?php } ?>
                        </td>

                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr class="alternate">
                    <td colspan="7"><?php echo esc_html__( 'No performance goals found!', 'wp-hr-manager' ); ?></td>
                </tr>
            <?php } ?>
        </tbody>
        <tbody>
            <tr><td><ul>
                 <?php //do_action( 'wphr-hr-employee-single-performance-goal', $employee ); ?></ul>
            </td></tr>
        </tbody>   
    </table>
    </div>
</div>
