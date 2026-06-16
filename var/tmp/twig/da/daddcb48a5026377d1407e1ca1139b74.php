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

/* @bundles/PageBundle/Controller/AjaxController.php */
class __TwigTemplate_8d0148b7bbd2b448ec175623613d1005 extends Template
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

namespace Mautic\\PageBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\AjaxController as CommonAjaxController;
use Mautic\\CoreBundle\\Controller\\VariantAjaxControllerTrait;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\PageBundle\\Form\\Type\\AbTestPropertiesType;
use Mautic\\PageBundle\\Model\\PageModel;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Twig\\Environment;

class AjaxController extends CommonAjaxController
{
    use VariantAjaxControllerTrait;

    public function getAbTestFormAction(Request \$request, FormFactoryInterface \$formFactory, PageModel \$pageModel, Environment \$twig): JsonResponse
    {
        return \$this->sendJsonResponse(\$this->getAbTestForm(
            \$request,
            \$pageModel,
            fn (\$formType, \$formOptions) => \$formFactory->create(AbTestPropertiesType::class, [], [\x27formType\x27 => \$formType, \x27formTypeOptions\x27 => \$formOptions]),
            fn (\$form)                   => \$this->renderView(\x27@MauticPage/AbTest/form.html.twig\x27, [\x27form\x27 => \$this->setFormTheme(\$form, \$twig, [\x27@MauticPage/AbTest/form.html.twig\x27, \x27MauticPageBundle:FormTheme\\Page\x27])]),
            \x27page_abtest_settings\x27,
            \x27page\x27
        ));
    }

    public function pageListAction(Request \$request): JsonResponse
    {
        \$filter    = InputHelper::clean(\$request->query->get(\x27filter\x27));
        \$pageModel = \$this->getModel(\x27page.page\x27);
        \\assert(\$pageModel instanceof PageModel);
        \$results   = \$pageModel->getLookupResults(\x27page\x27, \$filter);
        \$dataArray = [];

        foreach (\$results as \$r) {
            \$dataArray[] = [
                \x27label\x27 => \$r[\x27title\x27].\" ({\$r[\x27id\x27]}:{\$r[\x27alias\x27]})\",
                \x27value\x27 => \$r[\x27id\x27],
            ];
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    /**
     * Called by parent::getBuilderTokensAction().
     *
     * @return array
     */
    protected function getBuilderTokens(\$query)
    {
        /** @var PageModel \$model */
        \$model = \$this->getModel(\x27page\x27);

        return \$model->getBuilderComponents(null, [\x27tokens\x27], \$query ?? \x27\x27);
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
        return "@bundles/PageBundle/Controller/AjaxController.php";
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
        return new Source("", "@bundles/PageBundle/Controller/AjaxController.php", "/var/www/html/mautic/app/bundles/PageBundle/Controller/AjaxController.php");
    }
}
