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

/* @bundles/LeadBundle/Field/Dispatcher/FieldColumnDispatcher.php */
class __TwigTemplate_be3ea0341ff4fe7d4f51b40d583dcc1c extends Template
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

declare(strict_types=1);

namespace Mautic\\LeadBundle\\Field\\Dispatcher;

use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Exception\\NoListenerException;
use Mautic\\LeadBundle\\Field\\Event\\AddColumnEvent;
use Mautic\\LeadBundle\\Field\\Event\\DeleteColumnEvent;
use Mautic\\LeadBundle\\Field\\Event\\UpdateColumnEvent;
use Mautic\\LeadBundle\\Field\\Exception\\AbortColumnCreateException;
use Mautic\\LeadBundle\\Field\\Exception\\AbortColumnUpdateException;
use Mautic\\LeadBundle\\Field\\Settings\\BackgroundSettings;
use Mautic\\LeadBundle\\LeadEvents;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

class FieldColumnDispatcher
{
    public function __construct(
        private EventDispatcherInterface \$dispatcher,
        private BackgroundSettings \$backgroundSettings,
    ) {
    }

    /**
     * @throws AbortColumnCreateException
     */
    public function dispatchPreAddColumnEvent(LeadField \$leadField): void
    {
        \$shouldProcessInBackground = \$this->backgroundSettings->shouldProcessColumnChangeInBackground();
        \$event                     = new AddColumnEvent(\$leadField, \$shouldProcessInBackground);

        \$this->dispatcher->dispatch(\$event, LeadEvents::LEAD_FIELD_PRE_ADD_COLUMN);

        if (\$shouldProcessInBackground) {
            throw new AbortColumnCreateException(\x27Column change will be processed in background job\x27);
        }
    }

    /**
     * @throws AbortColumnUpdateException
     * @throws NoListenerException
     */
    public function dispatchPreUpdateColumnEvent(LeadField \$leadField): void
    {
        \$action = LeadEvents::LEAD_FIELD_PRE_UPDATE_COLUMN;

        if (!\$this->dispatcher->hasListeners(\$action)) {
            throw new NoListenerException(\x27There is no Listener for this event\x27);
        }

        \$shouldProcessInBackground = \$this->backgroundSettings->shouldProcessColumnChangeInBackground();
        \$event                     = new UpdateColumnEvent(\$leadField, \$shouldProcessInBackground);

        \$this->dispatcher->dispatch(\$event, \$action);

        if (\$event->shouldProcessInBackground()) {
            throw new AbortColumnUpdateException(\x27Column change will be processed in background job\x27);
        }
    }

    /**
     * @throws AbortColumnUpdateException
     * @throws NoListenerException
     */
    public function dispatchPreDeleteColumnEvent(LeadField \$leadField): void
    {
        \$action = LeadEvents::LEAD_FIELD_PRE_DELETE_COLUMN;

        if (!\$this->dispatcher->hasListeners(\$action)) {
            throw new NoListenerException(\x27There is no Listener for this event\x27);
        }

        \$shouldProcessInBackground = \$this->backgroundSettings->shouldProcessColumnChangeInBackground();

        \$event = new DeleteColumnEvent(\$leadField, \$shouldProcessInBackground);

        \$this->dispatcher->dispatch(\$event, \$action);

        if (\$event->shouldProcessInBackground()) {
            throw new AbortColumnUpdateException(\x27Column delete will be processed in background job\x27);
        }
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
        return "@bundles/LeadBundle/Field/Dispatcher/FieldColumnDispatcher.php";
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
        return new Source("", "@bundles/LeadBundle/Field/Dispatcher/FieldColumnDispatcher.php", "/var/www/html/mautic/app/bundles/LeadBundle/Field/Dispatcher/FieldColumnDispatcher.php");
    }
}
