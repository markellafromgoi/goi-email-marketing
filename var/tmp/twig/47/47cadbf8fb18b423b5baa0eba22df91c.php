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

/* @bundles/CoreBundle/EventListener/OptimisticLockSubscriber.php */
class __TwigTemplate_c74d2a725f0d865948f4acecdc326bdb extends Template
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

namespace Mautic\\CoreBundle\\EventListener;

use Doctrine\\Bundle\\DoctrineBundle\\Attribute\\AsDoctrineListener;
use Doctrine\\ORM\\Events;
use Doctrine\\Persistence\\Event\\LifecycleEventArgs;
use Mautic\\CoreBundle\\Entity\\OptimisticLockInterface;
use Mautic\\CoreBundle\\Service\\OptimisticLockServiceInterface;

#[AsDoctrineListener(Events::postUpdate)]
class OptimisticLockSubscriber
{
    public function __construct(private OptimisticLockServiceInterface \$optimisticLockService)
    {
    }

    /**
     * If the object implements OptimisticLockInterface and is marked for incrementing the version, object\x27s version column/field is incremented.
     */
    public function postUpdate(LifecycleEventArgs \$args): void
    {
        \$object = \$args->getObject();

        if (!\$object instanceof OptimisticLockInterface || !\$object->isMarkedForVersionIncrement()) {
            return;
        }

        \$this->optimisticLockService->incrementVersion(\$object);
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
        return "@bundles/CoreBundle/EventListener/OptimisticLockSubscriber.php";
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
        return new Source("", "@bundles/CoreBundle/EventListener/OptimisticLockSubscriber.php", "/var/www/html/mautic/app/bundles/CoreBundle/EventListener/OptimisticLockSubscriber.php");
    }
}
