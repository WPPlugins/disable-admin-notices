<?php
	/**
	 * Admin boot
	 * @author Webcraftic <wordpress.webraftic@gmail.com>
	 * @copyright Webcraftic 25.05.2017
	 * @version 1.0
	 */

	require(WBCR_DAN_PLUGIN_DIR . '/admin/pages/notices.php');

	if( !defined('LOADING_DISABLE_ADMIN_NOTICES_AS_ADDON') ) {
		require(WBCR_DAN_PLUGIN_DIR . '/admin/pages/more-features.php');
	}

	if( isset($_REQUEST['action']) && $_REQUEST['action'] == 'wbcr_clearfy_hide_notices' ) {
		require(WBCR_DAN_PLUGIN_DIR . '/admin/ajax/hide-notice.php');
	}

	function wbcr_dan_group_options($options)
	{
		$options[] = array(
			'name' => 'disable_comments',
			'title' => __('Disable comments on the entire site', 'disable-admin-notices'),
			'tags' => array('disable_all_comments'),
			'values' => array('disable_all_comments' => 'disable_comments')
		);
		$options[] = array(
			'name' => 'disable_comments_for_post_types',
			'title' => __('Select post types', 'disable-admin-notices'),
			'tags' => array()
		);
		$options[] = array(
			'name' => 'comment_text_convert_links_pseudo',
			'title' => __('Replace external links in comments on the JavaScript code', 'disable-admin-notices'),
			'tags' => array('recommended', 'seo_optimize')
		);
		$options[] = array(
			'name' => 'pseudo_comment_author_link',
			'title' => __('Replace external links from comment authors on the JavaScript code', 'disable-admin-notices'),
			'tags' => array('recommended', 'seo_optimize')
		);
		$options[] = array(
			'name' => 'remove_x_pingback',
			'title' => __('Disable X-Pingback', 'disable-admin-notices'),
			'tags' => array('recommended', 'defence', 'disable_all_comments')
		);
		$options[] = array(
			'name' => 'remove_url_from_comment_form',
			'title' => __('Remove field "site" in comment form', 'disable-admin-notices'),
			'tags' => array()
		);

		return $options;
	}

	add_filter("wbcr_clearfy_group_options", 'wbcr_dan_group_options');

	function wbcr_dan_allow_quick_mods($mods)
	{
		$mods['disable_all_comments'] = array(
			'title' => __('Disable all comments', 'disable-admin-notices'),
			'icon' => 'dashicons-testimonial'
		);
		
		return $mods;
	}

	add_filter("wbcr_clearfy_allow_quick_mods", 'wbcr_dan_allow_quick_mods');

	function wbcr_dan_set_plugin_meta($links, $file)
	{
		if( $file == WBCR_DAN_PLUGIN_BASE ) {
			$links[] = '<a href="https://goo.gl/TcMcS4" style="color: #FF5722;font-weight: bold;" target="_blank">' . __('Get ultimate plugin free', 'disable-admin-notices') . '</a>';
		}

		return $links;
	}

	if( !defined('LOADING_DISABLE_ADMIN_NOTICES_AS_ADDON') ) {
		add_filter('plugin_row_meta', 'wbcr_dan_set_plugin_meta', 10, 2);
	}



