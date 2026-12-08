<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmAuthorizationsService extends CategoriesAuthorizationsService
{
	const CLUBS_AUTH = 32;
	const DIVISIONS_AUTH = 64;
	const SEASONS_AUTH = 128;
	const EVENTS_AUTH = 256;
	const TEAMS_AUTH = 512;

	public function manage_clubs(): int
	{
		return $this->is_authorized(self::CLUBS_AUTH);
	}

	public function manage_divisions(): int
	{
		return $this->is_authorized(self::DIVISIONS_AUTH);
	}

	public function manage_seasons(): int
	{
		return $this->is_authorized(self::SEASONS_AUTH);
	}

	public function manage_events(): int
	{
		return $this->is_authorized(self::EVENTS_AUTH);
	}

	public function manage_teams(): int
	{
		return $this->is_authorized(self::TEAMS_AUTH);
	}

	protected function is_authorized(int $bit, int $mode = Authorizations::AUTH_CHILD_PRIORITY): int
	{
		$auth = CategoriesService::get_categories_manager('scm')->get_heritated_authorizations($this->id_category, $bit, $mode);
		return AppContext::get_current_user()->check_auth($auth, $bit);
	}
}
?>
