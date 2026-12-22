<div class="postbox">
    <h3><?php echo esc_html__( 'Admin Menu', 'wp-hr-manager' ); ?></h3>

    <div class="inside">
        <p><?php echo esc_html__( 'Remove default admin sidebar menus', 'wp-hr-manager' ); ?></p>

        <form method="post" action="<?php echo esc_attr(admin_url( 'admin.php?page=wphr-tools' )); ?>">
            <?php
            $menus          = get_option( '_wphr_admin_menu', array() );
            $adminbar_menus = get_option( '_wphr_adminbar_menu', array() );
            ?>
            <ul class="wphr-list list-inline">
                <li><label><input type="checkbox" name="menu[]" value="index.php" <?php checked( in_array( 'index.php', $menus), true ); ?>><?php echo esc_html__( 'Dashboard', 'wp-hr-manager' ); ?></label></li>
                <li><label><input type="checkbox" name="menu[]" value="edit.php" <?php checked( in_array( 'edit.php', $menus), true ); ?>><?php echo esc_html__( 'Posts', 'wp-hr-manager' ); ?></label></li>
                <li><label><input type="checkbox" name="menu[]" value="upload.php" <?php checked( in_array( 'upload.php', $menus), true ); ?>><?php echo esc_html__( 'Media', 'wp-hr-manager' ); ?></label></li>
                <li><label><input type="checkbox" name="menu[]" value="edit.php?post_type=page" <?php checked( in_array( 'edit.php?post_type=page', $menus), true ); ?>><?php echo esc_html__( 'Pages', 'wp-hr-manager' ); ?></label></li>
                <li><label><input type="checkbox" name="menu[]" value="edit-comments.php" <?php checked( in_array( 'edit-comments.php', $menus), true ); ?>><?php echo esc_html__( 'Comments', 'wp-hr-manager' ); ?></label></li>
                <li><label><input type="checkbox" name="menu[]" value="themes.php" <?php checked( in_array( 'themes.php', $menus), true ); ?>><?php echo esc_html__( 'Themes', 'wp-hr-manager' ); ?></label></li>
                <li><label><input type="checkbox" name="menu[]" value="plugins.php" <?php checked( in_array( 'plugins.php', $menus), true ); ?>><?php echo esc_html__( 'Plugins', 'wp-hr-manager' ); ?></label></li>
                <li><label><input type="checkbox" name="menu[]" value="users.php" <?php checked( in_array( 'users.php', $menus), true ); ?>><?php echo esc_html__( 'Users', 'wp-hr-manager' ); ?></label></li>
                <li><label><input type="checkbox" name="menu[]" value="tools.php" <?php checked( in_array( 'tools.php', $menus), true ); ?>><?php echo esc_html__( 'Tools', 'wp-hr-manager' ); ?></label></li>
                <li><label><input type="checkbox" name="menu[]" value="options-general.php" <?php checked( in_array( 'options-general.php', $menus), true ); ?>><?php echo esc_html__( 'Settings', 'wp-hr-manager' ); ?></label></li>
            </ul>

            <h4><?php echo esc_html__( 'Admin Bar Menu', 'wp-hr-manager' ); ?></h4>
            <ul class="wphr-list list-inline">
                <li><label><input type="checkbox" name="admin_menu[]" value="wp-logo" <?php checked( in_array( 'wp-logo', $adminbar_menus), true ); ?>><?php echo esc_html__( 'WordPress Logo', 'wp-hr-manager' ); ?></label></li>
                <li><label><input type="checkbox" name="admin_menu[]" value="site-name" <?php checked( in_array( 'site-name', $adminbar_menus), true ); ?>><?php echo esc_html__( 'Site Name', 'wp-hr-manager' ); ?></label></li>
                <li><label><input type="checkbox" name="admin_menu[]" value="updates" <?php checked( in_array( 'updates', $adminbar_menus), true ); ?>><?php echo esc_html__( 'Updates', 'wp-hr-manager' ); ?></label></li>
                <li><label><input type="checkbox" name="admin_menu[]" value="comments" <?php checked( in_array( 'comments', $adminbar_menus), true ); ?>><?php echo esc_html__( 'Comments', 'wp-hr-manager' ); ?></label></li>
                <li><label><input type="checkbox" name="admin_menu[]" value="new-content" <?php checked( in_array( 'new-content', $adminbar_menus), true ); ?>><?php echo esc_html__( 'New Posts', 'wp-hr-manager' ); ?></label></li>
            </ul>

            <?php wp_nonce_field( 'wphr-remove-menu-nonce' ); ?>
            <?php submit_button( __( 'Save Changes', 'wp-hr-manager' ), 'primary', 'wphr_admin_menu' ); ?>
        </form>
    </div><!-- .inside -->
</div><!-- .postbox -->

<?php do_action( 'wphr_tools_page' ); ?>
