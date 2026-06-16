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

/* @bundles/PluginBundle/EventListener/FormSubscriber.php */
class __TwigTemplate_f9820e6b6d45e6ffdd0067c134a677ab extends Template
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

namespace Mautic\\PluginBundle\\EventListener;

use Mautic\\FormBundle\\Event\\FormBuilderEvent;
use Mautic\\FormBundle\\Event\\SubmissionEvent;
use Mautic\\FormBundle\\FormEvents;
use Mautic\\PluginBundle\\Form\\Type\\IntegrationsListType;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class FormSubscriber implements EventSubscriberInterface
{
    use PushToIntegrationTrait;

    public static function getSubscribedEvents(): array
    {
        return [
            FormEvents::FORM_ON_BUILD            => [\x27onFormBuild\x27, 0],
            FormEvents::ON_EXECUTE_SUBMIT_ACTION => [\x27onFormSubmitActionTriggered\x27, 0],
        ];
    }

    public function onFormBuild(FormBuilderEvent \$event): void
    {
        \$event->addSubmitAction(\x27plugin.leadpush\x27, [
            \x27group\x27       => \x27mautic.plugin.actions\x27,
            \x27description\x27 => \x27mautic.plugin.actions.tooltip\x27,
            \x27label\x27       => \x27mautic.plugin.actions.push_lead\x27,
            \x27formType\x27    => IntegrationsListType::class,
            \x27formTheme\x27   => \x27@MauticPlugin/FormTheme/Integration/layout.html.twig\x27,
            \x27eventName\x27   => FormEvents::ON_EXECUTE_SUBMIT_ACTION,
            \x27template\x27    => \x27@MauticPlugin/Action/integration.html.twig\x27,
        ]);
    }

    public function onFormSubmitActionTriggered(SubmissionEvent \$event): void
    {
        if (false === \$event->checkContext(\x27plugin.leadpush\x27)) {
            return;
        }

        \$this->pushToIntegration(\$event->getActionConfig(), \$event->getSubmission()->getLead());
    }
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/PluginBundle/EventListener/FormSubscriber.php";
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
        return new Source("", "@bundles/PluginBundle/EventListener/FormSubscriber.php", "/var/www/html/mautic/app/bundles/PluginBundle/EventListener/FormSubscriber.php");
    }
}
