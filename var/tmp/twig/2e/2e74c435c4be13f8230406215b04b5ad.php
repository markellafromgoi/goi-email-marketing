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

/* @bundles/WebhookBundle/Form/Type/ConfigType.php */
class __TwigTemplate_18310807808618f374effbf8571ec417 extends Template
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

namespace Mautic\\WebhookBundle\\Form\\Type;

use Doctrine\\Common\\Collections\\Order;
use Mautic\\CoreBundle\\Form\\DataTransformer\\ArrayLinebreakTransformer;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<array<mixed>>
 */
class ConfigType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(\x27queue_mode\x27, ChoiceType::class, [
            \x27choices\x27 => [
                \x27mautic.webhook.config.immediate_process\x27 => \x27immediate_process\x27,
                \x27mautic.webhook.config.cron_process\x27      => \x27command_process\x27,
            ],
            \x27label\x27 => \x27mautic.webhook.config.form.queue.mode\x27,
            \x27attr\x27  => [
                \x27class\x27   => \x27form-control\x27,
                \x27tooltip\x27 => \x27mautic.webhook.config.form.queue.mode.tooltip\x27,
            ],
            \x27placeholder\x27 => false,
            \x27constraints\x27 => [
                new NotBlank(
                    [
                        \x27message\x27 => \x27mautic.core.value.required\x27,
                    ]
                ),
            ],
        ]);

        \$builder->add(\x27events_orderby_dir\x27, ChoiceType::class, [
            \x27choices\x27 => [
                \x27mautic.webhook.config.event.orderby.chronological\x27         => Order::Ascending->value,
                \x27mautic.webhook.config.event.orderby.reverse.chronological\x27 => Order::Descending->value,
            ],
            \x27label\x27 => \x27mautic.webhook.config.event.orderby\x27,
            \x27attr\x27  => [
                \x27class\x27   => \x27form-control\x27,
                \x27tooltip\x27 => \x27mautic.webhook.config.event.orderby.tooltip\x27,
            ],
            \x27required\x27          => false,
        ]);

        \$builder->add(
            \x27webhook_email_details\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.webhook.config.email.details\x27,
                \x27data\x27  => (bool) (\$options[\x27data\x27][\x27webhook_email_details\x27] ?? null),
                \x27attr\x27  => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.webhook.config.email.details.tooltip\x27,
                ],
            ]
        );

        \$builder->add(
            \$builder->create(
                \x27webhook_allowed_private_addresses\x27,
                TextareaType::class,
                [
                    \x27label\x27      => \x27mautic.webhook.config.allowed_private_addresses\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.webhook.config.allowed_private_addresses.tooltip\x27,
                        \x27rows\x27    => 8,
                    ],
                    \x27required\x27 => false,
                ]
            )->addViewTransformer(new ArrayLinebreakTransformer())
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27webhookconfig\x27;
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
        return "@bundles/WebhookBundle/Form/Type/ConfigType.php";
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
        return new Source("", "@bundles/WebhookBundle/Form/Type/ConfigType.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Form/Type/ConfigType.php");
    }
}
