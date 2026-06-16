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

/* @bundles/ApiBundle/Form/Type/ConfigType.php */
class __TwigTemplate_8a0afbadcfd7768e8b516bca548e5bd4 extends Template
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

namespace Mautic\\ApiBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<mixed>
 */
class ConfigType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27api_enabled\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.api.config.form.api.enabled\x27,
                \x27data\x27  => isset(\$options[\x27data\x27][\x27api_enabled\x27]) && (bool) \$options[\x27data\x27][\x27api_enabled\x27],
                \x27help\x27  => \x27mautic.api.config.form.api.enabled.help\x27,
            ]
        );

        \$builder->add(
            \x27api_enable_basic_auth\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.api.config.form.api.basic_auth_enabled\x27,
                \x27data\x27  => isset(\$options[\x27data\x27][\x27api_enable_basic_auth\x27]) && (bool) \$options[\x27data\x27][\x27api_enable_basic_auth\x27],
                \x27attr\x27  => [
                    \x27tooltip\x27 => \x27mautic.api.config.form.api.basic_auth.tooltip\x27,
                ],
            ]
        );

        \$builder->add(
            \x27api_oauth2_access_token_lifetime\x27,
            NumberType::class,
            [
                \x27label\x27 => \x27mautic.api.config.form.api.oauth2_access_token_lifetime\x27,
                \x27attr\x27  => [
                    \x27tooltip\x27      => \x27mautic.api.config.form.api.oauth2_access_token_lifetime.tooltip\x27,
                    \x27class\x27        => \x27form-control\x27,
                    \x27data-show-on\x27 => \x27{\"config_apiconfig_api_enabled_1\":\"checked\"}\x27,
                ],
                \x27constraints\x27 => [
                    new NotBlank(
                        [
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27api_oauth2_refresh_token_lifetime\x27,
            NumberType::class,
            [
                \x27label\x27 => \x27mautic.api.config.form.api.oauth2_refresh_token_lifetime\x27,
                \x27attr\x27  => [
                    \x27tooltip\x27      => \x27mautic.api.config.form.api.oauth2_refresh_token_lifetime.tooltip\x27,
                    \x27class\x27        => \x27form-control\x27,
                    \x27data-show-on\x27 => \x27{\"config_apiconfig_api_enabled_1\":\"checked\"}\x27,
                ],
                \x27constraints\x27 => [
                    new NotBlank(
                        [
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                ],
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27apiconfig\x27;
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
        return "@bundles/ApiBundle/Form/Type/ConfigType.php";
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
        return new Source("", "@bundles/ApiBundle/Form/Type/ConfigType.php", "/var/www/html/mautic/app/bundles/ApiBundle/Form/Type/ConfigType.php");
    }
}
