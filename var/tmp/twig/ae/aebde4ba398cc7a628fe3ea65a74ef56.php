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

/* @bundles/ConfigBundle/Form/Type/ConfigType.php */
class __TwigTemplate_96bacb41463c08077a3f93a651b2095a extends Template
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

namespace Mautic\\ConfigBundle\\Form\\Type;

use Mautic\\ConfigBundle\\Form\\Helper\\RestrictionHelper;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class ConfigType extends AbstractType
{
    public function __construct(
        private RestrictionHelper \$restrictionHelper,
        private EscapeTransformer \$escapeTransformer,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        // TODO very dirty quick fix for https://github.com/mautic/mautic/issues/8854
        if (isset(\$options[\x27data\x27][\x27apiconfig\x27][\x27parameters\x27][\x27api_oauth2_access_token_lifetime\x27])
            && 3600 === \$options[\x27data\x27][\x27apiconfig\x27][\x27parameters\x27][\x27api_oauth2_access_token_lifetime\x27]
        ) {
            \$options[\x27data\x27][\x27apiconfig\x27][\x27parameters\x27][\x27api_oauth2_access_token_lifetime\x27] = 60;
        }

        if (isset(\$options[\x27data\x27][\x27apiconfig\x27][\x27parameters\x27][\x27api_oauth2_refresh_token_lifetime\x27])
            && 1_209_600 === \$options[\x27data\x27][\x27apiconfig\x27][\x27parameters\x27][\x27api_oauth2_refresh_token_lifetime\x27]
        ) {
            \$options[\x27data\x27][\x27apiconfig\x27][\x27parameters\x27][\x27api_oauth2_refresh_token_lifetime\x27] = 14;
        }

        foreach (\$options[\x27data\x27] as \$config) {
            if (isset(\$config[\x27formAlias\x27]) && !empty(\$config[\x27parameters\x27])) {
                \$checkThese = array_intersect(array_keys(\$config[\x27parameters\x27]), \$options[\x27fileFields\x27]);
                foreach (\$checkThese as \$checkMe) {
                    // Unset base64 encoded values
                    unset(\$config[\x27parameters\x27][\$checkMe]);
                }
                \$builder->add(
                    \$config[\x27formAlias\x27],
                    \$config[\x27formType\x27],
                    [
                        \x27data\x27 => \$config[\x27parameters\x27],
                    ]
                );

                \$this->addTransformers(\$builder->get(\$config[\x27formAlias\x27]));
            }
        }

        \$builder->addEventListener(
            FormEvents::PRE_SET_DATA,
            function (FormEvent \$event): void {
                \$form = \$event->getForm();

                foreach (\$form as \$configForm) {
                    foreach (\$configForm as \$child) {
                        \$this->restrictionHelper->applyRestrictions(\$child, \$configForm);
                    }
                }
            }
        );

        \$builder->add(
            \x27buttons\x27,
            FormButtonsType::class,
            [
                \x27apply_onclick\x27 => \x27Mautic.activateBackdrop()\x27,
                \x27save_onclick\x27  => \x27Mautic.activateBackdrop()\x27,
            ]
        );

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27fileFields\x27 => [],
            ]
        );
    }

    private function addTransformers(FormBuilderInterface \$builder): void
    {
        if (0 === \$builder->count()) {
            \$builder->addModelTransformer(\$this->escapeTransformer);

            return;
        }

        foreach (\$builder as \$childBuilder) {
            \$this->addTransformers(\$childBuilder);
        }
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
        return "@bundles/ConfigBundle/Form/Type/ConfigType.php";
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
        return new Source("", "@bundles/ConfigBundle/Form/Type/ConfigType.php", "/var/www/html/mautic/app/bundles/ConfigBundle/Form/Type/ConfigType.php");
    }
}
