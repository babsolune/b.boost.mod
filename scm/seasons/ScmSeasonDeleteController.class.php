<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmSeasonDeleteController extends DefaultModuleController
{
	public function execute(HTTPRequestCustom $request): mixed
	{
		AppContext::get_session()->csrf_get_protect();

		$season = $this->get_season($request);

		if (!$season->is_authorized_to_manage() || AppContext::get_current_user()->is_readonly())
		{
			$error_controller = PHPBoostErrors::user_not_authorized();
			DispatchManager::redirect($error_controller);
		}

		ScmSeasonService::delete_season($season->get_id_season());

		ScmEventService::clear_cache();
		HooksService::execute_hook_action('delete', self::$module_id, $season->get_properties());

		AppContext::get_response()->redirect(($request->get_url_referrer() && !TextHelper::strstr($request->get_url_referrer(), ScmUrlBuilder::manage_seasons()->rel()) ? $request->get_url_referrer() : ScmUrlBuilder::manage_seasons()), StringVars::replace_vars($this->lang['scm.season.message.success.delete'], ['title' => $season->get_season_name()]));
        return null;
	}

	private function get_season(HTTPRequestCustom $request): ?ScmSeason
	{
		$id = $request->get_getint('id', 0);
		if (!empty($id))
		{
			try
            {
				return ScmSeasonService::get_season($id);
			}
            catch (RowNotFoundException $e)
            {
				$error_controller = PHPBoostErrors::unexisting_page();
				DispatchManager::redirect($error_controller);
			}
		}
        return null;
	}
}
?>
