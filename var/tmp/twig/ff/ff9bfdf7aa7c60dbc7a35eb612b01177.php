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

/* @bundles/LeadBundle/Form/Type/ContactFrequencyType.php */
class __TwigTemplate_ab826948ee20f22e7d47b9e9e1c1a832 extends Template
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

use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class ContactFrequencyType extends AbstractType
{
    public function __construct(
        protected CoreParametersHelper \$coreParametersHelper,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$showContactCategories = \$this->coreParametersHelper->get(\x27show_contact_categories\x27);
        \$showContactSegments   = \$this->coreParametersHelper->get(\x27show_contact_segments\x27);

        if (!empty(\$options[\x27channels\x27])) {
            \$builder->add(
                \x27lead_channels\x27,
                ContactChannelsType::class,
                [
                    \x27label\x27       => false,
                    \x27channels\x27    => \$options[\x27channels\x27],
                    \x27data\x27        => \$options[\x27data\x27][\x27lead_channels\x27],
                    \x27public_view\x27 => \$options[\x27public_view\x27],
                ]
            );
        }

        if (!\$options[\x27public_view\x27]) {
            \$builder->add(
                \x27lead_lists\x27,
                LeadListType::class,
                [
                    \x27label\x27      => \x27mautic.lead.form.list\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27multiple\x27   => true,
                    \x27expanded\x27   => \$options[\x27public_view\x27],
                    \x27required\x27   => false,
                ]
            );
        } elseif (\$showContactSegments) {
            \$builder->add(
                \x27lead_lists\x27,
                LeadListType::class,
                [
                    \x27preference_center_only\x27 => \$options[\x27preference_center_only\x27],
                    \x27label\x27                  => \x27mautic.lead.form.list\x27,
                    \x27label_attr\x27             => [\x27class\x27 => \x27control-label\x27],
                    \x27multiple\x27               => true,
                    \x27expanded\x27               => true,
                    \x27required\x27               => false,
                ]
            );
        }

        if (!\$options[\x27public_view\x27] || \$showContactCategories) {
            \$builder->add(
                \x27global_categories\x27,
                LeadCategoryType::class,
                [
                    \x27label\x27      => \x27mautic.lead.form.categories\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27multiple\x27   => true,
                    \x27expanded\x27   => \$options[\x27public_view\x27],
                    \x27required\x27   => false,
                ]
            );
        }

        \$builder->add(
            \x27buttons\x27,
            FormButtonsType::class,
            [
                \x27apply_text\x27     => false,
                \x27save_text\x27      => \x27mautic.core.form.save\x27,
                \x27cancel_onclick\x27 => \x27javascript:void(0);\x27,
                \x27cancel_attr\x27    => [
                    \x27data-dismiss\x27 => \x27modal\x27,
                ],
            ]
        );

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setRequired([\x27channels\x27]);
        \$resolver->setDefaults(
            [
                \x27public_view\x27               => false,
                \x27preference_center_only\x27    => false,
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27lead_contact_frequency_rules\x27;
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
        return "@bundles/LeadBundle/Form/Type/ContactFrequencyType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/ContactFrequencyType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/ContactFrequencyType.php");
    }
}
