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

/* @bundles/CoreBundle/Form/Type/ContentPreviewSettingsType.php */
class __TwigTemplate_b530381e3316d9fe1462adc8af583101 extends Template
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

namespace Mautic\\CoreBundle\\Form\\Type;

use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\PageBundle\\Entity\\Page;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Intl\\Locales;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * Preview settings form used for pages and emails in detail view page.
 */
class ContentPreviewSettingsType extends AbstractType
{
    public const TYPE_EMAIL = \x27email\x27;
    public const TYPE_PAGE  = \x27page\x27;

    private const CHOICE_TYPE_TRANSLATION = \x27translation\x27;
    private const CHOICE_TYPE_VARIANT     = \x27variant\x27;

    public function __construct(private TranslatorInterface \$translator, private CorePermissions \$security, private UserHelper \$userHelper)
    {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$objectId     = \$options[\x27objectId\x27];
        \$translations = \$options[\x27translations\x27];
        \$variants     = \$options[\x27variants\x27];

        \$this->addTranslationOrVariantChoicesElement(\$builder, self::CHOICE_TYPE_TRANSLATION, \$translations, \$objectId);
        \$this->addTranslationOrVariantChoicesElement(\$builder, self::CHOICE_TYPE_VARIANT, \$variants, \$objectId);

        if (\$this->security->isAdmin()
            || \$this->security->hasEntityAccess(
                \x27lead:leads:viewown\x27,
                \x27lead:leads:viewother\x27,
                \$this->userHelper->getUser()->getId()
            )) {
            \$builder->add(
                \x27contact\x27,
                LookupType::class,
                [
                    \x27attr\x27 => [
                        \x27class\x27                => \x27form-control\x27,
                        \x27data-callback\x27        => \x27activatePreviewContactLookupField\x27,
                        \x27data-toggle\x27          => \x27field-lookup\x27,
                        \x27data-lookup-callback\x27 => \x27updatePreviewContactLookupListFilter\x27,
                        \x27data-chosen-lookup\x27   => \x27lead:contactList\x27,
                        \x27placeholder\x27          => \$this->translator->trans(
                            \x27mautic.lead.list.form.startTyping\x27
                        ),
                        \x27data-no-record-message\x27 => \$this->translator->trans(
                            \x27mautic.core.form.nomatches\x27
                        ),
                    ],
                ]
            );
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27type\x27         => null,
                \x27objectId\x27     => null,
                \x27translations\x27 => null,
                \x27variants\x27     => null,
            ]
        );

        \$resolver->setRequired([\x27type\x27, \x27objectId\x27]);
        \$resolver->addAllowedValues(\x27type\x27, [self::TYPE_PAGE, self::TYPE_EMAIL]);
        \$resolver->addAllowedTypes(\x27objectId\x27, \x27int\x27);
    }

    /**
     * @param mixed[] \$variants
     */
    private function addTranslationOrVariantChoicesElement(
        FormBuilderInterface \$builder,
        string \$type,
        array \$variants,
        int \$objectId,
    ): void {
        if (!count(\$variants[\x27children\x27])) {
            return;
        }

        /** @var Email|Page */
        \$child = \$variants[\x27parent\x27];

        \$variantChoices = [
            // The first will be parent one
            \$this->addOrderNoToChoiceName(\$child, \$type) => \$child->getId(),
        ];

        /** @var Email|Page \$child */
        foreach (\$variants[\x27children\x27] as \$child) {
            // Add children
            \$variantChoices[\$this->addOrderNoToChoiceName(\$child, \$type)] = \$child->getId();
        }

        \$builder->add(
            \$type,
            ChoiceType::class,
            [
                \x27choices\x27 => \$variantChoices,
                \x27attr\x27    => [
                    \x27onChange\x27 => \"Mautic.contentPreviewUrlGenerator.regenerateUrl({\$objectId}, this)\",
                ],
                \x27placeholder\x27  => \$this->translator->trans(\x27mautic.core.form.chooseone\x27),
                \x27data\x27         => (string) \$objectId,
            ]
        );
    }

    /**
     * @param Email|Page \$email
     */
    private function addOrderNoToChoiceName(object \$email, string \$type): string
    {
        \$identifier = \x27\x27;

        if (self::CHOICE_TYPE_TRANSLATION === \$type) {
            // Add localised translation name
            \$identifier .= \x27 - \x27.Locales::getName(\$email->getLanguage());
        }

        \$identifier .= \" - ID {\$email->getId()}\";

        return \"{\$email->getName()}{\$identifier}\";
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
        return "@bundles/CoreBundle/Form/Type/ContentPreviewSettingsType.php";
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
        return new Source("", "@bundles/CoreBundle/Form/Type/ContentPreviewSettingsType.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/Type/ContentPreviewSettingsType.php");
    }
}
