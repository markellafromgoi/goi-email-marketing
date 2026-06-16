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

/* @bundles/LeadBundle/Model/NoteModel.php */
class __TwigTemplate_b58eaf26455f41cbf93b7372e0630974 extends Template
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

namespace Mautic\\LeadBundle\\Model;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\LeadNote;
use Mautic\\LeadBundle\\Entity\\LeadNoteRepository;
use Mautic\\LeadBundle\\Event\\LeadNoteEvent;
use Mautic\\LeadBundle\\Form\\Type\\NoteType;
use Mautic\\LeadBundle\\LeadEvents;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * @extends FormModel<LeadNote>
 */
class NoteModel extends FormModel
{
    public function __construct(
        EntityManagerInterface \$em,
        CorePermissions \$security,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        UserHelper \$userHelper,
        LoggerInterface \$mauticLogger,
        CoreParametersHelper \$coreParametersHelper,
        private RequestStack \$requestStack,
    ) {
        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$mauticLogger, \$coreParametersHelper);
    }

    public function getRepository(): LeadNoteRepository
    {
        return \$this->em->getRepository(LeadNote::class);
    }

    public function getPermissionBase(): string
    {
        return \x27lead:notes\x27;
    }

    /**
     * Get a specific entity or generate a new one if id is empty.
     */
    public function getEntity(\$id = null): ?LeadNote
    {
        if (null === \$id) {
            return new LeadNote();
        }

        return parent::getEntity(\$id);
    }

    /**
     * @param string|null \$action
     * @param array       \$options
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): \\Symfony\\Component\\Form\\FormInterface
    {
        if (!\$entity instanceof LeadNote) {
            throw new MethodNotAllowedHttpException([\x27LeadNote\x27]);
        }

        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        return \$formFactory->create(NoteType::class, \$entity, \$options);
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        if (!\$entity instanceof LeadNote) {
            throw new MethodNotAllowedHttpException([\x27LeadNote\x27]);
        }

        switch (\$action) {
            case \x27pre_save\x27:
                \$name = LeadEvents::NOTE_PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$name = LeadEvents::NOTE_POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$name = LeadEvents::NOTE_PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$name = LeadEvents::NOTE_POST_DELETE;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new LeadNoteEvent(\$entity, \$isNew);
                \$event->setEntityManager(\$this->em);
            }

            \$this->dispatcher->dispatch(\$event, \$name);

            return \$event;
        }

        return null;
    }

    /**
     * @return mixed
     */
    public function getNoteCount(Lead \$lead, \$useFilters = false)
    {
        \$filter   = (\$useFilters) ? \$this->requestStack->getSession()->get(\x27mautic.lead.\x27.\$lead->getId().\x27.note.filter\x27, \x27\x27) : null;
        \$noteType = (\$useFilters) ? \$this->requestStack->getSession()->get(\x27mautic.lead.\x27.\$lead->getId().\x27.notetype.filter\x27, []) : null;

        return \$this->getRepository()->getNoteCount(\$lead->getId(), \$filter, \$noteType);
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
        return "@bundles/LeadBundle/Model/NoteModel.php";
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
        return new Source("", "@bundles/LeadBundle/Model/NoteModel.php", "/var/www/html/mautic/app/bundles/LeadBundle/Model/NoteModel.php");
    }
}
