<?php
$action = isset( $_GET['action'] ) ? $_GET['action'] : 'list';
$id     = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;

switch ($action) {
    case 'view':
        $employee = new WPHR\HR_MANAGER\HRM\Employee( $id );
        if ( ! $employee->id ) {
            wp_die( __( 'Employee not found!', 'wp-hr-frontend' ) );
        }

        $template = WPHR_HRM_VIEWS . '/employee/single.php';
        break;

    default:
        $template = WPHR_HRM_VIEWS . '/employee.php';
        break;
}

if ( file_exists( $template ) ) {
    include $template;
}
