<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmClub
{
	private int $id_club = 0;
	private string $club_name = '';
	private string $club_slug = '';
    private bool $club_sub = false;
    private int $club_master = 0;
    private ?string $club_number = '';
	private string $club_full_name = '';
	private string $club_flag = '';
	private string $club_logo = '';
	private ?Url $club_website;
	private ?string $club_email = '';
	private ?string $club_phone = '';
	private array $club_colors = [];
	private array|string $club_locations = [];
	private array $club_district = [];
	private ?string $club_overview = '';

	const CLUB_LOGO = '/modules/scm/templates/images/badges/club.webp';

	public function get_id_club(): int
	{
		return $this->id_club;
	}

	public function set_id_club(int $id_club): void
	{
		$this->id_club = $id_club;
	}

	public function get_club_name(): string
	{
		return $this->club_name;
	}

	public function set_club_name(string $club_name): void
	{
		$this->club_name = $club_name;
	}

	public function get_club_slug(): string
	{
		return $this->club_slug;
	}

	public function set_club_slug(string $club_slug): void
	{
		$this->club_slug = $club_slug;
	}

	public function get_club_sub(): bool
	{
		return $this->club_sub;
	}

	public function set_club_sub(bool $club_sub): void
	{
		$this->club_sub = $club_sub;
	}

	public function get_club_master(): int
	{
		return $this->club_master;
	}

	public function set_club_master(int $club_master): void
	{
		$this->club_master = $club_master;
	}

	public function get_club_number(): ?string
	{
		return $this->club_number;
	}

	public function set_club_number(?string $club_number): void
	{
		$this->club_number = $club_number;
	}

	public function get_club_full_name(): string
	{
		return $this->club_full_name;
	}

	public function set_club_full_name(string $club_full_name): void
	{
		$this->club_full_name = $club_full_name;
	}

	public function get_club_flag(): string
	{
		return $this->club_flag;
	}

	public function set_club_flag(string $club_flag): void
	{
		$this->club_flag = $club_flag;
	}

	public function get_club_logo(): string
	{
		return $this->club_logo;
	}

	public function set_club_logo(string $club_logo): void
	{
		$this->club_logo = $club_logo;
	}

	public function get_club_website(): Url
	{
		if (!$this->club_website instanceof Url)
        {
			return new Url('');
        }

		return $this->club_website;
	}

	public function set_club_website(?Url $club_website): void
	{
		$this->club_website = $club_website;
	}

	public function get_club_email(): ?string
	{
		return $this->club_email;
	}

	public function set_club_email(?string $club_email): void
	{
		$this->club_email = $club_email;
	}

	public function get_club_phone(): ?string
	{
		return $this->club_phone;
	}

	public function set_club_phone(?string $club_phone): void
	{
		$this->club_phone = $club_phone;
	}

	public function set_club_colors(array $club_colors): void
	{
		$this->club_colors = $club_colors;
	}

	public function get_club_colors(): array
	{
		return $this->club_colors;
	}

	public function get_club_locations(): array|string
	{
		return $this->club_locations;
	}

	public function set_club_locations(array|string $club_locations): void
	{
		$this->club_locations = $club_locations;
	}

	public function get_club_district(): array
	{
		return $this->club_district;
	}

	public function set_club_district(array $club_district): void
	{
		$this->club_district = $club_district;
	}

	public function get_club_overview(): ?string
	{
		return $this->club_overview;
	}

	public function set_club_overview(?string $club_overview): void
	{
		$this->club_overview = $club_overview;
	}

	public function is_authorized_to_manage(): bool
	{
		return ScmAuthorizationsService::check_authorizations()->manage_clubs();
	}

	public function get_properties(): array
	{
        $real_club = $this->club_sub && $this->club_master ? ScmClubCache::load()->get_club((string)$this->club_master) : null;
		return [
			'id_club'        => $this->id_club,
			'club_name'      => $this->club_name,
			'club_slug'      => $real_club ? $real_club['club_slug'] : $this->club_slug,
			'club_sub'       => (int) $this->club_sub,
			'club_master'    => $this->club_master,
			'club_number'    => $this->club_number,
			'club_full_name' => $real_club ? $real_club['club_full_name'] : $this->club_full_name,
			'club_flag'      => $this->club_flag,
			'club_logo'      => $this->club_logo,
			'club_website'   => $this->club_website->absolute(),
			'club_email'     => $this->club_email,
			'club_phone'     => $this->club_phone,
			'club_locations' => TextHelper::serialize($this->club_locations),
			'club_district'  => TextHelper::serialize($this->club_district),
			'club_colors'    => TextHelper::serialize($this->club_colors),
			'club_overview'  => $this->club_overview,
        ];
	}

	public function set_properties(array $properties): void
	{
		$this->club_sub       = (bool)$properties['club_sub'];
		$this->club_master    = (int)($properties['club_master'] ?? 0);
        $real_club = $this->club_sub && $this->club_master ? ScmClubCache::load()->get_club((string)$this->club_master) : null;
		$this->id_club        = $properties['id_club'];
		$this->club_name      = $properties['club_name'];
		$this->club_slug      = $this->club_sub && $real_club ? $real_club['club_slug'] : $properties['club_slug'];
		$this->club_number    = $properties['club_number'];
		$this->club_full_name = $this->club_sub && $real_club ? $real_club['club_full_name'] : $properties['club_full_name'];
		$this->club_flag      = $properties['club_flag'];
		$this->club_logo      = $properties['club_logo'];
		$this->club_website   = !empty($properties['club_website']) ? new Url($properties['club_website']) : new Url('');
		$this->club_email     = $properties['club_email'];
		$this->club_phone     = $properties['club_phone'];
		$club_locations = !empty($properties['club_locations']) ? TextHelper::unserialize($properties['club_locations']) : [];
		$this->club_locations = is_array($club_locations) || is_string($club_locations) ? $club_locations : [];
		$this->club_district  = !empty($properties['club_district']) ? TextHelper::unserialize($properties['club_district']) : [];
        $this->club_colors    = !empty($properties['club_colors']) ? TextHelper::unserialize($properties['club_colors']) : [];
		$this->club_overview     = $properties['club_overview'];
    }

	public function init_default_properties(): void
	{
		$this->club_sub = false;
		$this->club_locations = [];
		$this->club_district  = [];
		$this->club_colors    = [];
		$this->club_website   = new Url('');
	}

	public function get_club_url(): string
	{
		return ScmUrlBuilder::display_club($this->id_club, $this->club_slug)->rel();
	}

	public function get_template_vars(): array
	{
        $club_locations_value = TextHelper::deserialize($this->get_club_locations());
        $club_locations = '';
		if (is_array($club_locations_value) && isset($club_locations_value['address']))
        {
			$club_locations = $club_locations_value['address'];
        }
		elseif (!is_array($club_locations_value))
        {
			$club_locations = $club_locations_value;
        }

		$club_locations_map = '';
		if (ScmConfig::load()->is_googlemaps_available())
		{
			$map = new GoogleMapsDisplayMap($this->get_club_locations(), 'club_locations', $this->get_club_name());
			$club_locations_map = $map->display();
		}

        $club_country = $club_league = $club_district = '';
        $district_data = [];

        foreach ($this->club_district as $district)
        {
            $club_country = $district['code'];
            $club_league = $district['lref'];
            $club_district = $district['dref'];
            $district_data = ScmClubService::get_district_data($district['file']);
        }

		return [
            // Conditions
            'C_CONTROLS'      => $this->is_authorized_to_manage(),
            'C_DISPLAY_MAP'   => $this->has_locations(),
            'C_HAS_SHIELD'    => !empty($this->club_flag) || !empty($this->club_logo),
            'C_HAS_FLAG'      => !empty($this->club_flag),
            'C_HAS_LOGO'      => !empty($this->club_logo),
            'C_HAS_WEBSITE'   => !empty($this->club_website->rel()),
            'C_HAS_EMAIL'     => !empty($this->club_email),
            'C_HAS_PHONE'     => !empty($this->club_phone),
            'C_HAS_NAME'      => !empty($this->club_name),
            'C_FOOTBALL_FEDERAL'           => true,
            'C_HAS_NUMBER'    => !empty($this->club_number),
            'C_HAS_FULL_NAME' => !empty($this->club_full_name),
            'C_HAS_COUNTRY'   => !empty($club_country),
            'C_HAS_LEAGUE'    => !empty($club_league),
            'C_HAS_DISTRICT'  => !empty($club_district),
            'C_HAS_OVERVIEW'  => !empty($this->club_overview),
			// Item
			'ID'           => $this->id_club,
			'NAME'         => $this->club_name,
			'FULL_NAME'    => $this->club_full_name,
			'NUMBER'       => $this->club_number,
			'EMAIL'        => $this->club_email,
			'PHONE'        => $this->club_phone,
			'OVERVIEW'     => $this->club_overview,
			'LOCATION'     => $club_locations,
			'LOCATION_MAP' => $club_locations_map,
            'COUNTRY'      => !empty($club_country) ? LangLoader::get_message($club_country, 'countries') : '',
            'LEAGUE'       => !empty($club_league) ? ScmClubService::get_league($district_data, $club_league) : '',
            'DISTRICT'     => !empty($club_district) ? ScmClubService::get_district($district_data, $club_district) : '',
			// Links
			'U_LOGO'         => Url::to_rel(ScmClubCache::load()->get_affiliate_club_shield($this->id_club)),
			'U_FLAG'         => TPL_PATH_TO_ROOT . '/images/stats/countries/' . $this->club_flag . '.png',
			'U_CLUB_WEBSITE' => ScmUrlBuilder::visit_club($this->id_club)->rel(),
			'U_CLUB'         => $this->get_club_url(),
			'U_EDIT'         => ScmUrlBuilder::edit_club($this->id_club, $this->club_slug)->rel(),
			'U_DELETE'       => ScmUrlBuilder::delete_club($this->id_club)->rel(),
            'U_FOOTBALL_FEDERAL'          => 'https://epreuves.fff.fr/competition/club/' . $this->club_number . '-' . Url::encode_rewrite($this->club_full_name) . '/equipes',
            'U_COUNTRY'      => !empty($club_country) ? 'https://' . ScmClubService::get_country_url($district_data) : '#',
            'U_LEAGUE'       => !empty($club_country) ? 'https://' . ScmClubService::get_league_url($district_data, $club_league) . '.' . ScmClubService::get_country_url($district_data) : '#',
            'U_DISTRICT'     => !empty($club_country) ? 'https://' . ScmClubService::get_district_url($district_data, $club_district) . '.' . ScmClubService::get_country_url($district_data) : '#',
        ];
	}

    private function has_locations(): bool
    {
        $club_locations_value = TextHelper::deserialize($this->get_club_locations());
        $locations = [];
        if (!empty($club_locations_value) && is_array($club_locations_value))
        {
            foreach ($club_locations_value as $options)
            {
                if ($options['name'])
                {
                    $locations[] = $options;
                }
            }
        }
        return count($locations) > 0;
    }
}
?>
