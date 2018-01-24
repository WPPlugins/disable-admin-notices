<?php

	/**
	 * The page Settings.
	 *
	 * @since 1.0.0
	 */
	class WbcrHan_NoticesPage extends FactoryPages322_ImpressiveThemplate {

		/**
		 * The id of the page in the admin menu.
		 *
		 * Mainly used to navigate between pages.
		 * @see FactoryPages322_AdminPage
		 *
		 * @since 1.0.0
		 * @var string
		 */
		public $id = "notices";
		public $page_menu_dashicon = 'dashicons-testimonial';

		public function __construct(Factory326_Plugin $plugin)
		{
			$this->menuTitle = __('Hide admin notices', 'disable-admin-notices');

			if( !defined('LOADING_DISABLE_ADMIN_NOTICES_AS_ADDON') ) {
				$this->internal = false;
				$this->menuTarget = 'options-general.php';
				$this->addLinkToPluginActions = true;
			}

			add_filter('wbcr_factory_imppage_actions_notice', array($this, 'actionsNotice'));

			parent::__construct($plugin);
		}

		public function getMenuTitle()
		{
			return defined('LOADING_DISABLE_ADMIN_NOTICES_AS_ADDON')
				? __('Comments', 'disable-admin-notices')
				: __('General', 'disable-admin-notices');
		}

		/**
		 * We register notifications for some actions
		 * @param $notices
		 * @return array
		 */
		public function actionsNotice($notices)
		{
			$notices[] = array(
				'conditions' => array(
					'wbcr_dan_reseted_notices' => 1
				),
				'type' => 'success',
				'message' => __('Hidden notices are successfully reset, now you can see them again!', 'disable-admin-notices')
			);

			/*$notices[] = array(
				'conditions' => array(
					'wbcr_dan_clear_comments_error' => 1,
					'wbcr_dan_code' => 'interal_error'
				),
				'type' => 'danger',
				'message' => __('An error occurred while trying to delete comments. Internal error occured. Please try again later.', 'factory_pages_322')
			);*/

			return $notices;
		}

		/**
		 * Permalinks options.
		 *
		 * @since 1.0.0
		 * @return mixed[]
		 */
		public function getOptions()
		{
			$options = array();

			$count_hidden_notices = 0;
			$hidden_notices = get_option($this->plugin->pluginName . '_hidden_notices');

			if( !empty($hidden_notices) ) {
				$count_hidden_notices = sizeof($hidden_notices);
			}

			$options[] = array(
				'type' => 'dropdown',
				'name' => 'hide_admin_notices',
				'way' => 'buttons',
				'title' => __('Hide admin notices', 'disable-admin-notices'),
				'data' => array(
					array(
						'all',
						__('All notices', 'disable-admin-notices'),
						__('Hide all notices globally.', 'disable-admin-notices')
					),
					array(
						'only_selected',
						__('Only selected', 'disable-admin-notices'),
						sprintf(__('Hide selected notices only. You will see the link "Hide notification forever" in each notice. Push it and they will not bother you anymore. Push <a href="%s">reset hidden notices (%d)</a> if you need to show hidden notices again.', 'disable-admin-notices'), $this->getActionUrl('reset_hidden_notices'), $count_hidden_notices)
					),
					array(
						'not_hide',
						__("Don't nide", 'disable-admin-notices'),
						__('Do not hide notices and do not show “Hide notification forever” link for admin.', 'disable-admin-notices')
					)
				),
				'layout' => array('hint-type' => 'icon', 'hint-icon-color' => 'grey'),
				'hint' => __('Some plugins shows notifications about premium version, data collecting or promote their services. Even if you push close button (that sometimes are impossible), notices are shows again in some time. This option allows you to control notices. Hide them all or each individually. Some plugins shows notifications about premium version, data collecting or promote their services. Even if you push close button (that sometimes are impossible), notices are shows again in some time. This option allows you to control notices. Hide them all or each individually.', 'disable-admin-notices'),
				'default' => 'only_selected',
				'events' => array(
					'all' => array(
						'show' => '.factory-control-hide_admin_notices_user_roles'
					),
					'only_selected' => array(
						'hide' => '.factory-control-hide_admin_notices_user_roles'
					),
					'not_hide' => array(
						'hide' => '.factory-control-hide_admin_notices_user_roles'
					)
				)
			);

			$options[] = array(
				'type' => 'checkbox',
				'way' => 'buttons',
				'name' => 'show_notices_in_adminbar',
				'title' => __('Enable hidden notices in adminbar', 'disable-admin-notices'),
				'layout' => array('hint-type' => 'icon', 'hint-icon-color' => 'grey'),
				'hint' => __('By default, the plugin hides all notices, which you specified. If you enable this option, the plugin will collect all hidden notices and show them into the top admin toolbar. It will not disturb you but will allow to look notices at your convenience.', 'disable-admin-notices'),
				'default' => false
			);

			$formOptions = array();

			$formOptions[] = array(
				'type' => 'form-group',
				'items' => $options,
				//'cssClass' => 'postbox'
			);

			return apply_filters('wbcr_dan_notices_form_options', $formOptions);
		}

		public function resetHiddenNoticesAction()
		{
			delete_option('wbcr_dan_hidden_notices');
			$this->redirectToAction('index', array('wbcr_dan_reseted_notices' => 1));
		}
	}

	FactoryPages322::register($wbcr_dan_plugin, 'WbcrHan_NoticesPage');
