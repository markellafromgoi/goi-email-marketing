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

/* @bundles/CoreBundle/Controller/VariantAjaxControllerTrait.php */
class __TwigTemplate_b6629cb548e7801d45db0cb86a1d20fb extends Template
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

use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\EmailBundle\\Model\\EmailModel;
use Mautic\\PageBundle\\Model\\PageModel;
use Symfony\\Component\\HttpFoundation\\Request;

trait VariantAjaxControllerTrait
{
    /**
     * @return mixed[]
     */
    private function getAbTestForm(Request \$request, EmailModel|PageModel \$model, callable \$buildForm, callable \$renderView, string \$abSettingsFormBlockPrefix, string \$parentFormName): array
    {
        \$dataArray = [\x27success\x27 => 0, \x27html\x27 => \x27\x27];
        \$type      = InputHelper::clean(\$request->request->get(\x27abKey\x27));
        \$id        = (int) \$request->request->get(\x27id\x27);

        if (empty(\$type)) {
            return \$dataArray;
        }

        // get the HTML for the form
        \$entity           = \$model->getEntity(\$id);
        \$abTestComponents = \$model->getBuilderComponents(\$entity, \x27abTestWinnerCriteria\x27);
        \$abTestSettings   = \$abTestComponents[\x27criteria\x27];

        if (!isset(\$abTestSettings[\$type])) {
            return \$dataArray;
        }

        \$html     = \x27\x27;
        \$formType = \$abTestSettings[\$type][\x27formType\x27] ?? \x27\x27;
        if (!empty(\$formType)) {
            \$formOptions = \$abTestSettings[\$type][\x27formTypeOptions\x27] ?? [];
            \$html        = \$renderView(\$buildForm(\$formType, \$formOptions));
        }

        \$html = str_replace(
            [
                \"{\$abSettingsFormBlockPrefix}[\",
                \"{\$abSettingsFormBlockPrefix}_\",
                \$abSettingsFormBlockPrefix,
            ],
            [
                \"{\$parentFormName}[variantSettings][\",
                \"{\$parentFormName}_variantSettings_\",
                \$parentFormName,
            ],
            \$html
        );
        \$dataArray[\x27html\x27]    = \$html;
        \$dataArray[\x27success\x27] = 1;

        return \$dataArray;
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
        return "@bundles/CoreBundle/Controller/VariantAjaxControllerTrait.php";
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
        return new Source("", "@bundles/CoreBundle/Controller/VariantAjaxControllerTrait.php", "/var/www/html/mautic/app/bundles/CoreBundle/Controller/VariantAjaxControllerTrait.php");
    }
}
