<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmClubFormController extends DefaultModuleController
{
	private mixed $club = null;
	private bool $is_new_club = false;

	public function execute(HTTPRequestCustom $request): SiteDisplayResponse
	{
		$this->check_authorizations();

		$this->build_form($request);

		if ($this->submit_button->has_been_submited() && $this->form->validate())
		{
			$this->save();
			$this->redirect();
            $this->view->put('MESSAGE_HELPER', MessageHelper::display(StringVars::replace_vars($this->lang['scm.warning.add.club'], ['name' => $this->get_club()->get_club_name()]), MessageHelper::SUCCESS, 4));
		}

		$this->view->put('CONTENT', $this->form->display());

		return $this->generate_response($this->view);
	}

    private function build_form(HTTPRequestCustom $request): void
	{
		$form = new HTMLForm(self::class);
		$form->set_layout_title($this->get_club()->get_id_club() === null ? $this->lang['scm.club.add'] : ($this->lang['scm.club.edit']));

		$fieldset = new FormFieldsetHTML('scm', $this->lang['form.parameters']);
		$form->add_fieldset($fieldset);

        $fieldset->add_field(new FormFieldFree('choose_master', '', '
			<script>
                const checkbox = document.getElementById("' . self::class . '_affiliate");

                if (checkbox !== null)
                {
                    let searchBuffer = "";
                    let timeoutId = null;

                    // Function that attaches keydown behavior to the select element
                    const initSelectSearch = () => {
                        const select = document.getElementById("' . self::class . '_affiliation");

                        // Attach listener only if select exists and is visible/active
                        if (select !== null && !select.dataset.searchInitialized)
                        {
                            // Flag to prevent duplicate listeners
                            select.dataset.searchInitialized = "true";

                            select.addEventListener("keydown", (e) => {
                                if (e.key.length !== 1)
                                {
                                    return;
                                }

                                e.preventDefault();

                                searchBuffer += e.key.toLowerCase();

                                clearTimeout(timeoutId);
                                timeoutId = setTimeout(() => {
                                    searchBuffer = "";
                                }, 1000);

                                const options = Array.from(select.options);
                                const matchingOption = options.find(opt => {
                                    const labelText = (opt.textContent || opt.innerText || opt.label || "").toLowerCase();
                                    return labelText.indexOf(searchBuffer) !== -1;
                                });

                                if (matchingOption)
                                {
                                    select.value = matchingOption.value;
                                }
                            });
                        }
                    };

                    // Check on page load if checkbox is already checked
                    if (checkbox.checked)
                    {
                        initSelectSearch();
                    }

                    // Listen for checkbox toggle
                    checkbox.addEventListener("change", () => {
                        if (checkbox.checked)
                        {
                            // Small delay in case the element is rendered dynamically via AJAX/DOM
                            setTimeout(initSelectSearch, 50);
                        }
                    });
                }
			</script>
        '));

        $fieldset->add_field(new ScmFormFieldDistrictSelect('club_district', 'District', $this->get_club()->get_club_district()));

        $fieldset->add_field(new FormFieldTextEditor('name', $this->lang['scm.club.name'], $this->get_club()->get_club_name(),
            ['required' => true],
			[$this->is_new_club ? new ScmConstraintClubNameExists() : '']
        ));

        $fieldset->add_field(new FormFieldCheckbox('affiliate', $this->lang['scm.club.affiliate'], $this->get_club()->get_club_sub() ?? false,
            [
                'events' => ['click' => '
                    if (HTMLForms.getField("affiliate").getValue())
                    {
                        HTMLForms.getField("affiliation").enable();
                        HTMLForms.getField("full_name").disable();
                        HTMLForms.getField("number").disable();
                        HTMLForms.getField("website").disable();
                        HTMLForms.getField("email").disable();
                        HTMLForms.getField("phone").disable();
                        HTMLForms.getField("colors").disable();
                        HTMLForms.getField("locations").disable();
                        HTMLForms.getField("flag").disable();
                    }
                    else
                    {
                        HTMLForms.getField("affiliation").disable();
                        HTMLForms.getField("full_name").enable();
                        HTMLForms.getField("number").enable();
                        HTMLForms.getField("website").enable();
                        HTMLForms.getField("email").enable();
                        HTMLForms.getField("phone").enable();
                        HTMLForms.getField("colors").enable();
                        HTMLForms.getField("locations").enable();
                        HTMLForms.getField("flag").enable();
                    }
                ']
            ]
        ));

		$fieldset->add_field(new FormFieldSimpleSelectChoice('affiliation', $this->lang['scm.club.affiliation'], $this->get_club()->get_club_master(),
            $this->get_clubs_list(),
            ['hidden' => !$this->get_club()->get_club_sub()]
        ));

        $fieldset->add_field(new FormFieldTextEditor('full_name', $this->lang['scm.club.full.name'], $this->get_club()->get_club_full_name(),
            [
                'required' => true,
                'hidden' => $this->get_club()->get_club_sub()
            ]
        ));

        $fieldset->add_field(new FormFieldTextEditor('number', $this->lang['scm.club.number'], $this->get_club()->get_club_number(),
            ['hidden' => $this->get_club()->get_club_sub()]
        ));

		$fieldset->add_field(new FormFieldUrlEditor('website', $this->lang['scm.club.website'], $this->get_club()->get_club_website()->absolute(),
            ['hidden' => $this->get_club()->get_club_sub()]
        ));

        $fieldset->add_field(new FormFieldMailEditor('email', $this->lang['scm.club.email'], $this->get_club()->get_club_email(),
            ['hidden' => $this->get_club()->get_club_sub()]
        ));

        $fieldset->add_field(new FormFieldTelEditor('phone', $this->lang['scm.club.phone'], $this->get_club()->get_club_phone(),
            [
                'description' => $this->lang['scm.club.phone.clue'],
                'hidden' => $this->get_club()->get_club_sub()
            ]
        ));

        $fieldset->add_field(new ScmFormFieldColors('colors', $this->lang['scm.club.colors'], $this->get_club()->get_club_colors(),
			[
                'description' => $this->lang['scm.club.colors.clue'],
                'hidden' => $this->get_club()->get_club_sub()
            ]
		));

		if ($this->config->is_googlemaps_available())
        {
			$fieldset->add_field(new GoogleMapsFormFieldMultipleMarkers('locations', $this->lang['scm.club.locations'], $this->get_club()->get_club_locations(),
				['hidden' => $this->get_club()->get_club_sub()]
			));
		}
        else
        {
            $fieldset->add_field(new FormFieldShortMultiLineTextEditor('locations', $this->lang['scm.club.locations'], $this->get_club()->get_club_locations(),
                ['hidden' => $this->get_club()->get_club_sub()]
            ));
        }

        $fieldset->add_field(new FormFieldSimpleSelectChoice('flag', $this->lang['scm.club.flag'], $this->get_club()->get_club_flag(), $this->flag_list(),
            ['hidden' => $this->get_club()->get_club_sub()]
        ));

        $fieldset->add_field(new FormFieldUploadFile('logo', $this->lang['scm.club.logo'], $this->is_new_club ? ScmClub::CLUB_LOGO : $this->get_club()->get_club_logo()));

        $fieldset->add_field(new FormFieldRichTextEditor('overview', $this->lang['scm.club.overview'], $this->get_club()->get_club_overview()));

		$fieldset->add_field(new FormFieldHidden('referrer', $request->get_url_referrer()));

		$this->submit_button = new FormButtonDefaultSubmit();
		$form->add_button($this->submit_button);
		$form->add_button(new FormButtonReset());

		$this->form = $form;
	}

	private function save(): void
	{
		$club = $this->get_club();

        $club->set_club_name($this->form->get_value('name'));
        $club->set_club_sub($this->form->get_value('affiliate'));

        if ($club->get_club_sub())
        {
            $club->set_club_master($this->form->get_value('affiliation')->get_raw_value());
            $club->set_club_full_name('');
            $club->set_club_slug(Url::encode_rewrite(ScmClubService::get_club($this->form->get_value('affiliation')->get_raw_value())->get_club_full_name()));
            if ($this->form->get_value('logo'))
            {
                $club->set_club_logo($this->form->get_value('logo'));
            }
            else
            {
                $club->set_club_logo(ScmClubCache::load()->get_affiliate_club_shield($this->form->get_value('affiliation')->get_raw_value()));
            }
            if ($this->form->get_value('club_district'))
            {
                $club->set_club_district($this->form->get_value('club_district'));
            }
            else
            {
                $club->set_club_district(ScmClubService::get_club($this->form->get_value('affiliation')->get_raw_value())->get_club_district());
            }
        }
        else
        {
            $club->set_club_master(0);
            $club->set_club_district($this->form->get_value('club_district'));
            $club->set_club_full_name($this->form->get_value('full_name'));
            $club->set_club_number($this->form->get_value('number'));
            $club->set_club_slug(Url::encode_rewrite($club->get_club_full_name()));
            $club->set_club_website(new Url($this->form->get_value('website')));
            $club->set_club_email($this->form->get_value('email'));
            $club->set_club_phone($this->form->get_value('phone'));
            $club->set_club_colors($this->form->get_value('colors'));
            $club->set_club_flag($this->form->get_value('flag')->get_raw_value());
            $club->set_club_logo($this->form->get_value('logo'));
            $club->set_club_locations($this->form->get_value('locations'));
            $club->set_club_overview($this->form->get_value('overview'));
        }

		if ($this->is_new_club)
		{
			$id = ScmClubService::add_club($club);
			$club->set_id_club($id);
            HooksService::execute_hook_action('club_add', 'scm', array_merge($club->get_properties(), [
                'id' => $club->get_id_club(),
                'title' => $club->get_club_name(),
                'url' => $club->get_club_url()
            ]));
        }
		else
		{
			ScmClubService::update_club($club);
            HooksService::execute_hook_action('club_edit', 'scm', array_merge($club->get_properties(), [
                'id' => $club->get_id_club(),
                'title' => $club->get_club_name(),
                'url' => $club->get_club_url()
            ]));
        }

		ScmEventService::clear_cache();
	}

    private function get_clubs_list(): array
    {
        $options = [];
		$cache = ScmClubCache::load();
		$clubs_list = $cache->get_clubs();
        $options[] = new FormFieldSelectChoiceOption($this->lang['common.none'], 0);

        usort($clubs_list, function($a, $b) {
            return strcmp($a['club_full_name'], $b['club_full_name']);
        });
		$i = 1;
		foreach($clubs_list as $club)
		{
            if(!$club['club_sub'])
            {
                $options[] = new FormFieldSelectChoiceOption($club['club_full_name'], $club['id_club']);
            }
			$i++;
		}

		return $options;
    }

    private function flag_list(): array
    {
        $options = [];
        $options[] = new FormFieldSelectChoiceOption('', '');
		foreach(Countries::get_countries() as $country)
		{
            $file = new File($country['picture']);
            $id = $file->get_name_without_extension();
			$options[] = new FormFieldSelectChoiceOption($country['name'], $id);
		}

		return $options;
    }

	private function get_club(): ScmClub
	{
		if ($this->club === null)
		{
			$id = AppContext::get_request()->get_getint('club_id', 0);
			if (!empty($id))
			{
				try {
					$this->club = ScmClubService::get_club($id);
				} catch (RowNotFoundException $e) {
					$error_controller = PHPBoostErrors::unexisting_page();
					DispatchManager::redirect($error_controller);
				}
			}
			else
			{
				$this->is_new_club = true;
				$this->club = new ScmClub();
				$this->club->init_default_properties();
			}
		}
		return $this->club;
	}

	private function check_authorizations(): void
	{
		$club = $this->get_club();

		if ($club->get_id_club() === null)
		{
			if (!$club->is_authorized_to_manage())
			{
				$error_controller = PHPBoostErrors::user_not_authorized();
				DispatchManager::redirect($error_controller);
			}
		}
		else
		{
			if (!$club->is_authorized_to_manage())
			{
				$error_controller = PHPBoostErrors::user_not_authorized();
				DispatchManager::redirect($error_controller);
			}
		}
		if (AppContext::get_current_user()->is_readonly())
		{
			$controller = PHPBoostErrors::user_in_read_only();
			DispatchManager::redirect($controller);
		}
	}

	private function redirect()
	{
		if ($this->is_new_club)
        {
            AppContext::get_response()->redirect(ScmUrlBuilder::manage_clubs());
        }
        else
        {
            AppContext::get_response()->redirect(($this->form->get_value('referrer') ? $this->form->get_value('referrer') : ScmUrlBuilder::manage_clubs()));
        }
	}

	private function generate_response(View $view): SiteDisplayResponse
	{
		$club = $this->get_club();
        $cache = ScmClubCache::load();

		$location_id = $club->get_id_club() ? 'scm-club-'. $club->get_id_club() : '';

		$response = new SiteDisplayResponse($view, $location_id);
		$graphical_environment = $response->get_graphical_environment();

		$breadcrumb = $graphical_environment->get_breadcrumb();
		$breadcrumb->add($this->lang['scm.module.title'], ScmUrlBuilder::home());

		if ($club->get_id_club() === null)
		{
			$breadcrumb->add($this->lang['scm.club.add'], ScmUrlBuilder::add_club());
			$graphical_environment->set_page_title($this->lang['scm.club.add'], $this->lang['scm.module.title'] . ' - ' . GeneralConfig::load()->get_site_name());
			$graphical_environment->get_seo_meta_data()->set_description($this->lang['scm.club.add']);
			$graphical_environment->get_seo_meta_data()->set_canonical_url(ScmUrlBuilder::add_club());
		}
		else
		{
			if (!AppContext::get_session()->location_id_already_exists($location_id))
            {
				$graphical_environment->set_location_id($location_id);
            }

			$graphical_environment->set_page_title($this->lang['scm.club.edit'], $this->lang['scm.module.title'] . ' - ' . GeneralConfig::load()->get_site_name());
			$graphical_environment->get_seo_meta_data()->set_description($this->lang['scm.club.edit']);
			$graphical_environment->get_seo_meta_data()->set_canonical_url(ScmUrlBuilder::edit_club($club->get_id_club(), $club->get_club_slug()));

            $breadcrumb->add($this->lang['scm.clubs.manager'], ScmUrlBuilder::manage_clubs());
			$breadcrumb->add($cache->get_club_name($club->get_id_club()), ScmUrlBuilder::display_club($club->get_id_club(), $club->get_club_slug()));
			$breadcrumb->add($this->lang['scm.club.edit'], ScmUrlBuilder::edit_club($club->get_id_club(), $club->get_club_slug()));
		}

		return $response;
	}
}
?>
