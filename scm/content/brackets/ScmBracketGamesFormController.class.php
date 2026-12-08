<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 06 12
*/

class ScmBracketGamesFormController extends DefaultModuleController
{
    private ?ScmEvent $event = null;
    private ?ScmParams $params = null;
    private bool $hat_ranking;
    private ScmGame $game;
    private int $teams_number;
    private int $teams_per_group;
    private bool $return_games;
    private int $brackets_number;
    private HTMLForm $finals_form;
    private FormButtonDefaultSubmit $finals_submit_button;
    private bool $finals_ranking;

	public function execute(HTTPRequestCustom $request): SiteDisplayResponse
	{
        $this->init();
		$this->check_authorizations();

        if ($this->finals_ranking)
        {
            $this->build_finals_form();

            if ($this->finals_submit_button->has_been_submited() && $this->finals_form->validate())
            {
                $this->finals_save();
                AppContext::get_response()->redirect(ScmUrlBuilder::edit_brackets_games($this->event_id(), $this->get_event()->get_event_slug(), AppContext::get_request()->get_getint('cluster', 0)), $this->lang['scm.warning.games.update']);
            }
        }
        else
        {
            $this->build_form();

            if ($this->submit_button->has_been_submited() && $this->form->validate())
            {
                $this->save();
                AppContext::get_response()->redirect(ScmUrlBuilder::edit_brackets_games($this->event_id(), $this->get_event()->get_event_slug(), AppContext::get_request()->get_getint('cluster', 0)),$this->lang['scm.warning.games.update']);
            }
        }

		$this->view->put_all([
            'MENU' => ScmMenuService::build_event_menu($this->event_id()),
            'CONTENT' => $this->finals_ranking ? $this->finals_form->display() : $this->form->display(),
        ]);

		return $this->generate_response($this->view);
	}

    private function init(): void
    {
        $this->hat_ranking     = $this->get_params()->get_hat_ranking();
        $this->brackets_number = $this->get_params()->get_looser_bracket() ? $this->get_params()->get_brackets_number() + 1 : 1;
        $this->teams_number    = ScmTeamService::get_teams_number($this->event_id());
        $this->teams_per_group = $this->get_params()->get_teams_per_group();
        $this->return_games    = $this->get_event()->get_event_game_type() == ScmEvent::RETURN_GAMES;
        $this->finals_ranking  = $this->get_params()->get_finals_type() == ScmParams::FINALS_RANKING;
    }

	private function build_form(): void
	{
        $rounds_number = $this->get_params()->get_rounds_number();
        $cluster = AppContext::get_request()->get_getint('cluster', 0);
        $round_name = ($this->hat_ranking && $cluster == $rounds_number + 1) ? $this->lang['scm.playoff.games'] : $this->lang['scm.round.' . $cluster . ''];

        $form = new HTMLForm(self::class);
        $form->set_css_class('floating-submit');
        $form->set_layout_title(
            '<div class="align-center small">' . $this->lang['scm.games.management'] . '</div>'
            . '<div class="align-center smaller">' . $this->lang['scm.games.brackets.stage'] . ' - ' . $round_name . '</div>'
        );

        // Load matches and scores from previous round for each round exept first round
        if ($cluster != $rounds_number)
        {
            $fieldset = new FormFieldsetHTML('ajax_games', '');
            $form->add_fieldset($fieldset);

            $fieldset->add_field(new FormFieldSpacer('ajax', '
                <script>
                    jQuery.ajax({
                        url: "' . ScmUrlBuilder::ajax_cluster()->rel() . '",
                        type: "get",
                        dataType: "json",
                        data: {
                            "token" : "' . AppContext::get_session()->get_token() . '",
                            "event_id" : "' . $this->event_id() . '",
                            "type" : "B",
                            "cluster" : "' . $cluster + 1 . '",
                        },
                        success: function(returnData) {
                            var target = jQuery("#' . self::class . '_ajax_games .form-spacer");
                            var c_looser_bracket = ' . $this->get_params()->get_looser_bracket() . ';
                            let groupIndex = 0;
                            let groupDiv = null;
                            jQuery.each(returnData, function(index, game) {
                                if (c_looser_bracket)
                                {
                                    groupDiv = jQuery("#' . self::class . '_bracket_title_" + game.game_round + " .fieldset-inset ");
                                    groupDiv.addClass("small");
                                    jQuery("<div>", {class : "bracket-previous-games"}).appendTo(groupDiv);
                                }
                                else if (index % 2 === 0) {
                                    groupIndex++;
                                    groupDiv = jQuery("#' . self::class . '_game_number_' . $cluster . '" + game.game_round + groupIndex + "_field .form-field-free-large");
                                    jQuery("<div>", {class : "bracket-previous-games"}).appendTo(groupDiv);
                                }
                                jQuery("<div>", {
                                    id: game.game_id,
                                    class: "pinned bgc-main",
                                }).appendTo(groupDiv.find(".bracket-previous-games"));
                                jQuery("#" + game.game_id).append(
                                    TeamScore(
                                        game.game_home_team,
                                        game.game_home_score,
                                        game.game_home_pen,
                                        (game.game_home_score + game.game_home_pen) > (game.game_away_score + game.game_away_pen)
                                    ) +
                                    " - " +
                                    TeamScore(
                                        game.game_away_team,
                                        game.game_away_score,
                                        game.game_away_pen,
                                        (game.game_away_score + game.game_away_pen) > (game.game_home_score + game.game_home_pen),
                                        "away"
                                    )
                                );
                            });
                            jQuery(".bracket-previous-games > *").each(function() {
                                if (jQuery(this).html().trim() === "") {
                                    jQuery(this).remove();
                                }
                            });
                            jQuery(".bracket-previous-games").each(function(div) {
                                if (jQuery(this).html().trim() === "") {
                                    jQuery(this).remove();
                                }
                            });
                        },
                        error: function(e) {
                            jQuery("body").css("background", "red");
                        }
                    });
                    function TeamScore(teamName, score, penalty, isWinner, locale = "home") {
                        var result = "";
                        if (isWinner) result += "<strong class=\"success\">";
                        if (locale == "away") {
                            result += score;
                            if (penalty !== null && penalty !== "") result += "(" + penalty + ")";
                            result += " " + teamName;
                        }
                        else {
                            result += teamName + " " + score;
                            if (penalty !== null && penalty !== "") result += "(" + penalty + ")";
                        }
                        if (isWinner) result += "</strong>";
                        return result;
                    }
                </script>
            '));
        }
        // Load rankings of all groups if it's the first round
        elseif ($cluster == $rounds_number)
        {
            $fieldset = new FormFieldsetHTML('ajax_games', '');
            $form->add_fieldset($fieldset);

            $fieldset->add_field(new FormFieldSpacer('ajax_ranking', '
                <span id="rankings" class="modal-button --final-rankings left-middle-fixed" aria-label="' . $this->lang['scm.group.results'] . '">
                    <i class="fa fa-list-ol" aria-hidden="true"></i>
                </span>
                <div id="final-rankings" class="modal small">
                    <div class="modal-overlay close-modal" role="button" aria-label="' . $this->lang['common.close'] . '"></div>
                    <div class="modal-content">
                        <span class="error hide-modal close-modal close-bbcode-sub" aria-label="' . $this->lang['common.close'] . '"><i class="far fa-circle-xmark" aria-hidden="true"></i></span>
                        <div id="final-rankings-content" class="cell-flex cell-columns-4"></div>
                        <div id="rest-best"></div>
                    </div>
                </div>
                <script>
                    function groupName(number)
                    {
                        const alphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
                        return alphabet[number - 1];
                    }
                    jQuery("#rankings").on("click", function(e) {
                        e.preventDefault();
                        jQuery.ajax({
                            url: "' . ScmUrlBuilder::ajax_round_rankings()->rel() . '",
                            type: "post",
                            dataType: "json",
                            data: {
                                "token" : "' . AppContext::get_session()->get_token() . '",
                                "event_id" : "' . $this->event_id() . '",
                                "type" : "B",
                            },
                            beforeSend: function(returnData) {
                                // Do something waiting for data
                            },
                            success: function(returnData) {
                                jQuery("#final-rankings-content").empty();
                                jQuery("#rest-best").empty();
                                var html = "";
                                var allTeams = [];
                                jQuery.each(returnData, function(index, game) {
                                    var rankingsData;
                                    try {
                                        rankingsData = typeof game.row === "string" ? JSON.parse(game.row) : game.row;
                                    } catch (error) {
                                        console.error("Unable to parse group rankings:", error);
                                        return;
                                    }

                                    // Browse each cluster
                                    jQuery.each(rankingsData, function(clusterKey, clusterRankings) {
                                        if (Array.isArray(clusterRankings) && clusterRankings.length > 0) {
                                            html += "<div class=\"cluster-group\">";
                                            html += "<h3 class=\"cluster-title\">Groupe " + groupName(clusterKey) + "</h3>";
                                            html += "<table class=\"rankings-table\">";
                                            html += "<thead>";
                                            html += "<tr>";
                                            html += "<th>' . $this->lang['scm.th.rank'] . '</th>";
                                            html += "<th>' . $this->lang['scm.th.team'] . '</th>";
                                            html += "<th>' . $this->lang['scm.th.points.short'] . '</th>";
                                            html += "<th>' . $this->lang['scm.th.goal.average.short'] . '</th>";
                                            html += "</tr>";
                                            html += "</thead>";
                                            html += "<tbody>";

                                            // sort by rank
                                            clusterRankings.sort(function(a, b) {
                                                return a.rank - b.rank;
                                            });

                                            jQuery.each(clusterRankings, function(i, team) {
                                                html += "<tr class=\"rank-" + team.rank + "\">";
                                                html += "<td>" + team.rank + "</td>";
                                                html += "<td class=\"align-left\">" + team.team_name + "</td>";
                                                html += "<td><strong>" + team.points + "</strong></td>";
                                                html += "<td aria-label=\"" + team.goals_for + "|" + team.goals_against + "\">" + team.goal_average + "</td>";
                                                html += "</tr>";

                                                var teamCopy = jQuery.extend({}, team);
                                                teamCopy.group_name = groupName(clusterKey);
                                                allTeams.push(teamCopy);
                                            });

                                            html += "</tbody>";
                                            html += "</table>";
                                            html += "</div>";
                                        }
                                    });
                                });
                                jQuery("#final-rankings-content").append(html)

                                if (allTeams.length > 0) {
                                    allTeams.sort(function(a, b) {
                                        if (a.rank !== b.rank) {
                                            return a.rank - b.rank;
                                        }
                                        if (b.points !== a.points) {
                                            return b.points - a.points;
                                        }
                                        if (b.goal_average !== a.goal_average) {
                                            return b.goal_average - a.goal_average;
                                        }
                                        return b.goals_for - a.goals_for;
                                    });

                                    var globalHtml = "<div class=\"global-rankings\">";
                                    globalHtml += "<h3 class=\"global-title\">' . $this->lang['scm.caption.group.full.ranking'] . '</h3>";
                                    globalHtml += "<table class=\"rankings-table table-auto\">";
                                    globalHtml += "<thead>";
                                    globalHtml += "<tr>";
                                    globalHtml += "<th>' . $this->lang['scm.th.rank'] . '</th>";
                                    globalHtml += "<th>' . $this->lang['scm.th.rank'] . '<br />' . $this->lang['scm.th.group'] . '</th>";
                                    globalHtml += "<th>' . $this->lang['scm.th.team'] . '</th>";
                                    globalHtml += "<th>' . $this->lang['scm.th.points.short'] . '</th>";
                                    globalHtml += "<th>' . $this->lang['scm.th.goal.average.short'] . ' (' . $this->lang['scm.th.goals.for.short'] . ')</th>";
                                    globalHtml += "</tr>";
                                    globalHtml += "</thead>";
                                    globalHtml += "<tbody>";

                                    jQuery.each(allTeams, function(index, team) {
                                        var generalRank = index + 1; // Position globale
                                        globalHtml += "<tr>";
                                        globalHtml += "<td><strong>" + generalRank + "</strong></td>";
                                        globalHtml += "<td>" + team.rank + team.group_name + "</td>";
                                        globalHtml += "<td class=\"align-left\">" + team.team_name + "</td>";
                                        globalHtml += "<td><strong>" + team.points + "</strong></td>";
                                        globalHtml += "<td>" + team.goal_average + " (" + team.goals_for + ")</td>";
                                        globalHtml += "</tr>";
                                    });

                                    globalHtml += "</tbody>";
                                    globalHtml += "</table>";
                                    globalHtml += "</div>";

                                    // Insertion dans la div demandée
                                    jQuery("#rest-best").html(globalHtml);
                                }
                            },
                            error: function(e) {
                                // jQuery("body").css("background", "error");
                            }
                        });
                    });

                    // Delete the data when closing the window to avoid loading them several times with each call
                    jQuery(document).on("click", ".close-modal", function(e) {
                        e.preventDefault();
                        jQuery("#final-rankings-content").empty();
                        jQuery("#rest-best").empty();
                    });
                </script>
            '));
        }

        foreach ($this->get_brackets($cluster) as $round => $games)
        {
            $fieldset_stage_tile = $round == 1 ? $this->lang['scm.winner.bracket'] : ($this->brackets_number == 2 ? $this->lang['scm.looser.bracket'] : $this->lang['scm.looser.bracket'] . ' ' . ScmBracketService::ntl($round));

            ${'fieldset_'.$round} = new FormFieldsetHTML('bracket_title_' . $round, $this->get_params()->get_looser_bracket() ? $fieldset_stage_tile : '');
            $form->add_fieldset(${'fieldset_'.$round});

            $games_number = count($games);

            foreach ($games as $game)
            {
                $order = $game['game_order'];
                $field = $cluster . $round . $order;
                ${'bracket_fieldset_'.$field} = new FormFieldsetHTML('bracket_' . $field, '');
                ${'bracket_fieldset_'.$field}->set_css_class('grouped-fields cluster-fields');
                $form->add_fieldset(${'bracket_fieldset_'.$field});
                $third_place = $cluster == 1 && $order == 2 ? ' ' . $this->lang['scm.round.looser.final'] : '';
                $empty_teams = '';
                if ($this->get_game('B', $cluster, $round, $order)->get_game_home_empty())
                {
                    $empty_teams = ' - ' . $this->get_game('B', $cluster, $round, $order)->get_game_home_empty() . '|' . $this->get_game('B', $cluster, $round, $order)->get_game_away_empty();
                }
                $game_number     = '<strong>B' . $cluster . $round . $order . '</strong>' . $empty_teams . $third_place;
                $game_date       = $this->get_game('B', $cluster, $round, $order)->get_game_date();
                $game_playground = $this->get_game('B', $cluster, $round, $order)->get_game_playground();
                $game_home_id    = $this->get_game('B', $cluster, $round, $order)->get_game_home_id();
                $game_home_score = $this->get_game('B', $cluster, $round, $order)->get_game_home_score();
                $game_away_score = $this->get_game('B', $cluster, $round, $order)->get_game_away_score();
                $game_away_id    = $this->get_game('B', $cluster, $round, $order)->get_game_away_id();
                $game_status     = $this->get_game('B', $cluster, $round, $order)->get_game_status();
                $bonus = $this->get_params()->get_bonus() &&
                    ($game->get_game_home_off_bonus() ||
                    $game->get_game_home_def_bonus() ||
                    $game->get_game_away_off_bonus() ||
                    $game->get_game_away_def_bonus()) ? ' ' . $this->lang['scm.bonus.param'] 
                    : '';
                $c_has_details = ScmGameService::has_details($this->event_id(), 'B', $cluster, $round, $order);
                $details_class = $c_has_details ? ' success' : '';
                $pens = $this->get_game('B', $cluster, $round, $order)->get_game_home_pen() ? ' | ' . $this->lang['scm.game.event.penalties'] . ' : ' . $this->get_game('B', $cluster, $round, $order)->get_game_home_pen() . ' - ' . $this->get_game('B', $cluster, $round, $order)->get_game_away_pen() : '';
                $video = !empty($this->get_game('B', $cluster, $round, $order)->get_game_video()->absolute())
                    ? '<a href="' . $this->get_game('B', $cluster, $round, $order)->get_game_video()->absolute() . '" target="_blank" rel="noopener" aria-label="video"><i class="far fa-circle-play" aria-hidden="true"></i></a> | ' : '';

                if ($this->return_games && $order == 1 && $cluster != 1)
                {
                    ${'bracket_fieldset_'.$field}->add_field(new FormFieldSpacer('first_leg_' . $field, $this->lang['scm.first.leg'],
                        ['class' => 'bgc notice align-center']
                    ));
                }
                ${'bracket_fieldset_'.$field}->add_field(new FormFieldFree('game_number_' . $field, '', $video . $game_number . $bonus . $pens,
                    ['class' => 'label-top game-name small text-italic form-B-' . $field]
                ));
                ${'bracket_fieldset_'.$field}->add_field(new FormFieldActionLink('details_' . $field, '<span aria-label="' . $this->lang['scm.game.event.details'] . '"><i class="far fa-square-plus" aria-hidden="true"></i></span>' , ScmUrlBuilder::edit_details_game($this->event_id(), $this->get_event()->get_event_slug(), 'B', $cluster, $round, $order), 'd-inline-block game-details align-right' . $details_class));

                ${'bracket_fieldset_'.$field}->add_field(new FormFieldDateTime('game_date_' . $field, $this->lang['scm.game.form.date'], $game_date,
                    ['class' => 'label-top game-date']
                ));
                ${'bracket_fieldset_'.$field}->add_field(new FormFieldSimpleSelectChoice('home_team_' . $field, $this->lang['scm.game.form.home.team'], $game_home_id,
                    $this->get_teams_list(),
                    ['class' => 'label-top home-team game-team']
                ));
                ${'bracket_fieldset_'.$field}->add_field(new FormFieldNumberEditor('home_score_' . $field, $this->lang['scm.game.form.home.score'], $game_home_score,
                    [
                        'min' => 0,
                        'class' => 'label-top home-team game-score'
                    ]
                ));
                ${'bracket_fieldset_'.$field}->add_field(new FormFieldNumberEditor('away_score_' . $field, $this->lang['scm.game.form.away.score'], $game_away_score,
                    [
                        'min' => 0,
                        'class' => 'label-top away-team game-score'
                    ]
                ));
                ${'bracket_fieldset_'.$field}->add_field(new FormFieldSimpleSelectChoice('away_team_' . $field, $this->lang['scm.game.form.away.team'], $game_away_id,
                    $this->get_teams_list(),
                    ['class' => 'label-top away-team game-team']
                ));
                ${'bracket_fieldset_'.$field}->add_field(new FormFieldSimpleSelectChoice('status_' . $field, $this->lang['scm.game.form.status'], $game_status,
                    [
                        new FormFieldSelectChoiceOption('', ''),
                        new FormFieldSelectChoiceOption($this->lang['scm.game.form.status.delayed'], ScmGame::DELAYED),
                        new FormFieldSelectChoiceOption($this->lang['scm.game.form.status.reserve'], ScmGame::RESERVE),
                        new FormFieldSelectChoiceOption($this->lang['scm.game.form.status.stopped'], ScmGame::STOPPED)
                    ],
                    ['class' => 'label-top game-status portable-full']
                ));
                if($this->get_params()->get_display_playgrounds())
                {
                    ${'bracket_fieldset_'.$field}->add_field(new FormFieldTextEditor('game_playground_' . $field, '', $game_playground,
                        ['class' => 'game-playground', 'placeholder' => $this->lang['scm.field']]
                    ));
                }
                ${'bracket_fieldset_'.$field}->add_field(new FormFieldSpacer('separator_' . $field, '<hr />',
                    ['class' => 'label-top game-hr']
                ));
                if ($this->return_games && $order == $games_number / 2 && $cluster != 1)
                {
                    ${'bracket_fieldset_'.$field}->add_field(new FormFieldSpacer('winner_second_leg_' . $field, $this->lang['scm.second.leg'],
                        ['class' => 'bgc notice align-center']
                    ));
                }
            }
        }

        $this->submit_button = new FormButtonDefaultSubmit();
		$form->add_button($this->submit_button);

		$this->form = $form;
	}

	private function save(): void
	{
        $cluster = AppContext::get_request()->get_getint('cluster', 0);

        foreach ($this->get_brackets($cluster) as $round => $games)
        {
            foreach($games as $game)
            {
                $order = $game['game_order'];
                $field = $cluster . $round . $order;
                $item = $this->get_game('B', $cluster, $round, $order);
                $item->set_game_date($this->form->get_value('game_date_' . $field));
                if($this->get_params()->get_display_playgrounds())
                {
                    $item->set_game_playground($this->form->get_value('game_playground_' . $field));
                }
                $item->set_game_home_id((int)$this->form->get_value('home_team_' . $field)->get_raw_value());
                $item->set_game_home_score($this->form->get_value('home_score_' . $field));
                $item->set_game_away_score($this->form->get_value('away_score_' . $field));
                $item->set_game_away_id((int)$this->form->get_value('away_team_' . $field)->get_raw_value());
                $item->set_game_status($this->form->get_value('status_' . $field)->get_raw_value());

                ScmGameService::update_game($item, $item->get_id_game());
            }
        }

		ScmEventService::clear_cache();
	}

    private function build_finals_form(): void
    {
        $cluster = AppContext::get_request()->get_getint('cluster', 0);
        $games_number = count(ScmGroupService::games_list_from_group($this->event_id(), 'B', $cluster));

        $finals_form = new HTMLForm(self::class);
        $finals_form->set_css_class('class');
        $finals_form->set_layout_title(
            '<div class="align-center small">' . $this->lang['scm.games.management'] . '</div>'
            . '<div class="align-center smaller">' . $this->lang['scm.games.brackets.stage'] . ' - ' . $this->lang['scm.group'] . ' ' . $cluster . '</div>'
        );

        $js_fieldset = new FormFieldsetHTML('js', '');
        $finals_form->add_fieldset($js_fieldset);

        $js_fieldset->add_field(new FormFieldSpacer('ajax_ranking', '
            <span id="rankings" class="modal-button --final-rankings left-middle-fixed" aria-label="' . $this->lang['scm.group.results'] . '">
                <i class="fa fa-list-ol" aria-hidden="true"></i>
            </span>
            <div id="final-rankings" class="modal small modal-half">
                <div class="modal-overlay close-modal" role="button" aria-label="' . $this->lang['common.close'] . '"></div>
                <div class="modal-content">
                    <span class="error hide-modal close-modal close-bbcode-sub" aria-label="' . $this->lang['common.close'] . '"><i class="far fa-circle-xmark" aria-hidden="true"></i></span>
                    <div id="rest-best"></div>
                </div>
            </div>
            <script>
                function groupName(number)
                {
                    const alphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
                    return alphabet[number - 1];
                }
                jQuery("#rankings").on("click", function(e) {
                    e.preventDefault();
                    jQuery.ajax({
                        url: "' . ScmUrlBuilder::ajax_round_rankings()->rel() . '",
                        type: "post",
                        dataType: "json",
                        data: {
                            "token" : "' . AppContext::get_session()->get_token() . '",
                            "event_id" : "' . $this->event_id() . '",
                            "type" : "B",
                        },
                        beforeSend: function(returnData) {
                            // Do something waiting for data
                        },
                        success: function(returnData) {
                            jQuery("#rest-best").empty();
                            var html = "";
                            var allTeams = [];
                            jQuery.each(returnData, function(index, game) {
                                var rankingsData;
                                try {
                                    rankingsData = typeof game.row === "string" ? JSON.parse(game.row) : game.row;
                                } catch (error) {
                                    console.error("Unable to parse group rankings:", error);
                                    return;
                                }

                                // Browse each cluster
                                jQuery.each(rankingsData, function(clusterKey, clusterRankings) {
                                    if (Array.isArray(clusterRankings) && clusterRankings.length > 0) {
                                        // sort by rank
                                        clusterRankings.sort(function(a, b) {
                                            return a.rank - b.rank;
                                        });

                                        jQuery.each(clusterRankings, function(i, team) {
                                            var teamCopy = jQuery.extend({}, team);
                                            teamCopy.group_name = groupName(clusterKey);
                                            allTeams.push(teamCopy);
                                        });
                                    }
                                });
                            });
                            jQuery("#final-rankings-content").append(html)

                            if (allTeams.length > 0) {
                                allTeams.sort(function(a, b) {
                                    if (a.rank !== b.rank) {
                                        return a.rank - b.rank;
                                    }
                                    if (b.points !== a.points) {
                                        return b.points - a.points;
                                    }
                                    if (b.goal_average !== a.goal_average) {
                                        return b.goal_average - a.goal_average;
                                    }
                                    return b.goals_for - a.goals_for;
                                });

                                var globalHtml = "<div class=\"global-rankings\">";
                                globalHtml += "<h3 class=\"global-title\">' . $this->lang['scm.caption.group.full.ranking'] . '</h3>";
                                globalHtml += "<table class=\"rankings-table table-auto\">";
                                globalHtml += "<thead>";
                                globalHtml += "<tr>";
                                globalHtml += "<th>' . $this->lang['scm.th.rank'] . '</th>";
                                globalHtml += "<th>' . $this->lang['scm.th.rank'] . '<br />' . $this->lang['scm.th.group'] . '</th>";
                                globalHtml += "<th>' . $this->lang['scm.th.team'] . '</th>";
                                globalHtml += "<th>' . $this->lang['scm.th.points.short'] . '</th>";
                                globalHtml += "<th>' . $this->lang['scm.th.goal.average.short'] . ' (' . $this->lang['scm.th.goals.for.short'] . ')</th>";
                                globalHtml += "</tr>";
                                globalHtml += "</thead>";
                                globalHtml += "<tbody>";

                                jQuery.each(allTeams, function(index, team) {
                                    var generalRank = index + 1; // Position globale
                                    globalHtml += "<tr>";
                                    globalHtml += "<td><strong>" + generalRank + "</strong></td>";
                                    globalHtml += "<td>" + team.rank + team.group_name + "</td>";
                                    globalHtml += "<td class=\"align-left\">" + team.team_name + "</td>";
                                    globalHtml += "<td><strong>" + team.points + "</strong></td>";
                                    globalHtml += "<td>" + team.goal_average + " (" + team.goals_for + ")</td>";
                                    globalHtml += "</tr>";
                                });

                                globalHtml += "</tbody>";
                                globalHtml += "</table>";
                                globalHtml += "</div>";

                                // Insertion dans la div demandée
                                jQuery("#rest-best").html(globalHtml);
                            }
                        },
                        error: function(e) {
                            // jQuery("body").css("background", "error");
                        }
                    });
                });

                // Delete the data when closing the window to avoid loading them several times with each call
                jQuery(document).on("click", ".close-modal", function(e) {
                    e.preventDefault();
                    jQuery("#rest-best").empty();
                });
            </script>
        '));

        foreach (ScmGroupService::games_list_from_group($this->event_id(), 'B', $cluster) as $group_game)
        {
            $item = new ScmGame();
            $item->set_properties($group_game);
            $round = $item->get_game_round();
            $order = $item->get_game_order();
            $field = $cluster . $round . $order;
            $fieldset = new FormFieldsetHTML('round_' . $field, '');
            $fieldset->set_css_class('grouped-fields cluster-fields');
            $finals_form->add_fieldset($fieldset);
            $c_has_details = ScmGameService::has_details($this->event_id(), 'G', $cluster, $round, $order);
            $details_class = $c_has_details ? ' success' : '';

            if ($this->return_games && $order == 1)
            {
                $fieldset->add_field(new FormFieldSpacer('first_leg_' . $field, $this->lang['scm.first.leg']));
            }
            $fieldset->add_field(new FormFieldSpacer('separator_' . $field, '<hr />', ['class' => 'game-hr']));
            $fieldset->add_field(new FormFieldFree('game_number', '', '<strong>B' . $field . '</strong>'. ' - ' . $this->lang['scm.round'] . ' ' . $round,
                ['class' => 'game-name small text-italic form-G' . $field]
            ));
            $fieldset->add_field(new FormFieldActionLink('details_' . $field, '<span aria-label="' . $this->lang['scm.game.event.details'] . '"><i class="far fa-square-plus" aria-hidden="true"></i></span>' , ScmUrlBuilder::edit_details_game($this->event_id(), $this->get_event()->get_event_slug(), 'G', $cluster, $round, $order), 'd-inline-block game-details align-right' . $details_class));

            $fieldset->add_field(new FormFieldDateTime('game_date_' . $field, $this->lang['scm.game.form.date'], $item->get_game_date(),
                ['class' => 'label-top game-date']
            ));
            $fieldset->add_field(new FormFieldSimpleSelectChoice('home_team_' . $field, $this->lang['scm.game.form.home.team'], $item->get_game_home_id(),
                $this->get_teams_list(),
                ['class' => 'label-top home-team game-team']
            ));
            $fieldset->add_field(new FormFieldNumberEditor('home_score_' . $field, $this->lang['scm.game.form.home.score'], $item->get_game_home_score(),
                [
                    'min' => 0,
                    'class' => 'label-top home-team game-score'
                ]
            ));
            $fieldset->add_field(new FormFieldNumberEditor('away_score_' . $field, $this->lang['scm.game.form.away.score'], $item->get_game_away_score(),
                [
                    'min' => 0,
                    'class' => 'label-top away-team game-score'
                ]
            ));
            $fieldset->add_field(new FormFieldSimpleSelectChoice('away_team_' . $field, $this->lang['scm.game.form.away.team'], $item->get_game_away_id(),
                $this->get_teams_list(),
                ['class' => 'label-top away-team game-team']
            ));
            $fieldset->add_field(new FormFieldSimpleSelectChoice('status_' . $field, $this->lang['scm.game.form.status'], $item->get_game_status(),
                [
                    new FormFieldSelectChoiceOption('', ''),
                    new FormFieldSelectChoiceOption($this->lang['scm.game.form.status.delayed'], ScmGame::DELAYED),
                    new FormFieldSelectChoiceOption($this->lang['scm.game.form.status.reserve'], ScmGame::RESERVE),
                    new FormFieldSelectChoiceOption($this->lang['scm.game.form.status.stopped'], ScmGame::STOPPED)
                ],
                ['class' => 'label-top game-status portable-full']
            ));
            if($this->get_params()->get_display_playgrounds())
            {
                $fieldset->add_field(new FormFieldTextEditor('game_playground_' . $field, '', $item->get_game_playground(),
                    ['class' => 'game-playground', 'placeholder' => $this->lang['scm.field']]
                ));
            }
            if ($this->return_games && $order == $games_number / 2)
            {
                $fieldset->add_field(new FormFieldSpacer('second_leg_' . $field, '<hr />' . $this->lang['scm.second.leg']));
            }
        }

        $this->finals_submit_button = new FormButtonDefaultSubmit();
        $finals_form->add_button($this->finals_submit_button);

        $this->finals_form = $finals_form;
    }

    private function finals_save(): void
    {
        $cluster = AppContext::get_request()->get_getint('cluster', 0);
        foreach($this->get_group_games($cluster) as $games)
        {
            foreach ($games as $game)
            {
                $item = new ScmGame();
                $item->set_properties($game);
                $order = $item->get_game_order();
                $round = $item->get_game_round();
                $field = $cluster . $round . $order;
                $item->set_game_event_id($this->event_id());
                $item->set_game_date($this->finals_form->get_value('game_date_' . $field));
                if($this->get_params()->get_display_playgrounds())
                {
                    $item->set_game_playground($this->finals_form->get_value('game_playground_' . $field));
                }
                $item->set_game_home_id((int)$this->finals_form->get_value('home_team_' . $field)->get_raw_value());
                $item->set_game_home_score($this->finals_form->get_value('home_score_' . $field));
                $item->set_game_away_score($this->finals_form->get_value('away_score_' . $field));
                $item->set_game_away_id((int)$this->finals_form->get_value('away_team_' . $field)->get_raw_value());
                $item->set_game_status($this->finals_form->get_value('status_' . $field)->get_raw_value());

                ScmGameService::update_game($item, $item->get_id_game());
            }
        }
    }

    private function get_group_games(int $gr): array
    {
        $games = ScmGroupService::games_list_from_group($this->event_id(), 'B', $gr);

        usort($games, function($a, $b) {
            if ($a['game_round'] == $b['game_round'])
            {
                return $a['game_order'] - $b['game_order'];
            }
            else
            {
                return $a['game_round'] - $b['game_round'];
            }
        });

        $rounds = [];
        foreach($games as $game)
        {
            $rounds[$game['game_round']][] = $game;
        }

        return $rounds;
    }

    private function get_brackets(int $gr): array
    {
        $games = ScmGroupService::games_list_from_group($this->event_id(), 'B', $gr);

        usort($games, function($a, $b) {
            if ($a['game_round'] == $b['game_round'])
            {
                return $a['game_order'] - $b['game_order'];
            }
            else
            {
                return $b['game_round'] - $a['game_round'];
            }
        });

        $brackets = [];
        foreach($games as $game)
        {
            $brackets[$game['game_round']][] = $game;
        }

        return $brackets;
    }

	private function get_game(string $type, int $cluster, int $round, int $order): ScmGame
	{
        try
        {
            $this->game = ScmGameService::get_game($this->event_id(), $type, $cluster, $round, $order);
        }
        catch (RowNotFoundException $e)
        {
            $error_controller = PHPBoostErrors::unexisting_page();
            DispatchManager::redirect($error_controller);
        }
		return $this->game;
	}

	private function get_event(): ScmEvent
	{
		$id = AppContext::get_request()->get_getint('event_id', 0);
		try
        {
            $this->event = ScmEventService::get_event($id);
        }
        catch (RowNotFoundException $e)
        {
            $error_controller = PHPBoostErrors::unexisting_page();
            DispatchManager::redirect($error_controller);
        }
		return $this->event;
	}

    private function event_id(): int
    {
        return $this->get_event()->get_id();
    }

    private function get_teams_list(): array
    {
        $options = [];
        $clubs = ScmClubCache::load();
        $options[] = new FormFieldSelectChoiceOption('', 0);
        foreach (ScmTeamService::get_teams($this->event_id()) as $team)
        {
			$options[] = new FormFieldSelectChoiceOption($clubs->get_club_name($team['team_club_id']), $team['id_team']);
        }

		return $options;
    }

    private function get_params(): ScmParams
	{
        $id = AppContext::get_request()->get_getint('event_id', 0);
        if (!empty($id))
        {
            try
            {
                $this->params = ScmParamsService::get_params($id);
            }
            catch (RowNotFoundException $e)
            {
                $error_controller = PHPBoostErrors::unexisting_page();
                DispatchManager::redirect($error_controller);
            }
        }
		return $this->params;
	}

	protected function get_template_string_content(): string
	{
		return '
            # INCLUDE MESSAGE_HELPER #
            # INCLUDE MENU #
            # INCLUDE CONTENT #
        ';
	}

	private function check_authorizations(): void
	{
		if (!$this->get_event()->is_authorized_to_manage_events())
        {
            $error_controller = PHPBoostErrors::user_not_authorized();
            DispatchManager::redirect($error_controller);
        }

		if (AppContext::get_current_user()->is_readonly())
		{
			$controller = PHPBoostErrors::user_in_read_only();
			DispatchManager::redirect($controller);
		}
	}

	private function generate_response(View $view): SiteDisplayResponse
	{
		$event = $this->get_event();
        $category = $event->get_category();
		$location_id = $event->get_id() ? 'scm-bracket-games-'. $event->get_id() : '';

		$response = new SiteDisplayResponse($view, $location_id);
		$graphical_environment = $response->get_graphical_environment();

		if (!AppContext::get_session()->location_id_already_exists($location_id))
        {
            $graphical_environment->set_location_id($location_id);
        }

        $graphical_environment->set_page_title($this->lang['scm.games.management'], $event->get_event_name() . ($category->get_id() != Category::ROOT_CATEGORY ? ' - ' . $category->get_name() : '') . ' - ' . $this->lang['scm.module.title'] . ' - ' . GeneralConfig::load()->get_site_name());
        $graphical_environment->get_seo_meta_data()->set_description($this->lang['scm.games.management']);
        $graphical_environment->get_seo_meta_data()->set_canonical_url(ScmUrlBuilder::edit_brackets_games($event->get_id(), $event->get_event_slug()));

		$breadcrumb = $graphical_environment->get_breadcrumb();
		$breadcrumb->add($this->lang['scm.module.title'], ScmUrlBuilder::home());
        $categories = array_reverse(CategoriesService::get_categories_manager()->get_parents($event->get_id_category(), true));
        foreach ($categories as $id => $category)
        {
            if ($category->get_id() != Category::ROOT_CATEGORY)
            {
                $breadcrumb->add($category->get_name(), ScmUrlBuilder::display_category($category->get_id(), $category->get_rewrited_name()));
            }
        }
        if ($event->get_is_sub())
        {
            $breadcrumb->add(ScmEventService::get_master_name($event->get_id()), ScmEventService::get_master_url($event->get_id()));
        }
		$breadcrumb->add($event->get_is_sub() ? ScmDivisionService::get_division($event->get_division_id())->get_division_name() : $event->get_event_name(), ScmUrlBuilder::event_home($event->get_id(), $event->get_event_slug()));
		$breadcrumb->add($this->lang['scm.games.management'], ScmUrlBuilder::edit_brackets_games($event->get_id(), $event->get_event_slug(), AppContext::get_request()->get_getint('cluster', 0)));

		return $response;
	}
}
?>
