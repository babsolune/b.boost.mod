<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmUrlBuilder
{
	private static string $dispatcher = '/scm';

	public static function configuration(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/config');
	}

################################ Categories
	public static function display_category(int $id, string $rewrited_name, int|string $page = 1, int|string $subcategories_page = 1): Url
	{
        $category = $id . '-' . $rewrited_name . '/';
		$page = $page !== 1 || $subcategories_page !== 1 ? $page . '/' : '';
		$subcategories_page = $subcategories_page !== 1 ? $subcategories_page . '/' : '';
		return DispatchManager::get_url(self::$dispatcher, '/' . $category . $page . $subcategories_page);
	}

################################ Events
	public static function manage(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/manage/');
	}

	public static function add(?int $id_category = null): Url
	{
		$id_category = !empty($id_category) ? $id_category . '/' : '';
		return DispatchManager::get_url(self::$dispatcher, '/add/' . $id_category);
	}

	public static function edit(int $event_id, string $event_slug): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/edit/');
	}

	public static function delete(int $event_id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '/delete/?' . 'token=' . AppContext::get_session()->get_token());
	}

################################ Clubs
	public static function manage_clubs(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/clubs/manage/');
	}

	public static function add_club(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/club/add/');
	}

	public static function edit_club(int $club_id, string $club_slug): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/club/' . $club_id . '-' . $club_slug . '/edit/');
	}

    public static function delete_club(int $club_id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/club/' . $club_id . '/delete/?' . 'token=' . AppContext::get_session()->get_token());
	}

    public static function display_clubs(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/clubs/list/');
	}

    public static function display_club(int $club_id, string $club_slug): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/club/' . $club_id . '-' . $club_slug);
	}

	public static function visit_club(int $club_id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/club/visit/' . $club_id);
	}

################################ Seasons
	public static function manage_seasons(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/season/manage/');
	}

	public static function add_season(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/season/add/');
	}

	public static function edit_season(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/season/' . $id . '/edit/');
	}

	public static function delete_season(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/season/' . $id . '/delete/?' . 'token=' . AppContext::get_session()->get_token());
	}

	public static function season_list(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/season/list/');
	}

################################ Divisions
	public static function manage_divisions(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/division/manage/');
	}

	public static function add_division(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/division/add/');
	}

	public static function edit_division(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/division/' . $id . '/edit/');
	}

	public static function delete_division(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/division/' . $id . '/delete/?' . 'token=' . AppContext::get_session()->get_token());
	}

################################ Display
    public static function event_home(int $event_id, string $event_slug): Url
	{
        $event_home = ScmEventService::get_event($event_id)->get_event_type() == ScmEvent::PRACTICE ? '/practice/' : '/informations/';
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . $event_home);
	}

    // Groups
	public static function display_groups_rounds(int $event_id, string $event_slug, int $group = 1): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/group/' . $group . '/');
	}

    // Brackets
	public static function display_brackets_rounds(int $event_id, string $event_slug): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/bracket/');
	}

    // Practice
	public static function display_practice(int $event_id, string $event_slug): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/practice/');
	}

    // Days ranking
	public static function display_days_ranking(int $event_id, string $event_slug, string $section = '', int $cluster = 0): Url
	{
        $section = !empty($section) ? '/' . $section . '/' : '';
        $cluster = !empty($cluster) ? '/' . $cluster : '';
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/ranking/' . $section . $cluster);
	}

    // Days calendar
	public static function display_day_calendar(int $event_id, string $event_slug, int $cluster = 0): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/calendar/matchday/' . $cluster . '/');
	}

    // Days calendar full
	public static function display_days_calendar(int $event_id, string $event_slug): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/calendar/full/');
	}

    // Days checker
	public static function days_checker(int $event_id, string $event_slug): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/calendar/checker/');
	}

    // Delayed games in an event
	public static function days_delayed(int $event_id, string $event_slug): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/calendar/delayed/');
	}

    // All delayed games
	public static function late_games(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/delayed/');
	}

    // Team calendar
	public static function display_team_calendar(int $event_id, string $event_slug, int $team_id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/calendar/team/' . $team_id);
	}

################################ Setup
    // Teams
	public static function edit_teams(int $event_id, string $event_slug): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/teams/');
	}

    // Params
	public static function edit_params(int $event_id, string $event_slug): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/params/');
	}

################################ Edit
    // Days
    // Edit days and build days games list
	public static function edit_days(int $event_id, string $event_slug): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/builder/matchdays/');
	}
    // Edit days games
	public static function edit_days_games(int $event_id, string $event_slug, $cluster = 1): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/edit/matchdays/' . $cluster . '/');
	}

    // Groups
    // Edit groups and build group games list
	public static function edit_groups(int $event_id, string $event_slug): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/builder/groups/');
	}

    // Edit groups games
	public static function edit_groups_games(int $event_id, string $event_slug, int $cluster = 1): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/edit/groups/' . $cluster . '/');
	}

    // Bracket
    // Edit bracket and build bracket games list
	public static function edit_brackets(int $event_id, string $event_slug): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/builder/brackets/');
	}
    // Edit bracket games
	public static function edit_brackets_games(int $event_id, string $event_slug, ?int $cluster = 1): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/edit/brackets/' . $cluster . '/');
	}

    // Bracket
    // Edit bracket and build bracket games list
	public static function edit_practice(int $event_id, string $event_slug): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/builder/practice/');
	}
    // Edit bracket games
	public static function edit_practice_games(int $event_id, string $event_slug): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/edit/practice/');
	}

    // Edit details games
	public static function edit_details_game(int $event_id, string $event_slug, string$type, int $cluster, int $round, int $order): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $event_id . '-' . $event_slug . '/details/' . $type . '/' . $cluster . '/' . $round . '/' . $order);
	}

################################ Main Controllers
	public static function dead_link(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/dead_link/' . $id);
	}

	public static function display_event_list(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/event_list/');
	}

	public static function display_game_list(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/game_list/');
	}

	public static function ajax_game_form(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/ajax_game_form/');
	}

	public static function ajax_game_format(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/ajax_game_format/');
	}

	public static function ajax_cluster(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/ajax_cluster/');
	}

	public static function ajax_round_rankings(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/ajax_round_rankings/');
	}

	public static function home(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/');
	}
}
?>
