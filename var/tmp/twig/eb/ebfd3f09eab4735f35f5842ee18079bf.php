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

/* @bundles/UserBundle/ApiPlatform/UserProcessor.php */
class __TwigTemplate_5cb038e7ae8348733df258cb88de720e extends Template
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

namespace Mautic\\UserBundle\\ApiPlatform;

use ApiPlatform\\Metadata\\Operation;
use ApiPlatform\\State\\ProcessorInterface;
use Mautic\\UserBundle\\Entity\\User;
use Symfony\\Component\\PasswordHasher\\Hasher\\UserPasswordHasherInterface;

/**
 * @implements ProcessorInterface<User, User>
 */
final class UserProcessor implements ProcessorInterface
{
    public function __construct(
        private ProcessorInterface \$persistProcessor,
        private UserPasswordHasherInterface \$passwordHasher,
    ) {
    }

    public function process(mixed \$data, Operation \$operation, array \$uriVariables = [], array \$context = []): mixed
    {
        if (\$data instanceof User && null !== \$data->getPlainPassword()) {
            \$hashedPassword = \$this->passwordHasher->hashPassword(\$data, \$data->getPlainPassword());
            \$data->setPassword(\$hashedPassword);
            \$data->setPlainPassword(null);
        }

        return \$this->persistProcessor->process(\$data, \$operation, \$uriVariables, \$context);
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
        return "@bundles/UserBundle/ApiPlatform/UserProcessor.php";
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
        return new Source("", "@bundles/UserBundle/ApiPlatform/UserProcessor.php", "/var/www/html/mautic/app/bundles/UserBundle/ApiPlatform/UserProcessor.php");
    }
}
