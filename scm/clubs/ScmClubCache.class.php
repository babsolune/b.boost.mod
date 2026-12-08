<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmClubCache implements CacheData
{
	private array $clubs = [];

	public function synchronize(): void
	{
		$this->clubs = [];

		$result = PersistenceContext::get_querier()->select('
            SELECT club.*
			FROM ' . ScmSetup::$scm_club_table . ' club
			ORDER BY club.club_name ASC'
		);

		while ($row = $result->fetch())
		{
			$this->clubs[$row['id_club']] = $row;
		}
		$result->dispose();
	}

	public function get_clubs(): array
	{
		return $this->clubs;
	}

	public function club_exists(string $id): bool
	{
		return array_key_exists($id ?? '', $this->clubs);
	}

	public function get_club(string $id): mixed
	{
		if ($this->club_exists($id))
		{
			return $this->clubs[$id];
		}
		return null;
	}

	public function get_club_name(string $id): ?string
	{
		if ($this->club_exists($id))
		{
			return $this->get_club($id)['club_name'];
		}
		return null;
	}

	public function get_club_full_name(string $id): ?string
	{
		if ($this->club_exists($id))
		{
			return $this->get_club($id)['club_full_name'] ? $this->get_club($id)['club_full_name'] : $this->get_club($id)['club_name'];
		}
		return null;
	}

	public function get_club_shield(string $id): mixed
	{
		if ($this->club_exists($id))
		{
			return $this->get_club($id)['club_logo'] ? TPL_PATH_TO_ROOT . $this->get_club($id)['club_logo'] : ($this->get_club($id)['club_flag'] ? TPL_PATH_TO_ROOT . '/images/stats/countries/' . $this->get_club($id)['club_flag'] . '.png' : '#');
		}
		return null;
	}

	public function get_affiliate_club_shield(string $id): mixed
	{
		if ($this->club_exists($id))
		{
			return $this->get_club($id)['club_logo'] ? $this->get_club($id)['club_logo'] : ($this->get_club($id)['club_flag'] ? TPL_PATH_TO_ROOT . '/images/stats/countries/' . $this->get_club($id)['club_flag'] . '.png' : '#');
		}
		return null;
	}

	public function get_clubs_number(): mixed
	{
		return count($this->clubs);
	}

	/**
	 * Loads and returns the clubs cached data.
	 */
	public static function load(): ScmClubCache
	{
		return CacheManager::load(self::class, 'scm', 'clubs');
	}

	/**
	 * Invalidates the current scm cached data.
	 */
	public static function invalidate(): void
	{
		CacheManager::invalidate('scm', 'clubs');
	}
}
?>
