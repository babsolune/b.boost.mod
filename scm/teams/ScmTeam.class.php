<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmTeam
{
	private int $id_team;
	private int $team_event_id;
	private ?int $team_group;
	private ?int $team_order;
	private int $team_club_id;
	private int $team_penalty;
	private string $team_status;

	public function get_id_team(): int
	{
		return $this->id_team;
	}

	public function set_id_team(int $id_team): void
	{
		$this->id_team = $id_team;
	}

	public function get_team_event_id(): int
	{
		return $this->team_event_id;
	}

	public function set_team_event_id(int $team_event_id): void
	{
		$this->team_event_id = $team_event_id;
	}

	public function get_team_group(): int
	{
		return $this->team_group;
	}

	public function set_team_group(int $team_group): void
	{
		$this->team_group = $team_group;
	}

	public function get_team_order(): int
	{
		return $this->team_order;
	}

	public function set_team_order(int $team_order): void
	{
		$this->team_order = $team_order;
	}

	public function get_team_club_id(): int
	{
		return $this->team_club_id;
	}

	public function set_team_club_id(int $team_club_id): void
	{
		$this->team_club_id = $team_club_id;
	}

	public function get_team_penalty(): int
	{
		return $this->team_penalty;
	}

	public function set_team_penalty(int $team_penalty): void
	{
		$this->team_penalty = $team_penalty;
	}

	public function get_team_status(): string
	{
		return $this->team_status;
	}

	public function set_team_status(string $team_status): void
	{
		$this->team_status = $team_status;
	}

	public function is_authorized_to_manage_teams(): bool
	{
		return ScmAuthorizationsService::check_authorizations()->manage_teams();
	}

	public function get_properties(): array
	{
		return [
			'id_team'       => $this->get_id_team(),
			'team_event_id' => $this->get_team_event_id(),
			'team_group'    => $this->get_team_group(),
			'team_order'    => $this->get_team_order(),
			'team_club_id'  => $this->get_team_club_id(),
			'team_penalty'  => $this->get_team_penalty(),
			'team_status'   => $this->get_team_status()
        ];
	}

	public function set_properties(array $properties): void
	{
		$this->id_team       = $properties['id_team'];
		$this->team_event_id = $properties['team_event_id'];
		$this->team_group    = $properties['team_group'];
		$this->team_order    = $properties['team_order'];
		$this->team_club_id  = $properties['team_club_id'];
		$this->team_penalty  = $properties['team_penalty'];
		$this->team_status   = $properties['team_status'];
	}
}
?>
