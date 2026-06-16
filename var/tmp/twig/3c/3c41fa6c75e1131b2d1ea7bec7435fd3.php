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

/* @bundles/AssetBundle/Form/Type/AssetType.php */
class __TwigTemplate_2b6dfb6614b7e09476fd5c54420e36e7 extends Template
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

namespace Mautic\\AssetBundle\\Form\\Type;

use Mautic\\AssetBundle\\Entity\\Asset;
use Mautic\\AssetBundle\\Model\\AssetModel;
use Mautic\\CategoryBundle\\Form\\Type\\CategoryListType;
use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\EventListener\\FormExitSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\ButtonGroupType;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\PublishDownDateType;
use Mautic\\CoreBundle\\Form\\Type\\PublishUpDateType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\CoreBundle\\Loader\\ParameterLoader;
use Mautic\\ProjectBundle\\Form\\Type\\ProjectType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\LocaleType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Validator\\Constraints\\Callback;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Component\\Validator\\Context\\ExecutionContextInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<Asset>
 */
class AssetType extends AbstractType
{
    public function __construct(
        private TranslatorInterface \$translator,
        private AssetModel \$assetModel,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new CleanFormSubscriber([\x27description\x27 => \x27html\x27]));
        \$builder->addEventSubscriber(new FormExitSubscriber(\x27asset.asset\x27, \$options));

        \$builder->add(\x27storageLocation\x27, ButtonGroupType::class, [
            \x27label\x27   => \x27mautic.asset.asset.form.storageLocation\x27,
            \x27choices\x27 => [
                \x27mautic.asset.asset.form.storageLocation.local\x27  => \x27local\x27,
                \x27mautic.asset.asset.form.storageLocation.remote\x27 => \x27remote\x27,
            ],
            \x27attr\x27              => [
                \x27onchange\x27 => \x27Mautic.changeAssetStorageLocation();\x27,
            ],
        ]);

        \$maxUploadSize = \$this->assetModel->getMaxUploadSize(\x27\x27, true);
        \$builder->add(
            \x27tempName\x27,
            HiddenType::class,
            [
                \x27label\x27       => \$this->translator->trans(\x27mautic.asset.asset.form.file.upload\x27, [\x27%max%\x27 => \$maxUploadSize]),
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27required\x27    => false,
                \x27constraints\x27 => [
                    new Callback([\$this, \x27validateExtension\x27]),
                ],
            ]
        );

        \$builder->add(
            \x27originalFileName\x27,
            HiddenType::class,
            [
                \x27required\x27    => false,
                \x27constraints\x27 => [
                    new Callback([\$this, \x27validateExtension\x27]),
                ],
            ],
        );
        \$builder->add(
            \x27disallow\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.asset.asset.form.disallow.crawlers\x27,
                \x27attr\x27  => [
                    \x27tooltip\x27      => \x27mautic.asset.asset.form.disallow.crawlers.descr\x27,
                    \x27data-show-on\x27 => \x27{\"asset_storageLocation_0\":\"checked\"}\x27,
                ],
                \x27data\x27=> empty(\$options[\x27data\x27]->getDisallow()) ? false : true,
            ]
        );

        \$builder->add(
            \x27remotePath\x27,
            TextType::class,
            [
                \x27label\x27       => \x27mautic.asset.asset.form.remotePath\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27    => false,
            ]
        );

        \$builder->add(
            \x27title\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.title\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
            ]
        );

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

        \$builder->add(
            \x27category\x27,
            CategoryListType::class,
            [
                \x27bundle\x27 => \x27asset\x27,
            ]
        );

        \$builder->add(\x27projects\x27, ProjectType::class);

        \$builder->add(\x27language\x27, LocaleType::class, [
            \x27label\x27      => \x27mautic.core.language\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [
                \x27class\x27   => \x27form-control\x27,
                \x27tooltip\x27 => \x27mautic.asset.asset.form.language.help\x27,
            ],
            \x27required\x27    => true,
            \x27constraints\x27 => [
                new NotBlank(
                    [
                        \x27message\x27 => \x27mautic.core.value.required\x27,
                    ]
                ),
            ],
        ]);

        \$builder->add(\x27isPublished\x27, YesNoButtonGroupType::class, [
            \x27label\x27 => \x27mautic.core.form.available\x27,
        ]);
        \$builder->add(\x27publishUp\x27, PublishUpDateType::class);
        \$builder->add(\x27publishDown\x27, PublishDownDateType::class);

        \$builder->add(
            \x27tempId\x27,
            HiddenType::class,
            [
                \x27required\x27 => false,
            ]
        );

        \$builder->add(\x27buttons\x27, FormButtonsType::class, []);

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    /**
     * @param Asset|string|null \$object
     */
    public function validateExtension(\$object, ExecutionContextInterface \$context): void
    {
        if (empty(\$object)) {
            return;
        }
        \$parameters = (new ParameterLoader())->getParameterBag();
        \$extensions = \$parameters->get(\x27allowed_extensions\x27);
        \$fileName   = \$object;
        if (!is_string(\$object) && \$object instanceof Asset) {
            \$fileName = \$object->getOriginalFileName();
        }
        \$fileExtension    = pathinfo(\$fileName, PATHINFO_EXTENSION);
        if (!in_array(strtolower(\$fileExtension), array_map(\x27strtolower\x27, \$extensions), true)) {
            \$context->buildViolation(\x27mautic.asset.asset.error.file.extension\x27, [
                \x27%fileExtension%\x27=> \$fileExtension,
                \x27%extensions%\x27   => implode(\x27, \x27, \$extensions),
            ])
                ->atPath(\x27file\x27)
                ->setTranslationDomain(\x27validators\x27)
                ->addViolation();
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([\x27data_class\x27 => Asset::class]);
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
        return "@bundles/AssetBundle/Form/Type/AssetType.php";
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
        return new Source("", "@bundles/AssetBundle/Form/Type/AssetType.php", "/var/www/html/mautic/app/bundles/AssetBundle/Form/Type/AssetType.php");
    }
}
