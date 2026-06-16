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

/* @bundles/FormBundle/FormEvents.php */
class __TwigTemplate_46c5f0ab517625aae930fd5b5df9f585 extends Template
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

namespace Mautic\\FormBundle;

/**
 * Events available for FormBundle.
 */
final class FormEvents
{
    /**
     * The mautic.form_pre_save event is dispatched right before a form is persisted.
     *
     * The event listener receives a Mautic\\FormBundle\\Event\\FormEvent instance.
     *
     * @var string
     */
    public const FORM_PRE_SAVE = \x27mautic.form_pre_save\x27;

    /**
     * The mautic.form_post_save event is dispatched right after a form is persisted.
     *
     * The event listener receives a Mautic\\FormBundle\\Event\\FormEvent instance.
     *
     * @var string
     */
    public const FORM_POST_SAVE = \x27mautic.form_post_save\x27;

    /**
     * The mautic.form_pre_delete event is dispatched before a form is deleted.
     *
     * The event listener receives a Mautic\\FormBundle\\Event\\FormEvent instance.
     *
     * @var string
     */
    public const FORM_PRE_DELETE = \x27mautic.form_pre_delete\x27;

    /**
     * The mautic.form_post_delete event is dispatched after a form is deleted.
     *
     * The event listener receives a Mautic\\FormBundle\\Event\\FormEvent instance.
     *
     * @var string
     */
    public const FORM_POST_DELETE = \x27mautic.form_post_delete\x27;

    /**
     * The mautic.field_pre_save event is dispatched right before a field is persisted.
     *
     * The event listener receives a Mautic\\FormBundle\\Event\\FormFieldEvent instance.
     *
     * @var string
     */
    public const FIELD_PRE_SAVE = \x27mautic.field_pre_save\x27;

    /**
     * The mautic.field_post_save event is dispatched right after a field is persisted.
     *
     * The event listener receives a Mautic\\FormBundle\\Event\\FormFieldEvent instance.
     *
     * @var string
     */
    public const FIELD_POST_SAVE = \x27mautic.field_post_save\x27;

    /**
     * The mautic.field_pre_delete event is dispatched before a field is deleted.
     *
     * The event listener receives a Mautic\\FormBundle\\Event\\FormFieldEvent instance.
     *
     * @var string
     */
    public const FIELD_PRE_DELETE = \x27mautic.field_pre_delete\x27;

    /**
     * The mautic.field_post_delete event is dispatched after a field is deleted.
     *
     * The event listener receives a Mautic\\FormBundle\\Event\\FormFieldEvent instance.
     *
     * @var string
     */
    public const FIELD_POST_DELETE = \x27mautic.field_post_delete\x27;

    /**
     * The mautic.form_on_build event is dispatched before displaying the form builder form to allow adding of custom form
     * fields and submit actions.
     *
     * The event listener receives a Mautic\\FormBundle\\Event\\FormBuilderEvent instance.
     *
     * @var string
     */
    public const FORM_ON_BUILD = \x27mautic.form_on_build\x27;

    /**
     * The mautic.on_form_validate event is dispatched when a form is validated.
     *
     * The event listener receives a Mautic\\FormBundle\\Event\\ValidationEvent instance.
     *
     * @var string
     */
    public const ON_FORM_VALIDATE = \x27mautic.on_form_validate\x27;

    /**
     * The mautic.form_on_submit event is dispatched when a new submission is fired.
     *
     * The event listener receives a Mautic\\FormBundle\\Event\\SubmissionEvent instance.
     *
     * @var string
     */
    public const FORM_ON_SUBMIT = \x27mautic.form_on_submit\x27;

    /**
     * The mautic.form.on_campaign_trigger_condition event is fired when the campaign condition triggers.
     *
     * The event listener receives a
     * Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent
     *
     * @var string
     */
    public const ON_CAMPAIGN_TRIGGER_CONDITION = \x27mautic.form.on_campaign_trigger_condition\x27;

    /**
     * The mautic.form.on_campaign_trigger_decision event is fired when the campaign decision triggers.
     *
     * The event listener receives a
     * Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent
     *
     * @var string
     */
    public const ON_CAMPAIGN_TRIGGER_DECISION = \x27mautic.form.on_campaign_trigger_decision\x27;

    /**
     * The mautic.form.on_execute_submit_action event is dispatched to excecute the form submit actions.
     *
     * The event listener receives a
     * Mautic\\FormBundle\\Event\\SubmissionEvent
     *
     * @var string
     */
    public const ON_EXECUTE_SUBMIT_ACTION = \x27mautic.form.on_execute_submit_action\x27;

    /**
     * The mautic.form.on_submission_rate_winner event is fired when there is a need to determine submission rate winner.
     *
     * The event listener receives a
     * Mautic\\CoreBundles\\Event\\DetermineWinnerEvent
     *
     * @var string
     */
    public const ON_DETERMINE_SUBMISSION_RATE_WINNER = \x27mautic.form.on_submission_rate_winner\x27;

    /**
     * The mautic.form.on_object_collect event is fired when there is a call for all available objects that can provide fields for mapping.
     *
     * The event listener receives a
     * Mautic\\CoreBundles\\Event\\ObjectCollectEvent
     *
     * @var string
     */
    public const ON_OBJECT_COLLECT = \x27mautic.form.on_object_collect\x27;

    /**
     * The mautic.form.on_field_collect event is fired when there is a call for all available fields for specific object that can be provided for mapping.
     *
     * The event listener receives a
     * Mautic\\CoreBundles\\Event\\FieldCollectEvent
     *
     * @var string
     */
    public const ON_FIELD_COLLECT = \x27mautic.form.on_field_collect\x27;
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/FormBundle/FormEvents.php";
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
        return new Source("", "@bundles/FormBundle/FormEvents.php", "/var/www/html/mautic/app/bundles/FormBundle/FormEvents.php");
    }
}
