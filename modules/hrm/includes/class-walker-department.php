<?php
namespace WPHR\HR_MANAGER\HRM;

/**
 * Departments walker
 *
 * Walks down the parent-child relationships and renders the departments
 * table.
 *
 */
class Department_Walker extends \Walker {

    public $db_fields = array ('parent' => 'parent', 'id' => 'id');

    /**
     * [start_el description]
     *
     * @param string $output Passed by reference. Used to append additional content.
     * @param object $elem Department data object.
     * @param int $depth Depth of Department. Used for padding.
     * @param int $current_page Department ID.
     * @param array $args
     *
     * @return void
     */
    public function start_el( &$output, $elem, $depth = 0, $args = array(), $id = 0 ) {
        static $alternate;

        $department = new Department( $elem );
        $alternate  = ( 'alternate' == $alternate ) ? 'even' : 'alternate';
        $padding    = str_repeat( '&#8212; ', $depth );

        ?>
        <tr class="<?php echo esc_attr($alternate); ?>" id="wphr-dept-<?php echo esc_attr($department->id); ?>">
            <th scope="row" class="check-column">
                <input id="cb-select-1" type="checkbox" name="dept[]" value="1">
            </th>
            <td class="col-">

                <strong><a href="#"><?php echo esc_html($padding) . esc_html($department->name); ?></a></strong>

                <div class="row-actions">
                    <span class="edit"><a href="#" data-id="<?php echo esc_attr($department->id); ?>" title="<?php echo esc_html__( 'Edit this item', 'wp-hr-manager' ); ?>"><?php echo esc_html__( 'Edit', 'wp-hr-manager' ); ?></a> | </span>
                    <span class="trash"><a class="submitdelete" data-id="<?php echo esc_attr($department->id); ?>" title="Delete this item" href="#"><?php echo esc_html__( 'Delete', 'wp-hr-manager' ); ?></a></span>
                </div>
            </td>
            <td class="col-">
                <?php
                if ( $lead = $department->get_lead() ) {
                    echo wp_kses_post($lead->get_link());
                } else {
                    echo '-';
                }
                ?>
            </td>
            <td class="col-"><?php echo esc_html( $department->num_of_employees()); ?></td>
        </tr>
        <?php
    }
}
