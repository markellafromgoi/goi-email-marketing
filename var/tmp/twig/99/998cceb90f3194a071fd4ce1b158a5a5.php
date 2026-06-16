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

/* @bundles/AssetBundle/Controller/AjaxController.php */
class __TwigTemplate_4e546f91077709d1fc7e14c3872332d9 extends Template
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

namespace Mautic\\AssetBundle\\Controller;

use Gaufrette\\Filesystem;
use Mautic\\AssetBundle\\AssetEvents;
use Mautic\\AssetBundle\\Event\\RemoteAssetBrowseEvent;
use Mautic\\AssetBundle\\Model\\AssetModel;
use Mautic\\CoreBundle\\Controller\\AjaxController as CommonAjaxController;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Symfony\\Component\\HttpFoundation\\Request;

class AjaxController extends CommonAjaxController
{
    public function categoryListAction(Request \$request): \\Symfony\\Component\\HttpFoundation\\JsonResponse
    {
        \$assetModel = \$this->getModel(\x27asset\x27);
        \\assert(\$assetModel instanceof AssetModel);
        \$filter     = InputHelper::clean(\$request->query->get(\x27filter\x27));
        \$results    = \$assetModel->getLookupResults(\x27category\x27, \$filter, 10);
        \$dataArray  = [];
        foreach (\$results as \$r) {
            \$dataArray[] = [
                \x27label\x27 => \$r[\x27title\x27].\" ({\$r[\x27id\x27]})\",
                \x27value\x27 => \$r[\x27id\x27],
            ];
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    /**
     * @throws \\Exception
     */
    public function fetchRemoteFilesAction(Request \$request, IntegrationHelper \$integrationHelper): \\Symfony\\Component\\HttpFoundation\\JsonResponse
    {
        \$provider   = InputHelper::string(\$request->request->get(\x27provider\x27));
        \$path       = InputHelper::string(\$request->request->get(\x27path\x27, \x27\x27));
        \$dispatcher = \$this->dispatcher;
        \$name       = AssetEvents::ASSET_ON_REMOTE_BROWSE;
        if (!\$dispatcher->hasListeners(\$name)) {
            return \$this->sendJsonResponse([\x27success\x27 => 0]);
        }

        /** @var \\Mautic\\PluginBundle\\Integration\\AbstractIntegration \$integration */
        \$integration = \$integrationHelper->getIntegrationObject(\$provider);

        \$event = new RemoteAssetBrowseEvent(\$integration);
        \$dispatcher->dispatch(\$event, \$name);

        if (!\$adapter = \$event->getAdapter()) {
            return \$this->sendJsonResponse([
                \x27success\x27 => 0,
                \x27message\x27 => \$event->getFailureMessage() ?? null,
            ]);
        }

        \$connector = new Filesystem(\$adapter);

        \$output = \$this->renderView(
            \x27@MauticAsset/Remote/list.html.twig\x27,
            [
                \x27connector\x27   => \$connector,
                \x27integration\x27 => \$integration,
                \x27items\x27       => \$connector->listKeys(\$path),
            ]
        );

        return \$this->sendJsonResponse([\x27success\x27 => 1, \x27output\x27 => \$output]);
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
        return "@bundles/AssetBundle/Controller/AjaxController.php";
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
        return new Source("", "@bundles/AssetBundle/Controller/AjaxController.php", "/var/www/html/mautic/app/bundles/AssetBundle/Controller/AjaxController.php");
    }
}
