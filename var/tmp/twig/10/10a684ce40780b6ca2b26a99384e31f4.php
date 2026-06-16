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

/* @bundles/EmailBundle/Form/Type/EmailToUserType.php */
class __TwigTemplate_c27243290ec86168aad8d7f06a6a9174 extends Template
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

namespace Mautic\\EmailBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\EmailBundle\\Validator\\EmailOrEmailTokenList;
use Mautic\\UserBundle\\Form\\Type\\UserListType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class EmailToUserType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(\x27useremail\x27,
            EmailSendType::class, [
                \x27label\x27 => \x27mautic.email.emails\x27,
                \x27attr\x27  => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.choose.emails_descr\x27,
                    \x27email\x27   => isset(\$options[\x27data\x27]) && isset(\$options[\x27data\x27][\x27useremail\x27]) && isset(\$options[\x27data\x27][\x27useremail\x27][\x27email\x27]) ? \$options[\x27data\x27][\x27useremail\x27][\x27email\x27] : null,
                ],
                \x27update_select\x27 => empty(\$options[\x27update_select\x27]) ? \x27formaction_properties_useremail_email\x27 : \$options[\x27update_select\x27],
            ]
        );

        \$builder->add(
            \x27user_id\x27,
            UserListType::class,
            [
                \x27label\x27      => \x27mautic.email.form.users\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.help.autocomplete\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27to_owner\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.form.action.send.email.to.owner\x27,
                \x27data\x27  => \$options[\x27data\x27][\x27to_owner\x27] ?? false,
            ]
        );

        \$builder->add(
            \x27to\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.send.email.to\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27       => \x27form-control\x27,
                    \x27placeholder\x27 => \x27mautic.core.optional\x27,
                    \x27tooltip\x27     => \x27mautic.core.send.email.to.multiple.addresses\x27,
                ],
                \x27required\x27    => false,
                \x27constraints\x27 => new EmailOrEmailTokenList(),
            ]
        );

        \$builder->add(
            \x27cc\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.send.email.cc\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27       => \x27form-control\x27,
                    \x27placeholder\x27 => \x27mautic.core.optional\x27,
                    \x27tooltip\x27     => \x27mautic.core.send.email.to.multiple.addresses\x27,
                ],
                \x27required\x27    => false,
                \x27constraints\x27 => new EmailOrEmailTokenList(),
            ]
        );

        \$builder->add(
            \x27bcc\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.send.email.bcc\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27       => \x27form-control\x27,
                    \x27placeholder\x27 => \x27mautic.core.optional\x27,
                    \x27tooltip\x27     => \x27mautic.core.send.email.to.multiple.addresses\x27,
                ],
                \x27required\x27    => false,
                \x27constraints\x27 => new EmailOrEmailTokenList(),
            ]
        );
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27label\x27 => false,
        ]);

        \$resolver->setDefined([\x27update_select\x27]);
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
        return "@bundles/EmailBundle/Form/Type/EmailToUserType.php";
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
        return new Source("", "@bundles/EmailBundle/Form/Type/EmailToUserType.php", "/var/www/html/mautic/app/bundles/EmailBundle/Form/Type/EmailToUserType.php");
    }
}
