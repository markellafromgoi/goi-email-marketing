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

/* @bundles/CategoryBundle/EventListener/ButtonSubscriber.php */
class __TwigTemplate_c5164a52e1cc1e4e8e63aee26b487487 extends Template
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

namespace Mautic\\CategoryBundle\\EventListener;

use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Event\\CustomButtonEvent;
use Mautic\\CoreBundle\\Twig\\Helper\\ButtonHelper;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class ButtonSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private RouterInterface \$router,
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CoreEvents::VIEW_INJECT_CUSTOM_BUTTONS => [\x27injectContactBulkButtons\x27, 0],
        ];
    }

    public function injectContactBulkButtons(CustomButtonEvent \$event): void
    {
        if (str_starts_with(\$event->getRoute(), \x27mautic_contact_\x27)) {
            \$event->addButton(
                [
                    \x27attr\x27 => [
                        \x27class\x27       => \x27btn btn-ghost btn-sm btn-nospin\x27,
                        \x27data-toggle\x27 => \x27ajaxmodal\x27,
                        \x27data-target\x27 => \x27#MauticSharedModal\x27,
                        \x27href\x27        => \$this->router->generate(\x27mautic_category_batch_contact_view\x27),
                        \x27data-header\x27 => \$this->translator->trans(\x27mautic.lead.batch.categories\x27),
                    ],
                    \x27btnText\x27   => \$this->translator->trans(\x27mautic.lead.batch.categories\x27),
                    \x27iconClass\x27 => \x27ri-folder-line\x27,
                ],
                ButtonHelper::LOCATION_BULK_ACTIONS
            );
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
        return "@bundles/CategoryBundle/EventListener/ButtonSubscriber.php";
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
        return new Source("", "@bundles/CategoryBundle/EventListener/ButtonSubscriber.php", "/var/www/html/mautic/app/bundles/CategoryBundle/EventListener/ButtonSubscriber.php");
    }
}
