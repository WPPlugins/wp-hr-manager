<div class="wrap wphr hrm-dashboard">
    <h2><?php echo esc_html__( 'HR Management', 'wp-hr-manager' ); ?></h2>

    <div class="wphr-single-container">

        <div class="wphr-area-left">

            <?php if ( current_user_can('wphr_create_employee') ): ?>

                <?php
                $employees    = wphr_hr_get_employees( [ 'number'=> -1, 'status' => 'active' ] );
                $departments  = wphr_hr_get_departments( [ 'number' => -1 ] );
                $designations = wphr_hr_get_designations( [ 'number'=> -1 ] );
                ?>

                <div class="badge-container">
                    <div class="badge-wrap badge-green">
                        <div class="badge-inner">
                            <h3><?php echo esc_html(number_format_i18n( count( $employees ), 0 )); ?></h3>
                            <p><?php echo esc_html__( 'Employees', 'wp-hr-manager' ); ?></p>
                        </div>

                        <div class="badge-footer wp-ui-highlight">
                            <a href="<?php echo esc_attr(wphr_hr_employee_list_url()); ?>"><?php echo esc_html__( 'View Employees', 'wp-hr-manager' ); ?></a>
                        </div>
                    </div><!-- .badge-wrap -->

                    <div class="badge-wrap badge-red">
                        <div class="badge-inner">
                            <h3><?php echo esc_html(number_format_i18n( count( $departments ), 0 )); ?></h3>
                            <p><?php echo esc_html__( 'Departments', 'wp-hr-manager' ); ?></p>
                        </div>
                        <?php
                        if ( is_admin() ) {
                            ?>
                            <div class="badge-footer wp-ui-highlight">
                                <a href="<?php echo esc_attr(admin_url( 'admin.php?page=wphr-hr-depts' )); ?>"><?php echo esc_html__( 'View Departments', 'wp-hr-manager' ); ?></a>
                            </div>
                            <?php
                        }
                        ?>

                    </div><!-- .badge-wrap -->

                    <div class="badge-wrap badge-aqua">
                        <div class="badge-inner">
                            <h3><?php echo esc_html(number_format_i18n( count( $designations ), 0 )); ?></h3>
                            <p><?php echo esc_html__( 'Role', 'wp-hr-manager' ); ?></p>
                        </div>
                        <?php
                        if ( is_admin() ) {
                            ?>
                            <div class="badge-footer wp-ui-highlight">
                                <a href="<?php echo esc_attr(admin_url( 'admin.php?page=wphr-hr-designation' )); ?>"><?php echo esc_html__( 'View Role', 'wp-hr-manager' ); ?></a>
                            </div>
                            <?php
                        }
                        ?>
                    </div><!-- .badge-wrap -->
                </div><!-- .badge-container -->

            <?php endif ?>

            <?php do_action( 'wphr_hr_dashboard_widgets_left' ); ?>

        </div><!-- .wphr-area-left -->

        <div class="wphr-area-right">

            <?php do_action( 'wphr_hr_dashboard_widgets_right' ); ?>

        </div>
        <div class="clearfix"></div>
        <div class="wphr-area-full">
            <?php do_action( 'wphr_hr_dashboard_widgets_full' ); ?>
        </div>
    </div>
</div>
