<tr class="{{ data.class }}">
    <th scope="row" class="check-column">
        <input id="cb-select-1" type="checkbox" name="employee[]" value="{{ data.id }}">
    </th>
    <td class="username col- column-username">
        {{{ data.avatar.image }}}

        <strong><a href="{{ data.url }}">{{ data.name.full_name }}</a></strong>

        <div class="row-actions">
            <span class="edit"><a href="#" data-id="{{ data.id }}" title="<?php echo esc_attr( 'Edit this item', 'wp-hr-manager' ); ?>"><?php echo esc_html__( 'Edit', 'wp-hr-manager' ); ?></a> | </span>
            <span class="delete"><a class="submitdelete" data-id="{{ data.id }}" title="<?php echo esc_attr( 'Delete this item', 'wp-hr-manager' ); ?>" href="#"><?php echo esc_html__( 'Delete', 'wp-hr-manager' ); ?></a></span>
        </div>
    </td>
    <td class="col-">{{ data.work.designation_title }}</td>
    <td class="col-">{{ data.work.department_title }}</td>
    <td class="col-">{{ data.work.type }}</td>
    <td class="col-">{{ data.work.joined }}</td>
</tr>
