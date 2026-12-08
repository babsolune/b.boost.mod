<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmCategoriesCache extends DefaultRichCategoriesCache
{
	public function get_module_identifier(): string
	{
		return 'scm';
	}

	protected function get_category_elements_number(mixed $id_category): int
	{
		$now = new Date();
		return ScmEventService::count('WHERE id_category = :id_category AND (published = 1 OR (published = 2 AND publishing_start_date < :timestamp_now AND (publishing_end_date > :timestamp_now OR publishing_end_date = 0)))',
			[
				'timestamp_now' => $now->get_timestamp(),
				'id_category' => $id_category
			]
		);
	}

	protected function get_root_category_authorizations(): array
	{
		return ScmConfig::load()->get_authorizations();
	}
}
?>
