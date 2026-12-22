<div class="postbox">
    <div class="inside">
        <h3><?php echo esc_html__( 'Export CSV', 'wp-hr-manager' ); ?></h3>

        <form method="post" action="<?php echo esc_attr(admin_url( 'admin.php?page=wphr-tools' )); ?>" id="export_form">

            <table class="form-table">
                <tbody>
                    <tr>
                        <th>
                            <label for="type"><?php echo esc_html__( 'Type', 'wp-hr-manager' ); ?></label>
                        </th>
                        <td>
                            <select name="type" id="type">
                                <?php foreach ( $import_export_types as $key => $value ) { ?>
                                    <option value="<?php echo esc_attr($key); ?>"><?php echo esc_html__( $value, 'wp-hr-manager' ); ?></option>
                                <?php } ?>
                            </select>
                            <p class="description"><?php echo esc_html__( 'Select item type to export.', 'wp-hr-manager' ); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="fields"><?php echo esc_html__( 'Fields', 'wp-hr-manager' ); ?> <span class="required">*</span></label>
                        </th>
                        <td>
                            <label><input type="checkbox" id="selecctall"/> <strong><?php echo esc_html__( 'Select All', 'wp-hr-manager' ); ?></strong></label>
                            <br />
                            <div id="fields"></div>
                            <p class="description"><?php echo esc_html__( 'Only selected field will be on the csv file.', 'wp-hr-manager' ); ?></p>
                        </td>
                    </tr>
                </tbody>
            </table>

            <?php wp_nonce_field( 'wphr-import-export-nonce' ); ?>
            <?php submit_button( __( 'Export', 'wp-hr-manager' ), 'primary', 'wphr_export_csv' ); ?>
        </form>
    </div><!-- .inside -->
</div><!-- .postbox -->
