<?php

$tab                = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : false;
$modules            = wphr()->modules->get_query_modules($tab);
$all_active_modules = wphr()->modules->get_active_modules();
$count_all          = count(wphr()->modules->get_modules());
$count_active       = count($all_active_modules);
$count_inactive     = count(wphr()->modules->get_inactive_modules());

// Correct URL format
$all_url            = admin_url('admin.php?page=wphr-modules');
$active_url         = admin_url('admin.php?page=wphr-modules&tab=active');
$inactive_url       = admin_url('admin.php?page=wphr-modules&tab=inactive');

$current_tab        = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : '';
?>
<div class="wrap wphr-settings">
    <h2><?php echo esc_html__('Modules', 'wp-hr-manager'); ?></h2>
    
    <ul class="wphr-subsubsub">
        <li>
            <a class="wphr-nav-tab<?php echo ($current_tab == '') ? ' wphr-nav-tab-active' : ''; ?>" href="<?php echo esc_url($all_url); ?>">
                <?php printf(esc_html__('All (%s) |', 'wp-hr-manager'), esc_html($count_all)); ?>
            </a>
        </li>
        <li>
            <a class="wphr-nav-tab<?php echo ($current_tab == 'active') ? ' wphr-nav-tab-active' : ''; ?>" href="<?php echo esc_url($active_url); ?>">
                <?php printf(esc_html__('Active (%s) |', 'wp-hr-manager'), esc_html($count_active)); ?>
            </a>
        </li>
        <li>
            <a class="wphr-nav-tab<?php echo ($current_tab == 'inactive') ? ' wphr-nav-tab-active' : ''; ?>" href="<?php echo esc_url($inactive_url); ?>">
                <?php printf(esc_html__('Inactive (%s)', 'wp-hr-manager'), esc_html($count_inactive)); ?>
            </a>
        </li>
    </ul>

    <form method="post">
        <table class="widefat fixed plugins" cellspacing="0">
            <thead>
                <tr>
                    <td scope="col" id="cb" class="manage-column column-cb check-column">&nbsp;</td>
                    <th scope="col" id="name" class="manage-column column-name" style="width: 190px;"><?php echo esc_html__('Title', 'wp-hr-manager'); ?></th>
                    <th scope="col" id="description" class="manage-column column-description"><?php echo esc_html__('Description', 'wp-hr-manager'); ?></th>
                </tr>
            </thead>

            <tfoot>
                <tr>
                    <td scope="col" class="manage-column column-cb check-column">&nbsp;</td>
                    <th scope="col" class="manage-column column-name" style="width: 190px;"><?php echo esc_html__('Title', 'wp-hr-manager'); ?></th>
                    <th scope="col" class="manage-column column-description"><?php echo esc_html__('Description', 'wp-hr-manager'); ?></th>
                </tr>
            </tfoot>

            <tbody id="the-list">
                <?php if (!empty($modules)) : ?>
                    <?php foreach ($modules as $slug => $module) : ?>
                        <?php $checked = isset($all_active_modules[$slug]) ? $slug : ''; ?>
                        <tr class="active">
                            <th scope="row">
                                <input type="checkbox" name="modules[]" id="wphr_module_<?php echo esc_attr($slug); ?>" value="<?php echo esc_attr($slug); ?>" <?php checked($slug, $checked); ?>>
                            </th>
                            <td class="plugin-title" style="width: 190px;">
                                <label for="wphr_module_<?php echo esc_attr($slug); ?>">
                                    <strong><?php echo isset($module['title']) ? esc_html($module['title']) : ''; ?></strong>
                                </label>
                            </td>
                            <td class="column-description desc">
                                <div class="plugin-description">
                                    <p><?php echo isset($module['description']) ? esc_html($module['description']) : ''; ?></p>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr class="active">
                        <td colspan="3" class="column-description desc">
                            <?php echo esc_html__('No modules found!', 'wp-hr-manager'); ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <p class="submit clear">
            <?php wp_nonce_field('wphr_nonce', 'wphr_settings'); ?>
            <input class="button-primary" type="submit" name="wphr_module_status" value="<?php esc_attr_e('Save Settings', 'wp-hr-manager'); ?>">
        </p>
    </form>
</div>
