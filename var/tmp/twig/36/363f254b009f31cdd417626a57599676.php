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

/* @bundles/LeadBundle/Segment/DoNotContact/DoNotContactParts.php */
class __TwigTemplate_be057058a277914b0b8dba184c4c685a extends Template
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

namespace Mautic\\LeadBundle\\Segment\\DoNotContact;

use Mautic\\LeadBundle\\Entity\\DoNotContact;

class DoNotContactParts
{
    private string \$channel = \x27email\x27;

    private int \$type = DoNotContact::UNSUBSCRIBED;

    public function __construct(?string \$field)
    {
        if (\$field && str_contains(\$field, \x27_manual\x27)) {
            \$this->type = DoNotContact::MANUAL;
        }

        if (\$field && str_contains(\$field, \x27_bounced\x27)) {
            \$this->type = DoNotContact::BOUNCED;
        }

        if (\$field && str_contains(\$field, \x27_sms\x27)) {
            \$this->channel = \x27sms\x27;
        }
    }

    public function getChannel(): string
    {
        return \$this->channel;
    }

    public function getParameterType(): int
    {
        return \$this->type;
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
        return "@bundles/LeadBundle/Segment/DoNotContact/DoNotContactParts.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/DoNotContact/DoNotContactParts.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/DoNotContact/DoNotContactParts.php");
    }
}
