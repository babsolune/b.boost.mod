<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmAjaxRoundRankings extends AbstractController
{
	public function execute(HTTPRequestCustom $request): JSONResponse
	{
        $event_id = $request->get_postint('event_id', 0);
        $result = PersistenceContext::get_querier()->select('
            SELECT content
            FROM ' . ScmSetup::$scm_ranking_table . '
            WHERE ranking_event_id = :event_id',
            ['event_id' => $event_id]
        );
        $response = [];

        while ($row = $result->fetch()) {
            $response[] = [ 
                'row' => $row['content']
                // 'game_id' => $row['game_type'] . $row['game_cluster'] . $row['game_round'] . $row['game_order'],
                // 'game_cluster' => $row['game_cluster'],
                // 'home_score' => $row['game_home_score'],
                // 'away_score' => $row['game_away_score'],
                // 'date' => $row['game_date'],
            ];
        }

		return new JSONResponse($response);
	}
}

?>