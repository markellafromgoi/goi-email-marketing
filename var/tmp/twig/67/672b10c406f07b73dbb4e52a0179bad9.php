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

/* @bundles/CoreBundle/Form/Type/AbstractFormStandardType.php */
class __TwigTemplate_315161711ef14f1c2a3784263c9acb91 extends Template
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

namespace Mautic\\CoreBundle\\Form\\Type;

use Mautic\\CategoryBundle\\Form\\Type\\CategoryListType;
use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\EventListener\\FormExitSubscriber;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\LocaleType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
abstract class AbstractFormStandardType extends AbstractType
{
    /**
     * @var CorePermissions
     */
    protected \$security;

    public function setSecurity(CorePermissions \$security): void
    {
        \$this->security = \$security;
    }

    /**
     * @throws \\Exception
     */
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        if (!isset(\$options[\x27data\x27])) {
            throw new \\Exception(\x27\$options[\\\x27data\\\x27] must be defined\x27);
        }

        \$masks = [\x27description\x27 => \x27strict_html\x27];
        if (isset(\$options[\x27clean_masks\x27])) {
            \$masks = array_merge(\$masks, \$options[\x27clean_masks\x27]);
        }
        \$builder->addEventSubscriber(new CleanFormSubscriber(\$masks));

        if (isset(\$options[\x27model_name\x27]) && method_exists(\$options[\x27data\x27], \x27getCheckedOutBy\x27)) {
            \$builder->addEventSubscriber(new FormExitSubscriber(\$options[\x27model_name\x27], \$options));
        }

        if (!\$builder->has(\x27name\x27) && method_exists(\$options[\x27data\x27], \x27getName\x27)) {
            \$builder->add(
                \x27name\x27,
                TextType::class,
                [
                    \x27label\x27      => \x27mautic.core.name\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                ]
            );
        }

        if (!\$builder->has(\x27description\x27) && method_exists(\$options[\x27data\x27], \x27getDescription\x27)) {
            \$builder->add(
                \x27description\x27,
                TextareaType::class,
                [
                    \x27label\x27      => \x27mautic.core.description\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [\x27class\x27 => \x27form-control editor\x27],
                    \x27required\x27   => false,
                ]
            );
        }

        if (!\$builder->has(\x27category\x27) && method_exists(\$options[\x27data\x27], \x27getCategory\x27)) {
            \$builder->add(
                \x27category\x27,
                CategoryListType::class,
                [
                    \x27bundle\x27 => \$options[\x27category_bundle\x27] ?? \x27global\x27,
                ]
            );
        }

        if (!\$builder->has(\x27isPublished\x27) && method_exists(\$options[\x27data\x27], \x27getIsPublished\x27)) {
            \$readonly = false;
            \$data     = \$options[\x27data\x27]->isPublished(false);

            if (\$this->security instanceof CorePermissions && isset(\$options[\x27permission_base\x27])) {
                if (!empty(\$options[\x27data\x27]) && \$options[\x27data\x27]->getId()) {
                    \$readonly = !\$this->security->hasEntityAccess(
                        \$options[\x27permission_base\x27].\x27:publishown\x27,
                        \$options[\x27permission_base\x27].\x27:publishother\x27,
                        \$options[\x27data\x27]->getCreatedBy()
                    );
                } elseif (!\$this->security->isGranted(\$options[\x27permission_base\x27].\x27:publishown\x27)) {
                    \$readonly = true;
                    \$data     = false;
                } else {
                    \$readonly = false;
                    \$data     = true;
                }
            }

            \$builder->add(
                \x27isPublished\x27,
                YesNoButtonGroupType::class,
                [
                    \x27label\x27 => \x27mautic.core.form.available\x27,
                    \x27data\x27  => \$data,
                    \x27attr\x27  => [
                        \x27readonly\x27 => \$readonly,
                    ],
                ]
            );

            if (!\$builder->has(\x27publishUp\x27) && method_exists(\$options[\x27data\x27], \x27getPublishUp\x27)) {
                \$builderOptions = [
                    \x27attr\x27 => [
                        \x27class\x27       => \x27form-control\x27,
                        \x27data-toggle\x27 => \x27datetime\x27,
                        \x27readonly\x27    => \$readonly,
                    ],
                ];
                \$builder->add(\x27publishUp\x27, PublishUpDateType::class, \$builderOptions);
                \$builder->add(\x27publishDown\x27, PublishDownDateType::class, \$builderOptions);
            }
        }

        if (!\$builder->has(\x27language\x27) && method_exists(\$options[\x27data\x27], \x27getLanguage\x27)) {
            \$builder->add(
                \x27language\x27,
                LocaleType::class,
                [
                    \x27label\x27      => \x27mautic.core.language\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27 => \x27form-control\x27,
                    ],
                    \x27required\x27   => false,
                ]
            );
        }

        \$buttonOptions = \$options[\x27button_options\x27] ?? [];
        if (!empty(\$options[\x27update_select\x27])) {
            if (!\$builder->has(\x27buttons\x27)) {
                \$builder->add(
                    \x27buttons\x27,
                    FormButtonsType::class,
                    array_merge(
                        [\x27apply_text\x27 => false],
                        \$buttonOptions
                    )
                );
            }

            \$builder->add(
                \x27updateSelect\x27,
                HiddenType::class,
                array_merge(
                    [
                        \x27data\x27   => \$options[\x27update_select\x27],
                        \x27mapped\x27 => false,
                    ],
                    \$buttonOptions
                )
            );
        } elseif (!\$builder->has(\x27buttons\x27)) {
            \$builder->add(
                \x27buttons\x27,
                FormButtonsType::class,
                \$buttonOptions
            );
        }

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
        return "@bundles/CoreBundle/Form/Type/AbstractFormStandardType.php";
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
        return new Source("", "@bundles/CoreBundle/Form/Type/AbstractFormStandardType.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/Type/AbstractFormStandardType.php");
    }
}
