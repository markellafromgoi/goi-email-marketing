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

/* @bundles/CoreBundle/Helper/DateTime/DateTimeLocalization.php */
class __TwigTemplate_e5f468041f5e16d32cce7830070aabf3 extends Template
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

namespace Mautic\\CoreBundle\\Helper\\DateTime;

use Symfony\\Contracts\\Translation\\TranslatorInterface;

class DateTimeLocalization
{
    public function __construct(
        private TranslatorInterface \$translator,
    ) {
    }

    public function localize(string \$format): string
    {
        return str_replace(\$this->getDictionary(), array_keys(\$this->getDictionary()), \$format);
    }

    /**
     * @return array<string,string>
     */
    private function getDictionary(): array
    {
        \$months = [
            \x27January\x27,
            \x27February\x27,
            \x27March\x27,
            \x27April\x27,
            \x27May\x27,
            \x27June\x27,
            \x27July\x27,
            \x27August\x27,
            \x27September\x27,
            \x27October\x27,
            \x27November\x27,
            \x27December\x27,
        ];
        \$days   = [
            \x27Monday\x27,
            \x27Tuesday\x27,
            \x27Wednesday\x27,
            \x27Thursday\x27,
            \x27Friday\x27,
            \x27Saturday\x27,
            \x27Sunday\x27,
            \x27Sun\x27,
            \x27Mon\x27,
            \x27Tue\x27,
            \x27Wed\x27,
            \x27Thu\x27,
            \x27Fri\x27,
            \x27Sat\x27,
        ];
        \$values = array_merge(\$months, \$days);
        \$keys   = \$values;
        array_walk(\$keys, function (&\$key): void {
            \$key = \$this->translator->trans(\x27mautic.core.date.\x27.strtolower(\$key));
        });

        return array_combine(\$keys, \$values);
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
        return "@bundles/CoreBundle/Helper/DateTime/DateTimeLocalization.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/DateTime/DateTimeLocalization.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/DateTime/DateTimeLocalization.php");
    }
}
