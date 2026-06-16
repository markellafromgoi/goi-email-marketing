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

/* @bundles/FormBundle/Form/Type/FormFieldFileType.php */
class __TwigTemplate_0edfead8a9a8851231bfa9d152a7fa9c extends Template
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

use Mautic\\CoreBundle\\Form\\DataTransformer\\ArrayStringTransformer;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\FileHelper;
use Mautic\\FormBundle\\Validator\\Constraint\\FileExtensionConstraint;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\LessThanOrEqual;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<mixed>
 */
class FormFieldFileType extends AbstractType
{
    public const PROPERTY_ALLOWED_FILE_EXTENSIONS = \x27allowed_file_extensions\x27;

    public const PROPERTY_ALLOWED_FILE_SIZE       = \x27allowed_file_size\x27;

    public const PROPERTY_PREFERED_PROFILE_IMAGE  = \x27profile_image\x27;

    public function __construct(
        private CoreParametersHelper \$coreParametersHelper,
        private TranslatorInterface \$translator,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        if (empty(\$options[\x27data\x27][self::PROPERTY_ALLOWED_FILE_EXTENSIONS])) {
            \$options[\x27data\x27][self::PROPERTY_ALLOWED_FILE_EXTENSIONS] = \$this->coreParametersHelper->get(\x27allowed_extensions\x27);
        }
        if (empty(\$options[\x27data\x27][self::PROPERTY_ALLOWED_FILE_SIZE])) {
            \$options[\x27data\x27][self::PROPERTY_ALLOWED_FILE_SIZE] = \$this->coreParametersHelper->get(\x27max_size\x27);
        }

        \$arrayStringTransformer = new ArrayStringTransformer();
        \$builder->add(
            \$builder->create(
                self::PROPERTY_ALLOWED_FILE_EXTENSIONS,
                TextareaType::class,
                [
                    \x27label\x27      => \x27mautic.form.field.file.allowed_extensions\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27required\x27   => false,
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.form.field.file.tooltip.allowed_extensions\x27,
                    ],
                    \x27data\x27        => \$options[\x27data\x27][self::PROPERTY_ALLOWED_FILE_EXTENSIONS],
                    \x27constraints\x27 => [new FileExtensionConstraint()],
                ]
            )->addViewTransformer(\$arrayStringTransformer)
        );

        \$maxUploadSize = FileHelper::getMaxUploadSizeInMegabytes();
        \$builder->add(
            self::PROPERTY_ALLOWED_FILE_SIZE,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.form.field.file.allowed_size\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27required\x27   => false,
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \$this->translator->trans(\x27mautic.form.field.file.tooltip.allowed_size\x27, [\x27%uploadSize%\x27 => \$maxUploadSize]),
                ],
                \x27data\x27        => \$options[\x27data\x27][self::PROPERTY_ALLOWED_FILE_SIZE],
                \x27constraints\x27 => [new LessThanOrEqual([\x27value\x27 => \$maxUploadSize])],
            ]
        );

        \$builder->add(
            \x27public\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.form.field.file.public\x27,
            ]
        );

        \$builder->add(
            self::PROPERTY_PREFERED_PROFILE_IMAGE,
            YesNoButtonGroupType::class,
            [
                \x27label\x27       => \x27mautic.form.field.file.set_as_profile_image\x27,
                \x27data\x27        => \$options[\x27data\x27][self::PROPERTY_PREFERED_PROFILE_IMAGE] ?? false,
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
        return "@bundles/FormBundle/Form/Type/FormFieldFileType.php";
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
        return new Source("", "@bundles/FormBundle/Form/Type/FormFieldFileType.php", "/var/www/html/mautic/app/bundles/FormBundle/Form/Type/FormFieldFileType.php");
    }
}
