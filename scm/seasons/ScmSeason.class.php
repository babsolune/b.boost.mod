<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmSeason
{
	private int $id_season = 0;
	private string $season_name = '';
	private string $first_year = '';
	private bool $calendar_year = false;

	public function get_id_season(): int
	{
		return $this->id_season;
	}

	public function set_id_season(int $id_season): void
	{
		$this->id_season = $id_season;
	}

	public function get_season_name(): string
	{
		return $this->season_name;
	}

	public function set_season_name(string $season_name): void
	{
		$this->season_name = $season_name;
	}

	public function get_first_year(): string
	{
		return $this->first_year;
	}

	public function set_first_year(string $first_year): void
	{
		$this->first_year = $first_year;
	}

	public function get_calendar_year(): bool
	{
		return $this->calendar_year;
	}

	public function set_calendar_year(bool $calendar_year): void
	{
		$this->calendar_year = $calendar_year;
	}

	public function is_authorized_to_manage(): bool
	{
		return ScmAuthorizationsService::check_authorizations()->manage_seasons();
	}

	public function get_properties(): array
	{
		return [
			'id_season'     => $this->get_id_season(),
			'season_name'   => $this->get_season_name(),
			'first_year'    => $this->get_first_year(),
			'calendar_year' => $this->get_calendar_year()
        ];
	}

	public function set_properties(array $properties): void
	{
		$this->id_season     = $properties['id_season'];
		$this->season_name   = $properties['season_name'];
		$this->first_year    = $properties['first_year'];
		$this->calendar_year = $properties['calendar_year'];
	}
}
?>
