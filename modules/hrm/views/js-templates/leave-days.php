<# if ( data.days ) { #>
    <div class="table-wrap">
        <table class="list-days">
        <# _.each( data.days, function(day, index) { #>
            <tr>
                <td>{{ day.date }}</td>
                <td><input type="text" value="{{ day.count }}" readonly="readonly" size="1"> <?php _e( 'day', 'wphr' ); ?></td>
            </tr>
        <# }) #>
        </table>

        <div class="total"><?php _e( 'Total: ', 'wphr' ); ?> {{ data.total }}</div>
    </div>
<# } #>
