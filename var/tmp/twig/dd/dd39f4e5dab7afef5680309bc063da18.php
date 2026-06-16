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

/* @bundles/PointBundle/PointEvents.php */
class __TwigTemplate_3234130d9abff2e3877e7d8cf389221c extends Template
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

namespace Mautic\\PointBundle;

/**
 * Events available for PointBundle.
 */
final class PointEvents
{
    /**
     * The mautic.point_pre_save event is thrown right before a form is persisted.
     *
     * The event listener receives a Mautic\\PointBundle\\Event\\PointEvent instance.
     *
     * @var string
     */
    public const POINT_PRE_SAVE = \x27mautic.point_pre_save\x27;

    /**
     * The mautic.point_post_save event is thrown right after a form is persisted.
     *
     * The event listener receives a Mautic\\PointBundle\\Event\\PointEvent instance.
     *
     * @var string
     */
    public const POINT_POST_SAVE = \x27mautic.point_post_save\x27;

    /**
     * The mautic.point_pre_delete event is thrown before a form is deleted.
     *
     * The event listener receives a Mautic\\PointBundle\\Event\\PointEvent instance.
     *
     * @var string
     */
    public const POINT_PRE_DELETE = \x27mautic.point_pre_delete\x27;

    /**
     * The mautic.point_post_delete event is thrown after a form is deleted.
     *
     * The event listener receives a Mautic\\PointBundle\\Event\\PointEvent instance.
     *
     * @var string
     */
    public const POINT_POST_DELETE = \x27mautic.point_post_delete\x27;

    /**
     * The mautic.point_on_build event is thrown before displaying the point builder form to allow adding of custom actions.
     *
     * The event listener receives a Mautic\\PointBundle\\Event\\PointBuilderEvent instance.
     *
     * @var string
     */
    public const POINT_ON_BUILD = \x27mautic.point_on_build\x27;

    /**
     * The mautic.point_on_action event is thrown to execute a point action.
     *
     * The event listener receives a Mautic\\PointBundle\\Event\\PointActionEvent instance.
     *
     * @var string
     */
    public const POINT_ON_ACTION = \x27mautic.point_on_action\x27;

    /**
     * The mautic.point_pre_save event is thrown right before a form is persisted.
     *
     * The event listener receives a Mautic\\PointBundle\\Event\\TriggerEvent instance.
     *
     * @var string
     */
    public const TRIGGER_PRE_SAVE = \x27mautic.trigger_pre_save\x27;

    /**
     * The mautic.trigger_post_save event is thrown right after a form is persisted.
     *
     * The event listener receives a Mautic\\PointBundle\\Event\\TriggerEvent instance.
     *
     * @var string
     */
    public const TRIGGER_POST_SAVE = \x27mautic.trigger_post_save\x27;

    /**
     * The mautic.trigger_pre_delete event is thrown before a form is deleted.
     *
     * The event listener receives a Mautic\\PointBundle\\Event\\TriggerEvent instance.
     *
     * @var string
     */
    public const TRIGGER_PRE_DELETE = \x27mautic.trigger_pre_delete\x27;

    /**
     * The mautic.trigger_post_delete event is thrown after a form is deleted.
     *
     * The event listener receives a Mautic\\PointBundle\\Event\\TriggerEvent instance.
     *
     * @var string
     */
    public const TRIGGER_POST_DELETE = \x27mautic.trigger_post_delete\x27;

    /**
     * The mautic.trigger_on_build event is thrown before displaying the trigger builder form to allow adding of custom actions.
     *
     * The event listener receives a Mautic\\PointBundle\\Event\\TriggerBuilderEvent instance.
     *
     * @var string
     */
    public const TRIGGER_ON_BUILD = \x27mautic.trigger_on_build\x27;

    /**
     * The mautic.trigger_on_event_execute event is thrown to execute a trigger event.
     *
     * The event listener receives a Mautic\\PointBundle\\Event\\TriggerExecutedEvent instance.
     *
     * @var string
     */
    public const TRIGGER_ON_EVENT_EXECUTE = \x27mautic.trigger_on_event_execute\x27;

    /**
     * The mautic.trigger_on_lead_segments_change event is thrown to change lead\x27s segments.
     *
     * The event listener receives a Mautic\\PointBundle\\Event\\TriggerExecutedEvent instance.
     *
     * @var string
     */
    public const TRIGGER_ON_LEAD_SEGMENTS_CHANGE = \x27mautic.trigger_on_lead_segments_change\x27;
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/PointBundle/PointEvents.php";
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
        return new Source("", "@bundles/PointBundle/PointEvents.php", "/var/www/html/mautic/app/bundles/PointBundle/PointEvents.php");
    }
}
