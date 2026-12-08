<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.1 - 2024 06 12
*/

class ScmVisitClubController extends AbstractController
{
	private mixed $item = null;

	public function execute(HTTPRequestCustom $request): mixed
	{
		$id = $request->get_getint('club_id', 0);

		if (!empty($id))
		{
			try
            {
				$this->item = ScmClubService::get_club($id);
			}
            catch (RowNotFoundException $e)
            {
				$error_controller = PHPBoostErrors::unexisting_page();
				DispatchManager::redirect($error_controller);
			}
		}

		if ($this->item !== null)
		{
			AppContext::get_response()->redirect($this->item->get_club_website()->absolute());
		}
		else
		{
			$error_controller = PHPBoostErrors::unexisting_page();
			DispatchManager::redirect($error_controller);
		}
        return null;
	}
}
?>
