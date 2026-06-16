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

/* @bundles/CoreBundle/Form/ToBcBccFieldsTrait.php */
class __TwigTemplate_41127ae71d8f097b7e99929422f32ffa extends Template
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

namespace Mautic\\CoreBundle\\Form;

use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\Email;

trait ToBcBccFieldsTrait
{
    protected function addToBcBccFields(FormBuilderInterface \$builder)
    {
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
                \x27constraints\x27 => new Email(
                    [
                        \x27message\x27 => \x27mautic.core.email.required\x27,
                    ]
                ),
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
                \x27constraints\x27 => new Email(
                    [
                        \x27message\x27 => \x27mautic.core.email.required\x27,
                    ]
                ),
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
                \x27constraints\x27 => new Email(
                    [
                        \x27message\x27 => \x27mautic.core.email.required\x27,
                    ]
                ),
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
        return "@bundles/CoreBundle/Form/ToBcBccFieldsTrait.php";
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
        return new Source("", "@bundles/CoreBundle/Form/ToBcBccFieldsTrait.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/ToBcBccFieldsTrait.php");
    }
}
