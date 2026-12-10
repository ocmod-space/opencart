<?php
class ModelUpgrade1010 extends Model {
	public function upgrade() {
		$this->upgradeCharacterSetAndCollation();

		// Remove obsolete ECB currency event
		$this->db->query("DELETE FROM `" . DB_PREFIX . "event`
			WHERE `code` = 'currency_ecb'
			AND `trigger` = 'admin/model/localisation/currency/refresh/before'
			AND `action` = 'extension/currency/ecb/eventModelLocalisationCurrencyRefreshBefore'");


		// Increase shipping company field length if necessary
		$query = $this->db->query("SHOW COLUMNS FROM `" . DB_PREFIX . "order` WHERE `Field` = 'shipping_company'");

		if ($query->num_rows && preg_match('/^varchar\((\d+)\)$/i', $query->row['Type'], $matches) && (int)$matches[1] < 60) {
			$this->db->query("ALTER TABLE `" . DB_PREFIX . "order` MODIFY `shipping_company` varchar(60) NOT NULL");
		}


		$this->db->query("ALTER TABLE `".DB_PREFIX."event` MODIFY `sort_order` int(3) NOT NULL DEFAULT '0';");
		$this->db->query("UPDATE `".DB_PREFIX."event` SET `trigger`='catalog/model/checkout/order/addOrderHistory/before' WHERE `code`='activity_order_add' AND `trigger`='catalog/model/checkout/order/addOrderHistory/after';");
		$this->db->query("UPDATE `".DB_PREFIX."event` SET `trigger`='admin/model/sale/return/addReturnHistory/after' WHERE `code`='admin_mail_return' AND `trigger`='admin/model/sale/return/addReturn/after';");
		$this->db->query("CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "session` (
			`session_id` varchar(32) NOT NULL,
			`data` text NOT NULL,
			`expire` datetime NOT NULL,
			PRIMARY KEY (`session_id`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
		$this->db->query("UPDATE `".DB_PREFIX."setting` SET `code`='total_voucher' WHERE `code`='voucher';");
		$query = $this->db->query("SELECT * FROM `".DB_PREFIX."setting` WHERE `store_id`=0 AND `code`='config' AND `key`='config_timezone';");
		if (empty($query->row)) {
			$this->db->query("INSERT INTO `".DB_PREFIX."setting` (`store_id`, `code`, `key`, `value`, `serialized`) VALUES (0, 'config', 'config_timezone', 'UTC', 0);");
		}
		$this->db->query("UPDATE `".DB_PREFIX."setting` SET `value`= CONCAT('INV-', YEAR(CURDATE()), '-00') WHERE `code`='config' AND `key`='config_invoice_prefix' AND `value`='INV-2013-00';");
		// Add WebP support without overwriting store-specific settings
		$settings = [
			'config_file_ext_allowed' => 'webp',
			'config_file_mime_allowed' => 'image/webp'
		];

		foreach ($settings as $key => $value) {
			$query = $this->db->query("SELECT `setting_id`, `value` FROM `" . DB_PREFIX . "setting` WHERE `code` = 'config' AND `key` = '" . $this->db->escape($key) . "' AND `serialized` = '0'");

			foreach ($query->rows as $row) {
				$values = preg_split('/\\r\\n|\\r|\\n/', $row['value'], -1, PREG_SPLIT_NO_EMPTY);

				if (trim($row['value']) !== '' && !in_array($value, array_map('trim', $values), true)) {
					$values[] = $value;

					$this->db->query("UPDATE `" . DB_PREFIX . "setting` SET `value` = '" . $this->db->escape(implode("\r\n", $values)) . "' WHERE `setting_id` = '" . (int)$row['setting_id'] . "'");
				}
			}
		}

		// Migrate legacy setting keys
		$settings = [
			'free_checkout_order_status_id' => ['payment_free_checkout', 'payment_free_checkout_order_status_id'],
			'sub_total_sort_order' => ['total_sub_total', 'total_sub_total_sort_order']
		];

		foreach ($settings as $old_key => [$code, $new_key]) {
			$this->db->query("UPDATE `" . DB_PREFIX . "setting` AS s
				LEFT JOIN `" . DB_PREFIX . "setting` AS n
					ON n.store_id = s.store_id AND n.`key` = '" . $this->db->escape($new_key) . "'
				SET s.`key` = '" . $this->db->escape($new_key) . "',
					s.`code` = '" . $this->db->escape($code) . "'
				WHERE s.`key` = '" . $this->db->escape($old_key) . "'
					AND n.setting_id IS NULL");
		}

		$query = $this->db->query("SELECT * FROM `".DB_PREFIX."setting` WHERE `store_id`=0 AND `code`='developer' AND `key`='developer_theme';");
		if (empty($query->row)) {
			$this->db->query("INSERT INTO `".DB_PREFIX."setting` (`store_id`, `code`, `key`, `value`, `serialized`) VALUES (0, 'developer', 'developer_theme', '1', 0);");
		}
		$query = $this->db->query("SELECT * FROM `".DB_PREFIX."setting` WHERE `store_id`=0 AND `code`='developer' AND `key`='developer_sass';");
		if (empty($query->row)) {
			$this->db->query("INSERT INTO `".DB_PREFIX."setting` (`store_id`, `code`, `key`, `value`, `serialized`) VALUES (0, 'developer', 'developer_sass', '1', 0);");
		}
 		$this->db->query("UPDATE `".DB_PREFIX."zone` SET `name`='Abū Z̧aby', `code`='AZ' WHERE `name`='Abu Dhabi';");
		$this->db->query("UPDATE `".DB_PREFIX."zone` SET `name`='‘Ajmān' WHERE `name`='''Ajman';");
		$this->db->query("UPDATE `".DB_PREFIX."zone` SET `name`='Ash Shāriqah' WHERE `name`='Ash Shariqah';");
		$this->db->query("UPDATE `".DB_PREFIX."zone` SET `name`='Ra’s al Khaymah' WHERE `name`='R''as al Khaymah';");
		$this->db->query("UPDATE `".DB_PREFIX."country` SET `name`='North Macedonia' WHERE `name`='FYROM';");
		$this->db->query("UPDATE `".DB_PREFIX."country` SET `name`='Eswatini' WHERE `name`='Swaziland';");
		$sql  = "UPDATE `".DB_PREFIX."setting` SET `value`=SUBSTRING(`value`,7) ";
		$sql .= "WHERE `key`='config_theme' AND LEFT(`value`, 6) = 'theme_';";
		$this->db->query($sql);

	}

	private function upgradeCharacterSetAndCollation(): void {
		$tables = [
			'address',
			'api',
			'api_ip',
			'api_session',
			'attribute',
			'attribute_description',
			'attribute_group',
			'attribute_group_description',
			'banner',
			'banner_image',
			'cart',
			'category',
			'category_description',
			'category_filter',
			'category_path',
			'category_to_layout',
			'category_to_store',
			'country',
			'coupon',
			'coupon_category',
			'coupon_history',
			'coupon_product',
			'currency',
			'customer',
			'customer_activity',
			'customer_affiliate',
			'customer_approval',
			'customer_group',
			'customer_group_description',
			'customer_history',
			'customer_login',
			'customer_ip',
			'customer_online',
			'customer_reward',
			'customer_transaction',
			'customer_search',
			'customer_wishlist',
			'custom_field',
			'custom_field_customer_group',
			'custom_field_description',
			'custom_field_value',
			'custom_field_value_description',
			'download',
			'download_description',
			'event',
			'extension',
			'extension_install',
			'extension_path',
			'filter',
			'filter_description',
			'filter_group',
			'filter_group_description',
			'geo_zone',
			'information',
			'information_description',
			'information_to_layout',
			'information_to_store',
			'language',
			'layout',
			'layout_module',
			'layout_route',
			'length_class',
			'length_class_description',
			'location',
			'manufacturer',
			'manufacturer_to_store',
			'marketing',
			'modification',
			'module',
			'option',
			'option_description',
			'option_value',
			'option_value_description',
			'order',
			'order_history',
			'order_option',
			'order_product',
			'order_recurring',
			'order_recurring_transaction',
			'order_shipment',
			'shipping_courier',
			'order_status',
			'order_total',
			'order_voucher',
			'product',
			'product_attribute',
			'product_description',
			'product_discount',
			'product_filter',
			'product_image',
			'product_option',
			'product_option_value',
			'product_recurring',
			'product_related',
			'product_reward',
			'product_special',
			'product_to_category',
			'product_to_download',
			'product_to_layout',
			'product_to_store',
			'recurring',
			'recurring_description',
			'return',
			'return_action',
			'return_history',
			'return_reason',
			'return_status',
			'review',
			'statistics',
			'session',
			'setting',
			'stock_status',
			'store',
			'tax_class',
			'tax_rate',
			'tax_rate_to_customer_group',
			'tax_rule',
			'theme',
			'translation',
			'upload',
			'seo_url',
			'user',
			'user_group',
			'voucher',
			'voucher_history',
			'voucher_theme',
			'voucher_theme_description',
			'weight_class',
			'weight_class_description',
			'zone',
			'zone_to_geo_zone'
		];

		foreach ($tables as $name) {
			$table = str_replace('`', '``', DB_PREFIX . $name);

			$query = $this->db->query("SELECT TABLE_COLLATION FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '" . $this->db->escape(DB_PREFIX . $name) . "' AND TABLE_TYPE = 'BASE TABLE'");

			if (!$query->num_rows) {
				continue;
			}

			$columns = $this->db->query("SHOW FULL COLUMNS FROM `" . $table . "`");

			$convert = $query->row['TABLE_COLLATION'] !== 'utf8mb4_unicode_ci';

			foreach ($columns->rows as $column) {
				if ($column['Collation'] !== null && $column['Collation'] !== 'utf8mb4_unicode_ci') {
					$convert = true;
					break;
				}
			}

			if ($convert) {
				$this->db->query("ALTER TABLE `" . $table . "` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
			}
		}
	}
}
