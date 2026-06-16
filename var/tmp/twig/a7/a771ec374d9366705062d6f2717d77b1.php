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

/* @bundles/ApiBundle/Form/Type/ClientType.php */
class __TwigTemplate_f4705ad79f223c971db5f2aa0c482e83 extends Template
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

use Mautic\\ApiBundle\\Entity\\oAuth2\\Client;
use Mautic\\ApiBundle\\Form\\Validator\\Constraints\\OAuthCallback;
use Mautic\\CoreBundle\\Form\\DataTransformer as Transformers;
use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\EventListener\\FormExitSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Component\\Validator\\Validator\\ValidatorInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<Client>
 */
class ClientType extends AbstractType
{
    public function __construct(
        private RequestStack \$requestStack,
        private TranslatorInterface \$translator,
        private ValidatorInterface \$validator,
        private RouterInterface \$router,
    ) {
    }

    /**
     * @return bool|mixed
     */
    private function getApiMode()
    {
        return \$this->requestStack->getCurrentRequest()->get(
            \x27api_mode\x27,
            \$this->requestStack->getSession()->get(\x27mautic.client.filter.api_mode\x27, \x27oauth2\x27)
        );
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$apiMode = \$this->getApiMode();
        \$builder->addEventSubscriber(new CleanFormSubscriber([]));
        \$builder->addEventSubscriber(new FormExitSubscriber(\x27api.client\x27, \$options));

        if (!\$options[\x27data\x27]->getId()) {
            \$builder->add(
                \x27api_mode\x27,
                ChoiceType::class,
                [
                    \x27mapped\x27     => false,
                    \x27label\x27      => \x27mautic.api.client.form.auth_protocol\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27    => \x27form-control\x27,
                        \x27onchange\x27 => \x27Mautic.refreshApiClientForm(\\\x27\x27.\$this->router->generate(\x27mautic_client_action\x27, [\x27objectAction\x27 => \x27new\x27]).\x27\\\x27, this)\x27,
                    ],
                    \x27choices\x27 => [
                        \x27OAuth 2\x27    => \x27oauth2\x27,
                    ],
                    \x27required\x27          => false,
                    \x27placeholder\x27       => false,
                    \x27data\x27              => \$apiMode,
                ]
            );
        }

        \$builder->add(
            \x27name\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.name\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
            ]
        );

        \$arrayStringTransformer = new Transformers\\ArrayStringTransformer();
        \$builder->add(
            \$builder->create(
                \x27redirectUris\x27,
                TextType::class,
                [
                    \x27label\x27      => \x27mautic.api.client.redirecturis\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.api.client.form.help.requesturis\x27,
                    ],
                ]
            )
                ->addViewTransformer(\$arrayStringTransformer)
        );

        \$builder->add(
            \x27publicId\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.api.client.form.clientid\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27disabled\x27   => true,
                \x27required\x27   => false,
                \x27mapped\x27     => false,
                \x27data\x27       => \$options[\x27data\x27]->getPublicId(),
            ]
        );

        \$builder->add(
            \x27secret\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.api.client.form.clientsecret\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27disabled\x27   => true,
                \x27required\x27   => false,
            ]
        );

        \$builder->addEventListener(
            FormEvents::POST_SUBMIT,
            function (FormEvent \$event): void {
                \$form = \$event->getForm();
                \$data = \$event->getData();

                if (\$form->has(\x27redirectUris\x27)) {
                    foreach (\$data->getRedirectUris() as \$uri) {
                        \$urlConstraint          = new OAuthCallback();
                        \$urlConstraint->message = \$this->translator->trans(
                            \x27mautic.api.client.redirecturl.invalid\x27,
                            [\x27%url%\x27 => \$uri],
                            \x27validators\x27
                        );

                        \$errors = \$this->validator->validate(\$uri, \$urlConstraint);

                        foreach (\$errors as \$error) {
                            \$form[\x27redirectUris\x27]->addError(new FormError(\$error->getMessage()));
                        }
                    }
                }
            }
        );

        \$builder->add(\x27buttons\x27, FormButtonsType::class);

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$dataClass = Client::class;
        \$resolver->setDefaults(
            [
                \x27data_class\x27 => \$dataClass,
            ]
        );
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
        return "@bundles/ApiBundle/Form/Type/ClientType.php";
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
        return new Source("", "@bundles/ApiBundle/Form/Type/ClientType.php", "/var/www/html/mautic/app/bundles/ApiBundle/Form/Type/ClientType.php");
    }
}
