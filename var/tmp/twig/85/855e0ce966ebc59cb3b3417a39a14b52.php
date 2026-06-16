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

/* @bundles/CoreBundle/EventListener/DashboardSubscriber.php */
class __TwigTemplate_50323656f69e5a24bcb3acd14e817d48 extends Template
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

namespace Mautic\\CoreBundle\\EventListener;

use Mautic\\CoreBundle\\Event\\IconEvent;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\DashboardBundle\\Event\\WidgetDetailEvent;
use Mautic\\DashboardBundle\\EventListener\\DashboardSubscriber as MainDashboardSubscriber;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class DashboardSubscriber extends MainDashboardSubscriber
{
    public const TYPE_RECENT_ACTIVITY = \x27recent.activity\x27;

    /**
     * Define the name of the bundle/category of the widget(s).
     *
     * @var string
     */
    protected \$bundle = \x27core\x27;

    /**
     * Define the widget(s).
     *
     * @var string
     */
    protected \$types = [
        self::TYPE_RECENT_ACTIVITY => [],
    ];

    /**
     * @param ModelFactory<object> \$modelFactory
     */
    public function __construct(
        private AuditLogModel \$auditLogModel,
        private TranslatorInterface \$translator,
        private RouterInterface \$router,
        private CorePermissions \$security,
        private EventDispatcherInterface \$dispatcher,
        protected ModelFactory \$modelFactory,
    ) {
    }

    /**
     * Set a widget detail when needed.
     */
    public function onWidgetDetailGenerate(WidgetDetailEvent \$event): void
    {
        if (self::TYPE_RECENT_ACTIVITY !== \$event->getType()) {
            return;
        }

        if (!\$event->isCached()) {
            \$height = \$event->getWidget()->getHeight();
            \$limit  = (int) round((\$height - 80) / 75);
            \$logs   = \$this->auditLogModel->getLogForObject(null, null, null, \$limit);

            // Get names of log\x27s items
            foreach (\$logs as \$key => &\$log) {
                if (!isset(\$log[\x27bundle\x27], \$log[\x27object\x27], \$log[\x27objectId\x27])) {
                    continue;
                }

                try {
                    \$model = \$this->modelFactory->getModel(\$log[\x27bundle\x27].\x27.\x27.\$log[\x27object\x27]);
                    \$item  = \$model->getEntity(\$log[\x27objectId\x27]);
                    if (null === \$item) {
                        \$log[\x27objectName\x27] = \$log[\x27object\x27].\x27-\x27.\$log[\x27objectId\x27];
                    } elseif (\$model instanceof FormModel && \$model->getNameGetter() && method_exists(\$item, \$model->getNameGetter())) {
                        \$log[\x27objectName\x27] = \$item->{\$model->getNameGetter()}();

                        if (\x27lead\x27 === \$log[\x27bundle\x27] && \x27mautic.lead.lead.anonymous\x27 === \$log[\x27objectName\x27]) {
                            \$log[\x27objectName\x27] = \$this->translator->trans(\x27mautic.lead.lead.anonymous\x27);
                        }
                    } else {
                        \$log[\x27objectName\x27] = \x27\x27;
                    }

                    \$routeName = \x27mautic_\x27.\$log[\x27bundle\x27].\x27_action\x27;
                    if (null !== \$item && null !== \$this->router->getRouteCollection()->get(\$routeName)) {
                        \$log[\x27route\x27] = \$this->router->generate(
                            \$routeName,
                            [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$log[\x27objectId\x27]]
                        );
                    } else {
                        \$log[\x27route\x27] = false;
                    }
                } catch (\\Exception) {
                    unset(\$logs[\$key]);
                }
            }
            unset(\$log);

            \$iconEvent = new IconEvent(\$this->security);
            \$this->dispatcher->dispatch(\$iconEvent);
            \$event->setTemplateData([\x27logs\x27 => \$logs, \x27icons\x27 => \$iconEvent->getIcons()]);
        }

        \$event->setTemplate(\x27@MauticDashboard/Dashboard/recentactivity.html.twig\x27);
        \$event->stopPropagation();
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
        return "@bundles/CoreBundle/EventListener/DashboardSubscriber.php";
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
        return new Source("", "@bundles/CoreBundle/EventListener/DashboardSubscriber.php", "/var/www/html/mautic/app/bundles/CoreBundle/EventListener/DashboardSubscriber.php");
    }
}
