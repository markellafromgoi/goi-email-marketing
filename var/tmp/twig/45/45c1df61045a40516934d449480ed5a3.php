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

/* @bundles/SmsBundle/Integration/TwilioIntegration.php */
class __TwigTemplate_b02a3204a99f6d65e57550a4336aa7a4 extends Template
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

namespace Mautic\\SmsBundle\\Integration;

use Mautic\\PluginBundle\\Integration\\AbstractIntegration;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\Form;
use Symfony\\Component\\Form\\FormBuilder;

class TwilioIntegration extends AbstractIntegration
{
    protected bool \$coreIntegration = true;

    public function getName(): string
    {
        return \x27Twilio\x27;
    }

    public function getIcon(): string
    {
        return \x27app/bundles/SmsBundle/Assets/img/Twilio.png\x27;
    }

    public function getSecretKeys(): array
    {
        return [\x27password\x27];
    }

    /**
     * @return array<string, string>
     */
    public function getRequiredKeyFields(): array
    {
        return [
            \x27username\x27 => \x27mautic.sms.config.form.sms.username\x27,
            \x27password\x27 => \x27mautic.sms.config.form.sms.password\x27,
        ];
    }

    public function getAuthenticationType(): string
    {
        return \x27none\x27;
    }

    /**
     * @param Form|FormBuilder \$builder
     * @param array            \$data
     * @param string           \$formArea
     */
    public function appendToForm(&\$builder, \$data, \$formArea): void
    {
        if (\x27features\x27 == \$formArea) {
            \$builder->add(
                \x27messaging_service_sid\x27,
                TextType::class,
                [
                    \x27label\x27      => \x27mautic.sms.config.form.sms.messaging_service_sid\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27required\x27   => false,
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.sms.config.form.sms.messaging_service_sid.tooltip\x27,
                    ],
                ]
            );
            \$builder->add(\x27frequency_number\x27, NumberType::class,
                [
                    \x27scale\x27      => 0,
                    \x27label\x27      => \x27mautic.sms.list.frequency.number\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27required\x27   => false,
                    \x27attr\x27       => [
                        \x27class\x27 => \x27form-control frequency\x27,
                    ],
                ]);
            \$builder->add(\x27frequency_time\x27, ChoiceType::class,
                [
                    \x27choices\x27 => [
                        \x27day\x27   => \x27DAY\x27,
                        \x27week\x27  => \x27WEEK\x27,
                        \x27month\x27 => \x27MONTH\x27,
                    ],
                    \x27label\x27             => \x27mautic.lead.list.frequency.times\x27,
                    \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                    \x27required\x27          => false,
                    \x27multiple\x27          => false,
                    \x27attr\x27              => [
                        \x27class\x27 => \x27form-control frequency\x27,
                    ],
                ]);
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
        return "@bundles/SmsBundle/Integration/TwilioIntegration.php";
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
        return new Source("", "@bundles/SmsBundle/Integration/TwilioIntegration.php", "/var/www/html/mautic/app/bundles/SmsBundle/Integration/TwilioIntegration.php");
    }
}
