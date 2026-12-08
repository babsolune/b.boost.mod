<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmEventCache implements CacheData
{
	private array $events = [];

	public function synchronize(): void
	{
		$this->events = [];

		$now = new Date();
		$config = ScmConfig::load();

		$result = PersistenceContext::get_querier()->select('
            SELECT event.*
			FROM ' . ScmSetup::$scm_event_table . ' event
			WHERE (published = 1 OR (published = 2 AND publishing_start_date < :timestamp_now AND (publishing_end_date > :timestamp_now OR publishing_end_date = 0)))
			ORDER BY id DESC
            ', [
				'timestamp_now' => $now->get_timestamp()
            ]
        );

		while ($row = $result->fetch())
		{
			$this->events[$row['id']] = $row;
		}
		$result->dispose();
	}

	public function get_events(): array
	{
		return $this->events;
	}

	public function event_exists(int $id): bool
	{
		return array_key_exists($id, $this->events);
	}

	public function get_event(int $id): mixed
	{
		if ($this->event_exists($id))
		{
			return $this->events[$id];
		}
		return null;
	}

	public function get_events_number(): int
	{
		return count($this->events);
	}

	/**
	 * Loads and returns the scm cached data.
	 * @return ScmEventCache The cached data
	 */
	public static function load(): self
	{
		return CacheManager::load(self::class, 'scm', 'event');
	}

	/**
	 * Invalidates the current scm cached data.
	 */
	public static function invalidate(): void
	{
		CacheManager::invalidate('scm', 'event');
	}
}
?>
