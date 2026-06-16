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

/* @bundles/CoreBundle/Entity/Transformer/NotificationArrayTransformer.php */
class __TwigTemplate_591b82b967c86d649fea0658819bb467 extends Template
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

namespace Mautic\\CoreBundle\\Entity\\Transformer;

use Mautic\\CoreBundle\\Entity\\Notification;
use Symfony\\Component\\Form\\DataTransformerInterface;
use Symfony\\Component\\PropertyAccess\\PropertyAccess;

class NotificationArrayTransformer implements DataTransformerInterface
{
    /** {@inheritdoc} */
    public function transform(mixed \$value): mixed
    {
        /** Notification \$value */
        if (!\$value instanceof Notification) {
            throw new \\InvalidArgumentException(\x27Transformer expects \x27.Notification::class);
        }

        \$notification = new Notification();
        \$reflection   = new \\ReflectionClass(\$notification);
        \$vars         = \$reflection->getProperties();

        \$propertyAccessor = PropertyAccess::createPropertyAccessorBuilder()
            ->enableExceptionOnInvalidIndex()
            ->getPropertyAccessor();

        \$array = [];

        foreach (\$vars as \$property) {
            \$propertyValue               = \$propertyAccessor->getValue(\$value, \$property->getName());
            \$array[\$property->getName()] = \$propertyValue;
        }

        return \$array;
    }

    /** {@inheritdoc} */
    public function reverseTransform(mixed \$value): mixed
    {
        if (!is_array(\$value)) {
            throw new \\InvalidArgumentException(\x27Method expects array as argument\x27);
        }

        \$vars         = get_class_vars(Notification::class);
        \$notification = new Notification();

        \$propertyAccessor = PropertyAccess::createPropertyAccessorBuilder()
            ->enableExceptionOnInvalidIndex()
            ->getPropertyAccessor();

        foreach (\$value as \$property => \$val) {
            if (!in_array(\$property, \$vars)) {
                throw new \\InvalidArgumentException(\x27Object \x27.Notification::class.\x27 does not have property \x27.\$property);
            }
            \$propertyAccessor->setValue(\$notification, \"[{\$property}]\", \$val);
        }

        return \$notification;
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
        return "@bundles/CoreBundle/Entity/Transformer/NotificationArrayTransformer.php";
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
        return new Source("", "@bundles/CoreBundle/Entity/Transformer/NotificationArrayTransformer.php", "/var/www/html/mautic/app/bundles/CoreBundle/Entity/Transformer/NotificationArrayTransformer.php");
    }
}
