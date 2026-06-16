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

/* @bundles/CoreBundle/Translation/Translator.php */
class __TwigTemplate_0bb4a43a86ce21b23691a80097438145 extends Template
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

namespace Mautic\\CoreBundle\\Translation;

use Symfony\\Component\\HttpKernel\\CacheWarmer\\WarmableInterface;
use Symfony\\Component\\Translation\\Exception\\InvalidArgumentException as TranslatorInvalidArgumentException;
use Symfony\\Component\\Translation\\MessageCatalogueInterface;
use Symfony\\Component\\Translation\\TranslatorBagInterface;
use Symfony\\Contracts\\Translation\\LocaleAwareInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * Extended Translator service.
 */
class Translator implements TranslatorInterface, WarmableInterface, TranslatorBagInterface, LocaleAwareInterface
{
    /**
     * @var TranslatorInterface&WarmableInterface&TranslatorBagInterface&LocaleAwareInterface
     */
    private TranslatorInterface \$translator;

    public function __construct(TranslatorInterface \$translator)
    {
        if (!\$translator instanceof WarmableInterface) {
            throw new \\InvalidArgumentException(\x27Passed \$translator must implement \x27.WarmableInterface::class);
        }

        if (!\$translator instanceof TranslatorBagInterface) {
            throw new \\InvalidArgumentException(\x27Passed \$translator must implement \x27.TranslatorBagInterface::class);
        }

        if (!\$translator instanceof LocaleAwareInterface) {
            throw new \\InvalidArgumentException(\x27Passed \$translator must implement \x27.LocaleAwareInterface::class);
        }

        \$this->translator = \$translator;
    }

    /**
     * @param array<mixed> \$parameters
     */
    public function trans(string \$id, array \$parameters = [], ?string \$domain = null, ?string \$locale = null): string
    {
        try {
            return \$this->translator->trans(\$id, \$parameters, \$domain, \$locale);
        } catch (TranslatorInvalidArgumentException) {
            return \$this->translator->trans(\$id, \$parameters, \$domain, \x27EN\x27);
        }
    }

    public function warmUp(string \$cacheDir, ?string \$buildDir = null): array
    {
        \$this->translator->warmUp(\$cacheDir, \$buildDir);

        return [];
    }

    public function getCatalogue(\$locale = null): MessageCatalogueInterface
    {
        return \$this->translator->getCatalogue(\$locale);
    }

    public function getCatalogues(): array
    {
        return \$this->translator->getCatalogues();
    }

    public function getLocale(): string
    {
        return \$this->translator->getLocale();
    }

    public function setLocale(string \$locale): void
    {
        \$this->translator->setLocale(\$locale);
    }

    /**
     * Check if the specified message ID exists.
     *
     * @param string      \$id     The message id (may also be an object that can be cast to string)
     * @param string|null \$domain The domain for the message or null to use the default
     * @param string|null \$locale The locale or null to use the default
     *
     * @return bool true if the message has a translation, false otherwise
     */
    public function hasId(string \$id, ?string \$domain = null, ?string \$locale = null): bool
    {
        if (null === \$domain) {
            \$domain = \x27messages\x27;
        }

        return \$this->getCatalogue(\$locale)->has(\$id, \$domain);
    }

    /**
     * Checks for \$preferred string existence and returns translation if it does.  Otherwise, returns translation for
     * \$alternative.
     *
     * @param array<mixed> \$parameters
     */
    public function transConditional(string \$preferred, string \$alternative, array \$parameters = [], ?string \$domain = null, ?string \$locale = null): string
    {
        if (\$this->hasId(\$preferred, \$domain, \$locale)) {
            return \$this->trans(\$preferred, \$parameters, \$domain, \$locale);
        }

        return \$this->trans(\$alternative, \$parameters, \$domain, \$locale);
    }

    public function getJsLang(): string
    {
        \$defaultMessages = \$this->translator->getCatalogue(\x27en_US\x27)->all(\x27javascript\x27);
        \$messages        = \$this->translator->getCatalogue()->all(\x27javascript\x27);

        \$oldKeys = [
            \x27chosenChooseOne\x27     => \$this->translator->trans(\x27mautic.core.form.chooseone\x27),
            \x27chosenChooseMore\x27    => \$this->translator->trans(\x27mautic.core.form.choosemultiple\x27),
            \x27chosenNoResults\x27     => \$this->translator->trans(\x27mautic.core.form.nomatches\x27),
            \x27pleaseWait\x27          => \$this->translator->trans(\x27mautic.core.wait\x27),
            \x27popupBlockerMessage\x27 => \$this->translator->trans(\x27mautic.core.popupblocked\x27),
        ];
        \$jsLang = array_merge(\$defaultMessages, \$messages, \$oldKeys);

        return json_encode(\$jsLang, JSON_PRETTY_PRINT | JSON_FORCE_OBJECT);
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
        return "@bundles/CoreBundle/Translation/Translator.php";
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
        return new Source("", "@bundles/CoreBundle/Translation/Translator.php", "/var/www/html/mautic/app/bundles/CoreBundle/Translation/Translator.php");
    }
}
