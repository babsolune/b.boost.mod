<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmEvent
{
	private int $id = 0;
	private int $id_category;
	private string $event_slug = '';
	private int $season_id = 0;
	private int $division_id = 0;
	private string $pool = '';
	private bool $oneday = false;
	private ?Date $start_date = null;
	private ?Date $end_date = null;
	private int $views_number = 0;
	private string $scoring_type = '';
	private bool $is_sub = false;
	private ?int $master_id = 0;
	private ?int $sub_order = 0;

	private int $published;
	private ?Date $publishing_start_date = null;
	private ?Date $publishing_end_date = null;
	private bool $end_date_enabled;

	private ?Date $creation_date = null;
	private ?Date $update_date = null;

	private array $sources;

    private string $event_type = '';
	private string $event_game_type = '';

	const SINGLE_GAMES = 'single_games';
	const RETURN_GAMES = 'return_games';

	const CHAMPIONSHIP = 'championship';
	const CUP          = 'cup';
	const TOURNAMENT   = 'tournament';
	const PRACTICE     = 'practice';

	const THUMBNAIL_URL = '/templates/__default__/images/default_item.webp';

	const NOT_PUBLISHED        = 0;
	const PUBLISHED            = 1;
	const DEFERRED_PUBLICATION = 2;

    const SCORING_GOALS  = "scoring_goals";
    const SCORING_TRIES  = "scoring_tries";
    const SCORING_POINTS = "scoring_points";
    const SCORING_SETS   = "scoring_sets";

	public function get_id(): int
	{
		return $this->id;
	}

	public function set_id(int $id): void
	{
		$this->id = $id;
	}

	public function get_id_category(): int
	{
		return $this->id_category;
	}

	public function set_id_category(int $id_category): void
	{
		$this->id_category = $id_category;
	}

	public function get_event_slug(): string
	{
		return $this->event_slug;
	}

	public function set_event_slug(string $event_slug): void
	{
		$this->event_slug = $event_slug;
	}

	public function get_category(): mixed
	{
		return CategoriesService::get_categories_manager('scm')->get_categories_cache()->get_category($this->id_category);
	}

	public function get_season_id(): int
	{
		return $this->season_id;
	}

	public function set_season_id(int $season_id): void
	{
		$this->season_id = $season_id;
	}

	public function get_division_id(): int
	{
		return $this->division_id;
	}

	public function set_division_id(int $division_id): void
	{
		$this->division_id = $division_id;
	}

	public function get_pool(): string
	{
		return $this->pool;
	}

	public function set_pool(string $pool): void
	{
		$this->pool = $pool;
	}

	public function get_oneday(): bool
	{
		return $this->oneday;
	}

	public function set_oneday(bool $oneday): void
	{
		$this->oneday = $oneday;
	}

	public function get_start_date(): ?Date
	{
		return $this->start_date;
	}

	public function set_start_date(?Date $start_date): void
	{
		$this->start_date = $start_date;
	}

	public function get_end_date(): ?Date
	{
		return $this->end_date;
	}

	public function set_end_date(?Date $end_date): void
	{
		$this->end_date = $end_date;
	}

	public function get_views_number(): int
	{
		return $this->views_number;
	}

	public function set_views_number(int $views_number): void
	{
		$this->views_number = $views_number;
	}

	public function get_scoring_type(): string
	{
		return $this->scoring_type;
	}

	public function set_scoring_type(string $scoring_type): void
	{
		$this->scoring_type = $scoring_type;
	}

	public function get_is_sub(): bool
	{
		return $this->is_sub;
	}

	public function set_is_sub(bool $is_sub): void
	{
		$this->is_sub = $is_sub;
	}

	public function get_master_id(): ?int
	{
		return $this->master_id;
	}

	public function set_master_id(?int $master_id): void
	{
		$this->master_id = $master_id;
	}

	public function get_sub_order(): ?int
	{
		return $this->sub_order;
	}

	public function set_sub_order(?int $sub_order): void
	{
		$this->sub_order = $sub_order;
	}

    public function get_publishing_state(): int
	{
		return $this->published;
	}

	public function set_publishing_state(int $published): void
	{
		$this->published = $published;
	}

	public function get_event_type(): string
	{
		return $this->event_type;
	}

	public function set_event_type(string $event_type): void
	{
		$this->event_type = $event_type;
	}

	public function get_event_game_type(): string
	{
		return $this->event_game_type;
	}

	public function set_event_game_type(string $event_game_type): void
	{
		$this->event_game_type = $event_game_type;
	}

	public function is_published(): bool
	{
		$now = new Date();
		return ScmAuthorizationsService::check_authorizations($this->id_category)->read() && ($this->get_publishing_state() == self::PUBLISHED || ($this->get_publishing_state() == self::DEFERRED_PUBLICATION && $this->get_publishing_start_date()->is_anterior_to($now) && ($this->end_date_enabled ? $this->get_publishing_end_date()->is_posterior_to($now) : true)));
	}

	public function get_status(): string
	{
		switch ($this->published) {
			case self::PUBLISHED:
				return LangLoader::get_message('common.status.published', 'common-lang');
			case self::DEFERRED_PUBLICATION:
				return LangLoader::get_message('common.status.deffered.date', 'common-lang');
			case self::NOT_PUBLISHED:
				return LangLoader::get_message('common.status.draft', 'common-lang');
			default:
				return '';
		}
	}

	public function get_publishing_start_date(): ?Date
	{
		return $this->publishing_start_date;
	}

	public function set_publishing_start_date(?Date $publishing_start_date): void
	{
		$this->publishing_start_date = $publishing_start_date;
	}

	public function get_publishing_end_date(): ?Date
	{
		return $this->publishing_end_date;
	}

	public function set_publishing_end_date(?Date $publishing_end_date): void
	{
		$this->publishing_end_date = $publishing_end_date;
		$this->end_date_enabled = true;
	}

	public function is_end_date_enabled(): bool
	{
		return $this->end_date_enabled;
	}

	public function get_creation_date(): ?Date
	{
		return $this->creation_date;
	}

	public function set_creation_date(?Date $creation_date): void
	{
		$this->creation_date = $creation_date;
	}

	public function get_update_date(): ?Date
	{
		return $this->update_date;
	}

	public function set_update_date(?Date $update_date): void
	{
		$this->update_date = $update_date;
	}

	public function has_update_date(): bool
	{
		return $this->update_date !== null && $this->update_date > $this->creation_date;
	}

	public function add_source(mixed $source): void
	{
		$this->sources[] = $source;
	}

	public function set_sources(array $sources): void
	{
		$this->sources = $sources;
	}

	public function get_sources(): array
	{
		return $this->sources;
	}

	public function is_authorized_to_add(): bool
	{
		return ScmAuthorizationsService::check_authorizations($this->id_category)->write() || ScmAuthorizationsService::check_authorizations($this->id_category)->contribution();
	}

	public function is_authorized_to_edit(): bool
	{
		return ScmAuthorizationsService::check_authorizations($this->id_category)->moderation() || ScmAuthorizationsService::check_authorizations($this->id_category)->write();
	}

	public function is_authorized_to_delete(): bool
	{
		return ScmAuthorizationsService::check_authorizations($this->id_category)->moderation() || ScmAuthorizationsService::check_authorizations($this->id_category)->write();
	}

	public function is_authorized_to_manage_events(): bool
	{
		return ScmAuthorizationsService::check_authorizations($this->id_category)->moderation() || ScmAuthorizationsService::check_authorizations($this->id_category)->manage_events();
	}

	public function get_event_name(): string
	{
		try
		{
			$division_name = ScmDivisionService::get_division($this->division_id)->get_division_name();
		}
		catch (RowNotFoundException $e)
		{
			$division_name = 'Division #' . $this->division_id;
		}

		try
		{
			$season_name = ScmSeasonService::get_season($this->season_id)->get_season_name();
		}
		catch (RowNotFoundException $e)
		{
			$season_name = 'Season #' . $this->season_id;
		}

		return $season_name . ' ' . $division_name . ' ' . $this->pool;
	}

	public function get_properties(): array
	{
		return [
			'id'                    => $this->get_id(),
			'id_category'           => $this->get_id_category(),
			'event_slug'            => $this->get_event_slug(),
			'season_id'             => $this->get_season_id(),
			'division_id'           => $this->get_division_id(),
			'pool'                  => $this->get_pool(),
			'oneday'                => $this->get_oneday(),
			'start_date'            => $this->get_start_date() !== null ? $this->get_start_date()->get_timestamp() : 0,
			'end_date'              => $this->get_end_date() !== null ? $this->get_end_date()->get_timestamp() : 0,
			'views_number'          => $this->get_views_number(),
			'scoring_type'          => $this->get_scoring_type(),
			'is_sub'                => $this->get_is_sub(),
			'master_id'             => $this->get_master_id(),
			'sub_order'             => $this->get_sub_order(),
			'published'             => $this->get_publishing_state(),
			'publishing_start_date' => $this->get_publishing_start_date() !== null ? $this->get_publishing_start_date()->get_timestamp() : 0,
			'publishing_end_date'   => $this->get_publishing_end_date() !== null ? $this->get_publishing_end_date()->get_timestamp() : 0,
			'creation_date'         => $this->get_creation_date()->get_timestamp(),
			'update_date'           => $this->get_update_date() !== null ? $this->get_update_date()->get_timestamp() : $this->get_creation_date()->get_timestamp(),
			'sources'               => TextHelper::serialize($this->get_sources()),
			'event_type'            => $this->get_event_type(),
			'event_game_type'       => $this->get_event_game_type()
        ];
	}

	public function set_properties(array $properties): void
	{
		$this->id                    = $properties['id'];
		$this->id_category           = $properties['id_category'];
		$this->event_slug            = $properties['event_slug'];
		$this->season_id             = $properties['season_id'];
		$this->division_id           = $properties['division_id'];
		$this->pool                  = $properties['pool'];
		$this->oneday                = $properties['oneday'];
		$this->start_date            = !empty($properties['start_date']) ? new Date($properties['start_date'], Timezone::SERVER_TIMEZONE) : null;
		$this->end_date              = !empty($properties['end_date']) ? new Date($properties['end_date'], Timezone::SERVER_TIMEZONE) : null;
		$this->views_number          = $properties['views_number'];
		$this->scoring_type          = $properties['scoring_type'];
		$this->is_sub                = $properties['is_sub'];
		$this->master_id             = $properties['master_id'];
		$this->sub_order             = $properties['sub_order'];
		$this->published             = $properties['published'];
		$this->publishing_start_date = !empty($properties['publishing_start_date']) ? new Date($properties['publishing_start_date'], Timezone::SERVER_TIMEZONE) : null;
		$this->publishing_end_date   = !empty($properties['publishing_end_date']) ? new Date($properties['publishing_end_date'], Timezone::SERVER_TIMEZONE) : null;
		$this->end_date_enabled      = !empty($properties['publishing_end_date']);
		$this->creation_date         = new Date($properties['creation_date'], Timezone::SERVER_TIMEZONE);
		$this->update_date           = !empty($properties['update_date']) ? new Date($properties['update_date'], Timezone::SERVER_TIMEZONE) : null;
		$this->sources               = !empty($properties['sources']) ? TextHelper::unserialize($properties['sources']) : [];
		$this->event_type            = $properties['event_type'];
		$this->event_game_type       = $properties['event_game_type'];
    }

	public function init_default_properties(int $id_category = Category::ROOT_CATEGORY): void
	{
		$this->id_category           = $id_category;
		$this->start_date            = new Date();
		$this->end_date              = new Date();
		$this->publishing_start_date = new Date();
		$this->publishing_end_date   = new Date();
        $this->published             = self::PUBLISHED;
		$this->creation_date         = new Date();
		$this->end_date_enabled      = false;
		$this->sources               = [];
	}

	public function clean_publishing_start_and_end_date(): void
	{
		$this->publishing_start_date = null;
		$this->publishing_end_date   = null;
		$this->end_date_enabled      = false;
	}

	public function clean_publishing_end_date(): void
	{
		$this->publishing_end_date = null;
		$this->end_date_enabled    = false;
	}

	public function get_event_url(): string
	{
		return ScmUrlBuilder::event_home($this->id, $this->event_slug)->rel();
	}

	public function get_template_vars(): array
	{
		$category = $this->get_category();

		return array_merge(
			Date::get_array_tpl_vars($this->creation_date, 'date'),
			Date::get_array_tpl_vars($this->start_date, 'start_date'),
			Date::get_array_tpl_vars($this->end_date, 'end_date'),
			Date::get_array_tpl_vars($this->update_date, 'update_date'),
			Date::get_array_tpl_vars($this->publishing_start_date, 'differed_publishing_start_date'),
			[
				// Conditions
				'C_VISIBLE'         => $this->is_published(),
				'C_CONTROLS'        => $this->is_authorized_to_edit() || $this->is_authorized_to_delete() || $this->is_authorized_to_manage_events(),
				'C_EDIT'            => $this->is_authorized_to_edit(),
				'C_DELETE'          => $this->is_authorized_to_delete(),
				'C_PARAMETERS'      => $this->is_authorized_to_manage_events(),
				'C_HAS_UPDATE_DATE' => $this->has_update_date(),
				'C_DIFFERED'        => $this->published == self::DEFERRED_PUBLICATION,
                'C_IS_MASTER'       => ScmEventService::is_master($this->id),
                'C_IS_SUB'          => $this->is_sub,
                'C_HAS_POOL'        => !empty($this->pool),

				// Item
				'ID'              => $this->id,
				'TITLE'           => $this->get_event_name(),
                'SEASON_NAME'     => ScmSeasonService::get_season($this->season_id)->get_season_name(),
                'DIVISION_NAME'   => ScmDivisionService::get_division($this->division_id)->get_division_name(),
                'POOL'            => $this->pool,
                'MASTER_DIVISION' => ScmEventService::get_master_division($this->id),
                'MASTER_SEASON'   => ScmEventService::get_master_season($this->id),
				'STATUS'          => $this->get_publishing_state(),
                'ORDER'           => $this->sub_order,

				// Category
				'C_ROOT_CATEGORY' => $category->get_id() == Category::ROOT_CATEGORY,
				'CATEGORY_ID'     => $category->get_id(),
				'CATEGORY_NAME'   => $category->get_name(),
				'U_CATEGORY'      => ScmUrlBuilder::display_category($category->get_id(), $category->get_rewrited_name())->rel(),
				'U_EDIT_CATEGORY' => $category->get_id() == Category::ROOT_CATEGORY ? ScmUrlBuilder::configuration()->rel() : CategoriesUrlBuilder::edit($category->get_id(), 'scm')->rel(),

				// Links

				'U_SYNDICATION'  => SyndicationUrlBuilder::rss('scm', $this->id_category)->rel(),
				'U_EVENT'        => $this->get_event_url(),
				'U_MASTER_EVENT' => ScmEventService::get_master_url($this->id),
				'U_EDIT'         => ScmUrlBuilder::edit($this->id, $this->event_slug)->rel(),
				'U_DELETE'       => ScmUrlBuilder::delete($this->id)->rel(),
            ]
		);
	}

	public function get_array_tpl_source_vars(string $source_name): array
	{
		$vars = [];
		$sources = $this->get_sources();

		if (isset($sources[$source_name]))
		{
			$vars = [
				'C_SEPARATOR' => array_search($source_name, array_keys($sources)) < count($sources) - 1,
				'NAME' => $source_name,
				'URL'  => $sources[$source_name]
            ];
		}

		return $vars;
	}
}
?>
