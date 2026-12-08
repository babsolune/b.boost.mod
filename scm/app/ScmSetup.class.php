<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmSetup extends DefaultModuleSetup
{
	public static string $scm_cats_table;
	public static string $scm_event_table;
	public static string $scm_club_table;
	public static string $scm_day_table;
	public static string $scm_division_table;
	public static string $scm_game_table;
	public static string $scm_params_table;
	public static string $scm_ranking_table;
	public static string $scm_season_table;
	public static string $scm_team_table;

	public static function __static(): void
	{
		self::$scm_cats_table     = PREFIX . 'scm_cats';
		self::$scm_event_table    = PREFIX . 'scm';
		self::$scm_club_table     = PREFIX . 'scm_club';
		self::$scm_day_table      = PREFIX . 'scm_day';
		self::$scm_division_table = PREFIX . 'scm_division';
		self::$scm_params_table   = PREFIX . 'scm_params';
		self::$scm_game_table     = PREFIX . 'scm_game';
		self::$scm_ranking_table  = PREFIX . 'scm_ranking';
		self::$scm_season_table   = PREFIX . 'scm_season';
		self::$scm_team_table     = PREFIX . 'scm_team';
	}

	public function install(): void
	{
		$this->drop_tables();
		$this->create_tables();
		// $this->insert_data();
	}

	public function uninstall(): void
	{
		$this->drop_tables();
		ConfigManager::delete('scm', 'config');
		CacheManager::invalidate('module', 'scm');
		KeywordsService::get_keywords_manager()->delete_module_relations();
	}

	private function drop_tables(): void
	{
		PersistenceContext::get_dbms_utils()->drop([
			self::$scm_cats_table,
			self::$scm_event_table,
			self::$scm_club_table,
			self::$scm_day_table,
			self::$scm_division_table,
			self::$scm_game_table,
			self::$scm_params_table,
			self::$scm_ranking_table,
			self::$scm_season_table,
			self::$scm_team_table
		]);
	}

	private function create_tables(): void
	{
		$this->create_scm_cats_table();
		$this->create_scm_event_table();
		$this->create_scm_club_table();
		$this->create_scm_day_table();
		$this->create_scm_division_table();
		$this->create_scm_game_table();
		$this->create_scm_params_table();
		$this->create_scm_ranking_table();
		$this->create_scm_season_table();
		$this->create_scm_team_table();
	}

	private function create_scm_cats_table(): void
	{
		RichCategory::create_categories_table(self::$scm_cats_table);
	}

	private function create_scm_event_table(): void
	{
		$fields = [
			'id'              => ['type' => 'integer', 'length' => 11, 'autoincrement' => true, 'notnull' => 1],
			'id_category'     => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],
			'event_slug'      => ['type' => 'string', 'length' => 255, 'notnull' => 1, 'default' => "''"],
			'season_id'       => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],
			'division_id'     => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],
			'pool'            => ['type' => 'string', 'length' => 255, 'default' => "''"],
			'event_type'      => ['type' => 'string', 'length' => 255, 'default' => "''"],
			'event_game_type' => ['type' => 'string', 'length' => 255, 'default' => "''"],
			'oneday'          => ['type' => 'boolean', 'default' => 0],
			'start_date'      => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],
			'end_date'        => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],

			'views_number'          => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'scoring_type'          => ['type' => 'string', 'length' => 65, 'default' => '""'],
			'is_sub'                => ['type' => 'boolean', 'default' => 0],
			'master_id'             => ['type' => 'integer', 'length' => 65, 'default' => 0],
			'sub_order'             => ['type' => 'integer', 'length' => 11, 'default' => 0],

            'published'             => ['type' => 'integer', 'length' => 1, 'notnull' => 1, 'default' => 0],
			'publishing_start_date' => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],
			'publishing_end_date'   => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],
			'creation_date'         => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],
			'update_date'           => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],
			'sources'               => ['type' => 'text', 'length' => 65000],
        ];
		$options = [
			'primary' => ['id'],
			'indexes' => [
				'id_category' => ['type' => 'key', 'fields' => 'id_category'],
				'event_slug'  => ['type' => 'fulltext', 'fields' => 'event_slug'],
            ]
        ];
		PersistenceContext::get_dbms_utils()->create_table(self::$scm_event_table, $fields, $options);
	}

	private function create_scm_club_table(): void
	{
		$fields = [
			'id_club'        => ['type' => 'integer', 'length' => 11, 'autoincrement' => true, 'notnull' => 1],
			'club_name'      => ['type' => 'string', 'length' => 255, 'notnull' => 1, 'default' => "''"],
			'club_slug'      => ['type' => 'string', 'length' => 255, 'default' => "''"],
			'club_sub'       => ['type' => 'boolean', 'default' => 0],
			'club_master'    => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'club_number'    => ['type' => 'string', 'length' => 11, 'default' => "''"],
			'club_full_name' => ['type' => 'string', 'length' => 255, 'default' => "''"],
			'club_logo'      => ['type' => 'string', 'length' => 255, 'default' => "''"],
			'club_flag'      => ['type' => 'string', 'length' => 2, 'default' => "''"],
			'club_website'   => ['type' => 'string', 'length' => 255, 'default' => "''"],
			'club_email'     => ['type' => 'string', 'length' => 255, 'default' => "''"],
			'club_phone'     => ['type' => 'string', 'length' => 25, 'default' => "''"],
			'club_colors'    => ['type' => 'text', 'length' => 65000],
			'club_locations' => ['type' => 'text', 'length' => 65000],
			'club_district'  => ['type' => 'text', 'length' => 65000],
			'club_overview'  => ['type' => 'text', 'length' => 65000],
        ];
		$options = [
			'primary' => ['id_club'],
			'indexes' => [
				'club_name' => ['type' => 'fulltext', 'fields' => 'club_name'],
            ]
        ];
		PersistenceContext::get_dbms_utils()->create_table(self::$scm_club_table, $fields, $options);
	}

	private function create_scm_day_table(): void
	{
		$fields = [
			'id_day'       => ['type' => 'integer', 'length' => 11, 'autoincrement' => true, 'notnull' => 1],
			'day_event_id' => ['type' => 'integer', 'length' => 11, 'notnull' => 1],
			'day_round'    => ['type' => 'integer', 'length' => 11, 'notnull' => 1],
			'day_date'     => ['type' => 'integer', 'length' => 11, 'notnull' => 1],
			'general_time' => ['type' => 'string', 'length' => 5],
			'day_played'   => ['type' => 'boolean', 'default' => 0],
        ];
		$options = [
			'primary' => ['id_day'],
			'indexes' => [
				'day_event_id' => ['type' => 'key', 'fields' => 'day_event_id'],
            ]
        ];
		PersistenceContext::get_dbms_utils()->create_table(self::$scm_day_table, $fields, $options);
	}

	private function create_scm_division_table(): void
	{
		$fields = [
			'id_division'   => ['type' => 'integer', 'length' => 11, 'autoincrement' => true, 'notnull' => 1],
			'division_name' => ['type' => 'string', 'length' => 255, 'notnull' => 1, 'default' => "''"],
        ];
		$options = [
			'primary' => ['id_division'],
			'indexes' => [
				'division_name' => ['type' => 'fulltext', 'fields' => 'division_name'],
            ]
        ];
		PersistenceContext::get_dbms_utils()->create_table(self::$scm_division_table, $fields, $options);
	}

	private function create_scm_game_table(): void
	{
		$fields = [
			'id_game'             => ['type' => 'integer', 'length' => 65, 'autoincrement' => true, 'notnull' => 1],
			'game_event_id'       => ['type' => 'integer', 'length' => 11, 'notnull' => 1],
			'game_playground'     => ['type' => 'string', 'length' => 65],
			'game_type'           => ['type' => 'string', 'length' => 11],
			'game_bracket'        => ['type' => 'integer', 'length' => 11],
			'game_cluster'        => ['type' => 'integer', 'length' => 11],
			'game_round'          => ['type' => 'integer', 'length' => 11],
			'game_order'          => ['type' => 'integer', 'length' => 11],
			'game_home_id'        => ['type' => 'integer', 'length' => 11],
			'game_home_score'     => ['type' => 'string', 'length' => 2],
			'game_home_pen'       => ['type' => 'string', 'length' => 2],
			'game_home_off_bonus' => ['type' => 'string', 'length' => 2],
			'game_home_def_bonus' => ['type' => 'string', 'length' => 2],
			'game_home_goals'     => ['type' => 'text', 'length' => 65000],
			'game_home_yellow'    => ['type' => 'text', 'length' => 65000],
			'game_home_red'       => ['type' => 'text', 'length' => 65000],
			'game_home_empty'     => ['type' => 'string', 'length' => 255],
			'game_home_forfeit'   => ['type' => 'boolean', 'default' => 0],
			'game_away_forfeit'   => ['type' => 'boolean', 'default' => 0],
			'game_away_empty'     => ['type' => 'string', 'length' => 255],
			'game_away_red'       => ['type' => 'text', 'length' => 65000],
			'game_away_yellow'    => ['type' => 'text', 'length' => 65000],
			'game_away_goals'     => ['type' => 'text', 'length' => 65000],
			'game_away_def_bonus' => ['type' => 'string', 'length' => 2],
			'game_away_off_bonus' => ['type' => 'string', 'length' => 2],
			'game_away_pen'       => ['type' => 'string', 'length' => 2],
			'game_away_score'     => ['type' => 'string', 'length' => 2],
			'game_away_id'        => ['type' => 'integer', 'length' => 11],
			'game_date'           => ['type' => 'integer', 'length' => 11],
			'game_video'          => ['type' => 'string', 'length' => 255],
			'game_summary'        => ['type' => 'text', 'length' => 65000],
			'game_status'         => ['type' => 'string', 'length' => 11, 'default' => "''"],
			'game_stadium'        => ['type' => 'int', 'length' => 11],
			'game_stadium_name'   => ['type' => 'string', 'length' => 255]
        ];
		$options = [
			'primary' => ['id_game'],
			'indexes' => [
				'game_event_id' => ['type' => 'key', 'fields' => 'game_event_id'],
            ]
        ];
		PersistenceContext::get_dbms_utils()->create_table(self::$scm_game_table, $fields, $options);
	}

	private function create_scm_params_table(): void
	{
		$fields = [
			'id_params'       => ['type' => 'integer', 'length' => 11, 'autoincrement' => true, 'notnull' => 1],
			'params_event_id' => ['type' => 'integer', 'length' => 11, 'notnull' => 1],

			'games_number'        => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'groups_number'       => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'teams_per_group'     => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'hat_ranking'         => ['type' => 'boolean', 'default' => 0],
			'hat_days'            => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'fill_games'          => ['type' => 'boolean', 'default' => 0],
			'looser_bracket'      => ['type' => 'boolean', 'default' => 0],
			'brackets_number'     => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'display_playgrounds' => ['type' => 'boolean', 'default' => 0],

			'finals_type'       => ['type' => 'string', 'length' => 255, 'default' => "''"],
			'rounds_number'     => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'draw_games'        => ['type' => 'boolean', 'default' => 0],
			'has_overtime'      => ['type' => 'boolean', 'default' => 0],
			'overtime_duration' => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'third_place'       => ['type' => 'boolean', 'default' => 0],
			'golden_goal'       => ['type' => 'boolean', 'default' => 0],
			'silver_goal'       => ['type' => 'boolean', 'default' => 0],

			'victory_points'  => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'draw_points'     => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'loss_points'     => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'promotion'       => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'playoff_prom'    => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'playoff_releg'   => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'relegation'      => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'fairplay_yellow' => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'fairplay_red'    => ['type' => 'integer', 'length' => 11, 'default' => 0],

			'ranking_crit_1'  => ['type' => 'string', 'length' => 255, 'default' => "''"],
			'ranking_crit_2'  => ['type' => 'string', 'length' => 255, 'default' => "''"],
			'ranking_crit_3'  => ['type' => 'string', 'length' => 255, 'default' => "''"],
			'ranking_crit_4'  => ['type' => 'string', 'length' => 255, 'default' => "''"],
			'ranking_crit_5'  => ['type' => 'string', 'length' => 255, 'default' => "''"],
			'ranking_crit_6'  => ['type' => 'string', 'length' => 255, 'default' => "''"],
			'ranking_crit_7'  => ['type' => 'string', 'length' => 255, 'default' => "''"],
			'ranking_crit_8'  => ['type' => 'string', 'length' => 255, 'default' => "''"],
			'ranking_crit_9'  => ['type' => 'string', 'length' => 255, 'default' => "''"],
			'ranking_crit_10' => ['type' => 'string', 'length' => 255, 'default' => "''"],

			'game_duration'    => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'favorite_team_id' => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'bonus'            => ['type' => 'string', 'length' => 11, 'default' => "''"]
        ];
		$options = [
			'primary' => ['id_params'],
			'indexes' => [
				'params_event_id' => ['type' => 'key', 'fields' => 'params_event_id'],
            ]
        ];
		PersistenceContext::get_dbms_utils()->create_table(self::$scm_params_table, $fields, $options);
	}

	private function create_scm_ranking_table(): void
	{
		$fields = [
			'id_ranking'       => ['type' => 'integer', 'length' => 11, 'autoincrement' => true, 'notnull' => 1],
			'ranking_event_id' => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'content'          => ['type' => 'text', 'length' => 65000000, 'default' => '""'],
		];
		$options = [
			'primary' => ['id_ranking'],
			'indexes' => [
				'ranking_event_id' => ['type' => 'key', 'fields' => 'ranking_event_id'],
			]
		];
		PersistenceContext::get_dbms_utils()->create_table(self::$scm_ranking_table, $fields, $options);
	}

	private function create_scm_season_table(): void
	{
		$fields = [
			'id_season'     => ['type' => 'integer', 'length' => 11, 'autoincrement' => true, 'notnull' => 1],
			'season_name'   => ['type' => 'string', 'length' => 255, 'notnull' => 1, 'default' => "''"],
			'first_year'    => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],
			'calendar_year' => ['type' => 'boolean', 'default' => 0],
        ];
		$options = [
			'primary' => ['id_season'],
			'indexes' => [
				'season_name' => ['type' => 'fulltext', 'fields' => 'season_name'],
            ]
        ];
		PersistenceContext::get_dbms_utils()->create_table(self::$scm_season_table, $fields, $options);
	}

	private function create_scm_team_table(): void
	{
		$fields = [
			'id_team'       => ['type' => 'integer', 'length' => 65, 'autoincrement' => true, 'notnull' => 1],
			'team_event_id' => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],
			'team_group'    => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'team_order'    => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'team_club_id'  => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],
			'team_penalty'  => ['type' => 'integer', 'length' => 11],
			'team_status'   => ['type' => 'string', 'length' => 11, 'default' => "''"],
        ];
		$options = [
			'primary' => ['id_team'],
			'indexes' => [
				'team_event_id' => ['type' => 'key', 'fields' => 'team_event_id'],
            ]
        ];
		PersistenceContext::get_dbms_utils()->create_table(self::$scm_team_table, $fields, $options);
	}

	private function insert_data(): void
	{
        // $file = new Folder(LangLoader::get_module_lang_path($this->module_id, LangLoader::get_locale()) . '/install.php');    
        $categories_file = ModulesManager::get_module_path('scm') . '/data/' . LangLoader::get_locale() . '/categories.csv';
        $row = 1;
        if (($handle = fopen($categories_file, 'r')) !== FALSE)
        {
            while(($data = fgetcsv($handle, 1000, '|', '"', '\\')) !== FALSE)
            {
                if ($row == 1) {$row++; continue;}
                PersistenceContext::get_querier()->insert(self::$scm_cats_table, [
                    'id'     				 => null,
                    'name'        			 => $data[0] ?? null,
                    'rewrited_name'     	 => $data[1] ?? null,
                    'c_order'  				 => $data[2] ?? null,
                    'special_authorizations' => $data[3] ?? null,
                    'auth'  				 => $data[4] ?? null,
                    'id_parent'  			 => $data[5] ?? null,
                    'description'  			 => $data[6] ?? null,
                    'thumbnail'  			 => $data[7] ?? null,
                ]);
                $row++;
            }
            fclose($handle);
        }
        else
        {
            echo '<div class="message-helper bgc-full error">Error opening the CSV file..</div>';
        }

		$clubs_file = ModulesManager::get_module_path('scm') . '/data/' . LangLoader::get_locale() . '/pmg.csv';
        $row = 1;
        if (($handle = fopen($clubs_file, 'r')) !== FALSE)
        {
            while(($data = fgetcsv($handle, 1000, '|', '"', '\\')) !== FALSE)
            {
                if ($row == 1) {$row++; continue;}
                PersistenceContext::get_querier()->insert(self::$scm_club_table, [
                    'id_club'        => null,
                    'club_name'      => $data[0] ?? null,
                    'club_slug'      => $data[0] ? Url::encode_rewrite($data[0]) : null,
                    'club_number'    => $data[2] ?? null,
                    'club_full_name' => $data[1] ?? null,
                    'club_logo'      => $data[3] ?? 'modules/scm/templates/images/badges/club.webp',
                    'club_flag'      => $data[4] ?? null,
                    'club_website'   => $data[5] ?? null,
                    'club_email'     => $data[6] ?? null,
                    'club_phone'     => $data[7] ?? null,
                ]);
                $row++;
            }
            fclose($handle);
        }
        else
        {
            echo '<div class="message-helper bgc-full error">Error opening the CSV file..</div>';
        }
	}
}
?>
