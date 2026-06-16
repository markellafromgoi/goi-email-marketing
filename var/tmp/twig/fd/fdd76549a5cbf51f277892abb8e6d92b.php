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

/* @bundles/EmailBundle/Form/Type/EmailUtmTagsType.php */
class __TwigTemplate_dee35cb6b77eb9ab75f03da701c4dbde extends Template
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

use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\LeadBundle\\Validator\\Constraints\\Length;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
class EmailUtmTagsType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27utmSource\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.email.campaign_source\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27utmMedium\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.email.campaign_medium\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27utmCampaign\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.email.campaign_name\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27utmContent\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.email.campaign_content\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27required\x27          => false,
                \x27constraints\x27       => new Length([\x27max\x27 => ClassMetadataBuilder::MAX_VARCHAR_INDEXED_LENGTH]),
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27utm_tags\x27;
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
        return "@bundles/EmailBundle/Form/Type/EmailUtmTagsType.php";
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
        return new Source("", "@bundles/EmailBundle/Form/Type/EmailUtmTagsType.php", "/var/www/html/mautic/app/bundles/EmailBundle/Form/Type/EmailUtmTagsType.php");
    }
}
