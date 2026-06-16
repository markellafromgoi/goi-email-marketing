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

/* @bundles/CoreBundle/EventListener/ConfigSubscriber.php */
class __TwigTemplate_6aac28eb29766675a22911fefd8c27c0 extends Template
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

namespace Mautic\\CoreBundle\\EventListener;

use Mautic\\ConfigBundle\\ConfigEvents;
use Mautic\\ConfigBundle\\Event\\ConfigBuilderEvent;
use Mautic\\ConfigBundle\\Event\\ConfigEvent;
use Mautic\\CoreBundle\\Form\\Type\\ConfigType;
use Mautic\\CoreBundle\\Helper\\LanguageHelper;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class ConfigSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private LanguageHelper \$languageHelper,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ConfigEvents::CONFIG_ON_GENERATE => [\x27onConfigGenerate\x27, 0],
            ConfigEvents::CONFIG_PRE_SAVE    => [\x27onConfigBeforeSave\x27, 0],
        ];
    }

    public function onConfigGenerate(ConfigBuilderEvent \$event): void
    {
        \$coreParams = \$event->getParametersFromConfig(\x27MauticCoreBundle\x27);
        unset(\$coreParams[\x27theme\x27]);
        unset(\$coreParams[\x27theme_import_allowed_extensions\x27]);
        \$event->addForm([
            \x27bundle\x27     => \x27CoreBundle\x27,
            \x27formType\x27   => ConfigType::class,
            \x27formAlias\x27  => \x27coreconfig\x27,
            \x27formTheme\x27  => \x27@MauticCore/FormTheme/Config/config_layout.html.twig\x27,
            \x27parameters\x27 => \$coreParams,
        ]);
    }

    public function onConfigBeforeSave(ConfigEvent \$event): void
    {
        \$values = \$event->getConfig();

        // Preserve existing value
        \$event->unsetIfEmpty(\x27transifex_password\x27);

        // Check if the selected locale has been downloaded already, fetch it if not
        if (!array_key_exists(\$values[\x27coreconfig\x27][\x27locale\x27], \$this->languageHelper->getSupportedLanguages())) {
            \$fetchLanguage = \$this->languageHelper->extractLanguagePackage(\$values[\x27coreconfig\x27][\x27locale\x27]);

            // If there is an error, fall back to \x27en_US\x27 as it is our system default
            if (\$fetchLanguage[\x27error\x27]) {
                \$values[\x27coreconfig\x27][\x27locale\x27] = \x27en_US\x27;
                \$message                        = \x27mautic.core.could.not.set.language\x27;
                \$messageVars                    = [];

                if (isset(\$fetchLanguage[\x27message\x27])) {
                    \$message = \$fetchLanguage[\x27message\x27];
                }

                if (isset(\$fetchLanguage[\x27vars\x27])) {
                    \$messageVars = \$fetchLanguage[\x27vars\x27];
                }

                \$event->setError(\$message, \$messageVars);
            }
        }

        \$event->setConfig(\$values);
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
        return "@bundles/CoreBundle/EventListener/ConfigSubscriber.php";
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
        return new Source("", "@bundles/CoreBundle/EventListener/ConfigSubscriber.php", "/var/www/html/mautic/app/bundles/CoreBundle/EventListener/ConfigSubscriber.php");
    }
}
