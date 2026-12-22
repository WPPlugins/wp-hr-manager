<?php do_action( 'wphr-hr-employee-single-top', $employee ); ?>

<div class="postbox leads-actions">
    <div class="handlediv" title="<?php echo esc_html__( 'Click to toggle', 'wp-hr-manager' ); ?>"><br></div>
    <h3 class="hndle"><span><?php echo esc_html__( 'Basic Info', 'wp-hr-manager' ); ?></span></h3>
    <div class="inside">
        <ul class="wphr-list two-col separated">
            <li><?php wphr_print_key_value( __( 'First Name', 'wp-hr-manager' ), $employee->first_name ); ?></li>
            <li><?php wphr_print_key_value( __( 'Last Name', 'wp-hr-manager' ), $employee->last_name ); ?></li>
            <li><?php wphr_print_key_value( __( 'Employee ID', 'wp-hr-manager' ), $employee->employee_id ); ?></li>
            <li><?php wphr_print_key_value( __( 'Email', 'wp-hr-manager' ), wphr_get_clickable( 'email', $employee->user_email ) ); ?></li>

            <?php do_action( 'wphr-hr-employee-single-basic', $employee ); ?>
        </ul>
    </div>
</div><!-- .postbox -->
<?php if ( current_user_can( 'wphr_edit_employee' ) || get_current_user_id() == $employee->id ) : ?>

    <div class="postbox leads-actions">
        <div class="handlediv" title="<?php echo esc_html__( 'Click to toggle', 'wp-hr-manager' ); ?>"><br></div>
        <h3 class="hndle"><span><?php echo esc_html__( 'Work', 'wp-hr-manager' ); ?></span></h3>
        <div class="inside">
            <ul class="wphr-list two-col separated">
                <li><?php wphr_print_key_value( __( 'Department', 'wp-hr-manager' ), $employee->get_department_title() ); ?></li>
                <li><?php wphr_print_key_value( __( 'Title', 'wp-hr-manager' ), $employee->get_job_title() ); ?></li>
                <li><?php wphr_print_key_value( __( 'Detailed Title', 'wp-hr-manager' ), $employee->get_job_title_detail() ); ?></li>

                <?php
                $reporting_to = $employee->get_reporting_to();
                $reporting_to = $reporting_to ? $reporting_to->get_link() : '-';
                ?>
                <li><?php wphr_print_key_value( __( 'Reporting To', 'wp-hr-manager' ), $reporting_to ); ?></li>
                <li><?php wphr_print_key_value( __( 'Date of Hire', 'wp-hr-manager' ), $employee->get_joined_date() ); ?></li>
                <li><?php wphr_print_key_value( __( 'Source of Hire', 'wp-hr-manager' ), $employee->get_hiring_source() ); ?></li>
                <li><?php wphr_print_key_value( __( 'Employee Status', 'wp-hr-manager' ), $employee->get_status() ); ?></li>
                <li><?php wphr_print_key_value( __( 'Work Phone', 'wp-hr-manager' ), wphr_get_clickable( 'phone', $employee->get_phone( 'work' ) ) ); ?></li>
                <li><?php wphr_print_key_value( __( 'Employee Type', 'wp-hr-manager' ), $employee->get_type() ); ?></li>

                <?php do_action( 'wphr-hr-employee-single-work', $employee ); ?>
            </ul>
        </div>
    </div><!-- .postbox -->

    <div class="postbox leads-actions">
        <div class="handlediv" title="<?php echo esc_html__( 'Click to toggle', 'wp-hr-manager' ); ?>"><br></div>
        <h3 class="hndle"><span><?php echo esc_html__( 'Personal Details', 'wp-hr-manager' ); ?></span></h3>
        <div class="inside">
            <ul class="wphr-list two-col separated">
                <li><?php wphr_print_key_value( __( 'Address 1', 'wp-hr-manager' ), $employee->get_street_1() ); ?></li>
                <li><?php wphr_print_key_value( __( 'Address 2', 'wp-hr-manager' ), $employee->get_street_2() ); ?></li>
                <li><?php wphr_print_key_value( __( 'City', 'wp-hr-manager' ), $employee->get_city() ); ?></li>
                <li><?php wphr_print_key_value( __( 'Country', 'wp-hr-manager' ), $employee->get_country() ); ?></li>
                <li><?php wphr_print_key_value( __( 'State', 'wp-hr-manager' ), $employee->get_state() ); ?></li>
                <li><?php wphr_print_key_value( __( 'Postal Code', 'wp-hr-manager' ), $employee->get_postal_code() ); ?></li>

                <li><?php wphr_print_key_value( __( 'Mobile', 'wp-hr-manager' ), wphr_get_clickable( 'phone', $employee->get_phone( 'mobile' ) ) ); ?></li>
                <li><?php wphr_print_key_value( __( 'Other Email', 'wp-hr-manager' ), wphr_get_clickable( 'email', $employee->other_email ) ); ?></li>
                <li><?php wphr_print_key_value( __( 'Date of Birth', 'wp-hr-manager' ), $employee->get_birthday() ); ?></li>
                <li><?php wphr_print_key_value( __( 'Gender', 'wp-hr-manager' ), $employee->get_gender() ); ?></li>
                <li><?php wphr_print_key_value( __( 'Nationality', 'wp-hr-manager' ), $employee->get_nationality() ); ?></li>
                <li><?php wphr_print_key_value( __( 'Marital Status', 'wp-hr-manager' ), $employee->get_marital_status() ); ?></li>
                <li><?php wphr_print_key_value( __( 'Driving License', 'wp-hr-manager' ), $employee->driving_license ); ?></li>
                <li><?php wphr_print_key_value( __( 'Hobbies', 'wp-hr-manager' ), $employee->hobbies ); ?></li>

                <?php do_action( 'wphr-hr-employee-single-personal', $employee ); ?>
            </ul>
        </div>
    </div><!-- .postbox -->

    <?php do_action( 'wphr-hr-employee-single-after-personal', $employee ); ?>

    <div class="postbox leads-actions wphr-work-experience-wrap">
        <div class="handlediv" title="<?php echo esc_html__( 'Click to toggle', 'wp-hr-manager' ); ?>"><br></div>
        <h3 class="hndle"><span><?php echo esc_html__( 'Work Experience', 'wp-hr-manager' ); ?></span></h3>
        <div class="inside">

            <?php
            $experiences = $employee->get_experiences();

            if ( ! $experiences->isEmpty() ) {
                ?>
                <table class="widefat" style="margin-bottom: 15px;">
                    <thead>
                        <tr>
                            <th><?php echo esc_html__( 'Previous Company', 'wp-hr-manager' ); ?></th>
                            <th><?php echo esc_html__( 'Role', 'wp-hr-manager' ); ?></th>
                            <th><?php echo esc_html__( 'From', 'wp-hr-manager' ); ?></th>
                            <th><?php echo esc_html__( 'To', 'wp-hr-manager' ); ?></th>
                            <th><?php echo esc_html__( 'Job Description', 'wp-hr-manager' ); ?></th>
                            <th width="10%">&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($experiences as $key => $experience) { ?>
                            <?php
                                $experience->from = wphr_format_date( $experience->from );
                                $experience->to = wphr_format_date( $experience->to );
                            ?>
                            <tr class="<?php echo $key % 2 == 0 ? 'alternate' : 'odd'; ?>">
                                <td><?php echo esc_html( $experience->company_name ); ?></td>
                                <td><?php echo esc_html( $experience->job_title ); ?></td>
                                <td><?php echo esc_html($experience->from); ?></td>
                                <td><?php echo esc_html($experience->to); ?></td>
                                <td><?php echo esc_html( $experience->description ); ?></td>
                                <td width="10%">
                                    <?php if ( current_user_can( 'wphr_edit_employee', $employee->id ) ) : ?>
                                        <div class="row-actions wphr-hide-print">
                                            <a href="#" class="work-experience-edit" data-template="wphr-employment-work-experience" data-title="<?php esc_attr_e( 'Work Experience', 'wp-hr-manager' ); ?>" data-data='<?php echo json_encode( $experience ); ?>' data-button="<?php esc_attr_e( 'Update Experience', 'wp-hr-manager' ); ?>"><span class="dashicons dashicons-edit"></span></a>
                                            <a href="#" class="work-experience-delete" data-employee_id="<?php echo esc_html($employee->id); ?>" data-id="<?php echo esc_html($experience->id); ?>" data-action="wphr-hr-emp-delete-exp"><span class="dashicons dashicons-trash"></span></a>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php } ?>
                    </tbody>
                </table>
            <?php } else { ?>

                <?php echo esc_html__( 'No work experiences found.', 'wp-hr-manager' ); ?>

            <?php } ?>
        </div>
            <?php if ( current_user_can( 'wphr_edit_employee', $employee->id ) ) : ?>
                <a class="button button-secondary wphr-hide-print" id="wphr-empl-add-exp" href="#" data-data='<?php echo json_encode( [ 'employee_id' => $employee->id ] ); ?>' data-button="<?php esc_attr_e( 'Create Experience', 'wp-hr-manager' ); ?>"  data-template="wphr-employment-work-experience" data-title="<?php esc_attr_e( 'Work Experience', 'wp-hr-manager' ); ?>"><?php echo esc_html__( '+ Add Experience', 'wp-hr-manager' ); ?></a>
            <?php endif; ?>
    </div><!-- .postbox -->

    <div class="postbox leads-actions">
        <div class="handlediv" title="<?php echo esc_html__( 'Click to toggle', 'wp-hr-manager' ); ?>"><br></div>
        <h3 class="hndle"><span><?php echo esc_html__( 'Education', 'wp-hr-manager' ); ?></span></h3>
        <div class="inside">
            <?php
            $educations = $employee->get_educations();

            if ( ! $educations->isEmpty() ) {
                ?>
                <table class="widefat" style="margin-bottom: 15px;">
                    <thead>
                        <tr>
                            <th><?php echo esc_html__( 'School Name', 'wp-hr-manager' ); ?></th>
                            <th><?php echo esc_html__( 'Degree', 'wp-hr-manager' ); ?></th>
                            <th><?php echo esc_html__( 'Field(s) of Study', 'wp-hr-manager' ); ?></th>
                            <th><?php echo esc_html__( 'Year of Completion', 'wp-hr-manager' ); ?></th>
                            <th><?php echo esc_html__( 'Additional Notes', 'wp-hr-manager' ); ?></th>
                            <th><?php echo esc_html__( 'Interests', 'wp-hr-manager' ); ?></th>
                            <th>&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($educations as $key => $education) { ?>

                            <tr class="<?php echo $key % 2 == 0 ? 'alternate' : 'odd'; ?>">
                                <td><?php echo esc_html( $education->school ); ?></td>
                                <td><?php echo esc_html( $education->degree ); ?></td>
                                <td><?php echo esc_html( $education->field ); ?></td>
                                <td><?php echo esc_html($education->finished); ?></td>
                                <td><?php echo $education->notes ? esc_html( $education->notes ) : '-'; ?></td>
                                <td><?php echo $education->interest ? esc_html( $education->interest ) : '-'; ?></td>
                                <td width="10%">
                                    <?php if ( current_user_can( 'wphr_edit_employee', $employee->id ) ) : ?>
                                        <div class="row-actions wphr-hide-print">
                                            <a href="#" class="education-edit" data-template="wphr-employment-education" data-title="<?php esc_attr_e( 'Education', 'wp-hr-manager' ); ?>" data-data='<?php echo json_encode( $education ); ?>' data-button="<?php esc_attr_e( 'Update Info', 'wp-hr-manager' ); ?>"><span class="dashicons dashicons-edit"></span></a>
                                            <a href="#" class="education-delete" data-employee_id="<?php echo esc_html($employee->id); ?>" data-id="<?php echo esc_html($education->id); ?>" data-action="wphr-hr-emp-delete-education"><span class="dashicons dashicons-trash"></span></a>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php } ?>
                    </tbody>
                </table>
            <?php } else { ?>

                <?php echo esc_html__( 'No education information found.', 'wp-hr-manager' ); ?>

            <?php } ?>

        </div>
            <?php if ( current_user_can( 'wphr_edit_employee', $employee->id ) ) : ?>
                <a class="button button-secondary wphr-hide-print" id="wphr-empl-add-education" href="#" data-data='<?php echo json_encode( array( 'employee_id' => $employee->id ) ); ?>'  data-template="wphr-employment-education" data-title="<?php esc_attr_e( 'Education', 'wp-hr-manager' ); ?>" data-button="<?php esc_attr_e( 'Add Education', 'wp-hr-manager' ); ?>"><?php echo esc_html__( '+ Add Education', 'wp-hr-manager' ); ?></a>
            <?php endif; ?>
    </div><!-- .postbox -->

    <div class="postbox leads-actions">
        <div class="handlediv" title="<?php echo esc_html__( 'Click to toggle', 'wp-hr-manager' ); ?>"><br></div>
        <h3 class="hndle"><span><?php echo esc_html__( 'Dependents', 'wp-hr-manager' ); ?></span></h3>
        <div class="inside">

            <?php
            $dependents = $employee->get_dependents();

            if ( ! $dependents->isEmpty() ) {
                ?>
                <table class="widefat" style="margin-bottom: 15px;">
                    <thead>
                        <tr>
                            <th><?php echo esc_html__( 'Name', 'wp-hr-manager' ); ?></th>
                            <th><?php echo esc_html__( 'Relationship', 'wp-hr-manager' ); ?></th>
                            <th><?php echo esc_html__( 'Date of Birth', 'wp-hr-manager' ); ?></th>
                            <th>&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dependents as $key => $dependent) { ?>
                            <?php //$dependent->dob = wphr_format_date( $dependent->dob ); ?>
                            <tr class="<?php echo $key % 2 == 0 ? 'alternate' : 'odd'; ?>">
                                <td><?php echo esc_html( $dependent->name ); ?></td>
                                <td><?php echo esc_html( $dependent->relation ); ?></td>
                                <td><?php echo esc_html($dependent->dob); ?></td>
                                <td width="10%">
                                    <?php if ( current_user_can( 'wphr_edit_employee', $employee->id ) ) : ?>
                                        <div class="row-actions wphr-hide-print">
                                            <a href="#" class="dependent-edit" data-template="wphr-employment-dependent" data-title="<?php esc_attr_e( 'Dependents', 'wp-hr-manager' ); ?>" data-data='<?php echo json_encode( $dependent ); ?>' data-button="<?php esc_attr_e( 'Update Dependent', 'wp-hr-manager' ); ?>"><span class="dashicons dashicons-edit"></span></a>
                                            <a href="#" class="dependent-delete" data-employee_id="<?php echo esc_html($employee->id); ?>" data-id="<?php echo esc_html($dependent->id); ?>" data-action="wphr-hr-emp-delete-dependent"><span class="dashicons dashicons-trash"></span></a>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php } ?>
                    </tbody>
                </table>
            <?php } else { ?>

                <?php echo esc_html__( 'No dependent information found.', 'wp-hr-manager' ); ?>

            <?php } ?>

        </div>
            <?php if ( current_user_can( 'wphr_edit_employee', $employee->id ) ) : ?>
                <a class="button button-secondary wphr-hide-print" id="wphr-empl-add-dependent" href="#" data-data='<?php echo json_encode( array( 'employee_id' => $employee->id ) ); ?>'  data-template="wphr-employment-dependent" data-title="<?php esc_attr_e( 'Dependent', 'wp-hr-manager' ); ?>" data-button="<?php esc_attr_e( 'Add Dependent', 'wp-hr-manager' ); ?>"><?php echo esc_html__( '+ Add Dependents', 'wp-hr-manager' ); ?></a>
            <?php endif; ?>
    </div><!-- .postbox -->

    <?php if ( $employee->get_status() == 'Terminated' ): ?>

        <div class="postbox leads-actions">
            <div class="handlediv" title="<?php echo esc_html__( 'Click to toggle', 'wp-hr-manager' ); ?>"><br></div>
            <h3 class="hndle"><span><?php echo esc_html__( 'Termination', 'wp-hr-manager' ); ?></span></h3>
            <div class="inside">

                <?php $termination_data = get_user_meta( $employee->id, '_wphr_hr_termination', true ); ?>

                <p><?php echo esc_html__( 'Termination Date', 'wp-hr-manager' ); ?> : <?php echo isset( $termination_data['terminate_date'] ) ? esc_html(wphr_format_date( $termination_data['terminate_date'] )) : ''; ?></p>
                <p><?php echo esc_html__( 'Termination Type', 'wp-hr-manager' ); ?> : <?php echo isset( $termination_data['termination_type'] ) ? esc_html(wphr_hr_get_terminate_type( $termination_data['termination_type'] )) : ''; ?></p>
                <p><?php echo esc_html__( 'Termination Reason', 'wp-hr-manager' ); ?> : <?php echo isset( $termination_data['termination_reason'] ) ? esc_html(wphr_hr_get_terminate_reason( $termination_data['termination_reason'] )) : ''; ?></p>
                <p><?php echo esc_html__( 'Eligible for Hire', 'wp-hr-manager' ); ?> : <?php echo isset( $termination_data['eligible_for_rehire'] ) ? esc_html(wphr_hr_get_terminate_rehire_options( $termination_data['eligible_for_rehire'] )) : ''; ?></p>

                <?php if ( current_user_can( 'wphr_edit_employee', $employee->id ) ) : ?>
                    <a class="button button-secondary wphr-hide-print" id="wphr-employee-terminate" href="#" data-id="<?php echo esc_attr($employee->id); ?>" data-template="wphr-employment-terminate" data-data='<?php echo esc_attr(json_encode( $termination_data )); ?>' data-title="<?php esc_attr_e( 'Update Termination', 'wp-hr-manager' ); ?>" data-button="<?php esc_attr_e( 'Change Termination', 'wp-hr-manager' ); ?>"><?php echo esc_html__( 'Change Termination', 'wp-hr-manager' ); ?></a>
                <?php endif; ?>
            </div>
        </div><!-- .postbox -->

    <?php endif; ?>

<?php endif; ?>

<?php do_action( 'wphr-hr-employee-single-bottom', $employee ); ?>
