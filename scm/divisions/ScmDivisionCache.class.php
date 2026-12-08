<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmDivisionCache implements CacheData
{
	private array $divisions = [];

	public function synchronize(): void
	{
		$this->divisions = [];

		$result = PersistenceContext::get_querier()->select('
            SELECT *
			FROM ' . ScmSetup::$scm_division_table . '
			ORDER BY id_division DESC
            '
		);

		while ($row = $result->fetch())
		{
			$this->divisions[$row['id_division']] = $row;
		}
		$result->dispose();
	}

	public function get_divisions(): array
	{
		return $this->divisions;
	}

	public function division_exists(int $id): bool
	{
		return array_key_exists($id, $this->divisions);
	}

	public function get_division(int $id): ?ScmDivision
	{
		if ($this->division_exists($id))
		{
			$division = new ScmDivision();
			$division->set_properties($this->divisions[$id]);
			return $division;
		}
		return null;
	}

	public function get_divisions_number(): int
	{
		return count($this->divisions);
	}

	/**
	 * Loads and returns the scm cached data.
	 * @return ScmDivisionCache The cached data
	 */
	public static function load(): self
	{
		return CacheManager::load(self::class, 'scm', 'divisions');
	}

	/**
	 * Invalidates the current scm cached data.
	 */
	public static function invalidate(): void
	{
		CacheManager::invalidate('scm', 'divisions');
	}
}
?>
