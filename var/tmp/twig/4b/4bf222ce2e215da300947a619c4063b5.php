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

/* @bundles/LeadBundle/Form/Type/LeadFieldsType.php */
class __TwigTemplate_7b88fdbb21a83a7050ad9206f5cb744f extends Template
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

use Mautic\\CoreBundle\\Helper\\ArrayHelper;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class LeadFieldsType extends AbstractType
{
    public function __construct(
        protected FieldModel \$fieldModel,
    ) {
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27choices\x27 => function (Options \$options): array {
                \$fieldList = ArrayHelper::flipArray(\$this->fieldModel->getFieldList());
                if (\$options[\x27with_tags\x27]) {
                    \$fieldList[\x27Core\x27][\x27mautic.lead.field.tags\x27] = \x27tags\x27;
                }
                if (\$options[\x27with_company_fields\x27]) {
                    \$fieldList[\x27Company\x27] = array_flip(\$this->fieldModel->getFieldList(false, true, [\x27isPublished\x27 => true, \x27object\x27 => \x27company\x27]));
                }
                if (\$options[\x27with_utm\x27]) {
                    \$fieldList[\x27UTM\x27][\x27mautic.lead.field.utmcampaign\x27] = \x27utm_campaign\x27;
                    \$fieldList[\x27UTM\x27][\x27mautic.lead.field.utmcontent\x27]  = \x27utm_content\x27;
                    \$fieldList[\x27UTM\x27][\x27mautic.lead.field.utmmedium\x27]   = \x27utm_medium\x27;
                    \$fieldList[\x27UTM\x27][\x27mautic.lead.field.umtsource\x27]   = \x27utm_source\x27;
                    \$fieldList[\x27UTM\x27][\x27mautic.lead.field.utmterm\x27]     = \x27utm_term\x27;
                }

                return \$fieldList;
            },
            \x27global_only\x27         => false,
            \x27required\x27            => false,
            \x27with_company_fields\x27 => false,
            \x27with_tags\x27           => false,
            \x27with_utm\x27            => false,
        ]);
    }

    public function getParent(): ?string
    {
        return ChoiceType::class;
    }

    public function getBlockPrefix(): string
    {
        return \x27leadfields_choices\x27;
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
        return "@bundles/LeadBundle/Form/Type/LeadFieldsType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/LeadFieldsType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/LeadFieldsType.php");
    }
}
