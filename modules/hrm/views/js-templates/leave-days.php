<?php
    $time_slot = get_office_timing();
?>
<# if ( data.days ) { #>
    <div class="table-wrap">
        <table class="list-days">
		<# if ( data.leave_count == 0 ) { #>
            <tr>
                <td></td>
                <td><input type="checkbox" value="" class="hourly_leave_handler"> <?php echo esc_html__( 'Hourly Leave', 'wp-hr-manager' ); ?></td>
            </tr>
		<# } #>	
        <# _.each( data.days, function(day, index) { #>
            <tr>
                <td>{{ day.date }}</td> 
                <td><input type="text" value="{{ day.count }}" readonly="readonly" size="1"> <?php echo esc_html__( 'day', 'wp-hr-manager' ); ?>
                <# if ( day.count == 1 ) { #>
                    
                    <div class="time-slot" style="display: none;">
                        <div>
                            <?php wphr_html_form_input( array(
                                'label'    => __( 'From', 'wp-hr-manager' ),
                                'name'     => "day_wise_from_times[ {{ day.date }} ]",
                                'id'       => 'from-time',
                                'value'    => '',
                                'class'    => 'time-slot',
                                'type'     => 'select',
                                'options'  => array( '' => __( '- Select -', 'wp-hr-manager' ) ) + $time_slot
                            ) ); ?>
                        </div>
                        <div>
                            <?php wphr_html_form_input( array(
                                'label'    => __( 'To', 'wp-hr-manager' ),
                                'name'     => "day_wise_to_times[ {{ day.date }} ]",
                                'id'       => 'to-time',
                                'value'    => '',
                                'class'    => 'time-slot',
                                'type'     => 'select',
                                'options'  => array( '' => __( '- Select -', 'wp-hr-manager' ) ) + $time_slot
                            ) ); ?>
                        </div>
                    </div>
                <# } #>
                </td>
            </tr>
        <# }) #>
        </table>

        <div class="total"><?php echo esc_html__( 'Total: ', 'wp-hr-manager' ); ?> {{ data.total }}</div>
    </div>
<# } #>