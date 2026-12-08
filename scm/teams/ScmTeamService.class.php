<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmTeamService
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
	public static function count_teams(string $condition = '', array $params = []): int
	{
		return self::$db_querier->count(ScmSetup::$scm_team_table, $condition, $params);
	}

	/**
	 * Create a new entry in the database team table.
	 * @param ScmTeam $team : new ScmTeam
	 */
	public static function add_team(ScmTeam $team): int
	{
		$result = self::$db_querier->insert(ScmSetup::$scm_team_table, $team->get_properties());

		return $result->get_last_inserted_id();
	}

	/**
	 * Update a team entry.
	 * @param ScmTeam $team : ScmTeam to update
	 */
	public static function update_team(ScmTeam $team): void
	{
		self::$db_querier->update(ScmSetup::$scm_team_table, $team->get_properties(), 'WHERE id_team=:id', ['id' => $team->get_id_team()]);
	}

	/**
	 * Update a team entry.
	 */
	public static function update_team_group(int $id, int $group, int $order): void
	{
		self::$db_querier->update(ScmSetup::$scm_team_table, ['team_group' => $group, 'team_order' => $order], 'WHERE id_team = :id', ['id' => $id]);
	}

	/**
	 * Update a team entry.
	 */
	public static function update_team_penalty(int $id, int $penalty): void
	{
        if (empty($penalty)) $penalty = 0;
		self::$db_querier->update(ScmSetup::$scm_team_table, ['team_penalty' => $penalty], 'WHERE id_team = :id', ['id' => $id]);
	}

	/**
	 * Update a team entry.
	 */
	public static function update_team_status(int $id, string $status): void
	{
        self::$db_querier->update(ScmSetup::$scm_team_table, ['team_status' => $status], 'WHERE id_team = :id', ['id' => $id]);
	}

    public static function get_event_team_status(int $id): string
    {
        return self::get_team($id)->get_team_status();
    }

	/**
	 * Delete a team entry.
	 */
	public static function delete_team(int $event_id, int $club_id): void
	{
        self::$db_querier->delete(ScmSetup::$scm_team_table, 'WHERE team_event_id = :event_id AND team_club_id = :club_id', ['event_id' => $event_id, 'club_id' => $club_id]);
	}

	/**
	 * Delete a team entry.
	 */
	public static function delete_teams(int $id): void
	{
        $teams = self::get_teams($id);
        foreach ($teams as $team)
        {
            self::$db_querier->delete(ScmSetup::$scm_team_table, 'WHERE team_event_id = :id', ['id' => $id]);
        }
	}

	/**
	 * Return the item with all its properties from its id.
	 * @param int $id Item identifier
	 */
	public static function get_team(int $id): ?ScmTeam
	{
        if($id !== 0)
        {
            $row = self::$db_querier->select_single_row_query('
                SELECT teams.*
                FROM ' . ScmSetup::$scm_team_table . ' teams
                WHERE teams.id_team = :id
                ', [
                    'id' => $id
                ]
            );

            $team = new ScmTeam();
            $team->set_properties($row);
            return $team;
        }
        return null;
	}

	/**
	 * Return the item with all its properties from its id.
	 * @param int $event_id Item identifier
	 */
	public static function get_teams(int $event_id)
	{
		$results = self::$db_querier->select('
            SELECT teams.*, clubs.*
            FROM ' . ScmSetup::$scm_team_table . ' teams
            LEFT JOIN ' . ScmSetup::$scm_club_table . ' clubs ON clubs.id_club = teams.team_club_id
            WHERE teams.team_event_id = :id
            ORDER BY clubs.club_name
            ', [
                'id' => $event_id
            ]
        );

        $teams = [];
        while($row = $results->fetch())
        {
            $teams[] = $row;
        }
        return $teams;
	}

	public static function get_team_in_group(int $event_id, int $group, int $order): ?ScmTeam
	{
        $team_numbers = [];
        foreach (ScmTeamService::get_teams($event_id) as $team_group)
        {
            $team_numbers[] = $team_group['team_group'].$team_group['team_order'];
        }

        if (in_array($group.$order, $team_numbers))
        {
            $row = self::$db_querier->select_single_row_query('SELECT teams.*
                FROM ' . ScmSetup::$scm_team_table . ' teams
                WHERE teams.team_event_id = :id
                AND teams.team_group = :group
                AND teams.team_order = :order', [
                    'id' => $event_id,
                    'group' => $group,
                    'order' => $order
                ]
            );
            $team = new ScmTeam();
            $team->set_properties($row);

            return $team;
        }
        return null;
	}

	public static function get_teams_number(int $event_id): int
	{
		return count(self::get_teams($event_id));
	}

    public static function get_team_name(int $team_id): string
	{
        $club = ScmClubCache::load();
        $team = self::get_team($team_id);
		return $club->get_club_name($team->get_team_club_id());
	}

    public static function get_team_logo(int $team_id): string
	{
		$club_cache = ScmClubCache::load();
        $team = self::get_team($team_id);
        $club = $club_cache->get_club($team->get_team_club_id());
        if (!isset($club))
        {
            return '';
        }
        $real_id = $club['club_sub'] ? $club['club_master'] : $club['id_club'];
        return $club_cache->get_club_shield($real_id);
	}

    public static function get_team_link(int $team_id): string
	{
		$club_cache = ScmClubCache::load();
        $team = self::get_team($team_id);
        $club = $club_cache->get_club($team->get_team_club_id());
        if (!isset($club))
        {
            return '';
        }
        $real_id = $club['club_sub'] ? $club['club_master'] : $club['id_club'];
        $real_slug = $club['club_sub'] ? ScmClubService::get_club($club['club_master'])->get_club_slug() : $club['club_slug'];

        return ScmUrlBuilder::display_club((int)$real_id, (string)$real_slug)->rel();
	}
}
?>
