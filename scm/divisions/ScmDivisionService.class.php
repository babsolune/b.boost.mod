<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmDivisionService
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
	public static function count_divisions(string $condition = '', array $params = []): int
	{
		return self::$db_querier->count(ScmSetup::$scm_division_table, $condition, $params);
	}

	/**
	 * Create a new entry in the database division table.
	 * @param ScmDivision $division : new ScmDivision
	 */
	public static function add_division(ScmDivision $division): int
	{
		$result = self::$db_querier->insert(ScmSetup::$scm_division_table, $division->get_properties());

		return $result->get_last_inserted_id();
	}

	/**
	 * Update a division entry.
	 * @param ScmDivision $division : ScmDivision to update
	 */
	public static function update_division(ScmDivision $division): void
	{
		self::$db_querier->update(ScmSetup::$scm_division_table, $division->get_properties(), 'WHERE id_division = :id', ['id' => $division->get_id_division()]);
	}

	/**
	 * Delete a division entry.
	 */
	public static function delete_division(int $id): void
	{
		if (AppContext::get_current_user()->is_readonly())
        {
            $controller = PHPBoostErrors::user_in_read_only();
            DispatchManager::redirect($controller);
        }
        foreach(ScmEventService::get_events() as $event)
        {
            if ($event['division_id'] == $id)
            {
                ScmEventService::delete($event['id']);
            }
        }
		self::$db_querier->delete(ScmSetup::$scm_division_table, 'WHERE id_division = :id', ['id' => $id]);
	}

	/**
	 * Return the item with all its properties from its id.
	 * @param int $id Item identifier
	 */
	public static function get_division(int $id): ScmDivision
	{
		$row = self::$db_querier->select_single_row_query('
            SELECT division.*
            FROM ' . ScmSetup::$scm_division_table . ' division
            WHERE division.id_division = :id
            ', [
                'id' => $id
            ]
        );

		$division = new ScmDivision();
		$division->set_properties($row);
		return $division;
	}
}
?>
