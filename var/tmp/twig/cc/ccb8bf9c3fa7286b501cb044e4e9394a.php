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

/* @bundles/UserBundle/Security/SAML/EntityDescriptorProviderFactory.php */
class __TwigTemplate_cf5cf9bb1020b53acebca05539892c99 extends Template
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

namespace Mautic\\UserBundle\\Security\\SAML;

use LightSaml\\Builder\\EntityDescriptor\\SimpleEntityDescriptorBuilder;
use LightSaml\\Credential\\X509Credential;
use LightSaml\\Store\\Credential\\CredentialStoreInterface;
use Symfony\\Component\\Routing\\RouterInterface;

class EntityDescriptorProviderFactory
{
    public static function build(
        string \$ownEntityId,
        RouterInterface \$router,
        ?string \$routeName,
        CredentialStoreInterface \$ownCredentialStore,
    ): SimpleEntityDescriptorBuilder {
        /** @var X509Credential[] \$arrOwnCredentials */
        \$arrOwnCredentials = \$ownCredentialStore->getByEntityId(\$ownEntityId);
        \$route             = \$routeName ? \$router->generate(\$routeName, [], RouterInterface::ABSOLUTE_PATH) : \x27\x27;

        return new SimpleEntityDescriptorBuilder(
            \$ownEntityId,
            \$route ? sprintf(\x27%s%s\x27, \$ownEntityId, \$route) : \x27\x27,
            \x27\x27,
            \$arrOwnCredentials[0]->getCertificate()
        );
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
        return "@bundles/UserBundle/Security/SAML/EntityDescriptorProviderFactory.php";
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
        return new Source("", "@bundles/UserBundle/Security/SAML/EntityDescriptorProviderFactory.php", "/var/www/html/mautic/app/bundles/UserBundle/Security/SAML/EntityDescriptorProviderFactory.php");
    }
}
