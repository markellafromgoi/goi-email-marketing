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

/* @bundles/ApiBundle/ApiPlatform/EventListener/MauticDenyAccessListener.php */
class __TwigTemplate_5582f850ba8f17a45621a6085cbdc044 extends Template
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

namespace Mautic\\ApiBundle\\ApiPlatform\\EventListener;

use ApiPlatform\\Metadata\\Exception\\ResourceClassNotFoundException;
use ApiPlatform\\Metadata\\Resource\\Factory\\ResourceMetadataCollectionFactoryInterface;
use ApiPlatform\\State\\Util\\RequestAttributesExtractor;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpKernel\\Event\\RequestEvent;
use Symfony\\Component\\Security\\Core\\Exception\\AccessDeniedException;

final class MauticDenyAccessListener
{
    public function __construct(
        private CorePermissions \$security,
        private ResourceMetadataCollectionFactoryInterface \$resourceMetadataFactory)
    {
    }

    public function onSecurity(RequestEvent \$event): void
    {
        \$this->checkSecurity(\$event->getRequest());
    }

    /**
     * @throws ResourceClassNotFoundException
     */
    private function checkSecurity(Request \$request): void
    {
        if (!\$attributes = RequestAttributesExtractor::extractAttributes(\$request)) {
            return;
        }

        \$resourceMetadata = \$this->resourceMetadataFactory->create(\$attributes[\x27resource_class\x27]);
        \$operation        = \$resourceMetadata->getOperation(\$attributes[\x27operation_name\x27]);
        \$isGranted        = \$operation->getSecurity() ?? null;

        if (null === \$isGranted) {
            return;
        }

        // Extract object path to getCreatedBy - () parenthesis at the end
        preg_match(\x27#\\((.*?)\\)#\x27, \$isGranted, \$match);
        \$objectProperty = null;
        if (count(\$match) > 1) {
            \$objectProperty = \$match[1];
        }
        if (\$startParenthesis = strpos(\$isGranted, \x27(\x27)) {
            \$isGranted = substr(\$isGranted, 0, \$startParenthesis);
        }

        // Extract id from object - [] parenthesis in the text
        preg_match(\x27#\\[(.*?)\\]#\x27, \$isGranted, \$match);
        \$objectIdProperty = null;
        if (count(\$match) > 1) {
            \$objectIdProperty = \$match[1];
        }
        if (str_contains(\$isGranted, \x27[\x27) && str_contains(\$isGranted, \x27]\x27)) {
            \$startParenthesis = strpos(\$isGranted, \x27[\x27);
            \$stopParenthesis  = strpos(\$isGranted, \x27]\x27);
            if (\$request->getContent()
                && (\$contentArray = json_decode(\$request->getContent(), true))
                && is_array(\$contentArray)
                && array_key_exists(\$objectIdProperty, \$contentArray)
            ) {
                \$url      = \$contentArray[\$objectIdProperty];
                \$objectId = substr(\$url, strrpos(\$url, \x27/\x27) + 1);
            } else {
                \$requestObject = \$request->attributes->get(\x27data\x27);
                \$property      = \x27get\x27.\$objectIdProperty;
                \$objectId      = \$requestObject->\$property()->getId();
            }
            \$isGranted = substr(\$isGranted, 0, \$startParenthesis).\$objectId.substr(\$isGranted, \$stopParenthesis + 1);
        }

        // Get the object to check the security
        \$requestObject = \$request->attributes->get(\x27data\x27);
        if (null !== \$objectProperty) {
            \$objectPropertyList = explode(\x27.\x27, \$objectProperty);
            foreach (\$objectPropertyList as \$property) {
                \$requestObject = \$requestObject->\$property();
            }
        }

        // Extract isGranted and action
        \$isGranted     = str_replace(\x27\"\x27, \x27\x27, \$isGranted);
        \$isGranted     = str_replace(\"\x27\", \x27\x27, \$isGranted);
        \$isGrantedList = explode(\x27:\x27, \$isGranted);
        \$action        = array_pop(\$isGrantedList);

        if (in_array(\$action, [\x27view\x27, \x27edit\x27, \x27delete\x27])) {
            if (!\$this->security->hasEntityAccess(\$isGranted.\x27own\x27, \$isGranted.\x27other\x27, \$requestObject->getCreatedBy())) {
                throw new AccessDeniedException();
            }
        } else {
            if (!\$this->security->isGranted(\$isGranted)) {
                throw new AccessDeniedException();
            }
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
        return "@bundles/ApiBundle/ApiPlatform/EventListener/MauticDenyAccessListener.php";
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
        return new Source("", "@bundles/ApiBundle/ApiPlatform/EventListener/MauticDenyAccessListener.php", "/var/www/html/mautic/app/bundles/ApiBundle/ApiPlatform/EventListener/MauticDenyAccessListener.php");
    }
}
