<?php

    if ( ! $is_crm_activated && ! $is_hrm_activated ) {
        return;
    }

    $page           = '?page=wphr-tools&tab=import&action=download_sample';
    $nonce          = 'wphr-emport-export-sample-nonce';
    $csv_sample_url = wp_nonce_url( $page, $nonce );

    $users       = [];
    $life_stages = [];
    $groups      = [];

    if ( $is_crm_activated ) {
        $life_stages    = wphr_crm_get_life_stages_dropdown_raw();
        $crm_users      = wphr_crm_get_crm_user();

        foreach ( $crm_users as $user ) {
            $users[ $user->ID ] = $user->display_name . ' &lt;' . $user->user_email . '&gt;';
        }

        $contact_groups = wphr_crm_get_contact_groups( [ 'number' => '-1' ] );

        $groups = ['' => __( '&mdash; Select Group &mdash;', 'wp-hr-manager' )];
        foreach ( $contact_groups as $group ) {
            $groups[ $group->id ] = $group->name;
        }
    }
?>
<div class="postbox">
    <div class="inside">
        <h3><?php echo esc_html__( 'Import CSV', 'wp-hr-manager' ); ?></h3>

        <form method="post" action="<?php echo esc_attr( admin_url( 'admin.php?page=wphr-tools' )); ?>" enctype="multipart/form-data" id="import_form">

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
                            <p class="description"><?php echo esc_html__( 'Select item type to import.', 'wp-hr-manager' ); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="type"><?php echo esc_html__( 'CSV File', 'wp-hr-manager' ); ?> <span class="required">*</span></label>
                        </th>
                        <td>
                            <input type="file" name="csv_file" id="csv_file" />
                            <p class="description"><?php echo esc_html__( 'Upload a csv file.', 'wp-hr-manager' ); ?></p>
                            <p id="download_sample_wrap">
                                <input type="hidden" value="<?php echo esc_attr($csv_sample_url); ?>" />
                            <p class="description"><?php echo esc_html__( 'Select item type to import.', 'wp-hr-manager' ); ?></p>
                                <a href="<?php echo esc_url( $csv_sample_url); ?>&type=employee">Download Sample CSV</a>
                            </p>
                        </td>
                    </tr>
                </tbody>
                <tbody id="crm_contact_lifestage_owner_wrap">
                    <tr>
                        <th>
                            <label for="contact_owner"><?php echo esc_html__( 'Contact Owner', 'wp-hr-manager' ); ?></label>
                        </th>
                        <td>
                            <select name="contact_owner" id="contact_owner">
                                <?php
                                    $current_user = get_current_user_id();
                                    echo wp_kses_post( wphr_html_generate_dropdown( $users, $current_user ));
                                ?>
                            </select>
                            <p class="description"><?php echo esc_html__( 'Contact owner for contact.', 'wp-hr-manager' ); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="life_stage"><?php echo esc_html__( 'Life Stage', 'wp-hr-manager' ); ?></label>
                        </th>
                        <td>
                            <select name="life_stage" id="life_stage">
                                <?php echo wp_kses_post(wphr_html_generate_dropdown( $life_stages )); ?>
                            </select>
                            <p class="description"><?php echo esc_html__( 'Life stage for contact.', 'wp-hr-manager' ); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="contact_group"><?php echo esc_html__( 'Contact Group', 'wp-hr-manager' ); ?></label>
                        </th>
                        <td>
                            <select name="contact_group">
                                <?php echo wp_kses_post(wphr_html_generate_dropdown( $groups )); ?>
                            </select>
                            <p class="description"><?php echo esc_html__( 'Imported contacts will be subscribed in selected group.', 'wp-hr-manager' ); ?></p>
                        </td>
                    </tr>
                </tbody>

                <tbody id="fields_container" style="display: none;">

                </tbody>
            </table>

            <?php wp_nonce_field( 'wphr-import-export-nonce' ); ?>
            <?php submit_button( __( 'Import', 'wp-hr-manager' ), 'primary', 'wphr_import_csv' ); ?>
        </form>
    </div><!-- .inside -->
</div><!-- .postbox -->

<?php if ( $is_crm_activated ) { ?>
    <div class="postbox">
        <div class="inside">
            <h3><?php echo esc_html__( 'Import Users into CRM', 'wp-hr-manager' ); ?></h3>

            <form method="post" action="<?php echo esc_attr(admin_url( 'admin.php?page=wphr-tools' )); ?>" enctype="multipart/form-data" id="users_import_form">

                <?php
                    global $wp_roles;
                    delete_option( 'wphr_users_to_contacts_import_attempt' );
                    delete_option( 'wphr_users_to_contacts_import_exists' );

                    $roles        = $wp_roles->get_names();
                    $default_role = get_option( 'default_role', '' );
                ?>
                <table class="form-table">
                    <tbody>
                        <tr>
                            <th>
                                <label for="user_role"><?php echo esc_html__( 'User Role', 'wp-hr-manager' ); ?></label>
                            </th>
                            <td>
                                <select name="user_role" class="wphr-select2" id="user_role" multiple="true">
                                    <?php echo wp_kses_post(wphr_html_generate_dropdown( $roles, $default_role )); ?>
                                </select>
                                <p class="description"><?php echo esc_html__( 'Selected user role are considered to import.', 'wp-hr-manager' ); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="contact_owner"><?php echo esc_html__( 'Contact Owner', 'wp-hr-manager' ); ?></label>
                            </th>
                            <td>
                                <select name="contact_owner" id="contact_owner">
                                    <?php
                                        $current_user = get_current_user_id();
                                        echo wp_kses_post(wphr_html_generate_dropdown( $users, $current_user ));
                                    ?>
                                </select>
                                <p class="description"><?php echo esc_html__( 'Contact owner for contact.', 'wp-hr-manager' ); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="life_stage"><?php echo esc_html__( 'Life Stage', 'wp-hr-manager' ); ?></label>
                            </th>
                            <td>
                                <select name="life_stage" id="life_stage">
                                    <?php echo wp_kses_post(wphr_html_generate_dropdown( $life_stages )); ?>
                                </select>
                                <p class="description"><?php echo esc_html__( 'Life stage for contact.', 'wp-hr-manager' ); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <label for="contact_group"><?php echo esc_html__( 'Contact Group', 'wp-hr-manager' ); ?></label>
                            </th>
                            <td>
                                <select name="contact_group">
                                    <?php echo wp_kses_post(wphr_html_generate_dropdown( $groups )); ?>
                                </select>
                                <p class="description"><?php echo esc_html__( 'Imported contacts will be subscribed in selected group.', 'wp-hr-manager' ); ?></p>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <br />
                <div id="import-status-indicator" class="wphr-progress-status-indicator" style="display: none;">
                    <div class="status">
                        <span id="progress-total">100%</span>
                    </div>
                    <div class="progress">
                        <progress id="progressbar-total" max="100" value="0"></progress>
                    </div>
                    <div class="status">
                        <span id="completed-total"></span>
                        <span id="failed-total"></span>
                    </div>
                </div>

                <?php wp_nonce_field( 'wphr-import-export-nonce' ); ?>
                <?php submit_button( __( 'Import', 'wp-hr-manager' ), 'primary', 'wphr_import_users' ); ?>
            </form>
        </div><!-- .inside -->
    </div><!-- .postbox -->
<?php
    }
?>
