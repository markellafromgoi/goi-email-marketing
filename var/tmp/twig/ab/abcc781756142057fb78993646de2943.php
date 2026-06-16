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

/* @bundles/CoreBundle/Twig/Extension/LanguageExtension.php */
class __TwigTemplate_f9c0501e08d819761e1b66ae10e6efdb extends Template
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

namespace Mautic\\CoreBundle\\Twig\\Extension;

use Mautic\\UserBundle\\Entity\\User;
use Symfony\\Bundle\\SecurityBundle\\Security;
use Symfony\\Component\\Intl\\Languages;
use Twig\\Extension\\AbstractExtension;
use Twig\\TwigFilter;

class LanguageExtension extends AbstractExtension
{
    public function __construct(private Security \$security)
    {
    }

    public function getFilters()
    {
        return [
            new TwigFilter(\x27language_name\x27, [\$this, \x27getLanguageName\x27]),
        ];
    }

    /**
     * Returns the language name for the given language code.
     *
     * @param string      \$code          The language code (e.g., \x27en\x27, \x27fr\x27, etc.)
     * @param string|null \$displayLocale The locale used to display the language name (defaults to user\x27s locale)
     *
     * @return string The language name
     */
    public function getLanguageName(string \$code, ?string \$displayLocale = null): string
    {
        if (null === \$displayLocale) {
            \$displayLocale = \$this->getCurrentUserLocale();
        }

        try {
            return Languages::getName(\$code, \$displayLocale) ?: \$code;
        } catch (\\Exception) {
            return \$code;
        }
    }

    /**
     * Get the current user\x27s locale or fall back to \x27en\x27.
     */
    private function getCurrentUserLocale(): string
    {
        \$user = \$this->security->getUser();
        if (\$user instanceof User && \$user->getLocale()) {
            return \$user->getLocale();
        }

        return \x27en\x27;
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
        return "@bundles/CoreBundle/Twig/Extension/LanguageExtension.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Extension/LanguageExtension.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Extension/LanguageExtension.php");
    }
}
