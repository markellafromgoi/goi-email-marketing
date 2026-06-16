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

/* @bundles/WebhookBundle/Form/Type/WebhookType.php */
class __TwigTemplate_bf86173c36fed9b5567af8e7d45ba81e extends Template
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
use Mautic\\CategoryBundle\\Form\\Type\\CategoryListType;
use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\CoreBundle\\Helper\\EncryptionHelper;
use Mautic\\WebhookBundle\\Entity\\Webhook;
use Mautic\\WebhookBundle\\Form\\DataTransformer\\EventsToArrayTransformer;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ButtonType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\UrlType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<Webhook>
 */
class WebhookType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new CleanFormSubscriber([\x27description\x27 => \x27strict_html\x27]));

        /** @var Webhook \$webhook */
        \$webhook = \$builder->getData();

        \$builder->add(
            \x27name\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.name\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27   => true,
            ]
        );

        \$builder->add(
            \x27description\x27,
            TextareaType::class,
            [
                \x27label\x27    => \x27mautic.webhook.form.description\x27,
                \x27required\x27 => false,
                \x27attr\x27     => [
                    \x27class\x27 => \x27form-control\x27,
                ],
            ]
        );

        \$builder->add(
            \x27webhookUrl\x27,
            UrlType::class,
            [
                \x27label\x27      => \x27mautic.webhook.form.webhook_url\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27   => true,
            ]
        );

        \$builder->add(
            \x27secret\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.webhook.form.secret\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.webhook.secret.tooltip\x27,
                ],
                \x27data\x27     => \$webhook->getSecret() ?? EncryptionHelper::generateKey(),
                \x27required\x27 => false,
            ]
        );

        \$events = \$options[\x27events\x27];

        \$choices = [];
        foreach (\$events as \$type => \$event) {
            \$choices[\$event[\x27label\x27]] = \$type;
        }

        \$builder->add(
            \x27events\x27,
            ChoiceType::class,
            [
                \x27choices\x27    => \$choices,
                \x27multiple\x27   => true,
                \x27expanded\x27   => true,
                \x27label\x27      => \x27mautic.webhook.form.webhook.events\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27\x27],
            ]
        );

        \$builder->get(\x27events\x27)->addModelTransformer(new EventsToArrayTransformer(\$options[\x27data\x27]));

        \$builder->add(\x27buttons\x27, FormButtonsType::class);

        \$builder->add(
            \x27sendTest\x27,
            ButtonType::class,
            [
                \x27attr\x27  => [\x27class\x27 => \x27btn btn-tertiary\x27, \x27onclick\x27 => \x27Mautic.sendHookTest(this)\x27],
                \x27label\x27 => \x27mautic.webhook.send.test.payload\x27,
            ]
        );

        \$builder->add(
            \x27category\x27,
            CategoryListType::class,
            [
                \x27bundle\x27 => \x27Webhook\x27,
            ]
        );

        \$builder->add(\x27isPublished\x27, YesNoButtonGroupType::class);

        \$builder->add(
            \x27eventsOrderbyDir\x27,
            ChoiceType::class,
            [
                \x27choices\x27 => [
                    \x27mautic.webhook.config.event.orderby.chronological\x27         => Order::Ascending->value,
                    \x27mautic.webhook.config.event.orderby.reverse.chronological\x27 => Order::Descending->value,
                ],
                \x27label\x27 => \x27mautic.webhook.config.event.orderby\x27,
                \x27attr\x27  => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.webhook.config.event.orderby.tooltip\x27,
                ],
                \x27placeholder\x27 => \x27mautic.core.form.default\x27,
                \x27required\x27    => false,
            ]
        );
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27data_class\x27 => Webhook::class,
            ]
        );

        \$resolver->setDefined([\x27events\x27]);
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
        return "@bundles/WebhookBundle/Form/Type/WebhookType.php";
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
        return new Source("", "@bundles/WebhookBundle/Form/Type/WebhookType.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Form/Type/WebhookType.php");
    }
}
