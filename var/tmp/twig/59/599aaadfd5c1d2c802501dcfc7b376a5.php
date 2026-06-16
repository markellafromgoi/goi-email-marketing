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

/* @bundles/CoreBundle/Twig/Extension/PurifyExtension.php */
class __TwigTemplate_6ad8c7c914049a7ff29516fd7117edb4 extends Template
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

namespace Mautic\\CoreBundle\\Twig\\Extension;

use Twig\\Extension\\AbstractExtension;
use Twig\\TwigFilter;

final class PurifyExtension extends AbstractExtension
{
    public function getFilters()
    {
        return [
            new TwigFilter(\x27purify_allow_target_blank\x27, [\$this, \x27purifyAllowTargetBlank\x27], [\x27is_safe\x27 => [\x27html\x27]]),
        ];
    }

    public function purifyAllowTargetBlank(?string \$html): string
    {
        \$config = \\HTMLPurifier_Config::createDefault();
        \$config->set(\x27HTML.TargetBlank\x27, true);
        \$purifier = new \\HTMLPurifier(\$config);

        return \$purifier->purify(\$html);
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
        return "@bundles/CoreBundle/Twig/Extension/PurifyExtension.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Extension/PurifyExtension.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Extension/PurifyExtension.php");
    }
}
