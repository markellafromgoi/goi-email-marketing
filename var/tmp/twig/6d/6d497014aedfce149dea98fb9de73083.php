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

/* @bundles/LeadBundle/Form/Type/LeadImportType.php */
class __TwigTemplate_771fbcebc8f2bb5d6ba541794bec3e7a extends Template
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

use Mautic\\CoreBundle\\Form\\Validator\\Constraints\\FileEncoding as EncodingValidation;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\FileType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\SubmitType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\File;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<mixed>
 */
class LeadImportType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27file\x27,
            FileType::class,
            [
                \x27label\x27 => \x27mautic.lead.import.file\x27,
                \x27attr\x27  => [
                    \x27accept\x27 => \x27.csv\x27,
                    \x27class\x27  => \x27form-control\x27,
                ],
                \x27constraints\x27 => [
                    new File(
                        [
                            \x27mimeTypes\x27        => [\x27text/*\x27, \x27application/octet-stream\x27, \x27application/csv\x27],
                            \x27mimeTypesMessage\x27 => \x27mautic.core.invalid_file_type\x27,
                        ]
                    ),
                    new EncodingValidation(
                        [
                            \x27encodingFormat\x27        => [\x27UTF-8\x27],
                            \x27encodingFormatMessage\x27 => \x27mautic.core.invalid_file_encoding\x27,
                        ]
                    ),
                    new NotBlank(
                        [\x27message\x27 => \x27mautic.import.file.required\x27]
                    ),
                ],
                \x27error_bubbling\x27 => true,
            ]
        );

        \$constraints = [
            new NotBlank(
                [\x27message\x27 => \x27mautic.core.value.required\x27]
            ),
        ];

        \$default = (empty(\$options[\x27data\x27][\x27delimiter\x27])) ? \x27,\x27 : htmlspecialchars(\$options[\x27data\x27][\x27delimiter\x27]);
        \$builder->add(
            \x27delimiter\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.lead.import.delimiter\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.lead.import.delimiter.help\x27,
                ],
                \x27data\x27        => \$default,
                \x27constraints\x27 => \$constraints,
            ]
        );

        \$default = (empty(\$options[\x27data\x27][\x27enclosure\x27])) ? \x27\"\x27 : htmlspecialchars(\$options[\x27data\x27][\x27enclosure\x27]);
        \$builder->add(
            \x27enclosure\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.lead.import.enclosure\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.lead.import.enclosure.help\x27,
                ],
                \x27data\x27        => \$default,
                \x27constraints\x27 => \$constraints,
            ]
        );

        \$default = (empty(\$options[\x27data\x27][\x27escape\x27])) ? \x27\\\\\x27 : \$options[\x27data\x27][\x27escape\x27];
        \$builder->add(
            \x27escape\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.lead.import.escape\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.lead.import.escape.help\x27,
                ],
                \x27data\x27        => \$default,
                \x27constraints\x27 => \$constraints,
            ]
        );

        \$default = (empty(\$options[\x27data\x27][\x27batchlimit\x27])) ? 100 : (int) \$options[\x27data\x27][\x27batchlimit\x27];
        \$builder->add(
            \x27batchlimit\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.lead.import.batchlimit\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.lead.import.batchlimit_tooltip\x27,
                ],
                \x27data\x27        => \$default,
                \x27constraints\x27 => \$constraints,
            ]
        );

        \$builder->add(
            \x27start\x27,
            SubmitType::class,
            [
                \x27attr\x27 => [
                    \x27class\x27   => \x27btn btn-tertiary\x27,
                    \x27icon\x27    => \x27ri-import-line\x27,
                    \x27onclick\x27 => \"mQuery(this).prop(\x27disabled\x27, true); mQuery(\x27form[name=\\\x27lead_import\\\x27]\x27).submit();\",
                ],
                \x27label\x27 => \x27mautic.lead.import.upload\x27,
            ]
        );

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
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
        return "@bundles/LeadBundle/Form/Type/LeadImportType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/LeadImportType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/LeadImportType.php");
    }
}
