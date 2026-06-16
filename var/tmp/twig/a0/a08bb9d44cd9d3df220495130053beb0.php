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

/* @bundles/ApiBundle/ApiPlatform/EventListener/MauticWriteSubscriber.php */
class __TwigTemplate_bba8b54972c97bdb0b1b0b3597df79cf extends Template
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

namespace Mautic\\ApiBundle\\ApiPlatform\\EventListener;

use ApiPlatform\\Symfony\\EventListener\\EventPriorities;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpKernel\\Event\\ViewEvent;
use Symfony\\Component\\HttpKernel\\KernelEvents;

final class MauticWriteSubscriber implements EventSubscriberInterface
{
    public function __construct(private UserHelper \$userHelper)
    {
    }

    public static function getSubscribedEvents()
    {
        return [
            KernelEvents::VIEW => [\x27addData\x27, EventPriorities::PRE_WRITE],
        ];
    }

    public function addData(ViewEvent \$event): void
    {
        \$entity = \$event->getControllerResult();
        \$method = \$event->getRequest()->getMethod();

        if (!\$entity instanceof FormEntity
            || (
                Request::METHOD_POST !== \$method
                && Request::METHOD_PATCH !== \$method
                && Request::METHOD_PUT !== \$method
            )
        ) {
            return;
        }

        \$user = \$this->userHelper->getUser();
        \$now  = new DateTimeHelper();

        if (\$entity->isNew()) {
            \$entity->setDateAdded(\$now->getUtcDateTime());
            if (\$user) {
                \$entity->setCreatedBy(\$user);
                \$entity->setCreatedByUser(\$user->getName());
            }
        }

        \$entity->setDateModified(\$now->getUtcDateTime());
        if (\$user) {
            \$entity->setModifiedBy(\$user);
            \$entity->setModifiedByUser(\$user->getName());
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
        return "@bundles/ApiBundle/ApiPlatform/EventListener/MauticWriteSubscriber.php";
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
        return new Source("", "@bundles/ApiBundle/ApiPlatform/EventListener/MauticWriteSubscriber.php", "/var/www/html/mautic/app/bundles/ApiBundle/ApiPlatform/EventListener/MauticWriteSubscriber.php");
    }
}
