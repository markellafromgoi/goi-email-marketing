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

/* @bundles/CoreBundle/Entity/CommonEntity.php */
class __TwigTemplate_95df59b766f8c48ca1474e2830878d27 extends Template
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

namespace Mautic\\CoreBundle\\Entity;

use Doctrine\\Common\\Collections\\Collection;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;

class CommonEntity implements \\Stringable
{
    /**
     * @var mixed[]
     */
    protected \$changes = [];

    /**
     * @var array
     */
    protected \$pastChanges = [];

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setMappedSuperClass();
    }

    /**
     * Wrapper function for isProperty methods.
     *
     * @param string \$name
     *
     * @throws \\InvalidArgumentException
     */
    public function __call(\$name, \$arguments)
    {
        if (str_starts_with(\$name, \x27is\x27) && method_exists(\$this, \x27get\x27.ucfirst(\$name))) {
            return \$this->{\x27get\x27.ucfirst(\$name)}();
        } elseif (\x27getName\x27 == \$name && method_exists(\$this, \x27getTitle\x27)) {
            return \$this->getTitle();
        }

        throw new \\InvalidArgumentException(\x27Method \x27.\$name.\x27 not exists\x27);
    }

    public function __toString(): string
    {
        \$string = static::class;
        if (method_exists(\$this, \x27getId\x27)) {
            \$string .= \x27 with ID #\x27.\$this->getId();
        }

        return \$string;
    }

    /**
     * @param string \$prop
     * @param mixed  \$val
     *
     * @return void
     */
    protected function isChanged(\$prop, \$val)
    {
        \$getter  = (method_exists(\$this, \$prop)) ? \$prop : \x27get\x27.ucfirst(\$prop);
        \$current = \$this->\$getter();
        if (\x27category\x27 == \$prop) {
            \$currentId = (\$current) ? \$current->getId() : \x27\x27;
            \$newId     = (\$val) ? \$val->getId() : null;
            if (\$currentId != \$newId) {
                \$this->addChange(\$prop, [\$currentId, \$newId]);
            }
        } elseif (\$current !== \$val) {
            if (\$current instanceof Collection || \$val instanceof Collection) {
                if (!isset(\$this->changes[\$prop])) {
                    \$this->changes[\$prop] = [
                        \x27added\x27   => [],
                        \x27removed\x27 => [],
                    ];
                }

                if (is_object(\$val)) {
                    // Entity is getting added to the collection
                    \$this->changes[\x27added\x27][] = method_exists(\$val, \x27getId\x27) ? \$val->getId() : (string) \$val;
                } else {
                    // Entity is getting removed from the collection
                    \$this->changes[\x27removed\x27][] = \$val;
                }
            } else {
                if (\$current instanceof \\DateTime) {
                    \$current = \$current->format(\x27c\x27);
                } elseif (is_object(\$current)) {
                    \$current = (method_exists(\$current, \x27getId\x27)) ? \$current->getId() : (string) \$current;
                } elseif ((\x27\x27 === \$current && null === \$val) || (null === \$current && \x27\x27 === \$val)) {
                    // Ingore empty conversion (but allow 0 to \x27\x27 or null)
                    return;
                }

                if (\$val instanceof \\DateTime) {
                    \$val = \$val->format(\x27c\x27);
                } elseif (is_object(\$val)) {
                    \$val = (method_exists(\$val, \x27getId\x27)) ? \$val->getId() : (string) \$val;
                }

                \$this->addChange(\$prop, [\$current, \$val]);
            }
        }
    }

    protected function addChange(\$key, \$value)
    {
        if (isset(\$this->changes[\$key]) && is_array(\$this->changes[\$key]) && [0, 1] !== array_keys(\$this->changes[\$key])) {
            \$this->changes[\$key] = array_merge(\$this->changes[\$key], \$value);
        } else {
            \$this->changes[\$key] = \$value;
        }
    }

    /**
     * @param bool \$includePast
     *
     * @return mixed[]
     */
    public function getChanges(\$includePast = false)
    {
        if (\$includePast && empty(\$this->changes) && !empty(\$this->pastChanges)) {
            return \$this->pastChanges;
        }

        return \$this->changes;
    }

    public function resetChanges(): void
    {
        \$this->pastChanges = \$this->changes;
        \$this->changes     = [];
    }

    public function setChanges(array \$changes): void
    {
        \$this->changes = \$changes;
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
        return "@bundles/CoreBundle/Entity/CommonEntity.php";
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
        return new Source("", "@bundles/CoreBundle/Entity/CommonEntity.php", "/var/www/html/mautic/app/bundles/CoreBundle/Entity/CommonEntity.php");
    }
}
