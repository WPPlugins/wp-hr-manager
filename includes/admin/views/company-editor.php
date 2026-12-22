<div class="wrap wphr wphr-company-single">
    <h2><?php echo esc_html__( 'Company', 'wp-hr-manager' ); ?></h2>

    <?php if ( isset( $_GET['msg'] ) && sanitize_text_field( $_GET['msg'] ) == 'updated' ) { ?>
        <div class="updated">
            <p><?php echo esc_html__( 'Company information has been updated!', 'wp-hr-manager' ); ?></p>
        </div>
    <?php } else if ( isset( $_GET['msg'] ) && sanitize_text_field($_GET['msg']) == 'error' ) { ?>
        <?php
            if ( ! empty( $_GET['error-company'] ) ) {
                $errors[] = esc_html__( 'Company name is required', 'wp-hr-manager' );
            }

            if ( ! empty( $_GET['error-country'] ) ) {
                $errors[] = esc_html__( 'Country is required', 'wp-hr-manager' );
            }

            foreach ( $errors as $error ) {
                printf( '<div class="error"><p>%s</p></div>', esc_html( $error ));
            }
        ?>
    <?php } ?>

    <?php $country = \WPHR\HR_MANAGER\Countries::instance(); ?>

    <form action="" method="post" id="wphr-new-company">
        <div class="wphr-single-container">
            <div class="wphr-area-left">
                <div id="titlediv" style="margin-bottom: 20px;">
                    <div id="titlewrap">
                        <label class="screen-reader-text" id="title-prompt-text" for="title"><?php echo esc_html__( 'Enter company name here', 'wp-hr-manager' ); ?></label>
                        <input type="text" name="name" size="30" value="<?php echo esc_attr( $company->name ); ?>" id="title" autocomplete="off">
                    </div>
                </div>

                <div class="postbox company-postbox">
                    <h3 class="hndle"><span><?php echo esc_html__( 'Company Information', 'wp-hr-manager' ); ?></span></h3>
                    <div class="inside">

                        <table class="form-table">
                            <tr>
                                <td><label for="address_1"><?php echo esc_html__( 'Address Line 1 ', 'wp-hr-manager' ); ?></label></td>
                                <td>
                                    <?php wphr_html_form_input(array(
                                        'name'  => 'address[address_1]',
                                        'value' => $company->address['address_1'],
                                        'class' => 'regular-text'
                                    )); ?>
                                </td>
                            </tr>

                            <tr>
                                <td><label for="address_2"><?php echo esc_html__( 'Address Line 2 ', 'wp-hr-manager' ); ?></label></td>
                                <td>
                                    <?php wphr_html_form_input(array(
                                        'name'  => 'address[address_2]',
                                        'value' => $company->address['address_2'],
                                        'class' => 'regular-text'
                                    )); ?>
                                </td>
                            </tr>

                            <tr>
                                <td><label for="city"><?php echo esc_html__( 'City', 'wp-hr-manager' ); ?></label></td>
                                <td>
                                    <?php wphr_html_form_input(array(
                                        'name'  => 'address[city]',
                                        'value' => $company->address['city'],
                                        'class' => 'regular-text'
                                    )); ?>
                                </td>
                            </tr>

                             <tr>
                                <td><label for="wphr-country"><?php echo esc_html__( 'Country', 'wp-hr-manager' ); ?></label> <span class="required">*</span></td>
                                <td>
                                    <select name="address[country]" id="wphr-country" data-parent="table" class="wphr-country-select select2" required="required">
                                        <?php echo wp_kses_post( $country->country_dropdown( $company->address['country'] ) ); ?>
                                    </select>
                                </td>
                            </tr>

                            <tr>
                                <td><label for="state"><?php echo esc_html__( 'Province / State', 'wp-hr-manager' ); ?></label></td>
                                <td>
                                    <select name="address[state]" id="wphr-state" class="wphr-state-select">
                                        <?php
                                        if ( $company->address['country'] ) {
                                            $states = $country->get_states( $company->address['country'] );
                                            echo wp_kses_post( wphr_html_generate_dropdown( $states, $company->address['state'] ) );
                                        } else {
                                            ?>
                                            <option value="-1"><?php echo esc_html__( '- Select -', 'wp-hr-manager' ); ?></option>
                                        <?php } ?>

                                    </select>
                                </td>
                            </tr>

                            <tr>
                                <td><label for="zip"><?php echo esc_html__( 'Postal / Zip Code', 'wp-hr-manager' ); ?></label></td>
                                <td>
                                    <?php wphr_html_form_input(array(
                                        'name'  => 'address[zip]',
                                        'value' => ( isset( $company->address['zip'] ) ? $company->address['zip'] : '' ),
                                        'class' => 'regular-text'
                                    )); ?>
                                </td>
                            </tr>

                            <tr>
                                <td><label for="phone"><?php echo esc_html__( 'Phone', 'wp-hr-manager' ); ?></label></td>
                                <td>
                                    <?php wphr_html_form_input(array(
                                        'name'  => 'phone',
                                        'value' => $company->phone,
                                        'class' => 'regular-text'
                                    )); ?>
                                </td>
                            </tr>

                            <tr>
                                <td><label for="fax"><?php echo esc_html__( 'Fax', 'wp-hr-manager' ); ?></label></td>
                                <td>
                                    <?php wphr_html_form_input(array(
                                        'name'  => 'fax',
                                        'value' => $company->fax,
                                        'class' => 'regular-text'
                                    )); ?>
                                </td>
                            </tr>

                            <tr>
                                <td><label for="mobile"><?php echo esc_html__( 'Mobile', 'wp-hr-manager' ); ?></label></td>
                                <td>
                                    <?php wphr_html_form_input(array(
                                        'name'  => 'mobile',
                                        'value' => $company->mobile,
                                        'class' => 'regular-text'
                                    )); ?>
                                </td>
                            </tr>

                            <tr>
                                <td><label for="website"><?php echo esc_html__( 'Website', 'wp-hr-manager' ); ?></label></td>
                                <td>
                                    <?php wphr_html_form_input(array(
                                        'name'  => 'website',
                                        'type'  => 'url',
                                        'value' => $company->website,
                                        'class' => 'regular-text'
                                    )); ?>
                                </td>
                            </tr>
                        </table>
						<?php do_action('wphr_company_fields'); ?>
                    </div><!-- .inside -->
                </div><!-- .postbox -->
            </div><!-- .wphr-area-left -->

            <div class="wphr-area-right">
                <div class="postbox company-logo" id="postimagediv">
                    <h3 class="hndle"><span><?php echo esc_html__( 'Company Logo', 'wp-hr-manager' ); ?></span></h3>
                    <div class="inside">

                        <?php echo wp_kses_post( $company->get_logo() ); ?>

                        <?php if ( $company->has_logo() ) { ?>

                            <p class="hide-if-no-js">
                                <input type="hidden" name="company_logo_id" value="<?php echo esc_attr($company->logo); ?>">
                                <a href="#" class="remove-logo"><?php echo esc_html__( 'Remove company logo', 'wp-hr-manager' ); ?></a>
                            </p>

                        <?php } else { ?>

                            <p class="hide-if-no-js">
                                <a href="<?php echo esc_attr(get_upload_iframe_src('image' )); ?>" id="set-company-thumbnail" class="thickbox"><?php echo esc_html__( 'Upload company logo', 'wp-hr-manager' ); ?></a>
                            </p>

                        <?php } ?>
                    </div>
                </div><!-- .postbox -->

                <div class="postbox company-postbox">
                    <h3 class="hndle"><span><?php echo esc_html__( 'Actions', 'wp-hr-manager' ); ?></span></h3>
                    <div class="inside">
                        <div class="submitbox" id="submitbox">
                            <div id="major-publishing-actions">

                                <div id="publishing-action">

                                    <?php wp_nonce_field( 'wphr-new-company' ); ?>
                                    <input type="hidden" name="wphr-action" value="create_new_company">
                                    <input type="hidden" name="company_id" value="<?php echo esc_attr($company->id); ?>">
                                    <input name="save" type="submit" class="button button-primary button-large" id="publish" accesskey="p" value="<?php echo esc_html__( 'Update Company', 'wp-hr-manager' ); ?>">
                                </div>

                                <div class="clear"></div>
                            </div>
                        </div>
                    </div>
                </div><!-- .postbox -->
            </div><!-- .leads-right -->
        </div><!-- .wphr-single-container -->
    </form>
</div>
