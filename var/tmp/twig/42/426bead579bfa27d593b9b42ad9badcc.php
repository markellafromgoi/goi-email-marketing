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

/* @bundles/UserBundle/Form/Type/ConfigType.php */
class __TwigTemplate_bddf0b04ecd6e417b8180575c00565e8 extends Template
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

namespace Mautic\\UserBundle\\Form\\Type;

use Mautic\\ConfigBundle\\Form\\Type\\ConfigFileType;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\PasswordType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Component\\Validator\\Constraints\\File;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<array<mixed>>
 */
class ConfigType extends AbstractType
{
    public function __construct(
        protected CoreParametersHelper \$parameters,
        protected TranslatorInterface \$translator,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$samlEntityIdChoices = [\x27\x27, rtrim(\$this->parameters->get(\x27mautic.site_url\x27), \x27/\x27)];
        if (!empty(\$this->parameters->get(\x27mautic.subdomain_url\x27))) {
            \$samlEntityIdChoices[] = rtrim(\$this->parameters->get(\x27mautic.subdomain_url\x27), \x27/\x27);
        }
        \$builder->add(\x27saml_idp_entity_id\x27, ChoiceType::class,
            [
                \x27choices\x27    => array_combine(\$samlEntityIdChoices, \$samlEntityIdChoices),
                \x27label\x27      => \x27mautic.user.config.form.saml.idp_entity_id_label\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27required\x27   => true,
                \x27multiple\x27   => false,
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
            ]);

        \$builder->add(
            \x27saml_idp_metadata\x27,
            ConfigFileType::class,
            [
                \x27label\x27      => \x27mautic.user.config.form.saml.idp.metadata\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.user.config.form.saml.idp.metadata.tooltip\x27,
                    \x27rows\x27    => 10,
                ],
                \x27required\x27    => false,
                \x27constraints\x27 => [
                    new File(
                        [
                            \x27mimeTypes\x27        => [\x27text/plain\x27, \x27text/xml\x27, \x27application/xml\x27],
                            \x27mimeTypesMessage\x27 => \x27mautic.core.invalid_file_type\x27,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27saml_idp_own_certificate\x27,
            ConfigFileType::class,
            [
                \x27label\x27      => \x27mautic.user.config.form.saml.idp.own_certificate\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.user.config.form.saml.idp.own_certificate.tooltip\x27,
                ],
                \x27required\x27    => false,
                \x27constraints\x27 => [
                    new File(
                        [
                            \x27mimeTypes\x27        => [\x27text/plain\x27],
                            \x27mimeTypesMessage\x27 => \x27mautic.core.invalid_file_type\x27,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27saml_idp_own_private_key\x27,
            ConfigFileType::class,
            [
                \x27label\x27      => \x27mautic.user.config.form.saml.idp.own_private_key\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.user.config.form.saml.idp.own_private_key.tooltip\x27,
                ],
                \x27required\x27    => false,
                \x27constraints\x27 => [
                    new File(
                        [
                            \x27mimeTypes\x27        => [\x27text/plain\x27],
                            \x27mimeTypesMessage\x27 => \x27mautic.core.invalid_file_type\x27,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27saml_idp_own_password\x27,
            PasswordType::class,
            [
                \x27label\x27      => \x27mautic.user.config.form.saml.idp.own_password\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.user.config.form.saml.idp.own_password.tooltip\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27saml_idp_email_attribute\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.user.config.form.saml.idp.attribute_email\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27empty_data\x27 => \x27EmailAddress\x27,
            ]
        );

        \$builder->add(
            \x27saml_idp_username_attribute\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.user.config.form.saml.idp.attribute_username\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27saml_idp_firstname_attribute\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.user.config.form.saml.idp.attribute_firstname\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27empty_data\x27 => \x27FirstName\x27,
            ]
        );

        \$builder->add(
            \x27saml_idp_lastname_attribute\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.user.config.form.saml.idp.attribute_lastname\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27empty_data\x27 => \x27LastName\x27,
            ]
        );

        \$builder->add(
            \x27saml_idp_default_role\x27,
            RoleListType::class,
            [
                \x27label\x27      => \x27mautic.user.config.form.saml.idp.default_role\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27            => \x27form-control\x27,
                    \x27data-placeholder\x27 => \$this->translator->trans(\x27mautic.user.config.form.saml.idp.disable_creation\x27),
                    \x27tooltip\x27          => \x27mautic.user.config.form.saml.idp.default_role.tooltip\x27,
                ],
                \x27required\x27    => false,
                \x27placeholder\x27 => \x27\x27,
            ]
        );
    }

    public function buildView(FormView \$view, FormInterface \$form, array \$options): void
    {
        \$view->vars[\x27entityId\x27] = \$this->parameters->get(\x27mautic.saml_idp_entity_id\x27);
    }

    public function getBlockPrefix(): string
    {
        return \x27userconfig\x27;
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
        return "@bundles/UserBundle/Form/Type/ConfigType.php";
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
        return new Source("", "@bundles/UserBundle/Form/Type/ConfigType.php", "/var/www/html/mautic/app/bundles/UserBundle/Form/Type/ConfigType.php");
    }
}
