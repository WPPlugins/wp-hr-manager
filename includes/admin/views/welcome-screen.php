<div class="wrap about-wrap">
    <?php list( $display_version ) = explode( '-', wphr_get_version() ); ?>

    <h1><?php echo esc_html__( 'Welcome to WPHR Manager', 'wp-hr-manager' ); ?></h1>

    <div class="about-text">
        <?php echo sprintf( esc_html__( 'Thank you for installing WPHR Manager %s!', 'wp-hr-manager' ), esc_html( $display_version ) ); ?>
    </div>

    <h2><?php echo esc_html__( 'Getting Started', 'wp-hr-manager' ); ?></h2>

    <ol>
        <li><?php 
            printf( 
                esc_html__( 'Setup %s', 'wp-hr-manager' ), 
                sprintf( 
                    '<a target="_blank" href="%s">%s</a>', 
                    esc_url( admin_url( 'admin.php?page=wphr-company' ) ), 
                    esc_html__( 'Company Information', 'wp-hr-manager' ) 
                ) 
            ); 
        ?></li>
        <li><?php 
            printf( 
                esc_html__( 'Create %s', 'wp-hr-manager' ), 
                sprintf( 
                    '<a target="_blank" href="%s">%s</a>', 
                    esc_url( admin_url( 'admin.php?page=wphr-hr-depts' ) ), 
                    esc_html__( 'Departments', 'wp-hr-manager' ) 
                ) 
            ); 
        ?></li>
        <li><?php 
            printf( 
                esc_html__( 'Setup %s', 'wp-hr-manager' ), 
                sprintf( 
                    '<a target="_blank" href="%s">%s</a>', 
                    esc_url( admin_url( 'admin.php?page=wphr-hr-designation' ) ), 
                    esc_html__( 'Roles', 'wp-hr-manager' ) 
                ) 
            ); 
        ?></li>
        <li><?php 
            printf( 
                esc_html__( 'Create %s', 'wp-hr-manager' ), 
                sprintf( 
                    '<a target="_blank" href="%s">%s</a>', 
                    esc_url( admin_url( 'admin.php?page=wphr-hr-employee' ) ), 
                    esc_html__( 'Employees', 'wp-hr-manager' ) 
                ) 
            ); 
        ?></li>
    </ol>

    <p>&nbsp;</p>

    <a class="button button-primary button-large" href="<?php echo esc_url( admin_url( 'admin.php?page=wphr-hr' ) ); ?>">
        <?php echo esc_html__( 'Go to HR Dashboard &rarr;', 'wp-hr-manager' ); ?>
    </a>
</div>
