<?php

namespace WPHR\HR_MANAGER\Framework;

/**
 * wphr Admin settings class
 */
class WPHR_Admin_Settings {

	private static $settings = array();
	private static $section = array();

	/**
	 * Include all settings file
	 *
	 * @since 0.1
	 *
	 * @return array
	 */
	public static function get_settings() {

		if (!self::$settings) {
			$settings = array();

			$settings[] = include __DIR__ . '/settings/general.php';
			$settings[] = include __DIR__ . '/settings/email.php';
			$settings[] = include __DIR__ . '/settings/Dashboardwidgets.php';
			$settings[] = include __DIR__ . '/settings/Dectivationoption.php';

			$settings = apply_filters('wphr_settings_pages', $settings);

			// Display integrations tab only if any integration exist.
			$integrations = wphr()->integration->get_integrations();
			if (!empty($integrations)) {
				$settings[] = include __DIR__ . '/settings/integration.php';
			}

			$licenses = wphr_addon_licenses();
			if ($licenses) {
				$settings[] = include __DIR__ . '/settings/license.php';
			}

			self::$settings = $settings;
		}

		return self::$settings;
	}

	/**
	 * Get current tab and subtab/section
	 *
	 * @since 0.1
	 *
	 * @return array()
	 */
	public static function get_current_tab_and_section() {

		$settings = self::get_settings();
		$query_arg = array('tab' => false, 'subtab' => false);

		if (!isset($settings[0])) {
			return $query_arg;
		}

		$default = $settings[0]->get_id();

		if (empty($default)) {
			return $query_arg;
		}

		$current_tab = $query_arg['tab'] = isset($_GET['tab']) ? sanitize_title($_GET['tab']) : $settings[0]->get_id();

		foreach ($settings as $obj) {
			$sections[$obj->get_id()] = isset($obj->sections) ? $obj->sections : array();
		}

		if (!isset($sections[$current_tab])) {
			return $query_arg;
		}

		if (!is_array($sections[$current_tab])) {
			return $query_arg;
		}

		if (!count($sections[$current_tab])) {
			return $query_arg;
		}

		$query_arg['subtab'] = isset($_GET['section']) ? sanitize_title($_GET['section']) : key($sections[$current_tab]);

		return $query_arg;
	}

	/**
	 * Show settings all tab and subtab fields
	 *
	 * @since 0.1
	 *
	 * @return void
	 */
	public static function output() {
		global $current_section, $current_tab, $current_class;

		$settings = self::get_settings();
		$query_arg = self::get_current_tab_and_section();
		$current_tab = $query_arg['tab'];
		$current_section = $query_arg['subtab'];
		$sections = [];

		if (!$settings) {
			return;
		}

		echo '<h2 class="nav-tab-wrapper wphr-nav-tab-wrapper">';

		foreach ($settings as $obj) {

			$url = sprintf('admin.php?page=wphr-settings&tab=%s', $obj->get_id());
			$class = ($current_tab == $obj->get_id()) ? ' nav-tab-active' : '';
			if ($current_tab == $obj->get_id() && $current_class === null) {
				$current_class = $obj;
			}

			printf(
				'<a class="nav-tab%s" href="%s">%s</a>',
				esc_attr( $class ),
				esc_url( $url ),
				esc_html( $obj->get_label() )
			);

		}

		echo '</h2>';

		self::section_output();

		$current_class->save($current_section);
		$current_class->output($current_section);

	}

	/**
	 * Show settings subtab fields
	 *
	 * @since 0.1
	 *
	 * @return void
	 */
	public static function section_output() {
		$settings = self::get_settings();
		$query_arg = self::get_current_tab_and_section();
		$current_tab = isset($query_arg['tab']) ? $query_arg['tab'] : '';
		$current_section = isset($query_arg['subtab']) ? $query_arg['subtab'] : '';
		$sections = [];
	
		if (!$current_section) {
			return;
		}
	
		foreach ($settings as $obj) {
			$sections[$obj->get_id()] = isset($obj->sections) ? $obj->sections : [];
		}
	
		// Ensure the current tab exists before accessing
		if (!isset($sections[$current_tab])) {
			return;
		}
	
		$tab_sections = $sections[$current_tab];
	
		// Don't print sub-sections if only one section is available
		if (empty($tab_sections)) {
			return;
		}
	
		if (!array_key_exists($current_section, $tab_sections)) {
			return;
		}
	
		echo '<ul class="wphr-subsubsub">';
	
		$link = []; // Ensure array is initialized before use
	
		foreach ($tab_sections as $slug => $label) {
			$url = esc_url(admin_url('admin.php?page=wphr-settings&tab=' . urlencode($current_tab) . '&section=' . urlencode($slug)));
			$class = ($current_section === $slug) ? ' wphr-nav-tab-active' : '';
	
			$link[] = sprintf(
				'<li><a class="wphr-nav-tab%s" href="%s">%s</a></li>',
				esc_attr($class),
				$url,
				esc_html($label)
			);
		}
	
		echo wp_kses_post( implode('', $link) ); // No incorrect `| </li><li>` separator
		echo '</ul>';
	}
	
}
