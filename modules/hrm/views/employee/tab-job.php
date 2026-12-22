<div class="job-tab-wrap">

    <?php $history = $employee->get_history(); 
    

$fields = get_option( 'wphr-employee-fields');
$jobes = array();
$jobes1 = array();
$jobes2 = array();

if(!empty($fields))
{
foreach ($fields as $key => $field)
 {
   if($field['tab']=='job' && $field['section']=='jstatus')
    {
   array_push($jobes, $field);
   }
   elseif ($field['tab']=='job' && $field['section']=='jcompensation')
    {
    array_push($jobes1, $field);
       # code...
   } 

   elseif ($field['tab']=='job' && $field['section']=='jinformation')
    {

    array_push($jobes2, $field);
   }
    
}
}


    ?>

    <?php
    if ( current_user_can( 'wphr_manage_jobinfo' ) ) {
        ?>
        <h3><?php echo esc_html__( 'Employee Main Status', 'wp-hr-manager' ); ?></h3>

        <form action="" method="post">
            <?php wphr_html_form_input( array(
                'label'   => __( 'Employee Status : ', 'wp-hr-manager' ),
                'name'    => 'employee_status',
                'value'   => $employee->wphr->status,
                'class'   => 'select2',
                'type'    => 'select',
                'id'      => 'wphr-hr-employee-status-option',
                'custom_attr' => [ 'data-selected' => $employee->wphr->status ],
                'options' => array( 0 => __( '- Select -', 'wp-hr-manager' ) ) + wphr_hr_get_employee_statuses()
            ) ); ?>

            <input type="hidden" name="user_id" id="wphr-employee-id" value="<?php echo esc_attr($employee->id); ?>">
            <input type="hidden" name="action" id="wphr-employee-status-action" value="wphr-hr-employee-status1">
            <?php wp_nonce_field( 'wp-wphr-hr-employee-update-nonce' ); ?>
            <input type="submit" class="button" data-title="<?php echo esc_html__( 'Terminate Employee', 'wp-hr-manager' ); ?>" id="wphr-hr-employee-status-update" name="employee_update_status" value="<?php esc_attr_e( 'Update', 'wp-hr-manager' ); ?>">
        </form>
        <?php
    }
    ?>

    <h3><?php echo esc_html__( 'Employment Status', 'wp-hr-manager' ) ?></h3>
    <?php if ( current_user_can( 'wphr_manage_jobinfo' ) ) { ?>
        <a href="#" id="wphr-empl-status" class="action button" data-id="<?php echo esc_attr($employee->id); ?>" data-template="wphr-employment-status" data-title="<?php echo esc_html__( 'Employment Status', 'wp-hr-manager' ); ?>"><?php echo esc_html__( 'Update Status', 'wp-hr-manager' ); ?></a>
    <?php } ?>
    <div class="inside">
   <table class="widefat">
        <thead>
            <tr>
                <th><?php echo esc_html__( 'Date', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Employment Status', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Comment', 'wp-hr-manager' ) ?></th>
<?php 

foreach ($jobes as $key => $value) {
    # code...
    ?>
<th><?php echo esc_html($value['label']); ?></th>
    <?php
}

?>

                <th class="action">&nbsp;</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ( $history['employment'] ) {
                $types = wphr_hr_get_employee_types() + ['terminated' => __( 'Terminated', 'wp-hr-manager' ) ];
                
                foreach ($history['employment'] as $num => $row) {
                    ?>
                    <tr class="<?php echo esc_attr( $num % 2 == 0 ? 'alternate' : 'odd'); ?>">
                        <td><?php echo esc_html__(wphr_format_date( $row->date )); ?></td>
                        <td>
                            <?php if ( ! empty( $row->type ) && array_key_exists( $row->type, $types ) ) {
                                echo esc_html($types[ $row->type ]);
                            } ?>
                        </td>
                        <td><?php echo ( ! empty( $row->comment ) ) ? wp_kses_post( $row->comment ) : '--'; ?></td>
<?php 
foreach ($jobes as $keyr => $valuex) {
    # code...
    ?>
<td>
<?php

$additional = null;
if($row->additional)
{
 $additional = unserialize($row->additional, array('allowed_classes' => false));  
}
if($additional) {
    foreach ($additional as $kxey => $value) {
       if($kxey==$valuex['name']){
        echo esc_html($value);
       }
    }
}
?>

</td>
    <?php
}

?>                      <td class="action">
                      
                            <?php if ( current_user_can( 'wphr_manage_jobinfo', $employee->id ) ) : ?>
                                <a href="#" class="remove" data-id="<?php echo esc_attr($row->id); ?>"><span class="dashicons dashicons-trash"></span></a>
                            <?php endif; ?>
                        </td>



                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr class="alternate">
                    <td colspan="4"><?php echo esc_html__( 'No history found!', 'wp-hr-manager' ); ?></td>
                </tr>
            <?php } ?>

        </tbody>
        <tbody><tr><td><ul>







            <?php //do_action( 'wphr-hr-employee-single-leave-status', $employee ); ?></ul></td></tr></tbody>
    </table>
    </div>
    <hr />

    <?php if ( current_user_can( 'wphr_edit_employee', $employee->id ) ) : ?>

        <h3><?php echo esc_html__( 'Compensation', 'wp-hr-manager' ) ?></h3>
        <?php if ( current_user_can( 'wphr_manage_jobinfo' ) ) { ?>
            <a href="#" id="wphr-empl-compensation" class="action button" data-id="<?php echo esc_attr($employee->id); ?>" data-template="wphr-employment-compensation" data-title="<?php echo esc_html__( 'Update Compensation', 'wp-hr-manager' ); ?>"><?php echo esc_html__( 'Update Compensation', 'wp-hr-manager' ); ?></a>
        <?php } ?>
<div class="inside">
        <table class="widefat">
            <thead>
                <tr>
                    <th><?php echo esc_html__( 'Date', 'wp-hr-manager' ) ?></th>
                    <th><?php echo esc_html__( 'Pay Rate', 'wp-hr-manager' ) ?></th>
                    <th><?php echo esc_html__( 'Pay Type', 'wp-hr-manager' ) ?></th>
                    <th><?php echo esc_html__( 'Change Reason', 'wp-hr-manager' ) ?></th>
                    <th><?php echo esc_html__( 'Comment', 'wp-hr-manager' ) ?></th>
                    <?php 
foreach ($jobes1 as $key => $value) {
    # code...
    ?>
<th><?php echo esc_html($value['label']); ?></th>
    <?php
}

?>
                   
                    <th class="action">&nbsp;</th>
                    

                </tr>
            </thead>
            <tbody>
                <?php
                if ( $history['compensation'] ) {
                    $types = wphr_hr_get_pay_type();

                    foreach ($history['compensation'] as $num => $row) {
                        ?>
                        <tr class="<?php echo esc_attr( $num % 2 == 0 ? 'alternate' : 'odd'); ?>">
                            <td><?php echo esc_html__(wphr_format_date( $row->date )); ?></td>
                            <td><?php echo esc_html($row->type); ?></td>
                            <td>
                                <?php if ( ! empty( $row->category ) && array_key_exists( $row->category, $types ) ) {
                                    echo esc_html($types[ $row->category ]);
                                } ?>
                            </td>
                            <td><?php echo ( ! empty( $row->data ) ) ? esc_html($row->data) : '--'; ?></td>
                            <td><?php echo ( ! empty( $row->comment ) ) ? wp_kses_post( $row->comment ) : '--'; ?></td>


<?php 
foreach ($jobes1 as $keyr => $valuex) {
    # code...
    ?>
<td>
<?php

$additional = null;
if($row->additional)
{
 $additional = unserialize($row->additional, array('allowed_classes' => false));  
}

if($additional) {
    foreach ($additional as $kxey => $value) {
       if($kxey==$valuex['name']){
        echo esc_html($value);
       }
    }
}
?>

</td>
    <?php
}

?>    


                            <td class="action">
                                <?php if ( current_user_can( 'wphr_manage_jobinfo', $employee->id ) ) : ?>
                                    <a href="#" class="remove" data-id="<?php echo esc_attr($row->id); ?>"><span class="dashicons dashicons-trash"></span></a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    ?>
                    <tr class="alternate">
                        <td colspan="6"><?php echo esc_html__( 'No history found!', 'wp-hr-manager' ); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
            <tbody><tr><td><ul><?php //do_action( 'wphr-hr-employee-single-leave-jcompensation', $employee ); ?></ul></td></tr></tbody>
        </table>
</div>
        <hr />

    <?php endif; ?>

    <h3><?php echo esc_html__( 'Job Information', 'wp-hr-manager' ) ?></h3>
    <?php if ( current_user_can( 'wphr_manage_jobinfo' ) ) { ?>
        <a href="#" id="wphr-empl-jobinfo" class="action button" data-id="<?php echo esc_attr($employee->id); ?>" data-template="wphr-employment-jobinfo" data-title="<?php echo esc_html__( 'Update Job Information', 'wp-hr-manager' ); ?>"><?php echo esc_html__( 'Update Job Information', 'wp-hr-manager' ); ?></a>
    <?php } ?>
    <div class="inside">
    <table class="widefat">
        <thead>
            <tr>
                <th><?php echo esc_html__( 'Date', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Location', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Department', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Role', 'wp-hr-manager' ) ?></th>
                <th><?php echo esc_html__( 'Reports To', 'wp-hr-manager' ) ?></th>
                <?php 
foreach ($jobes2 as $key => $value) {
    # code...
    ?>
<th><?php echo esc_html($value['label']); ?></th>
    <?php
}

?>
                <th class="action">&nbsp;</th>
            </tr>
        </thead>
        <tbody>

            <?php
            if ( $history['job'] ) {
                $types = wphr_hr_get_pay_type();

                foreach ($history['job'] as $num => $row) {
                    ?>
                    <tr class="<?php echo esc_attr( $num % 2 == 0 ? 'alternate' : 'odd'); ?>">
                        <td><?php echo esc_html__(wphr_format_date( $row->date )); ?></td>
                        <td>
                            <?php echo ( ! empty( $row->type ) ) ? esc_html($row->type) : esc_html(wphr_get_company_default_location_name()); ?>
                        </td>
                        <td>
                            <?php echo ( ! empty( $row->category ) ) ? esc_html($row->category) : '--'; ?>
                        </td>
                        <td>
                            <?php echo ( ! empty( $row->comment ) ) ? esc_html($row->comment) : '--'; ?>
                        </td>

                        <td>
                            <?php if ( ! empty( $row->data ) ) {
                                $emp = new \WPHR\HR_MANAGER\HRM\Employee( intval( $row->data ) );
                                if ( $emp->id ) {
                                    echo wp_kses_post( $emp->get_link());
                                }
                            } ?>
                        </td><?php 
foreach ($jobes2 as $keyr => $valuex) {
    # code...
    ?>
<td>
<?php
$additional = null;
if($row->additional){
 $additional = unserialize($row->additional, array('allowed_classes' => false));  
}
if($additional) {
    foreach ($additional as $kxey => $value) {
       if($kxey==$valuex['name']){
        echo esc_html($value);
       }
    }
}
?>

</td>
    <?php
}

?> 
  
                        <td class="action">
                            <?php if ( current_user_can( 'wphr_manage_jobinfo', $employee->id ) ) : ?>
                                <a href="#" class="remove" data-id="<?php echo esc_attr($row->id); ?>"><span class="dashicons dashicons-trash"></span></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr class="alternate">
                    <td colspan="6"><?php echo esc_html__( 'No history found!', 'wp-hr-manager' ); ?></td>
                </tr>
            <?php } ?>
        </tbody>
        <tbody><tr><td><ul><?php //do_action( 'wphr-hr-employee-single-leave-jinformation', $employee ); ?></ul></td></tr></tbody>

        
    </table>
    </div>
</div>
