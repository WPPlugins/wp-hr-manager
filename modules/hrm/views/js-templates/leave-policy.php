<div class="policy-form-wrap">

    <div class="row">
        <?php wphr_html_form_input( array(
            'label'    => __( 'Policy Name', 'wp-hr-manager' ),
            'name'     => 'name',
            'value'    => '{{ data.name }}',
            'required' => true,
        ) ); ?>
    </div>

    <div class="row">
        <?php wphr_html_form_input( array(
            'label'    => __( 'Description', 'wp-hr-manager' ),
            'type'     => 'textarea',
            'name'     => 'description',
            'value'    => '{{ data.description }}',
            'placeholder' => __( '(optional)', 'wp-hr-manager' ),
        ) ); ?>
    </div>

    <div class="row">
        <?php wphr_html_form_input( array(
            'label'    => __( 'Days', 'wp-hr-manager' ),
            'name'     => 'days',
            'value'    => '{{ data.value }}',
            'required' => true,
            'help'     => __( 'Days in a calendar year.', 'wp-hr-manager' ),
            'placeholder'     => 20
        ) ); ?>
    </div>

    <div class="row">
        <?php wphr_html_form_input( array(
            'label'    => __( 'Calendar Color', 'wp-hr-manager' ),
            'name'     => 'color',
            'value'    => '{{ data.color }}',
            'required' => true,
            'class'    => 'wphr-color-picker'
        ) ); ?>
    </div>

   <div class="row" data-selected="{{ data.department }}">
        <?php wphr_html_form_input( array(
            'label'       => __( 'Department', 'wp-hr-manager' ),
            'name'        => 'department',
            'value'       => '{{ data.department }}',
            'class'       => 'wphr-hrm-select2-add-more wphr-hr-dept-drop-down',
            'custom_attr' => array( 'data-id' => 'wphr-new-dept' ),
            'type'        => 'select',
            'options'     => wphr_hr_get_departments_dropdown_raw( __( 'All Department', 'wp-hr-manager' ) )
        ) ); ?>
    </div>

    <div class="row" data-selected="{{ data.designation }}">
        <?php wphr_html_form_input( array(
            'label'       => __( 'Role', 'wp-hr-manager' ),
            'name'        => 'designation',
            'value'       => '{{ data.designation }}',
            'class'       => 'wphr-hrm-select2-add-more wphr-hr-desi-drop-down',
            'custom_attr' => array( 'data-id' => 'wphr-new-designation' ),
            'type'        => 'select',
            'options'     => wphr_hr_get_designation_dropdown_raw( __( 'All Roles', 'wp-hr-manager' ) )
        ) ); ?>
    </div>

    <div class="row" data-selected="{{ data.location }}">
        <?php wphr_html_form_input( array(
            'label'   => __( 'Location', 'wp-hr-manager' ),
            'name'    => 'location',
            'value'   => '{{ data.location }}',
            'type'    => 'select',
            'options' => array('-1' => __( 'All Location', 'wp-hr-manager' ) ) + wphr_company_get_location_dropdown_raw()
        ) ); ?>
    </div>

    <div class="row" data-selected="{{ data.gender }}">
        <?php wphr_html_form_input( array(
            'label'       => __( 'Gender', 'wp-hr-manager' ),
            'name'        => 'gender',
            'value'       => '{{ data.gender }}',
            'type'        => 'select',
            'options' => wphr_hr_get_genders( __( 'All', 'wp-hr-manager' ) )
        ) ); ?>
    </div>

    <div class="row" data-selected="{{ data.marital }}">
        <?php wphr_html_form_input( array(
            'label'   => __( 'Marital Status', 'wp-hr-manager' ),
            'name'    => 'maritial',
            'value'   => '{{ data.marital }}',
            'class'   => 'wphr-hrm-select2-add-more wphr-hr-desi-drop-down',
            'type'    => 'select',
            'options' => wphr_hr_get_marital_statuses( __( 'All', 'wp-hr-manager' ) )
        ) ); ?>
    </div>

    <# if ( data.id ) { #>
        <div class="row">
            <?php wphr_html_form_input( array(
                'label'    => __( 'Effective Date', 'wp-hr-manager' ),
                'name'     => 'effective_date',
                'value'    => '{{ data.effective_date }}',
                'class'    => 'wphr-leave-date-field',
                'help'    => __( 'If this policy is for a future leave period, you may still want to set this date from now, so you can add leave requests to the policy immediately.  If you set a future date, you won’t be able to add requests until that time.', 'wp-hr-manager' )
            ) ); ?>
        </div>
    <# } else { #>
        <div class="row">
            <?php
                $financial_year_dates = wphr_get_financial_year_dates();
            ?>
            <?php wphr_html_form_input( array(
                'label'    => __( 'Effective Date', 'wp-hr-manager' ),
                'name'     => 'effective_date',
                'value'    => wphr_format_date( date( 'Y-m-d', strtotime( $financial_year_dates['start'] ) ) ),
                'class'    => 'wphr-leave-date-field',
                'help'    => __( 'If this policy is for a future leave period, you may still want to set this date from now, so you can add leave requests to the policy immediately.  If you set a future date, you won’t be able to add requests until that time.', 'wp-hr-manager' )
            ) ); ?>
        </div>
    <# } #>

    <div class="row" data-selected="{{ data.activate }}">
        <?php wphr_html_form_input( array(
            'label'   => __( 'Activate', 'wp-hr-manager' ),
            'name'    => 'rateTransitions',
            'value'   => '{{ data.activate }}',
            'class'   => 'wphr-hrm-select2-add-more wphr-hr-desi-drop-down wphr-hr-leave-period',
            'type'    => 'select',
            'help'    => __( '', 'wp-hr-manager' ),
            'options' => array( '1' => __( 'Immediately apply after hiring', 'wp-hr-manager' ), '2' => __( 'Apply after X days from hiring', 'wp-hr-manager' ), '3' => __( 'Manually', 'wp-hr-manager' ) )
        ) ); ?>
    </div>

    <div class="row showifschedule wphr-hide">
        <?php wphr_html_form_input( array(
            'label'    => __( 'How many days', 'wp-hr-manager' ),
            'name'     => 'no_of_days',
            'value'    => '{{ data.execute_day }}',
            'help'     => __( 'No of days from hire', 'wp-hr-manager' ),
            'placeholder' => 60
        ) ); ?>
    </div>
    <# if ( ! data.id ) { #>
        <div class="row hide-if-manual">
            <?php wphr_html_form_input( array(
                'label'    => '&nbsp;',
                'name'     => 'apply',
                'type'     => 'checkbox',
                'help'     => __( 'Apply for existing users', 'wp-hr-manager' ),
                'value'    => 'on'
            ) ); ?>
        </div>
    <# } #>

    <?php wp_nonce_field( 'wphr-leave-policy' ); ?>
    <input type="hidden" name="action" value="wphr-hr-leave-policy-create">
    <input type="hidden" name="policy-id" value="{{ data.id }}">
</div>
