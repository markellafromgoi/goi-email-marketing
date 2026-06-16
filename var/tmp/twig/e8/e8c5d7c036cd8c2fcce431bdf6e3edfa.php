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

/* @bundles/CoreBundle/Validator/SafeRemoteUrlValidator.php */
class __TwigTemplate_e1ae2c7980d8dc880d451f5a153e4d09 extends Template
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

namespace Mautic\\CoreBundle\\Validator;

use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Symfony\\Component\\Validator\\Constraint;
use Symfony\\Component\\Validator\\ConstraintValidator;
use Symfony\\Component\\Validator\\Exception\\UnexpectedTypeException;

final class SafeRemoteUrlValidator extends ConstraintValidator
{
    public function __construct(
        private CoreParametersHelper \$coreParametersHelper,
    ) {
    }

    public function validate(mixed \$value, Constraint \$constraint): void
    {
        if (!\$constraint instanceof SafeRemoteUrl) {
            throw new UnexpectedTypeException(\$constraint, SafeRemoteUrl::class);
        }

        if (null === \$value || \x27\x27 === \$value) {
            return;
        }

        if (!\$this->isSafeUrl((string) \$value)) {
            \$this->context->buildViolation(\$constraint->message)
                ->addViolation();
        }
    }

    private function isSafeUrl(string \$url): bool
    {
        if (!\$this->coreParametersHelper->get(\x27validate_remote_domains\x27)) {
            return true;
        }

        if (!\$domain = \$this->parseDomain(\$url)) {
            return false;
        }

        \$allowedDomains = array_map(\x27strtolower\x27, \$this->coreParametersHelper->get(\x27allowed_remote_domains\x27));

        if (\$siteDomain = \$this->parseDomain((string) \$this->coreParametersHelper->get(\x27site_url\x27))) {
            \$allowedDomains[] = \$siteDomain;
        }

        return in_array(\$domain, \$allowedDomains, true);
    }

    private function parseDomain(string \$url): string
    {
        return strtolower(parse_url(\$url, PHP_URL_HOST) ?: \x27\x27);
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
        return "@bundles/CoreBundle/Validator/SafeRemoteUrlValidator.php";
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
        return new Source("", "@bundles/CoreBundle/Validator/SafeRemoteUrlValidator.php", "/var/www/html/mautic/app/bundles/CoreBundle/Validator/SafeRemoteUrlValidator.php");
    }
}
