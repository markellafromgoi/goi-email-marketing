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

/* @bundles/StageBundle/Controller/AjaxController.php */
class __TwigTemplate_47ad92ce268a72181922a691d33fbf49 extends Template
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

namespace Mautic\\StageBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\AjaxController as CommonAjaxController;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\StageBundle\\Form\\Type\\StageActionType;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Twig\\Environment;

class AjaxController extends CommonAjaxController
{
    public function getActionFormAction(Request \$request, FormFactoryInterface \$formFactory, Environment \$twig): JsonResponse
    {
        \$dataArray = [
            \x27success\x27 => 0,
            \x27html\x27    => \x27\x27,
        ];
        \$type = InputHelper::clean(\$request->request->get(\x27actionType\x27));

        if (!empty(\$type)) {
            // get the HTML for the form
            /** @var \\Mautic\\StageBundle\\Model\\StageModel \$model */
            \$model   = \$this->getModel(\x27stage\x27);
            \$actions = \$model->getStageActions();

            if (isset(\$actions[\x27actions\x27][\$type])) {
                \$themes = [\x27MauticStageBundle:FormTheme\\Action\x27];
                if (!empty(\$actions[\x27actions\x27][\$type][\x27formTheme\x27])) {
                    \$themes[] = \$actions[\x27actions\x27][\$type][\x27formTheme\x27];
                }
                \$formType        = (!empty(\$actions[\x27actions\x27][\$type][\x27formType\x27])) ? \$actions[\x27actions\x27][\$type][\x27formType\x27] : \x27genericstage_settings\x27;
                \$formTypeOptions = (!empty(\$actions[\x27actions\x27][\$type][\x27formTypeOptions\x27])) ? \$actions[\x27actions\x27][\$type][\x27formTypeOptions\x27] : [];

                \$form = \$formFactory->create(StageActionType::class, [], [\x27formType\x27 => \$formType, \x27formTypeOptions\x27 => \$formTypeOptions]);
                \$html = \$this->renderView(\x27@MauticStage/Stage/actionform.html.twig\x27, [
                    \x27form\x27 => \$this->setFormTheme(\$form, \$twig, \$themes),
                ]);

                \$html                 = str_replace(\x27stageaction\x27, \x27stage\x27, \$html);
                \$dataArray[\x27html\x27]    = \$html;
                \$dataArray[\x27success\x27] = 1;
            }
        }

        return \$this->sendJsonResponse(\$dataArray);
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
        return "@bundles/StageBundle/Controller/AjaxController.php";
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
        return new Source("", "@bundles/StageBundle/Controller/AjaxController.php", "/var/www/html/mautic/app/bundles/StageBundle/Controller/AjaxController.php");
    }
}
