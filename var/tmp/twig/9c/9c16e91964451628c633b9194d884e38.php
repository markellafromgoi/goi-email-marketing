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

/* @bundles/FormBundle/Validator/Constraint/IsPostActionRedirectUrlValidator.php */
class __TwigTemplate_215a3e281ae2a8e40cefe2c6968bc949 extends Template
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

namespace Mautic\\FormBundle\\Validator\\Constraint;

use Mautic\\FormBundle\\Finder\\Tokens\\RedirectUrlTokensFinder;
use Symfony\\Component\\Validator\\Constraint;
use Symfony\\Component\\Validator\\Constraints\\Url;
use Symfony\\Component\\Validator\\ConstraintValidator;
use Symfony\\Component\\Validator\\Exception\\UnexpectedTypeException;
use Symfony\\Component\\Validator\\Validator\\ValidatorInterface;

final class IsPostActionRedirectUrlValidator extends ConstraintValidator
{
    public function __construct(
        private readonly ValidatorInterface \$validator,
        private readonly RedirectUrlTokensFinder \$redirectUrlTokensFinder,
    ) {
    }

    public function validate(mixed \$value, Constraint \$constraint): void
    {
        if (!\$constraint instanceof IsPostActionRedirectUrl) {
            throw new UnexpectedTypeException(\$constraint, IsPostActionRedirectUrl::class);
        }

        if (null === \$value || \x27\x27 === \$value) {
            return;
        }

        \$url = \$value;

        if (\$this->redirectUrlTokensFinder->hasTokens(\$value)) {
            \$url = \$this->redirectUrlTokensFinder->replaceTokensWithDummyData(\$value);
        }

        \$this->validateRegularUrl(\$url, \$constraint->message);
    }

    private function validateRegularUrl(string \$url, string \$invalidUrlMessage): void
    {
        \$urlConstraint = new Url(message: \$invalidUrlMessage);
        \$violationList = \$this->validator->validate(\$url, \$urlConstraint);

        if (0 === \$violationList->count()) {
            return;
        }

        foreach (\$violationList as \$violation) {
            \$this
                ->context
                ->buildViolation(\$violation->getMessage())
                ->setParameters(\$violation->getParameters())
                ->addViolation();
        }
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
        return "@bundles/FormBundle/Validator/Constraint/IsPostActionRedirectUrlValidator.php";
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
        return new Source("", "@bundles/FormBundle/Validator/Constraint/IsPostActionRedirectUrlValidator.php", "/var/www/html/mautic/app/bundles/FormBundle/Validator/Constraint/IsPostActionRedirectUrlValidator.php");
    }
}
