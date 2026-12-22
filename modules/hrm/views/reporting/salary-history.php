<?php
global $wpdb;

$all_user_id = $wpdb->get_col( "SELECT user_id FROM {$wpdb->prefix}wphr_hr_employees" );
$date_format = get_option( 'date_format' );
?>
<div class="wrap">
    <h1><?php echo esc_html__( 'Salary History', 'wp-hr-manager' ); ?></h1>

    <table class="widefat striped" style="margin-top: 20px;">
        <thead>
            <tr>
                <th><?php echo esc_html__( 'Employee', 'wp-hr-manager' ); ?></th>
                <th><?php echo esc_html__( 'Date', 'wp-hr-manager' ); ?></th>
                <th><?php echo esc_html__( 'Pay Rate', 'wp-hr-manager' ); ?></th>
                <th><?php echo esc_html__( 'Pay type', 'wp-hr-manager' ); ?></th>
                <th><?php echo esc_html__( 'Employee ID', 'wp-hr-manager' ); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ( $all_user_id ) {
                foreach ( $all_user_id as $user_id ) {

                    $employee      = new \WPHR\HR_MANAGER\HRM\Employee( intval( $user_id ) );
                    $compensations = $employee->get_history( 'compensation' );

                    if ( $compensations ) {

                        $line = 0;

                        foreach ( $compensations as $compensation ) {

                            $employee_url = '<a href="'. admin_url( 'admin.php?page=wphr-hr-employee&action=view&id=' . $employee->id ) . '">' . $employee->display_name . '</a>';
                            echo '<tr>';
                            echo '<td>' . ( 0 == $line ? wp_kses_post( $employee_url ) : '' ) . '</td>';
                            echo '<td>' . esc_html(date( $date_format, strtotime( esc_attr( $compensation->date ) ) )) . '</td>';
                            echo '<td>' . esc_attr( $compensation->type ) . '</td>';
                            echo '<td>' . esc_attr( $compensation->category ) . '</td>';
                            echo '<td>' . esc_attr( $employee->id ) . '</td>';
                            echo '</tr>';

                            $line++;
                        }
                    }
                }
            } else {
                echo '<tr><td colspan="5">' . esc_html__( 'No employee found!', 'wp-hr-manager' ) . '</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>



