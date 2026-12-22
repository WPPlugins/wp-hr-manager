<div class="dept-form-wrap">
    <div class="row">
        <?php wphr_html_form_label( __( 'Department Title', 'wp-hr-manager' ), 'dept-title', true ); ?>

        <span class="field">
            <input type="text" id="dept-title" name="title" value="" required="required">
        </span>
    </div>

    <div class="row">
        <?php wphr_html_form_label( __( 'User Profile Label', 'wp-hr-manager' ), 'emp_profile_label' ); ?>

        <span class="field">
            <input type="text" id="emp-profile-label" name="emp_profile_label" placeholder="<?php echo esc_html__( 'Employee', 'wp-hr-manager' ); ?>" value="">
        </span>
    </div>

    <div class="row">
        <?php wphr_html_form_label( __( 'Description', 'wp-hr-manager' ), 'dept-desc' ); ?>

        <span class="field">
            <textarea name="dept-desc" id="dept-desc" rows="2" cols="20" placeholder="<?php echo esc_html__( 'Optional', 'wp-hr-manager' ); ?>"></textarea>
        </span>
    </div>

    <div class="row">
        <?php wphr_html_form_label( __( 'Department Lead', 'wp-hr-manager' ), 'dept-lead' ); ?>

        <span class="field">
            <select name="lead" id="dept-lead">
                <?php echo wp_kses_post(wphr_hr_get_employees_dropdown()); ?>
            </select>
        </span>
    </div>

    <div class="row">
        <?php wphr_html_form_label( __( 'Parent Department', 'wp-hr-manager' ), 'parent-dept' ); ?>

        <span class="field">
            <select name="parent" id="dept-parent">
                <?php echo wp_kses_post(wphr_hr_get_departments_dropdown()); ?>
            </select>
        </span>
    </div>

    <?php wp_nonce_field( 'wphr-new-dept' ); ?>
    <input type="hidden" name="action" id="dept-action" value="wphr-hr-new-dept">
    <input type="hidden" name="dept_id" id="dept-id" value="0">
</div>
