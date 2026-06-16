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

/* @bundles/LeadBundle/Form/Type/LeadImportFieldType.php */
class __TwigTemplate_b6705049b0b8faf4457d4533f3717e4a extends Template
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
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\UserBundle\\Entity\\User;
use Mautic\\UserBundle\\Form\\Type\\UserListType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<mixed>
 */
class LeadImportFieldType extends AbstractType
{
    public function __construct(
        private TranslatorInterface \$translator,
        private EntityManager \$entityManager,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$choices = [];
        foreach (\$options[\x27all_fields\x27] as \$optionGroup => \$fields) {
            \$choices[\$optionGroup] = array_flip(\$fields);
        }

        foreach (\$options[\x27import_fields\x27] as \$field => \$label) {
            \$builder->add(
                \$field,
                ChoiceType::class,
                [
                    \x27choices\x27    => \$choices,
                    \x27label\x27      => \$label,
                    \x27required\x27   => false,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                    \x27data\x27       => \$this->getDefaultValue(\$field, \$options[\x27import_fields\x27]),
                ]
            );
        }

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

        if (\x27lead\x27 === \$options[\x27object\x27]) {
            \$builder->add(
                \$builder->create(
                    \x27list\x27,
                    LeadListType::class,
                    [
                        \x27label\x27      => \x27mautic.lead.lead.field.list\x27,
                        \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                        \x27attr\x27       => [
                            \x27class\x27 => \x27form-control\x27,
                        ],
                        \x27required\x27 => false,
                        \x27multiple\x27 => false,
                    ]
                )
            );

            \$builder->add(
                \x27tags\x27,
                TagType::class,
                [
                    \x27label\x27      => \x27mautic.lead.tags\x27,
                    \x27required\x27   => false,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27                => \x27form-control\x27,
                        \x27data-placeholder\x27     => \$this->translator->trans(\x27mautic.lead.tags.select_or_create\x27),
                        \x27data-no-results-text\x27 => \$this->translator->trans(\x27mautic.lead.tags.enter_to_create\x27),
                        \x27data-allow-add\x27       => \x27true\x27,
                        \x27onchange\x27             => \x27Mautic.createLeadTag(this)\x27,
                    ],
                ]
            );
        }

        \$builder->add(
            \x27skip_if_exists\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27       => \x27mautic.lead.import.skip_if_exists\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27    => false,
                \x27data\x27        => false,
            ]
        );

        \$buttons = [\x27cancel_icon\x27 => \x27ri-close-line\x27];

        if (empty(\$options[\x27line_count_limit\x27])) {
            \$buttons = array_merge(
                \$buttons,
                [
                    \x27apply_text\x27  => \x27mautic.lead.import.in.background\x27,
                    \x27apply_class\x27 => \x27btn btn-secondary\x27,
                    \x27apply_icon\x27  => \x27ri-history-line\x27,
                    \x27save_text\x27   => \x27mautic.lead.import.start\x27,
                    \x27save_class\x27  => \x27btn btn-secondary\x27,
                    \x27save_icon\x27   => \x27ri-import-line\x27,
                ]
            );
        } else {
            \$buttons = array_merge(
                \$buttons,
                [
                    \x27apply_text\x27 => false,
                    \x27save_text\x27  => \x27mautic.lead.import\x27,
                    \x27save_class\x27 => \x27btn btn-primary\x27,
                    \x27save_icon\x27  => \x27ri-import-line\x27,
                ]
            );
        }

        \$builder->add(\x27buttons\x27, FormButtonsType::class, \$buttons);
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setRequired([\x27all_fields\x27, \x27import_fields\x27, \x27object\x27]);
        \$resolver->setDefaults([
            \x27line_count_limit\x27  => 0,
            \x27validation_groups\x27 => [
                User::class,
                \x27determineValidationGroups\x27,
            ],
        ]);
    }

    public function getBlockPrefix(): string
    {
        return \x27lead_field_import\x27;
    }

    /**
     * @param string \$fieldName
     *
     * @return string
     */
    public function getDefaultValue(\$fieldName, array \$importFields)
    {
        return \$importFields[\$fieldName] ?? null;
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
        return "@bundles/LeadBundle/Form/Type/LeadImportFieldType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/LeadImportFieldType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/LeadImportFieldType.php");
    }
}
