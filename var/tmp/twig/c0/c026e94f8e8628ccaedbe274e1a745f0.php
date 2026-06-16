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

/* @bundles/LeadBundle/Form/Type/UpdateLeadActionType.php */
class __TwigTemplate_e9841a031cdfd232718bd3456fbaad9e extends Template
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

namespace Mautic\\LeadBundle\\Form\\Type;

use Mautic\\CoreBundle\\Cache\\ResultCacheOptions;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
class UpdateLeadActionType extends AbstractType
{
    use EntityFieldsBuildFormTrait;

    public function __construct(
        private FieldModel \$fieldModel,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$leadFields = \$this->fieldModel->getEntities(
            [
                \x27force\x27 => [
                    [
                        \x27column\x27 => \x27f.isPublished\x27,
                        \x27expr\x27   => \x27eq\x27,
                        \x27value\x27  => true,
                    ],
                ],
                \x27hydration_mode\x27 => \x27HYDRATE_ARRAY\x27,
                \x27result_cache\x27   => new ResultCacheOptions(LeadField::CACHE_NAMESPACE),
            ]
        );

        \$options[\x27fields\x27]                      = \$leadFields;
        \$options[\x27ignore_required_constraints\x27] = true;
        \$options[\x27ignore_date_type\x27]            = true;
        \$options[\x27use_nullable_yes_no_type\x27]    = true;

        \$this->getFormFields(\$builder, \$options);
    }

    public function getBlockPrefix(): string
    {
        return \x27updatelead_action\x27;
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
        return "@bundles/LeadBundle/Form/Type/UpdateLeadActionType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/UpdateLeadActionType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/UpdateLeadActionType.php");
    }
}
