<div class="row">
    <label for="desig-title"><?php echo esc_html__( 'Role', 'wp-hr-manager' ); ?> <span class="required">*</span></label>
    <span class="field">
        <input type="text" id="desig-title" name="title" value="" required="required">
    </span>
</div>

<div class="row">
    <label for="desig-desc"><?php echo esc_html__( 'Description', 'wp-hr-manager' ); ?></label>
    <span class="field">
        <textarea name="desig-desc" id="desig-desc" rows="6" cols="25" placeholder="<?php echo esc_html__( 'Optional', 'wp-hr-manager' ); ?>"></textarea>
    </span>
</div>

<?php wp_nonce_field( 'wphr-new-desig' ); ?>
<input type="hidden" name="action" id="desig-action" value="wphr-hr-new-desig">
<input type="hidden" name="desig_id" id="desig-id" value="0">
