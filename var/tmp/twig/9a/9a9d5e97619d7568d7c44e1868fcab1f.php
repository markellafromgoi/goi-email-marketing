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

/* @bundles/FormBundle/Form/Type/ConfigFormType.php */
class __TwigTemplate_12e24c62db0641233508cc44c5a40f2b extends Template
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

namespace Mautic\\FormBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\DataTransformer\\ArrayLinebreakTransformer;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
class ConfigFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$arrayLinebreakTransformer = new ArrayLinebreakTransformer();
        \$builder->add(
            \$builder->create(
                \x27do_not_submit_emails\x27,
                TextareaType::class,
                [
                    \x27label\x27      => \x27mautic.form.config.form.do_not_submit_email\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.form.config.form.do_not_submit_email.tooltip\x27,
                        \x27rows\x27    => 8,
                    ],
                    \x27required\x27 => false,
                ]
            )->addViewTransformer(\$arrayLinebreakTransformer)
        );

        \$builder->add(
            \$builder->create(
                \x27blocked_free_email_providers\x27,
                TextareaType::class,
                [
                    \x27label\x27      => \x27mautic.form.config.form.blocked_free_email_providers\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.form.config.form.blocked_free_email_providers.tooltip\x27,
                        \x27rows\x27    => 8,
                    ],
                    \x27required\x27 => false,
                ]
            )->addViewTransformer(\$arrayLinebreakTransformer)
        );

        \$builder->add(
            \x27form_results_data_sources\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.form.config.form_results_data_sources\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.form.config.form_results_data_sources.tooltip\x27,
                ],
                \x27data\x27       => isset(\$options[\x27data\x27][\x27form_results_data_sources\x27]) && (bool) \$options[\x27data\x27][\x27form_results_data_sources\x27],
            ]
        );

        \$builder->add(
            \x27successful_submit_action\x27,
            ChoiceType::class,
            [
                \x27choices\x27           => [
                    \x27mautic.form.config.form.successful_submit_action_at_the_top\x27    => \x27top\x27,
                    \x27mautic.form.config.form.successful_submit_action_at_the_bottom\x27 => \x27bottom\x27,
                ],
                \x27label\x27             => \x27mautic.form.config.form.successful_submit_action\x27,
                \x27required\x27          => true,
                \x27attr\x27              => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.form.config.form.successful_submit_action.tooltip\x27,
                ],
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27formconfig\x27;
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
        return "@bundles/FormBundle/Form/Type/ConfigFormType.php";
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
        return new Source("", "@bundles/FormBundle/Form/Type/ConfigFormType.php", "/var/www/html/mautic/app/bundles/FormBundle/Form/Type/ConfigFormType.php");
    }
}
