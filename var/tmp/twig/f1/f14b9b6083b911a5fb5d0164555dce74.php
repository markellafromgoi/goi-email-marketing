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

/* @bundles/LeadBundle/Segment/RelativeDate.php */
class __TwigTemplate_0bf3f6b00a41bbb5f0df03ce01cbfc07 extends Template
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

namespace Mautic\\LeadBundle\\Segment;

use Symfony\\Contracts\\Translation\\TranslatorInterface;

class RelativeDate
{
    public function __construct(
        private TranslatorInterface \$translator,
    ) {
    }

    public function getRelativeDateStrings(): array
    {
        \$keys = \$this->getRelativeDateTranslationKeys();

        \$strings = [];
        foreach (\$keys as \$key) {
            \$strings[\$key] = \$this->translator->trans(\$key);
        }

        return \$strings;
    }

    private function getRelativeDateTranslationKeys(): array
    {
        return [
            \x27mautic.lead.list.month_last\x27,
            \x27mautic.lead.list.month_next\x27,
            \x27mautic.lead.list.month_this\x27,
            \x27mautic.lead.list.today\x27,
            \x27mautic.lead.list.tomorrow\x27,
            \x27mautic.lead.list.yesterday\x27,
            \x27mautic.lead.list.week_last\x27,
            \x27mautic.lead.list.week_next\x27,
            \x27mautic.lead.list.week_this\x27,
            \x27mautic.lead.list.year_last\x27,
            \x27mautic.lead.list.year_next\x27,
            \x27mautic.lead.list.year_this\x27,
            \x27mautic.lead.list.anniversary\x27,
        ];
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
        return "@bundles/LeadBundle/Segment/RelativeDate.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/RelativeDate.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/RelativeDate.php");
    }
}
