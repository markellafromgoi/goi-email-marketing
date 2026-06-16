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

/* @bundles/LeadBundle/Field/EventListener/LeadFieldSubscriber.php */
class __TwigTemplate_2a6c9f00a861512f48d2d7fe5aa57c4f extends Template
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

namespace Mautic\\LeadBundle\\Field\\EventListener;

use Mautic\\LeadBundle\\Event\\LeadFieldEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

final class LeadFieldSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private FieldModel \$fieldModel,
        private RouterInterface \$router,
        private TranslatorInterface \$translator,
    ) {
    }

    /**
     * {@inheritDoc}
     */
    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::FIELD_PRE_DELETE    => [\x27onFieldPreDelete\x27, 0],
        ];
    }

    /**
     * Check if Custom field is used in any segment before delete operation.
     */
    public function onFieldPreDelete(LeadFieldEvent \$event): void
    {
        \$field    = \$event->getField();
        \$segments = \$this->fieldModel->getFieldSegments(\$field);

        if (count(\$segments)) {
            \$url = \$this->router->generate(
                \x27mautic_segment_index\x27,
                [\x27search\x27 => \x27filters_field:\x27.\$field->getAlias()]
            );
            \$messageVars = [
                \x27%name%\x27 => \$field->getName(),
                \x27%id%\x27   => \$field->getId(),
                \x27%url%\x27  => \$url,
            ];
            \$message = \$this->translator->trans(\x27mautic.core.notice.used.field\x27, \$messageVars, \x27flashes\x27);
            \$event->addDependencyError(\$message);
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
        return "@bundles/LeadBundle/Field/EventListener/LeadFieldSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/Field/EventListener/LeadFieldSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/Field/EventListener/LeadFieldSubscriber.php");
    }
}
