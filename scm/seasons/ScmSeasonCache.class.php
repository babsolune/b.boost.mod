<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmSeasonCache implements CacheData
{
	private array $seasons = [];

	public function synchronize(): void
	{
		$this->seasons = [];

		$result = PersistenceContext::get_querier()->select('
            SELECT *
			FROM ' . ScmSetup::$scm_season_table . '
			ORDER BY season_name DESC
            '
		);

		while ($row = $result->fetch())
		{
			$this->seasons[$row['id_season']] = $row;
		}
		$result->dispose();
	}

	public function get_seasons(): array
	{
		return $this->seasons;
	}

	public function season_exists(int $id): bool
	{
		return array_key_exists($id, $this->seasons);
	}

	public function get_season(int $id): mixed
	{
		if ($this->season_exists($id))
		{
			return $this->seasons[$id];
		}
		return null;
	}

	public function get_seasons_number(): int
	{
		return count($this->seasons);
	}

	/**
	 * Loads and returns the scm cached data.
	 * @return ScmSeasonCache The cached data
	 */
	public static function load(): self
	{
		return CacheManager::load(self::class, 'scm', 'seasons');
	}

	/**
	 * Invalidates the current scm cached data.
	 */
	public static function invalidate(): void
	{
		CacheManager::invalidate('scm', 'seasons');
	}
}
?>
