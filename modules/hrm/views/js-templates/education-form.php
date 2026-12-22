<div class="work-exp-form-wrap">

    <div class="row">
        <?php wphr_html_form_input( array(
            'label'    => __( 'School Name', 'wp-hr-manager' ),
            'name'     => 'school',
            'value'    => '{{ data.school }}',
            'required' => true,
            'placeholder' => __( 'ABC School', 'wp-hr-manager' )
        ) ); ?>
    </div>

    <div class="row">
        <?php wphr_html_form_input( array(
            'label'       => __( 'Degree', 'wp-hr-manager' ),
            'name'        => 'degree',
            'value'       => '{{ data.degree }}',
            'required'    => true,
            'placeholder' => __( 'Bachelor in Science', 'wp-hr-manager' )
        ) ); ?>
    </div>

    <div class="row">
        <?php wphr_html_form_input( array(
            'label'       => __( 'Field of Study', 'wp-hr-manager' ),
            'name'        => 'field',
            'value'       => '{{ data.field }}',
            'required'    => true,
            'placeholder' => __( 'Physics', 'wp-hr-manager' )
        ) ); ?>
    </div>

    <div class="row">
        <?php wphr_html_form_input( array(
            'label'       => __( 'Year of Completion', 'wp-hr-manager' ),
            'name'        => 'finished',
            'type'        => 'number',
            'value'       => '{{ data.finished }}',
            'required'    => true,
            'placeholder' => date( 'Y' ),
            'custom_attr' => [
                'min'  => 1970,
                'max'  => 2099,
                'step' => 1
            ]
        ) ); ?>
    </div>

    <div class="row">
        <?php wphr_html_form_input( array(
            'label'       => __( 'Notes', 'wp-hr-manager' ),
            'name'        => 'notes',
            'type'        => 'textarea',
            'value'       => '{{ data.notes }}',
            'placeholder' => __( 'Additional notes', 'wp-hr-manager' )
        ) ); ?>
    </div>

    <div class="row">
        <?php wphr_html_form_input( array(
            'label'       => __( 'Interests', 'wp-hr-manager' ),
            'name'        => 'interest',
            'type'        => 'textarea',
            'value'       => '{{ data.interest }}'
        ) ); ?>
    </div>

    <?php wp_nonce_field( 'wphr-hr-education-form' ); ?>

    <input type="hidden" name="action" value="wphr-hr-create-education">
    <input type="hidden" name="edu_id" value="{{ data.id }}">
    <input type="hidden" name="employee_id" value="{{ data.employee_id }}">
</div>
