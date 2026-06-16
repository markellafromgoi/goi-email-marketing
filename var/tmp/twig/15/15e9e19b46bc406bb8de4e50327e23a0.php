<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @bundles/PageBundle/PageEvents.php */
class __TwigTemplate_01522ecfc85ab291e86eeb081d5c6ddc extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<?php

namespace Mautic\\PageBundle;

/**
 * Events available for PageBundle.
 */
final class PageEvents
{
    /**
     * The mautic.video_on_hit event is thrown when a public page is browsed and a hit recorded in the analytics table.
     *
     * The event listener receives a Mautic\\PageBundle\\Event\\VideoHitEvent instance.
     *
     * @var string
     */
    public const VIDEO_ON_HIT = \x27mautic.video_on_hit\x27;

    /**
     * The mautic.page_on_hit event is thrown when a public page is browsed and a hit recorded in the analytics table.
     *
     * The event listener receives a Mautic\\PageBundle\\Event\\PageHitEvent instance.
     *
     * @var string
     */
    public const PAGE_ON_HIT = \x27mautic.page_on_hit\x27;

    /**
     * The mautic.page_on_build event is thrown before displaying the page builder form to allow adding of tokens.
     *
     * The event listener receives a Mautic\\PageBundle\\Event\\PageEvent instance.
     *
     * @var string
     */
    public const PAGE_ON_BUILD = \x27mautic.page_on_build\x27;

    /**
     * The mautic.page_on_display event is thrown before displaying the page content.
     *
     * The event listener receives a Mautic\\PageBundle\\Event\\PageDisplayEvent instance.
     *
     * @var string
     */
    public const PAGE_ON_DISPLAY = \x27mautic.page_on_display\x27;

    /**
     * The mautic.page_pre_save event is thrown right before a page is persisted.
     *
     * The event listener receives a Mautic\\PageBundle\\Event\\PageEvent instance.
     *
     * @var string
     */
    public const PAGE_PRE_SAVE = \x27mautic.page_pre_save\x27;

    /**
     * The mautic.page_post_save event is thrown right after a page is persisted.
     *
     * The event listener receives a Mautic\\PageBundle\\Event\\PageEvent instance.
     *
     * @var string
     */
    public const PAGE_POST_SAVE = \x27mautic.page_post_save\x27;

    /**
     * The mautic.page_pre_delete event is thrown prior to when a page is deleted.
     *
     * The event listener receives a Mautic\\PageBundle\\Event\\PageEvent instance.
     *
     * @var string
     */
    public const PAGE_PRE_DELETE = \x27mautic.page_pre_delete\x27;

    /**
     * The mautic.page_post_delete event is thrown after a page is deleted.
     *
     * The event listener receives a Mautic\\PageBundle\\Event\\PageEvent instance.
     *
     * @var string
     */
    public const PAGE_POST_DELETE = \x27mautic.page_post_delete\x27;

    /**
     * The mautic.redirect_do_not_track event is thrown when converting email links to trackables/redirectables in order to compile of list of tokens/URLs
     * to ignore.
     *
     * The event listener receives a Mautic\\PageBundle\\Event\\UntrackableUrlsEvent instance.
     *
     * @var string
     */
    public const REDIRECT_DO_NOT_TRACK = \x27mautic.redirect_do_not_track\x27;

    /**
     * The mautic.page.on_campaign_trigger_decision event is fired when the campaign decision triggers.
     *
     * The event listener receives a
     * Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent
     *
     * @var string
     */
    public const ON_CAMPAIGN_TRIGGER_DECISION = \x27mautic.page.on_campaign_trigger_decision\x27;

    /**
     * The mautic.page.on_campaign_trigger_action event is fired when the campaign action fired.
     *
     * The event listener receives a
     * Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent
     *
     * @var string
     */
    public const ON_CAMPAIGN_TRIGGER_ACTION = \x27mautic.page.on_campaign_trigger_action\x27;

    /**
     * The mautic.page.on_redirect_generate event is fired when generating a redirect.
     *
     * The event listener receives a
     * Mautic\\PageBundle\\Event\\RedirectGenerationEvent
     */
    public const ON_REDIRECT_GENERATE = \x27mautic.page.on_redirect_generate\x27;

    /**
     * The mautic.page.on_bounce_rate_winner event is fired when there is a need to determine bounce rate winner.
     *
     * The event listener receives a
     * Mautic\\CoreBundle\\Event\\DetermineWinnerEvent
     *
     * @var string
     */
    public const ON_DETERMINE_BOUNCE_RATE_WINNER = \x27mautic.page.on_bounce_rate_winner\x27;

    /**
     * The mautic.page.on_dwell_time_winner event is fired when there is a need to determine a winner based on dwell time.
     *
     * The event listener receives a
     * Mautic\\CoreBundles\\Event\\DetermineWinnerEvent
     *
     * @var string
     */
    public const ON_DETERMINE_DWELL_TIME_WINNER = \x27mautic.page.on_dwell_time_winner\x27;

    /**
     * The mautic.page.on_contact_tracked event is dispatched when a contact is tracked via the mt() tracking event.
     *
     * The event listener receives a
     * Mautic\\PageBundle\\Event\\TrackingEvent
     */
    public const ON_CONTACT_TRACKED = \x27mautic.page.on_contact_tracked\x27;

    /**
     * The mautic.page.on_url_token_replace event is dispatched when replacing tokens in a URL.
     *
     * The event listener receives a
     * Mautic\\PageBundle\\Event\\UrlTokenReplaceEvent
     *
     * @var string
     */
    public const ON_URL_TOKEN_REPLACE = \x27mautic.page.on_url_token_replace\x27;
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/PageBundle/PageEvents.php";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@bundles/PageBundle/PageEvents.php", "/var/www/html/mautic/app/bundles/PageBundle/PageEvents.php");
    }
}
