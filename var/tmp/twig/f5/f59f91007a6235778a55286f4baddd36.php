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

/* @bundles/DashboardBundle/Form/Type/UploadType.php */
class __TwigTemplate_c0c9cc35ed18dce1747ae28e9022c2bd extends Template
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

namespace Mautic\\DashboardBundle\\Form\\Type;

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\FileType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\SubmitType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
class UploadType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27file\x27,
            FileType::class,
            [
                \x27label\x27 => \x27mautic.lead.import.file\x27,
                \x27attr\x27  => [
                    \x27accept\x27 => \x27.json\x27,
                    \x27class\x27  => \x27form-control\x27,
                ],
            ]
        );

        \$builder->add(
            \x27start\x27,
            SubmitType::class,
            [
                \x27attr\x27 => [
                    \x27class\x27   => \x27btn btn-primary\x27,
                    \x27icon\x27    => \x27ri-upload-line\x27,
                    \x27onclick\x27 => \"mQuery(this).prop(\x27disabled\x27, true); mQuery(\x27form[name=\\\x27dashboard_upload\\\x27]\x27).submit();\",
                ],
                \x27label\x27 => \x27mautic.lead.import.upload\x27,
            ]);
        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function getBlockPrefix(): string
    {
        return \x27dashboard_upload\x27;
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
        return "@bundles/DashboardBundle/Form/Type/UploadType.php";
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
        return new Source("", "@bundles/DashboardBundle/Form/Type/UploadType.php", "/var/www/html/mautic/app/bundles/DashboardBundle/Form/Type/UploadType.php");
    }
}
