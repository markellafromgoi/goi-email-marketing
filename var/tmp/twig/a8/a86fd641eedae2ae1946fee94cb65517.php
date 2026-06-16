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

/* @bundles/CoreBundle/Loader/TranslationLoader.php */
class __TwigTemplate_d6d54724fb504f6e4c326103682c609e extends Template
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

namespace Mautic\\CoreBundle\\Loader;

use Mautic\\CoreBundle\\Helper\\BundleHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Symfony\\Component\\Finder\\Finder;
use Symfony\\Component\\Translation\\Loader\\ArrayLoader;
use Symfony\\Component\\Translation\\Loader\\LoaderInterface;
use Symfony\\Component\\Translation\\MessageCatalogue;

class TranslationLoader extends ArrayLoader implements LoaderInterface
{
    public function __construct(
        private BundleHelper \$bundleHelper,
        private PathsHelper \$pathsHelper,
    ) {
    }

    public function load(mixed \$resource, string \$locale, string \$domain = \x27messages\x27): MessageCatalogue
    {
        \$bundles   = \$this->bundleHelper->getMauticBundles(true);
        \$catalogue = new MessageCatalogue(\$locale);

        // Bundle translations
        foreach (\$bundles as \$bundle) {
            // load translations
            \$translations = \$bundle[\x27directory\x27].\x27/Translations/\x27.\$locale;
            if (file_exists(\$translations)) {
                \$iniFiles = new Finder();
                \$iniFiles->files()->in(\$translations)->name(\x27*.ini\x27);

                foreach (\$iniFiles as \$file) {
                    \$this->loadTranslations(\$catalogue, \$locale, \$file);
                }
            }
        }

        // Theme translations
        \$themeDir = \$this->pathsHelper->getSystemPath(\x27current_theme\x27, true);
        if (file_exists(\$themeTranslation = \$themeDir.\x27/translations/\x27.\$locale)) {
            \$iniFiles = new Finder();
            \$iniFiles->files()->in(\$themeTranslation)->name(\x27*.ini\x27);
            foreach (\$iniFiles as \$file) {
                \$this->loadTranslations(\$catalogue, \$locale, \$file);
            }
        }

        // 3rd Party translations
        \$translationsDir = \$this->pathsHelper->getSystemPath(\x27translations\x27, true).\x27/\x27.\$locale;
        if (file_exists(\$translationsDir)) {
            \$iniFiles = new Finder();
            \$iniFiles->files()->in(\$translationsDir)->name(\x27*.ini\x27);

            foreach (\$iniFiles as \$file) {
                \$this->loadTranslations(\$catalogue, \$locale, \$file);
            }
        }

        // Overrides
        \$overridesDir = \$this->pathsHelper->getSystemPath(\x27translations\x27, true).\x27/overrides/\x27.\$locale;
        if (file_exists(\$overridesDir)) {
            \$iniFiles = new Finder();
            \$iniFiles->files()->in(\$overridesDir)->name(\x27*.ini\x27);

            foreach (\$iniFiles as \$file) {
                \$this->loadTranslations(\$catalogue, \$locale, \$file);
            }
        }

        return \$catalogue;
    }

    /**
     * Load the translation into the catalogue.
     *
     * @throws \\Exception
     */
    private function loadTranslations(\$catalogue, \$locale, \$file): void
    {
        \$iniFile  = \$file->getRealpath();
        \$content  = file_get_contents(\$iniFile);
        \$messages = parse_ini_string(\$content, true);
        if (false === \$messages) {
            // The translation file is corrupt
            if (\x27dev\x27 === MAUTIC_ENV) {
                throw new \\Exception(\$iniFile.\x27 is corrupted\x27);
            }

            return;
        }

        \$domain        = substr(\$file->getFilename(), 0, -4);
        \$thisCatalogue = parent::load(\$messages, \$locale, \$domain);
        \$catalogue->addCatalogue(\$thisCatalogue);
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
        return "@bundles/CoreBundle/Loader/TranslationLoader.php";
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
        return new Source("", "@bundles/CoreBundle/Loader/TranslationLoader.php", "/var/www/html/mautic/app/bundles/CoreBundle/Loader/TranslationLoader.php");
    }
}
