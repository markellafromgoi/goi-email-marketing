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

/* @bundles/LeadBundle/Form/Type/CompanyListType.php */
class __TwigTemplate_e481c9ca4460918458ee1e1f11157d83 extends Template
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

use Mautic\\CoreBundle\\Form\\Type\\EntityLookupType;
use Mautic\\LeadBundle\\Entity\\CompanyRepository;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\ChoiceList\\View\\ChoiceView;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class CompanyListType extends AbstractType
{
    public const DEFAULT_LIMIT = 100;

    public function __construct(
        private CompanyRepository \$companyRepository,
    ) {
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27label\x27               => \x27mautic.lead.lead.companies\x27,
                \x27entity_label_column\x27 => \x27companyname\x27,
                \x27modal_route\x27         => \x27mautic_company_action\x27,
                \x27modal_header\x27        => \x27mautic.company.new.company\x27,
                \x27model\x27               => \x27lead.company\x27,
                \x27ajax_lookup_action\x27  => \x27lead:getLookupChoiceList\x27,
                \x27model_lookup_method\x27 => \x27getLookupResults\x27,
                \x27lookup_arguments\x27    => fn (Options \$options): array => [
                    \x27type\x27      => \x27lead.company\x27,
                    \x27limit\x27     => self::DEFAULT_LIMIT,
                ] + ((isset(\$options[\x27model_lookup_method\x27]) && (\x27getSimpleLookupResults\x27 === \$options[\x27model_lookup_method\x27])) ? [\x27exclude\x27 => \$options[\x27main_entity\x27]] : []),
                \x27multiple\x27            => true,
                \x27main_entity\x27         => null,
            ]
        );
    }

    public function buildView(FormView \$view, FormInterface \$form, array \$options): void
    {
        \$data = \$form->getData();
        if (\$data) {
            \$selectedIds     = is_array(\$data) ? \$data : [\$data];
            \$existingChoices = array_column(\$view->vars[\x27choices\x27], \x27value\x27);
            \$missingIds      = array_diff(\$selectedIds, \$existingChoices);

            if (\$missingIds) {
                \$missingCompanies = \$this->companyRepository->findBy([\x27id\x27 => \$missingIds]);
                foreach (\$missingCompanies as \$company) {
                    \$view->vars[\x27choices\x27][] = new ChoiceView(
                        \$company->getId(),
                        (string) \$company->getId(),
                        \$company->getName()
                    );
                }
            }
        }
    }

    public function getParent(): ?string
    {
        return EntityLookupType::class;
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
        return "@bundles/LeadBundle/Form/Type/CompanyListType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/CompanyListType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/CompanyListType.php");
    }
}
