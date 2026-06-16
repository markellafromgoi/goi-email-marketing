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

/* @bundles/LeadBundle/Form/Type/LeadType.php */
class __TwigTemplate_dac9a89f41772abb0d6c730a26b61809 extends Template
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

use Doctrine\\ORM\\EntityManager;
use Mautic\\CoreBundle\\Form\\DataTransformer\\IdToEntityModelTransformer;
use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\EventListener\\FormExitSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Model\\CompanyModel;
use Mautic\\StageBundle\\Entity\\Stage;
use Mautic\\StageBundle\\Form\\Type\\StageListType;
use Mautic\\UserBundle\\Entity\\User;
use Mautic\\UserBundle\\Form\\Type\\UserListType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\FileType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Validator\\Constraints\\File;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<Lead>
 */
class LeadType extends AbstractType
{
    use EntityFieldsBuildFormTrait;

    public function __construct(
        private TranslatorInterface \$translator,
        private CompanyModel \$companyModel,
        private EntityManager \$entityManager,
        private CoreParametersHelper \$coreParametersHelper,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new FormExitSubscriber(\x27lead.lead\x27, \$options));

        if (!\$options[\x27isShortForm\x27]) {
            \$imageChoices = [
                \x27Gravatar\x27                             => \x27gravatar\x27,
                \x27mautic.lead.lead.field.custom_avatar\x27 => \x27custom\x27,
            ];

            \$cache = \$options[\x27data\x27]->getSocialCache() ?? [];
            if (count(\$cache)) {
                foreach (\$cache as \$key => \$data) {
                    \$imageChoices[\$key] = \$key;
                }
            }

            \$builder->add(
                \x27preferred_profile_image\x27,
                ChoiceType::class,
                [
                    \x27choices\x27           => \$imageChoices,
                    \x27label\x27             => \x27mautic.lead.lead.field.preferred_profile\x27,
                    \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27              => [\x27class\x27 => \x27form-control\x27],
                    \x27required\x27          => true,
                    \x27multiple\x27          => false,
                ]
            );

            \$builder->add(
                \x27custom_avatar\x27,
                FileType::class,
                [
                    \x27label\x27      => false,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27required\x27   => false,
                    \x27attr\x27       => [
                        \x27class\x27 => \x27form-control\x27,
                    ],
                    \x27mapped\x27      => false,
                    \x27constraints\x27 => [
                        new File(
                            [
                                \x27mimeTypes\x27 => [
                                    \x27image/gif\x27,
                                    \x27image/jpeg\x27,
                                    \x27image/png\x27,
                                ],
                                \x27mimeTypesMessage\x27 => \x27mautic.lead.avatar.types_invalid\x27,
                            ]
                        ),
                    ],
                ]
            );
        }

        \$cleaningRules          = \$this->getFormFields(\$builder, \$options);
        \$cleaningRules[\x27email\x27] = \x27email\x27;

        \$builder->add(
            \x27tags\x27,
            TagType::class,
            [
                \x27by_reference\x27 => false,
                \x27attr\x27         => [
                    \x27id\x27                   => \x27lead_tags\x27,
                    \x27data-placeholder\x27     => \$this->translator->trans(\x27mautic.lead.tags.select_or_create\x27),
                    \x27data-no-results-text\x27 => \$this->translator->trans(\x27mautic.lead.tags.enter_to_create\x27),
                    \x27data-allow-add\x27       => \x27true\x27,
                    \x27onchange\x27             => \x27Mautic.createLeadTag(this)\x27,
                    \x27autocomplete\x27         => \x27off\x27,
                    \x27multiple\x27             => \x27multiple\x27,
                    \x27aria-label\x27           => \$this->translator->trans(\x27mautic.lead.tags.aria.label\x27),
                    \x27aria-describedby\x27     => \x27lead_tags_help\x27,
                    \x27aria-expanded\x27        => \x27false\x27,
                    \x27role\x27                 => \x27combobox\x27,
                    \x27aria-multiselectable\x27 => \x27true\x27,
                ],
            ]
        );

        \$allowMultipleCompanies = \$this->coreParametersHelper->get(\x27contact_allow_multiple_companies\x27);
        \$companyIds             = \$this->companyModel->getCompanyLeadRepository()->getCompanyIdsByLeadId((string) \$options[\x27data\x27]->getId());

        \$builder->add(
            \x27companies\x27,
            CompanyListType::class,
            [
                \x27label\x27      => \x27mautic.company.selectcompany\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27multiple\x27   => \$allowMultipleCompanies,
                \x27required\x27   => false,
                \x27mapped\x27     => false,
                \x27data\x27       => !\$allowMultipleCompanies ? (\$companyIds[0] ?? null) : array_combine(\$companyIds, \$companyIds),
            ]
        );

        \$transformer = new IdToEntityModelTransformer(\$this->entityManager, User::class);

        \$builder->add(
            \$builder->create(
                \x27owner\x27,
                UserListType::class,
                [
                    \x27label\x27      => \x27mautic.lead.lead.field.owner\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27 => \x27form-control\x27,
                    ],
                    \x27required\x27 => false,
                    \x27multiple\x27 => false,
                ]
            )
            ->addModelTransformer(\$transformer)
        );

        \$transformer = new IdToEntityModelTransformer(\$this->entityManager, Stage::class);

        \$builder->add(
            \$builder->create(
                \x27stage\x27,
                StageListType::class,
                [
                    \x27label\x27      => \x27mautic.lead.lead.field.stage\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27 => \x27form-control\x27,
                    ],
                    \x27required\x27 => false,
                    \x27multiple\x27 => false,
                ]
            )
                ->addModelTransformer(\$transformer)
        );

        if (!\$options[\x27isShortForm\x27]) {
            \$builder->add(\x27buttons\x27, FormButtonsType::class);
        } else {
            \$builder->add(
                \x27buttons\x27,
                FormButtonsType::class,
                [
                    \x27apply_text\x27 => false,
                    \x27save_text\x27  => \x27mautic.core.form.save\x27,
                ]
            );
        }

        \$builder->addEventSubscriber(new CleanFormSubscriber(\$cleaningRules));

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27data_class\x27  => Lead::class,
                \x27isShortForm\x27 => false,
            ]
        );

        \$resolver->setRequired([\x27fields\x27, \x27isShortForm\x27]);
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
        return "@bundles/LeadBundle/Form/Type/LeadType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/LeadType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/LeadType.php");
    }
}
