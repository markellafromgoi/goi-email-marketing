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

/* @bundles/SmsBundle/Form/Type/ConfigType.php */
class __TwigTemplate_1296e5e3c57bb1e13a0fb598a35ed971 extends Template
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

namespace Mautic\\SmsBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\SmsBundle\\Sms\\TransportChain;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<array<mixed>>
 */
class ConfigType extends AbstractType
{
    public const SMS_DISABLE_TRACKABLE_URLS = \x27sms_disable_trackable_urls\x27;

    public function __construct(
        private TransportChain \$transportChain,
        private TranslatorInterface \$translator,
    ) {
    }

    /**
     * @param FormBuilderInterface<array<mixed>|null> \$builder
     * @param array<string, mixed>                    \$options
     */
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$choices    = [];
        \$transports = \$this->transportChain->getEnabledTransports();
        foreach (\$transports as \$transportServiceId=>\$transport) {
            \$choices[\$this->translator->trans(\$transportServiceId)] = \$transportServiceId;
        }

        \$builder->add(\x27sms_transport\x27, ChoiceType::class, [
            \x27label\x27      => \x27mautic.sms.config.select_default_transport\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [
                \x27class\x27   => \x27form-control\x27,
                \x27tooltip\x27 => \x27mautic.sms.config.select_default_transport\x27,
            ],
            \x27choices\x27           => \$choices,
        ]);

        \$builder->add(
            self::SMS_DISABLE_TRACKABLE_URLS,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.sms.config.form.sms.disable_trackable_urls\x27,
                \x27attr\x27  => [
                    \x27tooltip\x27 => \x27mautic.sms.config.form.sms.disable_trackable_urls.tooltip\x27,
                ],
                \x27data\x27=> !empty(\$options[\x27data\x27][self::SMS_DISABLE_TRACKABLE_URLS]) ? true : false,
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27smsconfig\x27;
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
        return "@bundles/SmsBundle/Form/Type/ConfigType.php";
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
        return new Source("", "@bundles/SmsBundle/Form/Type/ConfigType.php", "/var/www/html/mautic/app/bundles/SmsBundle/Form/Type/ConfigType.php");
    }
}
