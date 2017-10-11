<h3><?php _e( 'Balances', 'wphr' ) ?></h3>

<?php
$policies         = wphr_hr_leave_get_policies();
$entitlements     = wphr_hr_leave_get_entitlements( array( 'employee_id' => $employee->id ) );
$entitlements_pol = wp_list_pluck( $entitlements, 'policy_id' );
$balance          = wphr_hr_leave_get_balance( $employee->id );

if ( $policies ) {
    ?>

    <table class="widefat">
        <thead>
            <tr>
                <th><?php _e( 'Leave', 'wphr' ) ?></th>
                <th><?php _e( 'Current', 'wphr' ) ?></th>
                <th><?php _e( 'Scheduled', 'wphr' ) ?></th>
                <th><?php _e( 'Available', 'wphr' ) ?></th>
                <th><?php _e( 'Period', 'wphr' ) ?></th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($policies as $num => $policy) {

                $key       = array_search( $policy->id, $entitlements_pol );
                $en        = false;
                $name      = esc_html( $policy->name );
                $current   = 0;
                $scheduled = 0;
                $available = $policy->value;


                if ( array_key_exists( $policy->id, $balance ) ) {
                    $current   = $balance[ $policy->id ]['entitlement'];
                    $scheduled = $balance[ $policy->id ]['scheduled'];
                    $available = $balance[ $policy->id ]['entitlement'] - $balance[ $policy->id ]['total'];
                }

                if ( false !== $key ) {
                    $en = $entitlements[ $key ];
                }
                ?>

            <tr class="<?php echo $num % 2 == 0 ? 'alternate' : 'odd'; ?>">
                <td><?php echo esc_html( $policy->name ); ?></td>
                <td><?php echo $en ? sprintf( __( '%d days', 'wphr' ), number_format_i18n( $en->days ) ) : '-'; ?></td>
                <td><?php echo $scheduled ? sprintf( __( '%d days', 'wphr' ), number_format_i18n( $scheduled ) ) : '-'; ?></td>
                <td>
                    <?php
                    if ( $available < 0 ) {
                        printf( '<span class="red">%d %s</span>', number_format_i18n( $available ), __( 'days', 'wphr' ) );
                    } elseif ( $available > 0 ) {
                        printf( '<span class="green">%d %s</span>', number_format_i18n( $available ), __( 'days', 'wphr' ) );
                    } else {
                        echo '-';
                    }
                    ?>
                </td>
                <td>
                    <?php
                    if ( $en ) {
                        printf( '%s - %s', wphr_format_date( $en->from_date ), wphr_format_date( $en->to_date ) );
                    } else {
                        _e( 'No Policy', 'wphr' );
                    } ?>
                </td>
            </tr>

            <?php } ?>
        </tbody>

    </table>

<?php } ?>

<h3><?php _e( 'History', 'wphr' ) ?></h3>

<?php
$cur_year   = date( 'Y' );
$requests   = wphr_hr_get_leave_requests( array(
    'year'    => $cur_year,
    'user_id' => $employee->id,
    'status'  => 1,
    'orderby' => 'req.start_date',
    'number'  => -1
) );
?>

<form action="#" id="wphr-hr-empl-leave-history">
    <?php wphr_html_form_input( array(
        'name'     => 'leave_policy',
        'type'     => 'select',
        'options'  => array( 'all' => __( 'All Policy', 'wphr' ) ) + wphr_hr_leave_get_policies_dropdown_raw()
    ) ); ?>

    <select name="year" id="year">
        <?php for ( $i = $cur_year; $i > $cur_year - 5; $i-- ) { ?>
            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
        <?php } ?>
    </select>

    <input type="hidden" name="employee_id" value="<?php echo esc_attr( $employee->id ); ?>">

    <?php wp_nonce_field( 'wphr-hr-empl-leave-history' ); ?>
    <?php submit_button( __( 'Filter', 'wphr' ), 'secondary', 'submit', false ); ?>
</form>
<div class="inside">
<table class="widefat" id="wphr-hr-empl-leave-history">
    <thead>
        <tr>
            <th><?php _e( 'Date', 'wphr' ) ?></th>
            <th><?php _e( 'Policy', 'wphr' ) ?></th>
            <th><?php _e( 'Description', 'wphr' ) ?></th>
            <th><?php _e( 'Days', 'wphr' ) ?></th>
        </tr>
    </thead>

    <tbody>
        <?php include dirname( __FILE__ ) . '/tab-leave-history.php'; ?>
    </tbody>
</table>
</div>