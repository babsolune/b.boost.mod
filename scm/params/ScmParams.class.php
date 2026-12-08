<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmParams
{
	private int $id_params = 0;
	private int $params_event_id;
	private int $games_number = 0;
	private int $groups_number = 0;
	private int $teams_per_group = 0;
	private bool $hat_ranking;
	private int $hat_days = 0;
	private bool $fill_games;
	private bool $looser_bracket;
	private int $brackets_number = 0;
	private bool $display_playgrounds;
	private int $victory_points;
	private int $draw_points;
	private int $loss_points;
	private int $promotion;
	private int $playoff_prom;
	private int $playoff_releg;
	private int $relegation;
	private int $fairplay_yellow;
	private int $fairplay_red;
	private string $bonus;

	private string $ranking_crit_1;
	private string $ranking_crit_2;
	private string $ranking_crit_3;
	private string $ranking_crit_4;
	private string $ranking_crit_5;
	private string $ranking_crit_6;
	private string $ranking_crit_7;
	private string $ranking_crit_8;
	private string $ranking_crit_9;
	private string $ranking_crit_10;

	private string $finals_type;
	private int $rounds_number = 0;
	private bool $draw_games;
	private bool $has_overtime;
	private int $overtime_duration;
	private bool $third_place;
	private bool $golden_goal;
	private bool $silver_goal;

	private int $game_duration;
	private int $favorite_team_id;

    const FINALS_DIRECT   = 'finals_direct';
    const FINALS_ROUND   = 'finals_round';
    const FINALS_RANKING = 'finals_ranking';

    const FORFEIT = 'forfeit';
    const EXEMPT = 'exempt';

    const BONUS_SINGLE   = 'single';
    const BONUS_DOUBLE   = 'double';

	public function get_id_params(): int
    {
		return $this->id_params;
	}

	public function set_id_params(int $id_params): void
    {
		$this->id_params = $id_params;
	}

	public function get_params_event_id(): int
    {
		return $this->params_event_id;
	}

	public function set_params_event_id(int $params_event_id): void
    {
		$this->params_event_id = $params_event_id;
	}

	public function get_games_number(): int
    {
		return $this->games_number;
	}

	public function set_games_number(int $games_number): void
    {
		$this->games_number = $games_number;
	}

	public function get_groups_number(): int
    {
		return $this->groups_number;
	}

	public function set_groups_number(int $groups_number): void
    {
		$this->groups_number = $groups_number;
	}

	public function get_teams_per_group(): int
    {
		return $this->teams_per_group;
	}

	public function set_teams_per_group(int $teams_per_group): void
    {
		$this->teams_per_group = $teams_per_group;
	}

	public function get_hat_ranking(): bool
    {
		return $this->hat_ranking;
	}

	public function set_hat_ranking(bool $hat_ranking): void
    {
		$this->hat_ranking = $hat_ranking;
	}

	public function get_hat_days(): int
    {
		return $this->hat_days;
	}

	public function set_hat_days(int $hat_days): void
    {
		$this->hat_days = $hat_days;
	}

	public function get_fill_games(): bool
    {
		return $this->fill_games;
	}

	public function set_fill_games(bool $fill_games): void
    {
		$this->fill_games = $fill_games;
	}

	public function get_looser_bracket(): bool
    {
		return $this->looser_bracket;
	}

	public function set_looser_bracket(bool $looser_bracket): void
    {
		$this->looser_bracket = $looser_bracket;
	}

	public function get_brackets_number(): int
    {
		return $this->brackets_number;
	}

	public function set_brackets_number(int $brackets_number): void
    {
		$this->brackets_number = $brackets_number;
	}

	public function get_display_playgrounds(): bool
    {
		return $this->display_playgrounds;
	}

	public function set_display_playgrounds(bool $display_playgrounds): void
    {
		$this->display_playgrounds = $display_playgrounds;
	}

	public function get_victory_points(): int
    {
		return $this->victory_points;
	}

	public function set_victory_points(int $victory_points): void
    {
		$this->victory_points = $victory_points;
	}

	public function get_draw_points(): int
    {
		return $this->draw_points;
	}

	public function set_draw_points(int $draw_points): void
    {
		$this->draw_points = $draw_points;
	}

	public function get_loss_points(): int
    {
		return $this->loss_points;
	}

	public function set_loss_points(int $loss_points): void
    {
		$this->loss_points = $loss_points;
	}

	public function get_promotion(): int
    {
		return $this->promotion;
	}

	public function set_promotion(int $promotion): void
    {
		$this->promotion = $promotion;
	}

	public function get_playoff_prom(): int
    {
		return $this->playoff_prom;
	}

	public function set_playoff_prom(int $playoff_prom): void
    {
		$this->playoff_prom = $playoff_prom;
	}

	public function get_playoff_releg(): int
    {
		return $this->playoff_releg;
	}

	public function set_playoff_releg(int $playoff_releg): void
    {
		$this->playoff_releg = $playoff_releg;
	}

	public function get_relegation(): int
    {
		return $this->relegation;
	}

	public function set_relegation(int $relegation): void
    {
		$this->relegation = $relegation;
	}

	public function get_fairplay_yellow(): int
    {
		return $this->fairplay_yellow;
	}

	public function set_fairplay_yellow(int $fairplay_yellow): void
    {
		$this->fairplay_yellow = $fairplay_yellow;
	}

	public function get_fairplay_red(): int
    {
		return $this->fairplay_red;
	}

	public function set_fairplay_red(int $fairplay_red): void
    {
		$this->fairplay_red = $fairplay_red;
	}

	public function get_bonus(): string
    {
		return $this->bonus;
	}

	public function set_bonus(string $bonus): void
    {
		$this->bonus = $bonus;
	}

	public function get_ranking_crit_1(): string
    {
		return $this->ranking_crit_1;
	}

	public function set_ranking_crit_1(string $ranking_crit_1): void
    {
		$this->ranking_crit_1 = $ranking_crit_1;
	}

	public function get_ranking_crit_2(): string
    {
		return $this->ranking_crit_2;
	}

	public function set_ranking_crit_2(string $ranking_crit_2): void
    {
		$this->ranking_crit_2 = $ranking_crit_2;
	}

	public function get_ranking_crit_3(): string
    {
		return $this->ranking_crit_3;
	}

	public function set_ranking_crit_3(string $ranking_crit_3): void
    {
		$this->ranking_crit_3 = $ranking_crit_3;
	}

	public function get_ranking_crit_4(): string
    {
		return $this->ranking_crit_4;
	}

	public function set_ranking_crit_4(string $ranking_crit_4): void
    {
		$this->ranking_crit_4 = $ranking_crit_4;
	}

	public function get_ranking_crit_5(): string
    {
		return $this->ranking_crit_5;
	}

	public function set_ranking_crit_5(string $ranking_crit_5): void
    {
		$this->ranking_crit_5 = $ranking_crit_5;
	}

	public function get_ranking_crit_6(): string
    {
		return $this->ranking_crit_6;
	}

	public function set_ranking_crit_6(string $ranking_crit_6): void
    {
		$this->ranking_crit_6 = $ranking_crit_6;
	}

	public function get_ranking_crit_7(): string
    {
		return $this->ranking_crit_7;
	}

	public function set_ranking_crit_7(string $ranking_crit_7): void
    {
		$this->ranking_crit_7 = $ranking_crit_7;
	}

	public function get_ranking_crit_8(): string
    {
		return $this->ranking_crit_8;
	}

	public function set_ranking_crit_8(string $ranking_crit_8): void
    {
		$this->ranking_crit_8 = $ranking_crit_8;
	}

	public function get_ranking_crit_9(): string
    {
		return $this->ranking_crit_9;
	}

	public function set_ranking_crit_9(string $ranking_crit_9): void
    {
		$this->ranking_crit_9 = $ranking_crit_9;
	}

	public function get_ranking_crit_10(): string
    {
		return $this->ranking_crit_10;
	}

	public function set_ranking_crit_10(string $ranking_crit_10): void
    {
		$this->ranking_crit_10 = $ranking_crit_10;
	}

	public function get_game_duration(): int
    {
		return $this->game_duration;
	}

	public function set_game_duration(int $game_duration): void
    {
		$this->game_duration = $game_duration;
	}

	public function get_finals_type(): string
    {
		return $this->finals_type;
	}

	public function set_finals_type(string $finals_type): void
    {
		$this->finals_type = $finals_type;
	}

	public function get_rounds_number(): int
    {
		return $this->rounds_number;
	}

	public function set_rounds_number(int $rounds_number): void
    {
		$this->rounds_number = $rounds_number;
	}

	public function get_draw_games(): bool
    {
		return $this->draw_games;
	}

	public function set_draw_games(bool $draw_games): void
    {
		$this->draw_games = $draw_games;
	}

	public function get_has_overtime(): bool
    {
		return $this->has_overtime;
	}

	public function set_has_overtime(bool $has_overtime): void
    {
		$this->has_overtime = $has_overtime;
	}

	public function get_overtime_duration(): int
    {
		return $this->overtime_duration;
	}

	public function set_overtime_duration(int $overtime_duration): void
    {
		$this->overtime_duration = $overtime_duration;
	}

	public function get_third_place(): bool
    {
		return $this->third_place;
	}

	public function set_third_place(bool $third_place): void
    {
		$this->third_place = $third_place;
	}

	public function get_golden_goal(): bool
    {
		return $this->golden_goal;
	}

	public function set_golden_goal(bool $golden_goal): void
    {
		$this->golden_goal = $golden_goal;
	}

	public function get_silver_goal(): bool
    {
		return $this->silver_goal;
	}

	public function set_silver_goal(bool $silver_goal): void
    {
		$this->silver_goal = $silver_goal;
	}

	public function get_favorite_team_id(): int
    {
		return $this->favorite_team_id;
	}

	public function set_favorite_team_id(int $favorite_team_id): void
    {
		$this->favorite_team_id = $favorite_team_id;
	}

	public function is_authorized_to_manage_params(): bool
    {
		return ScmAuthorizationsService::check_authorizations()->manage_events();
	}

	public function get_properties(): array
    {
		return [
			'id_params'           => $this->get_id_params(),
			'params_event_id'     => $this->get_params_event_id(),
			'games_number'        => $this->get_games_number(),
			'groups_number'       => $this->get_groups_number(),
			'teams_per_group'     => $this->get_teams_per_group(),
			'hat_ranking'         => $this->get_hat_ranking(),
			'hat_days'            => $this->get_hat_days(),
			'fill_games'          => $this->get_fill_games(),
			'looser_bracket'      => $this->get_looser_bracket(),
			'brackets_number'     => $this->get_brackets_number(),
			'display_playgrounds' => $this->get_display_playgrounds(),
			'victory_points'      => $this->get_victory_points(),
			'draw_points'         => $this->get_draw_points(),
			'loss_points'         => $this->get_loss_points(),
			'promotion'           => $this->get_promotion(),
			'playoff_prom'        => $this->get_playoff_prom(),
			'playoff_releg'       => $this->get_playoff_releg(),
			'relegation'          => $this->get_relegation(),
			'fairplay_yellow'     => $this->get_fairplay_yellow(),
			'fairplay_red'        => $this->get_fairplay_red(),
			'bonus'               => $this->get_bonus(),
			'ranking_crit_1'      => $this->get_ranking_crit_1(),
			'ranking_crit_2'      => $this->get_ranking_crit_2(),
			'ranking_crit_3'      => $this->get_ranking_crit_3(),
			'ranking_crit_4'      => $this->get_ranking_crit_4(),
			'ranking_crit_5'      => $this->get_ranking_crit_5(),
			'ranking_crit_6'      => $this->get_ranking_crit_6(),
			'ranking_crit_7'      => $this->get_ranking_crit_7(),
			'ranking_crit_8'      => $this->get_ranking_crit_8(),
			'ranking_crit_9'      => $this->get_ranking_crit_9(),
			'ranking_crit_10'     => $this->get_ranking_crit_10(),
			'game_duration'       => $this->get_game_duration(),
			'finals_type'         => $this->get_finals_type(),
			'rounds_number'       => $this->get_rounds_number(),
			'draw_games'          => $this->get_draw_games(),
			'has_overtime'        => $this->get_has_overtime(),
			'overtime_duration'   => $this->get_overtime_duration(),
			'third_place'         => $this->get_third_place(),
			'golden_goal'         => $this->get_golden_goal(),
			'silver_goal'         => $this->get_silver_goal(),
			'favorite_team_id'    => $this->get_favorite_team_id(),
        ];
	}

	public function set_properties(array $properties): void
    {
		$this->id_params           = $properties['id_params'];
		$this->params_event_id     = $properties['params_event_id'];
		$this->games_number        = $properties['games_number'] ?? 0;
		$this->groups_number       = $properties['groups_number'] ?? 0;
		$this->teams_per_group     = $properties['teams_per_group'] ?? 0;
		$this->hat_ranking         = $properties['hat_ranking'];
		$this->hat_days            = $properties['hat_days'] ?? 0;
		$this->fill_games          = $properties['fill_games'];
		$this->looser_bracket      = $properties['looser_bracket'];
		$this->brackets_number     = $properties['brackets_number'] ?? 0;
		$this->display_playgrounds = $properties['display_playgrounds'];
		$this->victory_points      = $properties['victory_points'];
		$this->draw_points         = $properties['draw_points'];
		$this->loss_points         = $properties['loss_points'];
		$this->promotion           = $properties['promotion'];
		$this->playoff_prom        = $properties['playoff_prom'];
		$this->playoff_releg       = $properties['playoff_releg'];
		$this->relegation          = $properties['relegation'];
		$this->fairplay_yellow     = $properties['fairplay_yellow'];
		$this->fairplay_red        = $properties['fairplay_red'];
		$this->bonus               = $properties['bonus'];
		$this->ranking_crit_1      = $properties['ranking_crit_1'];
		$this->ranking_crit_2      = $properties['ranking_crit_2'];
		$this->ranking_crit_3      = $properties['ranking_crit_3'];
		$this->ranking_crit_4      = $properties['ranking_crit_4'];
		$this->ranking_crit_5      = $properties['ranking_crit_5'];
		$this->ranking_crit_6      = $properties['ranking_crit_6'];
		$this->ranking_crit_7      = $properties['ranking_crit_7'];
		$this->ranking_crit_8      = $properties['ranking_crit_8'];
		$this->ranking_crit_9      = $properties['ranking_crit_9'];
		$this->ranking_crit_10     = $properties['ranking_crit_10'];
		$this->game_duration       = $properties['game_duration'];
		$this->finals_type         = $properties['finals_type'];
		$this->rounds_number       = $properties['rounds_number'] ?? 0;
		$this->draw_games          = $properties['draw_games'];
		$this->has_overtime        = $properties['has_overtime'];
		$this->overtime_duration   = $properties['overtime_duration'];
		$this->third_place         = $properties['third_place'];
		$this->golden_goal         = $properties['golden_goal'];
		$this->silver_goal         = $properties['silver_goal'];
		$this->favorite_team_id    = $properties['favorite_team_id'];
	}

	public function init_default_properties(): void
    {
        $this->ranking_crit_1 = 'points_gen';
        $this->finals_type    = 'finals_round';
        $this->promotion      = 0;
        $this->playoff_prom   = 0;
        $this->playoff_releg  = 0;
        $this->relegation     = 0;
	}
}
?>
