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

/* @bundles/FormBundle/Form/Type/SubmitActionRepostType.php */
class __TwigTemplate_9c7f987138a671749d70e1d0d44d7731 extends Template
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

namespace Mautic\\FormBundle\\Form\\Type;

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\EmailType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\UrlType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\Email;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Component\\Validator\\Constraints\\Url;

/**
 * @extends AbstractType<mixed>
 */
class SubmitActionRepostType extends AbstractType
{
    use FormFieldTrait;

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27post_url\x27,
            UrlType::class,
            [
                \x27label\x27      => \x27mautic.form.action.repost.post_url\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27preaddon\x27 => \x27ri-earth-line\x27,
                ],
                \x27constraints\x27 => [
                    new NotBlank(
                        [
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                    new Url(
                        [
                            \x27message\x27 => \x27mautic.core.valid_url_required\x27,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27authorization_header\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.form.action.repost.authorization_header\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.form.action.repost.authorization_header.tooltip\x27,
                    \x27preaddon\x27 => \x27ri-lock-fill\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27failure_email\x27,
            EmailType::class,
            [
                \x27label\x27      => \x27mautic.form.action.repost.failure_email\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.form.action.repost.failure_email.tooltip\x27,
                    \x27preaddon\x27 => \x27ri-mail-line\x27,
                ],
                \x27required\x27    => false,
                \x27constraints\x27 => new Email(
                    [
                        \x27message\x27 => \x27mautic.core.email.required\x27,
                    ]
                ),
            ]
        );

        \$fields = \$this->getFormFields(\$options[\x27attr\x27][\x27data-formid\x27], false);

        foreach (\$fields as \$alias => \$label) {
            \$builder->add(
                \$alias,
                TextType::class,
                [
                    \x27label\x27      => \$label.\" (\$alias)\",
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27 => \x27form-control\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );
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
        return "@bundles/FormBundle/Form/Type/SubmitActionRepostType.php";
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
        return new Source("", "@bundles/FormBundle/Form/Type/SubmitActionRepostType.php", "/var/www/html/mautic/app/bundles/FormBundle/Form/Type/SubmitActionRepostType.php");
    }
}
