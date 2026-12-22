<?php
namespace WPHR\HR_MANAGER\Framework\Traits;

/**
 * Ajax Trait
 *
 * @package WPHR\HR_MANAGER\Framework\Traits
 */
trait Ajax {
    /**
     * Verify request nonce
     *
     * @param  string  the nonce action name
     *
     * @return void
     */
    public function verify_nonce( $action ) {
        if ( ! isset( $_REQUEST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( $_REQUEST['_wpnonce'] ), $action ) ) {
            $this->send_error( __( 'Error: Nonce verification failed', 'wp-hr-manager' ) );
        }
    }

    /**
     * Verify the current user holds at least one of the given capabilities.
     *
     * A nonce proves the request came from the current user's browser; it does
     * NOT prove that user is allowed to perform the action. Every state-changing
     * or data-disclosing AJAX handler must additionally gate on capability, or
     * any logged-in user can drive HR-privileged actions. Pass one capability or
     * an array of alternatives (the check passes if the user holds any of them).
     *
     * @param string|array $capabilities Capability or list of acceptable capabilities.
     *
     * @return void
     */
    public function verify_capability( $capabilities = 'manage_options' ) {
        foreach ( (array) $capabilities as $capability ) {
            if ( current_user_can( $capability ) ) {
                return;
            }
        }

        $this->send_error( __( 'Error: You do not have permission to perform this action', 'wp-hr-manager' ) );
    }

    /**
     * Wrapper function for sending success response
     *
     * @param  mixed $data
     *
     * @return void
     */
    public function send_success( $data = null ) {
        wp_send_json_success( $data );
    }

    /**
     * Wrapper function for sending error
     *
     * @param  mixed $data
     *
     * @return void
     */
    public function send_error( $data = null ) {
        wp_send_json_error( $data );
    }
}
