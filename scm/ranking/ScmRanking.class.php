<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmRanking
{
	private int $id_ranking = 0;
	private int $ranking_event_id = 0;
	private string $content = '';

	public function get_id_ranking(): int
	{
		return $this->id_ranking;
	}

	public function set_id_ranking(int $id_ranking): void
	{
		$this->id_ranking = $id_ranking;
	}

	public function get_ranking_event_id(): int
	{
		return $this->ranking_event_id;
	}

	public function set_ranking_event_id(int $ranking_event_id): void
	{
		$this->ranking_event_id = $ranking_event_id;
	}

	public function get_content(): string
	{
		return $this->content;
	}

	public function set_content(string $content): void
	{
		$this->content = $content;
	}

	public function get_properties(): array
	{
		return [
			'id_ranking'       => $this->get_id_ranking(),
			'ranking_event_id' => $this->get_ranking_event_id(),
			'content'          => $this->get_content()
        ];
	}

	public function set_properties(array $properties): void
	{
		$this->id_ranking       = $properties['id_ranking'];
		$this->ranking_event_id = $properties['ranking_event_id'];
		$this->content          = !empty($properties['content']) ? $properties['content'] : [];
	}
}
?>
