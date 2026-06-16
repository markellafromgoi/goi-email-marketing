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

/* @bundles/LeadBundle/Field/Dispatcher/FieldDeleteDispatcher.php */
class __TwigTemplate_dc18814872f85747c321dd16b2276d84 extends Template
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

use Doctrine\\ORM\\EntityManager;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Event\\LeadFieldEvent;
use Mautic\\LeadBundle\\Exception\\NoListenerException;
use Mautic\\LeadBundle\\Field\\Exception\\AbortColumnUpdateException;
use Mautic\\LeadBundle\\Field\\Settings\\BackgroundSettings;
use Mautic\\LeadBundle\\LeadEvents;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

class FieldDeleteDispatcher
{
    public function __construct(
        private EventDispatcherInterface \$dispatcher,
        private EntityManager \$entityManager,
        private BackgroundSettings \$backgroundSettings,
    ) {
    }

    /**
     * @deprecated Use regular call of `\$this->dispatchEvent(LeadEvents::FIELD_PRE_DELETE, \$entity)` instead
     *
     * @throws NoListenerException
     * @throws AbortColumnUpdateException
     */
    public function dispatchPreDeleteEvent(LeadField \$entity): LeadFieldEvent
    {
        if (\$this->backgroundSettings->shouldProcessColumnChangeInBackground()) {
            throw new AbortColumnUpdateException(\x27Column change will be processed in background job\x27);
        }

        return \$this->dispatchEvent(LeadEvents::FIELD_PRE_DELETE, \$entity);
    }

    /**
     * @throws NoListenerException
     */
    public function dispatchPostDeleteEvent(LeadField \$entity): LeadFieldEvent
    {
        return \$this->dispatchEvent(LeadEvents::FIELD_POST_DELETE, \$entity);
    }

    /**
     * @param string \$action - Use constant from LeadEvents class (e.g. LeadEvents::FIELD_PRE_SAVE)
     *
     * @throws NoListenerException
     */
    private function dispatchEvent(\$action, LeadField \$entity, ?LeadFieldEvent \$event = null): LeadFieldEvent
    {
        if (!\$this->dispatcher->hasListeners(\$action)) {
            throw new NoListenerException(\x27There is no Listener for this event\x27);
        }

        if (null === \$event) {
            \$event = new LeadFieldEvent(\$entity);
            \$event->setEntityManager(\$this->entityManager);
        }

        \$this->dispatcher->dispatch(\$event, \$action);

        return \$event;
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
        return "@bundles/LeadBundle/Field/Dispatcher/FieldDeleteDispatcher.php";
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
        return new Source("", "@bundles/LeadBundle/Field/Dispatcher/FieldDeleteDispatcher.php", "/var/www/html/mautic/app/bundles/LeadBundle/Field/Dispatcher/FieldDeleteDispatcher.php");
    }
}
