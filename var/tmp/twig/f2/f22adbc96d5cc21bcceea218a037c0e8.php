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

/* @bundles/LeadBundle/Form/Type/DeviceType.php */
class __TwigTemplate_dc823da718c19ebf87846f4e4a3979bf extends Template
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

namespace Mautic\\LeadBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\LeadBundle\\Entity\\LeadDevice;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<LeadDevice>
 */
class DeviceType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(\x27device\x27, TextType::class);
        \$builder->add(\x27deviceOsName\x27, TextType::class);
        \$builder->add(\x27deviceOsShortName\x27, TextType::class);
        \$builder->add(\x27deviceOsVersion\x27, TextType::class);
        \$builder->add(\x27deviceOsPlatform\x27, TextType::class);
        \$builder->add(\x27deviceModel\x27, TextType::class);
        \$builder->add(\x27deviceBrand\x27, TextType::class);

        \$builder->add(
            \x27buttons\x27,
            FormButtonsType::class,
            [
                \x27apply_text\x27 => false,
                \x27save_text\x27  => \x27mautic.core.form.save\x27,
            ]
        );

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27data_class\x27 => LeadDevice::class,
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27leaddevice\x27;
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
        return "@bundles/LeadBundle/Form/Type/DeviceType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/DeviceType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/DeviceType.php");
    }
}
