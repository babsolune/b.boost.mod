<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmDay
{
	private int $id_day;
	private int $day_event_id;
	private int $day_round;
	private ?Date $day_date = null;
	private string $general_time;
	private bool $day_played;

	public function get_id_day(): int
	{
		return $this->id_day;
	}

	public function set_id_day(int $id_day): void
	{
		$this->id_day = $id_day;
	}

	public function get_day_event_id(): int
	{
		return $this->day_event_id;
	}

	public function set_day_event_id(int $day_event_id): void
	{
		$this->day_event_id = $day_event_id;
	}

	public function get_day_round(): int
	{
		return $this->day_round;
	}

	public function set_day_round(int $day_round): void
	{
		$this->day_round = $day_round;
	}

	public function get_day_date(): ?Date
	{
		return $this->day_date;
	}

	public function set_day_date(?Date $day_date): void
	{
		$this->day_date = $day_date;
	}

	public function get_general_time(): string
	{
		return $this->general_time;
	}

	public function set_general_time(string $general_time): void
	{
		$this->general_time = $general_time;
	}

	public function get_day_played(): bool
	{
		return $this->day_played;
	}

	public function set_day_played(bool $day_played): void
	{
		$this->day_played = $day_played;
	}

	public function is_authorized_to_manage_days(): bool
	{
		return ScmAuthorizationsService::check_authorizations()->manage_events();
	}

	public function get_properties(): array
	{
		return [
			'id_day'       => $this->get_id_day(),
			'day_event_id' => $this->get_day_event_id(),
			'day_round'    => $this->get_day_round(),
			'day_date'     => $this->get_day_date() !== null ? $this->get_day_date()->get_timestamp() : 0,
			'general_time' => $this->get_general_time(),
			'day_played'   => $this->get_day_played(),
        ];
	}

	public function set_properties(array $properties): void
	{
		$this->id_day       = $properties['id_day'];
		$this->day_event_id = $properties['day_event_id'];
		$this->day_round    = $properties['day_round'];
		$this->day_date     = !empty($properties['day_date']) ? new Date($properties['day_date'], Timezone::SERVER_TIMEZONE) : null;
		$this->general_time = $properties['general_time'];
		$this->day_played   = $properties['day_played'];
	}

	public function init_default_properties(): void
	{
        $this->day_date = new Date();
	}
}
?>
