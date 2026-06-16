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

/* @bundles/CampaignBundle/Form/Type/CampaignImportType.php */
class __TwigTemplate_fe558be6b03290fa2b65fca490a3dad7 extends Template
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

declare(strict_types=1);

namespace Mautic\\CampaignBundle\\Form\\Type;

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\FileType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\SubmitType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
final class CampaignImportType extends AbstractType
{
    /**
     * Build the form fields for importing campaign data.
     *
     * @param FormBuilderInterface \$builder The form builder
     * @param array<string, mixed> \$options The form options
     */
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27campaignFile\x27,
            FileType::class,
            [
                \x27required\x27 => true,
                \x27mapped\x27   => false,
                \x27attr\x27     => [
                    \x27class\x27  => \x27form-control\x27,
                    \x27accept\x27 => \x27.zip\x27,
                ],
            ]
        );

        \$builder->add(
            \x27start\x27,
            SubmitType::class,
            [
                \x27label\x27 => \x27mautic.campaign.campaign.import.upload.button\x27,
                \x27attr\x27  => [
                    \x27class\x27 => \x27btn btn-tertiary btn-sm\x27,
                    \x27icon\x27  => \x27ri-import-line\x27,
                ],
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
        return "@bundles/CampaignBundle/Form/Type/CampaignImportType.php";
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
        return new Source("", "@bundles/CampaignBundle/Form/Type/CampaignImportType.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Form/Type/CampaignImportType.php");
    }
}
