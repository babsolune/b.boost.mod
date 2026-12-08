<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmDivision
{
	private int $id_division = 0;
	private string $division_name = '';

	public function get_id_division(): int
	{
		return $this->id_division;
	}

	public function set_id_division(int $id_division): void
	{
		$this->id_division = $id_division;
	}

	public function get_division_name(): string
	{
		return $this->division_name;
	}

	public function set_division_name(string $division_name): void
	{
		$this->division_name = $division_name;
	}

	public function is_authorized_to_manage(): bool
	{
		return ScmAuthorizationsService::check_authorizations()->manage_divisions();
	}

	public function get_properties(): array
	{
		return [
			'id_division'   => $this->get_id_division(),
			'division_name' => $this->get_division_name()
        ];
	}

	public function set_properties(array $properties): void
	{
		$this->id_division   = $properties['id_division'];
		$this->division_name = $properties['division_name'];
	}

    public function init_default_properties(): void {}
}
?>
