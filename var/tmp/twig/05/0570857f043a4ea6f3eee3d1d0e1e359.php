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

/* @bundles/WebhookBundle/Form/Type/CampaignEventSendWebhookType.php */
class __TwigTemplate_c9222cb9514b3510fcc6bbf4f4bf8dc1 extends Template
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

use Mautic\\CoreBundle\\Form\\Type\\SortableListType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\UrlType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<array<mixed>>
 */
class CampaignEventSendWebhookType extends AbstractType
{
    public function __construct(
        private TranslatorInterface \$translator,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27url\x27,
            UrlType::class,
            [
                \x27label\x27       => \x27mautic.webhook.event.sendwebhook.url\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27    => true,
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
            \x27method\x27,
            ChoiceType::class,
            [
                \x27choices\x27 => [
                    \x27GET\x27    => \x27get\x27,
                    \x27POST\x27   => \x27post\x27,
                    \x27PUT\x27    => \x27put\x27,
                    \x27PATCH\x27  => \x27patch\x27,
                    \x27DELETE\x27 => \x27delete\x27,
                ],
                \x27multiple\x27   => false,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27label\x27      => \x27mautic.webhook.event.sendwebhook.method\x27,
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27placeholder\x27       => false,
                \x27required\x27          => false,
            ]
        );

        \$builder->add(
            \x27headers\x27,
            SortableListType::class,
            [
                \x27required\x27        => false,
                \x27label\x27           => \x27mautic.webhook.event.sendwebhook.headers\x27,
                \x27option_required\x27 => false,
                \x27with_labels\x27     => true,
            ]
        );

        \$builder->add(
            \x27additional_data\x27,
            SortableListType::class,
            [
                \x27required\x27        => false,
                \x27label\x27           => \x27mautic.webhook.event.sendwebhook.data\x27,
                \x27option_required\x27 => false,
                \x27with_labels\x27     => true,
            ]
        );

        \$builder->add(
            \x27timeout\x27,
            NumberType::class,
            [
                \x27label\x27      => \x27mautic.webhook.event.sendwebhook.timeout\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27          => \x27form-control\x27,
                    \x27postaddon_text\x27 => \$this->translator->trans(\x27mautic.core.time.seconds\x27),
                ],
                \x27data\x27 => !empty(\$options[\x27data\x27][\x27timeout\x27]) ? \$options[\x27data\x27][\x27timeout\x27] : 10,
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27campaignevent_sendwebhook\x27;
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
        return "@bundles/WebhookBundle/Form/Type/CampaignEventSendWebhookType.php";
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
        return new Source("", "@bundles/WebhookBundle/Form/Type/CampaignEventSendWebhookType.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Form/Type/CampaignEventSendWebhookType.php");
    }
}
