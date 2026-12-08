<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 07 02
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmGame
{
    private $id_game;
    private $game_event_id;
    private $game_type;
    private $game_cluster;
    private $game_round;
    private $game_order;
    private $game_playground;
    private $game_home_id;
    private $game_home_score;
    private $game_home_pen;
    private $game_home_off_bonus;
    private $game_home_def_bonus;
    private $game_home_goals;
    private $game_home_yellow;
    private $game_home_red;
    private $game_home_empty;
    private $game_home_forfeit;
    private $game_away_id;
    private $game_away_score;
    private $game_away_def_bonus;
    private $game_away_off_bonus;
    private $game_away_pen;
    private $game_away_goals;
    private $game_away_yellow;
    private $game_away_red;
    private $game_away_empty;
    private $game_away_forfeit;
    private $game_date;
    private $game_video;
    private $game_summary;
    private $game_status;
    private $game_stadium;
    private $game_stadium_name;

    const RESERVE = 'reserve';
    const DELAYED = 'delayed';
    const STOPPED = 'stopped';

    public function get_id_game(): mixed{
        return $this->id_game;
    }

    public function set_id_game(mixed $id_game): void {
        $this->id_game = $id_game;
    }

    public function get_game_event_id(): mixed{
        return $this->game_event_id;
    }

    public function set_game_event_id(mixed $game_event_id): void {
        $this->game_event_id = $game_event_id;
    }

    public function get_game_type(): mixed{
        return $this->game_type;
    }

    public function set_game_type(mixed $game_type): void {
        $this->game_type = $game_type;
    }

    public function get_game_cluster(): mixed{
        return $this->game_cluster;
    }

    public function set_game_cluster(mixed $game_cluster): void {
        $this->game_cluster = $game_cluster;
    }

    public function get_game_round(): mixed{
        return $this->game_round;
    }

    public function set_game_round(mixed $game_round): void {
        $this->game_round = $game_round;
    }

    public function get_game_order(): mixed{
        return $this->game_order;
    }

    public function set_game_order(mixed $game_order): void {
        $this->game_order = $game_order;
    }

    public function get_game_playground(): mixed{
        return $this->game_playground;
    }

    public function set_game_playground(mixed $game_playground): void {
        $this->game_playground = $game_playground;
    }

    public function get_game_home_id(): mixed{
        return $this->game_home_id;
    }

    public function set_game_home_id(mixed $game_home_id): void {
        $this->game_home_id = $game_home_id;
    }

    public function get_game_home_score(): mixed{
        return $this->game_home_score;
    }

    public function set_game_home_score(mixed $game_home_score): void {
        $this->game_home_score = $game_home_score;
    }

    public function get_game_home_pen(): mixed{
        return $this->game_home_pen;
    }

    public function set_game_home_pen(mixed $game_home_pen): void {
        $this->game_home_pen = $game_home_pen;
    }

    public function get_game_home_off_bonus(): mixed{
        return $this->game_home_off_bonus;
    }

    public function set_game_home_off_bonus(mixed $game_home_off_bonus): void {
        $this->game_home_off_bonus = $game_home_off_bonus;
    }

    public function get_game_home_def_bonus(): mixed{
        return $this->game_home_def_bonus;
    }

    public function set_game_home_def_bonus(mixed $game_home_def_bonus): void {
        $this->game_home_def_bonus = $game_home_def_bonus;
    }

	public function add_game_home_goals(mixed $game_home_goals): void{
		$this->game_home_goals[] = $game_home_goals;
	}

    public function get_game_home_goals(): mixed{
        return $this->game_home_goals;
    }

    public function set_game_home_goals(mixed $game_home_goals): void {
        $this->game_home_goals = $game_home_goals;
    }

	public function add_game_home_yellow(mixed $game_home_yellow): void{
		$this->game_home_yellow[] = $game_home_yellow;
	}

    public function get_game_home_yellow(): mixed{
        return $this->game_home_yellow;
    }

    public function set_game_home_yellow(mixed $game_home_yellow): void {
        $this->game_home_yellow = $game_home_yellow;
    }

	public function add_game_home_red(mixed $game_home_red): void{
		$this->game_home_red[] = $game_home_red;
	}

    public function get_game_home_red(): mixed{
        return $this->game_home_red;
    }

    public function set_game_home_red(mixed $game_home_red): void {
        $this->game_home_red = $game_home_red;
    }

    public function get_game_home_empty(): mixed{
        return $this->game_home_empty;
    }

    public function set_game_home_empty(mixed $game_home_empty): void {
        $this->game_home_empty = $game_home_empty;
    }

    public function get_game_home_forfeit(): mixed{
        return $this->game_home_forfeit;
    }

    public function set_game_home_forfeit(mixed $game_home_forfeit): void {
        $this->game_home_forfeit = $game_home_forfeit;
    }

    public function get_game_away_id(): mixed{
        return $this->game_away_id;
    }

    public function set_game_away_id(mixed $game_away_id): void {
        $this->game_away_id = $game_away_id;
    }

    public function get_game_away_score(): mixed{
        return $this->game_away_score;
    }

    public function set_game_away_score(mixed $game_away_score): void {
        $this->game_away_score = $game_away_score;
    }

    public function get_game_away_pen(): mixed{
        return $this->game_away_pen;
    }

    public function set_game_away_pen(mixed $game_away_pen): void {
        $this->game_away_pen = $game_away_pen;
    }

    public function get_game_away_off_bonus(): mixed{
        return $this->game_away_off_bonus;
    }

    public function set_game_away_off_bonus(mixed $game_away_off_bonus): void {
        $this->game_away_off_bonus = $game_away_off_bonus;
    }

    public function get_game_away_def_bonus(): mixed{
        return $this->game_away_def_bonus;
    }

    public function set_game_away_def_bonus(mixed $game_away_def_bonus): void {
        $this->game_away_def_bonus = $game_away_def_bonus;
    }

	public function add_game_away_goals(mixed $game_away_goals): void{
		$this->game_away_goals[] = $game_away_goals;
	}

    public function get_game_away_goals(): mixed{
        return $this->game_away_goals;
    }

    public function set_game_away_goals(mixed $game_away_goals): void {
        $this->game_away_goals = $game_away_goals;
    }

	public function add_game_away_yellow(mixed $game_away_yellow): void{
		$this->game_away_yellow[] = $game_away_yellow;
	}

    public function get_game_away_yellow(): mixed{
        return $this->game_away_yellow;
    }

    public function set_game_away_yellow(mixed $game_away_yellow): void {
        $this->game_away_yellow = $game_away_yellow;
    }

	public function add_game_away_red(mixed $game_away_red): void{
		$this->game_away_red[] = $game_away_red;
	}

    public function get_game_away_red(): mixed{
        return $this->game_away_red;
    }

    public function set_game_away_red(mixed $game_away_red): void {
        $this->game_away_red = $game_away_red;
    }

    public function get_game_away_empty(): mixed{
        return $this->game_away_empty;
    }

    public function set_game_away_empty(mixed $game_away_empty): void {
        $this->game_away_empty = $game_away_empty;
    }

    public function get_game_away_forfeit(): mixed{
        return $this->game_away_forfeit;
    }

    public function set_game_away_forfeit(mixed $game_away_forfeit): void {
        $this->game_away_forfeit = $game_away_forfeit;
    }

    public function get_game_date(): mixed{
        return $this->game_date;
    }

    public function set_game_date(Date $game_date): void{
        $this->game_date = $game_date;
    }

    public function get_game_video(): Url{
		if (!$this->game_video instanceof Url)
			return new Url('');

		return $this->game_video;
    }

    public function set_game_video(Url $game_video): void{
        $this->game_video = $game_video;
    }

    public function get_game_summary(): mixed{
        return $this->game_summary;
    }

    public function set_game_summary(mixed $game_summary): void {
        $this->game_summary = $game_summary;
    }

    public function get_game_status(): mixed{
        return $this->game_status;
    }

    public function set_game_status(mixed $game_status): void {
        $this->game_status = $game_status;
    }

    public function get_game_stadium(): mixed{
        return $this->game_stadium;
    }

    public function set_game_stadium(mixed $game_stadium): void {
        $this->game_stadium = $game_stadium;
    }

    public function get_game_stadium_name(): mixed{
        return $this->game_stadium_name;
    }

    public function set_game_stadium_name(mixed $game_stadium_name): void {
        $this->game_stadium_name = $game_stadium_name;
    }

    // Extra functions
    public function is_exempted_game(): ?bool{
        if (!$this->game_home_id || !$this->game_away_id)
            return null;
        return ScmTeamService::get_team($this->game_home_id)->get_team_status() === ScmParams::EXEMPT || ScmTeamService::get_team($this->game_away_id)->get_team_status() === ScmParams::EXEMPT;
    }

    public function is_forfeit_game(): ?bool{
        if (!$this->game_home_id || !$this->game_away_id)
            return null;
        return ScmTeamService::get_team($this->game_home_id)->get_team_status() === ScmParams::FORFEIT || ScmTeamService::get_team($this->game_away_id)->get_team_status() === ScmParams::FORFEIT;
    }

    public function has_score(): bool{
        return $this->game_home_score != '' && $this->game_away_score != '';
    }

    public function get_event_type(): void{
        return;
    }

    public function get_properties(): array{
		return [
            'id_game'             => $this->get_id_game(),
			'game_event_id'       => $this->get_game_event_id(),
			'game_type'           => $this->get_game_type(),
			'game_cluster'        => $this->get_game_cluster(),
			'game_round'          => $this->get_game_round(),
			'game_order'          => $this->get_game_order(),
			'game_playground'     => $this->get_game_playground(),
			'game_home_id'        => $this->get_game_home_id(),
			'game_home_score'     => $this->get_game_home_score(),
			'game_home_pen'       => $this->get_game_home_pen(),
			'game_home_off_bonus' => $this->get_game_home_off_bonus(),
			'game_home_def_bonus' => $this->get_game_home_def_bonus(),
			'game_home_goals'     => TextHelper::serialize($this->get_game_home_goals()),
			'game_home_yellow'    => TextHelper::serialize($this->get_game_home_yellow()),
			'game_home_red'       => TextHelper::serialize($this->get_game_home_red()),
			'game_home_empty'     => $this->get_game_home_empty(),
			'game_home_forfeit'   => $this->get_game_home_forfeit(),
			'game_away_id'        => $this->get_game_away_id(),
			'game_away_score'     => $this->get_game_away_score(),
			'game_away_pen'       => $this->get_game_away_pen(),
			'game_away_off_bonus' => $this->get_game_away_off_bonus(),
			'game_away_def_bonus' => $this->get_game_away_def_bonus(),
			'game_away_goals'     => TextHelper::serialize($this->get_game_away_goals()),
			'game_away_yellow'    => TextHelper::serialize($this->get_game_away_yellow()),
			'game_away_red'       => TextHelper::serialize($this->get_game_away_red()),
			'game_away_empty'     => $this->get_game_away_empty(),
			'game_away_forfeit'   => $this->get_game_away_forfeit(),
			'game_date'           => $this->get_game_date() !== null ? $this->get_game_date()->get_timestamp() : 0,
			'game_video'          => $this->get_game_video()->relative(),
			'game_summary'        => $this->get_game_summary(),
			'game_status'         => $this->get_game_status(),
			'game_stadium'        => $this->get_game_stadium(),
			'game_stadium_name'   => $this->get_game_stadium_name(),
        ];
	}

	public function set_properties(array $properties): void{
		$this->id_game             = $properties['id_game'];
		$this->game_event_id       = $properties['game_event_id'];
		$this->game_type           = $properties['game_type'];
		$this->game_cluster        = $properties['game_cluster'];
		$this->game_round          = $properties['game_round'];
		$this->game_order          = $properties['game_order'];
		$this->game_playground     = $properties['game_playground'];
		$this->game_home_id        = $properties['game_home_id'];
		$this->game_home_score     = $properties['game_home_score'];
		$this->game_home_pen       = $properties['game_home_pen'];
		$this->game_home_off_bonus = $properties['game_home_off_bonus'];
		$this->game_home_def_bonus = $properties['game_home_def_bonus'];
		$this->game_home_goals     = !empty($properties['game_home_goals']) ? TextHelper::unserialize($properties['game_home_goals']) : [];
		$this->game_home_yellow    = !empty($properties['game_home_yellow']) ? TextHelper::unserialize($properties['game_home_yellow']) : [];
		$this->game_home_red       = !empty($properties['game_home_red']) ? TextHelper::unserialize($properties['game_home_red']) : [];
		$this->game_home_empty     = $properties['game_home_empty'];
		$this->game_home_forfeit   = $properties['game_home_forfeit'];
		$this->game_away_id        = $properties['game_away_id'];
		$this->game_away_score     = $properties['game_away_score'];
		$this->game_away_pen       = $properties['game_away_pen'];
		$this->game_away_off_bonus = $properties['game_away_off_bonus'];
		$this->game_away_def_bonus = $properties['game_away_def_bonus'];
		$this->game_away_goals     = !empty($properties['game_away_goals']) ? TextHelper::unserialize($properties['game_away_goals']) : [];
		$this->game_away_yellow    = !empty($properties['game_away_yellow']) ? TextHelper::unserialize($properties['game_away_yellow']) : [];
		$this->game_away_red       = !empty($properties['game_away_red']) ? TextHelper::unserialize($properties['game_away_red']) : [];
		$this->game_away_empty     = $properties['game_away_empty'];
		$this->game_away_forfeit   = $properties['game_away_forfeit'];
		$this->game_date           = !empty($properties['game_date']) ? new Date($properties['game_date'], Timezone::SERVER_TIMEZONE) : null;
		$this->game_video          = !empty($properties['game_video']) ? new Url($properties['game_video']) : new Url('');
		$this->game_summary        = $properties['game_summary'];
		$this->game_status         = $properties['game_status'];
		$this->game_stadium        = $properties['game_stadium'];
		$this->game_stadium_name   = $properties['game_stadium_name'];
	}

	public function init_default_properties(): void{
        $this->game_date  = new Date();
		$this->game_video = new Url('');
	}

	public function get_template_vars(): array{
        foreach (['game_home_id', 'game_away_id'] as $team_property)
        {
            if ($this->{$team_property})
            {
                try
                {
                    ScmTeamService::get_team($this->{$team_property});
                }
                catch (RowNotFoundException $e)
                {
                    $this->{$team_property} = 0;
                }
            }
        }

        $lang = LangLoader::get_module_langs('scm');
        $c_home_score = $this->game_home_score != '';
        $c_home_pen   = $this->game_home_pen != '';
        $c_away_pen   = $this->game_away_pen != '';
        $c_away_score = $this->game_away_score != '';
        $event_slug   = ScmEventService::get_event_slug($this->game_event_id);
		$summary = FormatingHelper::second_parse($this->game_summary);

        $event = ScmEventService::get_event($this->game_event_id);
        $division = ScmDivisionService::get_division($event->get_division_id());
        $season = ScmSeasonService::get_season($event->get_season_id());
        $category = $event->get_category();

        switch ($this->get_game_status()) {
            case ScmGame::RESERVE :
                $status = $lang['scm.game.form.status.reserve'];
                break;
            case ScmGame::DELAYED :
                $status = $lang['scm.game.form.status.delayed'];
                break;
            case ScmGame::STOPPED :
                $status = $lang['scm.game.form.status.stopped'];
                break;
            case '' :
                $status = '';
                break;
        }

		$address = ScmTeamService::get_team($this->game_home_id) ? (ScmConfig::load()->is_googlemaps_available() && $this->game_stadium ? $this->stadium_map()->display() : $this->game_stadium_name) : '';
		$u_waze = ScmTeamService::get_team($this->game_home_id) ? (ScmConfig::load()->is_googlemaps_available() && $this->game_stadium ? $this->waze_link() : '#') : '#';
        $event = ScmEventService::get_event($this->game_event_id);

        return array_merge(
            Date::get_array_tpl_vars($this->game_date, 'game_date'),
            [
                'C_IS_SUB'        => ScmEventService::is_sub_event($this->game_event_id),
                'MASTER_EVENT'    => ScmEventService::get_master_division($this->game_event_id),
                'U_MASTER_EVENT'  => ScmEventService::get_master_url($this->game_event_id),
                'GAME_DIVISION'   => $division->get_division_name(),
                'GAME_SEASON'     => $season->get_season_name(),
                'GAME_CATEGORY'   => $category->get_name(),
                'U_GAME_CATEGORY' => ScmUrlBuilder::display_category($category->get_id(), $category->get_rewrited_name())->rel(),

                'C_IS_LIVE'       => ScmGameService::is_live($this->game_event_id, $this->id_game),
                'C_STATUS'        => !empty($this->game_status),
                'C_HAS_SCORE'     => $this->has_score(),
                'C_HOME_SCORE'    => $c_home_score,
                'C_AWAY_SCORE'    => $c_away_score,
                'C_HAS_DETAILS'   => $c_home_score || $c_away_score || $address,
                'C_HAS_HOME_LOGO' => $this->game_home_id && ScmTeamService::get_team_logo($this->game_home_id) !== '#',
                'C_HAS_AWAY_LOGO' => $this->game_away_id && ScmTeamService::get_team_logo($this->game_away_id) !== '#',
                'WIN_COLOR'       => ScmConfig::load()->get_promotion_color(),
                'C_HAS_PEN'       => $c_home_pen && $c_away_pen,
                'C_HOME_FAV'      => ScmParamsService::check_fav($this->game_event_id, $this->game_home_id) && $this->game_home_id,
                'C_HOME_WIN'      => $this->game_home_score > $this->game_away_score || $this->game_home_pen > $this->game_away_pen,
                'C_HOME_EMPTY'    => $this->game_home_id == 0,
                'C_HOME_EXEMPT'   => $this->game_home_id && ScmTeamService::get_team($this->game_home_id)->get_team_status() == ScmParams::EXEMPT,
                'C_AWAY_FAV'      => ScmParamsService::check_fav($this->game_event_id, $this->game_away_id) && $this->game_away_id,
                'C_AWAY_WIN'      => $this->game_home_score < $this->game_away_score || $this->game_home_pen < $this->game_away_pen,
                'C_AWAY_EMPTY'    => $this->game_away_id == 0,
                'C_AWAY_EXEMPT'   => $this->game_away_id && ScmTeamService::get_team($this->game_away_id)->get_team_status() == ScmParams::EXEMPT,
                'C_EXEMPT'        => $this->is_exempted_game(),
                'C_TYPE_GROUP'    => $this->game_type == 'G',
                'C_TYPE_BRACKET'  => $this->game_type == 'B',
                'C_TYPE_DAY'      => $this->game_type == 'D',

                'GROUP'          => ScmGroupService::ntl($this->game_cluster),
                'BRACKET'        => ScmBracketService::ntl($this->game_round),
                'DAY'            => $this->game_cluster,
                'U_GROUP'        => ScmUrlBuilder::display_groups_rounds($event->get_id(), $event->get_event_slug(), $this->game_cluster)->rel(),
                'U_EDIT_GROUP'   => ScmUrlBuilder::edit_groups_games($event->get_id(), $event->get_event_slug(), $this->game_cluster)->rel(),
                'U_BRACKET'      => ScmUrlBuilder::display_brackets_rounds($event->get_id(), $event->get_event_slug())->rel(),
                'U_EDIT_BRACKET' => ScmUrlBuilder::edit_brackets_games($event->get_id(), $event->get_event_slug(), $this->game_cluster)->rel(),
                'U_DAY'          => ScmUrlBuilder::display_day_calendar($event->get_id(), $event->get_event_slug(), $this->game_cluster)->rel(),
                'U_EDIT_DAY'     => ScmUrlBuilder::edit_days_games($event->get_id(), $event->get_event_slug(), $this->game_cluster)->rel(),

                'EVENT_NAME'      => ScmEventService::get_event($this->game_event_id)->get_event_name(),
                'U_EVENT'         => ScmUrlBuilder::event_home($this->game_event_id, ScmEventService::get_event_slug($this->game_event_id))->rel(),
                'GAME_ID'         => $this->game_type.$this->game_cluster.$this->game_round.$this->game_order,
                'GAME_TYPE'       => $this->game_type,
                'GAME_CLUSTER'    => $this->game_cluster,
                'GAME_ROUND'      => $this->game_round,
                'GAME_ORDER'      => $this->game_order,
                'MATCHDAY'        => $this->game_round,
                'PLAYGROUND'      => $this->game_playground,
                'HOME_ID'         => $this->game_home_id,
                'U_HOME_CLUB'     => $this->game_home_id ? ScmTeamService::get_team_link($this->game_home_id) : '#',
                'HOME_LOGO'       => $this->game_home_id ? ScmTeamService::get_team_logo($this->game_home_id) : '',
                'HOME_TEAM'       => $this->game_home_id ? ScmTeamService::get_team_name($this->game_home_id) : '',
                'U_HOME_CALENDAR' => $this->game_home_id ? ScmUrlBuilder::display_team_calendar($this->game_event_id, $event_slug, $this->game_home_id)->rel() : '#',
                'HOME_SCORE'      => $this->game_home_score,
                'HOME_PEN'        => $this->game_home_pen,
                'HOME_EMPTY'      => $this->game_home_empty,
                'HOME_FORFEIT'    => $this->game_home_forfeit,
                'HOME_GENERAL_FORFEIT' => $this->game_home_id && ScmTeamService::get_team($this->game_home_id)->get_team_status() == ScmParams::FORFEIT,
                'AWAY_GENERAL_FORFEIT' => $this->game_away_id && ScmTeamService::get_team($this->game_away_id)->get_team_status() == ScmParams::FORFEIT,
                'AWAY_FORFEIT'    => $this->game_away_forfeit,
                'AWAY_EMPTY'      => $this->game_away_empty,
                'AWAY_PEN'        => $this->game_away_pen,
                'AWAY_SCORE'      => $this->game_away_score,
                'U_AWAY_CALENDAR' => $this->game_away_id ? ScmUrlBuilder::display_team_calendar($this->game_event_id, $event_slug, $this->game_away_id)->rel() : '#',
                'AWAY_TEAM'       => $this->game_away_id ? ScmTeamService::get_team_name($this->game_away_id) : '',
                'AWAY_LOGO'       => $this->game_away_id ? ScmTeamService::get_team_logo($this->game_away_id) : '',
                'U_AWAY_CLUB'     => $this->game_away_id ? ScmTeamService::get_team_link($this->game_away_id) : '#',
                'AWAY_ID'         => $this->game_away_id,
                'C_VIDEO'         => !empty($this->game_video->absolute()),
                'U_VIDEO'         => $this->game_video->absolute(),
                'SUMMARY'         => $summary,
                'STATUS'          => $status,
                'STADIUM'         => $address,
                'U_WAZE'          => $u_waze
            ]
        );
    }

    public function get_details_template($view, $index): void{
        foreach ($this->get_game_home_goals() as $details)
		{
			$view->assign_block_vars($index . '.home_goals', [
				'PLAYER' => $details['player'],
				'TIME' => $details['time'],
			]);
		}
        foreach ($this->get_game_away_goals() as $details)
		{
			$view->assign_block_vars($index . '.away_goals', [
				'PLAYER' => $details['player'],
				'TIME' => $details['time'],
			]);
		}
        foreach ($this->get_game_home_yellow() as $details)
		{
			$view->assign_block_vars($index . '.home_yellow', [
				'PLAYER' => $details['player'],
				'TIME' => $details['time'],
			]);
		}
        foreach ($this->get_game_away_yellow() as $details)
		{
			$view->assign_block_vars($index . '.away_yellow', [
				'PLAYER' => $details['player'],
				'TIME' => $details['time'],
			]);
		}
        foreach ($this->get_game_home_red() as $details)
		{
			$view->assign_block_vars($index . '.home_red', [
				'PLAYER' => $details['player'],
				'TIME' => $details['time'],
			]);
		}
        foreach ($this->get_game_away_red() as $details)
		{
			$view->assign_block_vars($index . '.away_red', [
				'PLAYER' => $details['player'],
				'TIME' => $details['time'],
			]);
		}
    }

    private function stadium_map()
    {
        $team = ScmTeamService::get_team($this->game_home_id);
        $club = ScmClubCache::load()->get_club($team->get_team_club_id());
        $real_id = $club['club_sub'] ? $club['club_master'] : $club['id_club'];
        $real_club = new ScmClub();
        $real_club->set_properties((array)ScmClubCache::load()->get_club($real_id));

        $real_stadium = [];
        $club_locations = TextHelper::deserialize($real_club->get_club_locations());
        foreach (is_array($club_locations) ? $club_locations : [] as $options)
        {
            if ($options['name'] == $this->get_game_stadium_name() && $this->get_game_stadium_name())
                $real_stadium[] = $options;
        }

        return new GoogleMapsDisplayMap(TextHelper::serialize($real_stadium), 'game_stadium_' . $this->id_game, $this->get_game_stadium_name());
    }

    private function waze_link()
    {
        $team = ScmTeamService::get_team($this->game_home_id);
        $club = ScmClubCache::load()->get_club($team->get_team_club_id());
        $real_id = $club['club_sub'] ? $club['club_master'] : $club['id_club'];
        $real_club = new ScmClub();
        $real_club->set_properties((array)ScmClubCache::load()->get_club($real_id));

        $lat = $lng = 0;
        $club_locations = TextHelper::deserialize($real_club->get_club_locations());
        foreach (is_array($club_locations) ? $club_locations : [] as $options)
        {
            if ($options['name'] == $this->get_game_stadium_name() && $this->get_game_stadium_name()) {
                $lat = $options['latitude'];
                $lng = $options['longitude'];
            }
        }

        return 'https://www.waze.com/ul?ll=' . $lat . '%2C' . $lng . '&navigate=yes';
    }

}