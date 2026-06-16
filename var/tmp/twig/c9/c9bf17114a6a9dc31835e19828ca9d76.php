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

/* @bundles/CoreBundle/Controller/DefaultController.php */
class __TwigTemplate_fd8f7ba5ca88661e7d17a6c988ec55a9 extends Template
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

namespace Mautic\\CoreBundle\\Controller;

use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Event\\GlobalSearchEvent;
use Symfony\\Component\\HttpFoundation\\Request;

/**
 * Almost all other Mautic Bundle controllers extend this default controller.
 */
class DefaultController extends CommonController
{
    /**
     * @return \\Symfony\\Component\\HttpFoundation\\RedirectResponse|\\Symfony\\Component\\HttpFoundation\\Response
     */
    public function indexAction(Request \$request)
    {
        \$root = \$this->coreParametersHelper->get(\x27webroot\x27);

        if (empty(\$root)) {
            return \$this->redirectToRoute(\x27mautic_dashboard_index\x27);
        }
        /** @var \\Mautic\\PageBundle\\Model\\PageModel \$pageModel */
        \$pageModel = \$this->getModel(\x27page\x27);
        \$page      = \$pageModel->getEntity(\$root);

        if (empty(\$page)) {
            return \$this->notFound();
        }

        \$slug = \$pageModel->generateSlug(\$page);

        \$request->attributes->set(\x27ignore_mismatch\x27, true);

        return \$this->forward(\x27Mautic\\PageBundle\\Controller\\PublicController::indexAction\x27, [\x27slug\x27 => \$slug]);
    }

    public function globalSearchAction(Request \$request): \\Symfony\\Component\\HttpFoundation\\Response
    {
        \$searchStr = \$request->get(\x27global_search\x27, \$request->getSession()->get(\x27mautic.global_search\x27, \x27\x27));
        \$request->getSession()->set(\x27mautic.global_search\x27, \$searchStr);

        if (!empty(\$searchStr)) {
            \$event = new GlobalSearchEvent(\$searchStr, \$this->translator);
            \$this->dispatcher->dispatch(\$event, CoreEvents::GLOBAL_SEARCH);
            \$results = \$event->getResults();
        } else {
            \$results = [];
        }

        return \$this->render(\x27@MauticCore/GlobalSearch/globalsearch.html.twig\x27,
            [
                \x27results\x27      => \$results,
                \x27searchString\x27 => \$searchStr,
            ]
        );
    }

    public function notificationsAction(): \\Symfony\\Component\\HttpFoundation\\Response
    {
        /** @var \\Mautic\\CoreBundle\\Model\\NotificationModel \$model */
        \$model = \$this->getModel(\x27core.notification\x27);

        [\$notifications, \$showNewIndicator, \$updateMessage] = \$model->getNotificationContent(null, false, 200);

        return \$this->delegateView(
            [
                \x27contentTemplate\x27 => \x27@MauticCore/Notification/notifications.html.twig\x27,
                \x27viewParameters\x27  => [
                    \x27showNewIndicator\x27 => \$showNewIndicator,
                    \x27notifications\x27    => \$notifications,
                    \x27updateMessage\x27    => \$updateMessage,
                ],
            ]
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
        return "@bundles/CoreBundle/Controller/DefaultController.php";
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
        return new Source("", "@bundles/CoreBundle/Controller/DefaultController.php", "/var/www/html/mautic/app/bundles/CoreBundle/Controller/DefaultController.php");
    }
}
