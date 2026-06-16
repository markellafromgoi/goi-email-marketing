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

/* @bundles/PointBundle/Controller/AjaxController.php */
class __TwigTemplate_ca47bcaf7d56056a9842a0d9662d90d9 extends Template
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

namespace Mautic\\PointBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\AjaxController as CommonAjaxController;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\PointBundle\\Form\\Type\\PointActionType;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\Request;

class AjaxController extends CommonAjaxController
{
    public function reorderTriggerEventsAction(Request \$request): \\Symfony\\Component\\HttpFoundation\\JsonResponse
    {
        \$dataArray   = [\x27success\x27 => 0];
        \$session     = \$request->getSession();
        \$triggerId   = InputHelper::clean(\$request->request->get(\x27triggerId\x27));
        \$sessionName = \x27mautic.point.\x27.\$triggerId.\x27.triggerevents.modified\x27;
        \$order       = InputHelper::clean(\$request->request->get(\x27triggerEvent\x27));
        \$components  = \$session->get(\$sessionName);

        if (!empty(\$order) && !empty(\$components)) {
            \$components = array_replace(array_flip(\$order), \$components);
            \$session->set(\$sessionName, \$components);
            \$dataArray[\x27success\x27] = 1;
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function getActionFormAction(Request \$request, FormFactoryInterface \$formFactory): \\Symfony\\Component\\HttpFoundation\\JsonResponse
    {
        \$type      = InputHelper::clean(\$request->request->get(\x27actionType\x27));
        \$dataArray = [
            \x27success\x27 => 0,
            \x27html\x27    => \x27\x27,
        ];

        if (!empty(\$type)) {
            // get the HTML for the form
            /** @var \\Mautic\\PointBundle\\Model\\PointModel \$model */
            \$model   = \$this->getModel(\x27point\x27);
            \$actions = \$model->getPointActions();

            if (isset(\$actions[\x27actions\x27][\$type])) {
                \$themes = [\x27@MauticPoint/FormTheme/Action/_pointaction_properties_row.html.twig\x27];

                if (!empty(\$actions[\x27actions\x27][\$type][\x27formTheme\x27])) {
                    \$themes[] = \$actions[\x27actions\x27][\$type][\x27formTheme\x27];
                }

                \$formType        = (!empty(\$actions[\x27actions\x27][\$type][\x27formType\x27])) ? \$actions[\x27actions\x27][\$type][\x27formType\x27] : null;
                \$formTypeOptions = (!empty(\$actions[\x27actions\x27][\$type][\x27formTypeOptions\x27])) ? \$actions[\x27actions\x27][\$type][\x27formTypeOptions\x27] : [];
                \$form            = \$formFactory->create(PointActionType::class, [], [\x27formType\x27 => \$formType, \x27formTypeOptions\x27 => \$formTypeOptions]);
                \$html            = \$this->renderView(\x27@MauticPoint/Point/actionform.html.twig\x27, [
                    \x27form\x27       => \$form->createView(),
                    \x27formThemes\x27 => \$themes,
                ]);

                // replace pointaction with point
                \$html                 = str_replace(\x27pointaction\x27, \x27point\x27, \$html);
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
        return "@bundles/PointBundle/Controller/AjaxController.php";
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
        return new Source("", "@bundles/PointBundle/Controller/AjaxController.php", "/var/www/html/mautic/app/bundles/PointBundle/Controller/AjaxController.php");
    }
}
