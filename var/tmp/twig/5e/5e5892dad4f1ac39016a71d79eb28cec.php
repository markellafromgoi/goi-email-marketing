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

/* @bundles/PageBundle/Form/Type/CampaignEventPageHitType.php */
class __TwigTemplate_12722a26310d0dc4ab5e009e327ec3a4 extends Template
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

namespace Mautic\\PageBundle\\Form\\Type;

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<array<mixed>>
 */
class CampaignEventPageHitType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(\x27pages\x27, PageListType::class, [
            \x27label\x27      => \x27mautic.page.campaign.event.form.pages\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [
                \x27class\x27   => \x27form-control\x27,
                \x27tooltip\x27 => \x27mautic.page.campaign.event.form.pages.descr\x27,
            ],
        ]);

        \$builder->add(\x27url\x27, TextType::class, [
            \x27label\x27      => \x27mautic.page.campaign.event.form.url\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27required\x27   => false,
            \x27attr\x27       => [
                \x27class\x27   => \x27form-control\x27,
                \x27tooltip\x27 => \x27mautic.page.campaign.event.form.url.descr\x27,
            ],
        ]);

        \$builder->add(\x27referer\x27, TextType::class, [
            \x27label\x27      => \x27mautic.page.campaign.event.form.referer\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27required\x27   => false,
            \x27attr\x27       => [
                \x27class\x27   => \x27form-control\x27,
                \x27tooltip\x27 => \x27mautic.page.campaign.event.form.referer.descr\x27,
            ],
        ]);
    }

    public function getBlockPrefix(): string
    {
        return \x27campaignevent_pagehit\x27;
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
        return "@bundles/PageBundle/Form/Type/CampaignEventPageHitType.php";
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
        return new Source("", "@bundles/PageBundle/Form/Type/CampaignEventPageHitType.php", "/var/www/html/mautic/app/bundles/PageBundle/Form/Type/CampaignEventPageHitType.php");
    }
}
