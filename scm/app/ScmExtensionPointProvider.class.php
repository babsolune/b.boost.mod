<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmExtensionPointProvider extends ModuleExtensionPointProvider
{
	public function home_page(): ?DefaultHomePageDisplay
	{
        $config = ScmConfig::load();
        if ($config->get_homepage() == ScmConfig::EVENT_LIST)
        {
            return new DefaultHomePageDisplay($this->get_id(), ScmCurrentEventsController::get_view());
        }
        elseif ($config->get_homepage() == ScmConfig::GAME_LIST)
        {
            return new DefaultHomePageDisplay($this->get_id(), ScmAroundGamesController::get_view());
        }
        elseif ($config->get_homepage() == ScmConfig::CATEGORIES)
        {
            return new DefaultHomePageDisplay($this->get_id(), ScmCategoryController::get_view());
        }
        return null;
	}

    public function menus(): ModuleMenus
    {
        return new ModuleMenus([
            new ScmMiniNextGame(),
            new ScmMiniPrevGame()
        ]);
    }

    public function js_files(): ModuleJsFiles
    {
        $js_file = new ModuleJsFiles();
        $js_file->adding_running_module_displayed_file('chart.min.js');
        $js_file->adding_running_module_displayed_file('scm.loader.js');
        $js_file->adding_running_module_displayed_file('scm.width.js');
        $js_file->adding_running_module_displayed_file('scm.highlight.js');
        $js_file->adding_running_module_displayed_file('scm.event.home.js');
        $js_file->adding_running_module_displayed_file('scm.events.current.js');
        return $js_file;
    }

	public function lobby(): array
	{
		return [new ScmLobbyProvider()];
	}

    public function user(): mixed
    {
        return false;
    }
}
?>
