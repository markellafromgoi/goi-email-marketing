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

/* @bundles/LeadBundle/EventListener/ButtonSubscriber.php */
class __TwigTemplate_82602f5e7f8e52eac091ef3fdbf53d22 extends Template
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

namespace Mautic\\LeadBundle\\EventListener;

use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Event\\CustomButtonEvent;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Twig\\Helper\\ButtonHelper;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class ButtonSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private TranslatorInterface \$translator,
        private RouterInterface \$router,
        private CorePermissions \$security,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CoreEvents::VIEW_INJECT_CUSTOM_BUTTONS => [\x27injectViewButtons\x27, 0],
        ];
    }

    public function injectViewButtons(CustomButtonEvent \$event): void
    {
        if (!str_contains(\$event->getRoute(), \x27mautic_contact_index\x27)) {
            return;
        }

        if (!\$this->security->isAdmin() && !\$this->security->isGranted(\x27lead:export:enable\x27, \x27MATCH_ONE\x27)) {
            return;
        }

        \$exportRoute = \$this->router->generate(\x27mautic_contact_action\x27, [\x27objectAction\x27 => \x27batchExport\x27]);

        \$event->addButton(
            [
                \x27attr\x27      => [
                    \x27data-toggle\x27           => \x27confirmation\x27,
                    \x27href\x27                  => \$exportRoute.\x27?filetype=xlsx\x27,
                    \x27data-precheck\x27         => \x27batchActionPrecheck\x27,
                    \x27data-message\x27          => \$this->translator->trans(
                        \x27mautic.core.export.items\x27,
                        [\x27%items%\x27 => \x27contacts\x27]
                    ),
                    \x27data-confirm-text\x27     => \$this->translator->trans(\x27mautic.core.export.xlsx\x27),
                    \x27data-confirm-callback\x27 => \x27executeBatchAction\x27,
                    \x27data-cancel-text\x27      => \$this->translator->trans(\x27mautic.core.form.cancel\x27),
                    \x27data-cancel-callback\x27  => \x27dismissConfirmation\x27,
                ],
                \x27btnText\x27   => \$this->translator->trans(\x27mautic.core.export.xlsx\x27),
                \x27iconClass\x27 => \x27ri-file-excel-line\x27,
            ],
            ButtonHelper::LOCATION_BULK_ACTIONS
        );

        \$event->addButton(
            [
                \x27attr\x27      => [
                    \x27data-toggle\x27           => \x27confirmation\x27,
                    \x27href\x27                  => \$exportRoute.\x27?filetype=csv\x27,
                    \x27data-precheck\x27         => \x27batchActionPrecheck\x27,
                    \x27data-message\x27          => \$this->translator->trans(
                        \x27mautic.core.export.items\x27,
                        [\x27%items%\x27 => \x27contacts\x27]
                    ),
                    \x27data-confirm-text\x27     => \$this->translator->trans(\x27mautic.core.export.csv\x27),
                    \x27data-confirm-callback\x27 => \x27executeBatchAction\x27,
                    \x27data-cancel-text\x27      => \$this->translator->trans(\x27mautic.core.form.cancel\x27),
                    \x27data-cancel-callback\x27  => \x27dismissConfirmation\x27,
                ],
                \x27btnText\x27   => \$this->translator->trans(\x27mautic.core.export.csv\x27),
                \x27iconClass\x27 => \x27ri-file-text-line\x27,
            ],
            ButtonHelper::LOCATION_TOOLBAR_BULK_ACTIONS
        );

        \$event->addButton(
            [
                \x27attr\x27      => [
                    \x27href\x27        => \$exportRoute.\x27?filetype=xlsx\x27,
                    \x27data-toggle\x27 => null,
                ],
                \x27btnText\x27   => \$this->translator->trans(\x27mautic.core.export.xlsx\x27),
                \x27iconClass\x27 => \x27ri-file-excel-line\x27,
            ],
            ButtonHelper::LOCATION_PAGE_ACTIONS
        );

        \$event->addButton(
            [
                \x27attr\x27      => [
                    \x27href\x27        => \$exportRoute.\x27?filetype=csv\x27,
                    \x27data-toggle\x27 => null,
                ],
                \x27btnText\x27   => \$this->translator->trans(\x27mautic.core.export.csv\x27),
                \x27iconClass\x27 => \x27ri-file-text-line\x27,
            ],
            ButtonHelper::LOCATION_PAGE_ACTIONS
        );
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
        return "@bundles/LeadBundle/EventListener/ButtonSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/ButtonSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/ButtonSubscriber.php");
    }
}
