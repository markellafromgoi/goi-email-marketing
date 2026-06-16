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

/* @bundles/StageBundle/StageEvents.php */
class __TwigTemplate_f807b85f12066ad355df9da43f3bd0ab extends Template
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

namespace Mautic\\StageBundle;

/**
 * Events available for StageBundle.
 */
final class StageEvents
{
    /**
     * The mautic.stage_pre_save event is thrown right before a form is persisted.
     *
     * The event listener receives a Mautic\\StageBundle\\Event\\StageEvent instance.
     *
     * @var string
     */
    public const STAGE_PRE_SAVE = \x27mautic.stage_pre_save\x27;

    /**
     * The mautic.stage_post_save event is thrown right after a form is persisted.
     *
     * The event listener receives a Mautic\\StageBundle\\Event\\StageEvent instance.
     *
     * @var string
     */
    public const STAGE_POST_SAVE = \x27mautic.stage_post_save\x27;

    /**
     * The mautic.stage_pre_delete event is thrown before a form is deleted.
     *
     * The event listener receives a Mautic\\StageBundle\\Event\\StageEvent instance.
     *
     * @var string
     */
    public const STAGE_PRE_DELETE = \x27mautic.stage_pre_delete\x27;

    /**
     * The mautic.stage_post_delete event is thrown after a form is deleted.
     *
     * The event listener receives a Mautic\\StageBundle\\Event\\StageEvent instance.
     *
     * @var string
     */
    public const STAGE_POST_DELETE = \x27mautic.stage_post_delete\x27;

    /**
     * The mautic.stage_on_build event is thrown before displaying the stage builder form to allow adding of custom actions.
     *
     * The event listener receives a Mautic\\StageBundle\\Event\\StageBuilderEvent instance.
     *
     * @var string
     */
    public const STAGE_ON_BUILD = \x27mautic.stage_on_build\x27;

    /**
     * The mautic.stage_on_action event is thrown to execute a stage action.
     *
     * The event listener receives a Mautic\\StageBundle\\Event\\StageActionEvent instance.
     *
     * @var string
     */
    public const STAGE_ON_ACTION = \x27mautic.stage_on_action\x27;

    /**
     * The mautic.stage.on_campaign_batch_action event is dispatched when the campaign action triggers.
     *
     * The event listener receives a Mautic\\CampaignBundle\\Event\\PendingEvent
     *
     * @var string
     */
    public const ON_CAMPAIGN_BATCH_ACTION = \x27mautic.stage.on_campaign_batch_action\x27;

    /**
     * @deprecated; use ON_CAMPAIGN_BATCH_ACTION instead
     *
     * The mautic.stage.on_campaign_trigger_action event is fired when the campaign action triggers.
     *
     * The event listener receives a
     * Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent
     *
     * @var string
     */
    public const ON_CAMPAIGN_TRIGGER_ACTION = \x27mautic.stage.on_campaign_trigger_action\x27;
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/StageBundle/StageEvents.php";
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
        return new Source("", "@bundles/StageBundle/StageEvents.php", "/var/www/html/mautic/app/bundles/StageBundle/StageEvents.php");
    }
}
