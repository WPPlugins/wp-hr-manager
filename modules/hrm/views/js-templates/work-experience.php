<div class="work-exp-form-wrap">

    <div class="row">
        <?php wphr_html_form_input( array(
            'label'    => __( 'Previous Company', 'wp-hr-manager' ),
            'name'     => 'company_name',
            'value'    => '{{ data.company_name }}',
            'required' => true,
            'placeholder' => __( 'ABC Corporation', 'wp-hr-manager' )
        ) ); ?>
    </div>

    <div class="row">
        <?php wphr_html_form_input( array(
            'label'       => __( 'Role', 'wp-hr-manager' ),
            'name'        => 'job_title',
            'value'       => '{{ data.job_title }}',
            'required'    => true,
            'placeholder' => __( 'Project Manager', 'wp-hr-manager' )
        ) ); ?>
    </div>

    <div class="row">
        <?php wphr_html_form_input( array(
            'label'       => __( 'From', 'wp-hr-manager' ),
            'name'        => 'from',
            'value'       => '{{ data.from }}',
            'required'    => true,
            'class'       => 'wphr-date-field',
            'placeholder' => wphr_format_date( '1988-03-18' )
        ) ); ?>
    </div>

    <div class="row">
        <?php wphr_html_form_input( array(
            'label'       => __( 'To', 'wp-hr-manager' ),
            'name'        => 'to',
            'value'       => '{{ data.to }}',
            'required'    => true,
            'class'       => 'wphr-date-field',
            'placeholder' => wphr_format_date( '1988-03-18' )
        ) ); ?>
    </div>

    <div class="row">
        <?php wphr_html_form_input( array(
            'label'       => __( 'Job Description', 'wp-hr-manager' ),
            'name'        => 'description',
            'type'        => 'textarea',
            'value'       => '{{ data.description }}',
            'placeholder' => __( 'Details about the job', 'wp-hr-manager' )
        ) ); ?>
    </div>

    <?php wp_nonce_field( 'wphr-work-exp-form' ); ?>

    <input type="hidden" name="action" value="wphr-hr-create-work-exp">
    <input type="hidden" name="exp_id" value="{{ data.id }}">
    <input type="hidden" name="employee_id" value="{{ data.employee_id }}">
</div>
