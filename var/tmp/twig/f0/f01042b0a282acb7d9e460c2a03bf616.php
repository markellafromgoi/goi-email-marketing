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

/* @bundles/LeadBundle/Services/ContactColumnsDictionary.php */
class __TwigTemplate_aa4828cec65a47f3c450b03cac584f50 extends Template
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

namespace Mautic\\LeadBundle\\Services;

use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class ContactColumnsDictionary
{
    /**
     * @var mixed[]
     */
    private array \$fieldList = [];

    public function __construct(
        protected FieldModel \$fieldModel,
        private TranslatorInterface \$translator,
        private CoreParametersHelper \$coreParametersHelper,
    ) {
    }

    public function getColumns(): array
    {
        \$columns = array_flip(\$this->coreParametersHelper->get(\x27contact_columns\x27, []));
        \$fields  = \$this->getFields();
        foreach (\$columns as \$alias=>&\$column) {
            if (isset(\$fields[\$alias])) {
                \$column = \$fields[\$alias];
            }
        }

        return \$columns;
    }

    public function getFields(): array
    {
        if ([] === \$this->fieldList) {
            \$this->fieldList[\x27name\x27]        = sprintf(
                \x27%s %s\x27,
                \$this->translator->trans(\x27mautic.core.firstname\x27),
                \$this->translator->trans(\x27mautic.core.lastname\x27)
            );
            \$this->fieldList[\x27email\x27]       = \$this->translator->trans(\x27mautic.core.type.email\x27);
            \$this->fieldList[\x27location\x27]    = \$this->translator->trans(\x27mautic.lead.lead.thead.location\x27);
            \$this->fieldList[\x27stage\x27]       = \$this->translator->trans(\x27mautic.lead.stage.label\x27);
            \$this->fieldList[\x27points\x27]      = \$this->translator->trans(\x27mautic.lead.points\x27);
            \$this->fieldList[\x27last_active\x27] = \$this->translator->trans(\x27mautic.lead.lastactive\x27);
            \$this->fieldList[\x27id\x27]          = \$this->translator->trans(\x27mautic.core.id\x27);
            \$this->fieldList                = \$this->fieldList + \$this->fieldModel->getFieldList(false);
        }

        return \$this->fieldList;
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
        return "@bundles/LeadBundle/Services/ContactColumnsDictionary.php";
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
        return new Source("", "@bundles/LeadBundle/Services/ContactColumnsDictionary.php", "/var/www/html/mautic/app/bundles/LeadBundle/Services/ContactColumnsDictionary.php");
    }
}
