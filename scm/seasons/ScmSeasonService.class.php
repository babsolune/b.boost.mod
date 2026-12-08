<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: ScmEventCache
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmSeasonService
{
	private static DBQuerier $db_querier;
	protected static string $module_id = 'scm';

	public static function __static(): void
	{
		self::$db_querier = PersistenceContext::get_querier();
	}

	/**
	 * Count items number.
	 * @param string $condition (optional) : Restriction to apply to the list of items
	 */
	public static function count_seasons(string $condition = '', array $params = []): int
	{
		return self::$db_querier->count(ScmSetup::$scm_season_table, $condition, $params);
	}

	/**
	 * Create a new entry in the database season table.
	 * @param ScmSeason $season : new ScmSeason
	 */
	public static function add_season(ScmSeason $season): int
	{
		$result = self::$db_querier->insert(ScmSetup::$scm_season_table, $season->get_properties());

		return $result->get_last_inserted_id();
	}

	/**
	 * Update a season entry.
	 * @param ScmSeason $season : ScmSeason to update
	 */
	public static function update_season(ScmSeason $season): void
	{
		self::$db_querier->update(ScmSetup::$scm_season_table, $season->get_properties(), 'WHERE id_season = :id', ['id' => $season->get_id_season()]);
	}

	/**
	 * Delete a season entry.
	 */
	public static function delete_season(int $id): void
	{
		if (AppContext::get_current_user()->is_readonly())
        {
            $controller = PHPBoostErrors::user_in_read_only();
            DispatchManager::redirect($controller);
        }
		self::$db_querier->delete(ScmSetup::$scm_season_table, 'WHERE id_season = :id', ['id' => $id]);

		// self::$db_querier->delete(DB_TABLE_EVENTS, 'WHERE module=:module AND id_in_module=:id', ['module' => 'scm', 'id_season' => $id]);
	}

	/**
	 * Return the item with all its properties from its id.
	 * @param int $id Item identifier
	 */
	public static function get_season(int $id): ScmSeason
	{
		$row = self::$db_querier->select_single_row_query('
            SELECT season.*
            FROM ' . ScmSetup::$scm_season_table . ' season
            WHERE season.id_season = :id
            ', [
                'id' => $id
            ]
        );

		$season = new ScmSeason();
		$season->set_properties($row);
		return $season;
	}
}
?>
