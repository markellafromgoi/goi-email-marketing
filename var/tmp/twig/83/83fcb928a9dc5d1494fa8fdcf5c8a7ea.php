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

/* @bundles/LeadBundle/Form/Type/CompanyType.php */
class __TwigTemplate_54992846552c5108b715c0d14dc888b5 extends Template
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
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\LeadBundle\\Entity\\Company;
use Mautic\\ProjectBundle\\Form\\Type\\ProjectType;
use Mautic\\UserBundle\\Entity\\User;
use Mautic\\UserBundle\\Form\\Type\\UserListType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<Company>
 */
class CompanyType extends AbstractType
{
    use EntityFieldsBuildFormTrait;

    public function __construct(
        private EntityManager \$em,
        protected RouterInterface \$router,
        protected TranslatorInterface \$translator,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$cleaningRules                 = \$this->getFormFields(\$builder, \$options, \x27company\x27);
        \$cleaningRules[\x27companyemail\x27] = \x27email\x27;

        \$transformer = new IdToEntityModelTransformer(\$this->em, User::class);

        \$builder->add(
            \$builder->create(
                \x27owner\x27,
                UserListType::class,
                [
                    \x27label\x27      => \x27mautic.lead.company.field.owner\x27,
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

        \$builder->add(
            \x27score\x27,
            NumberType::class,
            [
                \x27label\x27      => \x27mautic.company.score\x27,
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27scale\x27      => 0,
                \x27required\x27   => false,
            ]
        );

        \$builder->add(\x27projects\x27, ProjectType::class);

        if (!empty(\$options[\x27update_select\x27])) {
            \$builder->add(
                \x27buttons\x27,
                FormButtonsType::class,
                [
                    \x27apply_text\x27 => false,
                ]
            );

            \$builder->add(
                \x27updateSelect\x27,
                HiddenType::class,
                [
                    \x27data\x27   => \$options[\x27update_select\x27],
                    \x27mapped\x27 => false,
                ]
            );
        } else {
            \$builder->add(
                \x27buttons\x27,
                FormButtonsType::class
            );
        }

        if (null === \$options[\x27data\x27]->getId()) {
            \$builder->add(
                \x27buttons\x27,
                FormButtonsType::class
            );
        } else {
            \$builder->add(
                \x27buttons\x27,
                FormButtonsType::class,
                [
                    \x27post_extra_buttons\x27 => [
                        [
                            \x27name\x27  => \x27merge\x27,
                            \x27label\x27 => \x27mautic.lead.merge\x27,
                            \x27attr\x27  => [
                                \x27class\x27       => \x27btn btn-ghost btn-dnd\x27,
                                \x27icon\x27        => \x27ri-building-2-line\x27,
                                \x27data-toggle\x27 => \x27ajaxmodal\x27,
                                \x27data-target\x27 => \x27#MauticSharedModal\x27,
                                \x27data-header\x27 => \$this->translator->trans(\x27mautic.lead.company.header.merge\x27),
                                \x27href\x27        => \$this->router->generate(
                                    \x27mautic_company_action\x27,
                                    [
                                        \x27objectId\x27     => \$options[\x27data\x27]->getId(),
                                        \x27objectAction\x27 => \x27merge\x27,
                                    ]
                                ),
                            ],
                        ],
                    ],
                ]
            );
        }

        \$builder->addEventSubscriber(new CleanFormSubscriber(\$cleaningRules));
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27data_class\x27    => Company::class,
                \x27isShortForm\x27   => false,
                \x27update_select\x27 => false,
            ]
        );

        \$resolver->setRequired([\x27fields\x27]);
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
        return "@bundles/LeadBundle/Form/Type/CompanyType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/CompanyType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/CompanyType.php");
    }
}
