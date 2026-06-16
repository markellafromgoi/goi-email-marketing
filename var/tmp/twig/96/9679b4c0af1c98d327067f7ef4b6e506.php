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

/* @bundles/PageBundle/Model/PageDraftModel.php */
class __TwigTemplate_f7f7972b64cd671cc7242a73101e6ddc extends Template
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

namespace Mautic\\PageBundle\\Model;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\PageBundle\\Entity\\Page;
use Mautic\\PageBundle\\Entity\\PageDraft;
use Mautic\\PageBundle\\Entity\\PageDraftRepository;
use Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException;

class PageDraftModel
{
    public function __construct(
        private EntityManagerInterface \$entityManager,
        private PageDraftRepository \$pageDraftRepository,
    ) {
    }

    /**
     * @throws \\Exception
     */
    public function createDraft(Page \$page, string \$html, string \$template, bool \$publicPreview = true): PageDraft
    {
        \$pageDraft = \$this->pageDraftRepository->findOneBy([\x27page\x27 => \$page]);
        if (!is_null(\$pageDraft)) {
            throw new \\Exception(sprintf(\x27Draft already exists for page %d\x27, \$page->getId()));
        }
        \$pageDraft = new PageDraft(\$page, \$html, \$template, \$publicPreview);

        \$this->entityManager->persist(\$pageDraft);
        \$this->entityManager->flush();

        return \$pageDraft;
    }

    public function saveDraft(PageDraft \$pageDraft): void
    {
        \$this->entityManager->persist(\$pageDraft);
        \$this->entityManager->flush();
    }

    public function deleteDraft(Page \$page): void
    {
        if (is_null(\$pageDraft = \$page->getDraft())) {
            throw new NotFoundHttpException(sprintf(\x27Draft not found for page %d\x27, \$page->getId()));
        }
        \$this->entityManager->remove(\$pageDraft);
        \$this->entityManager->flush();
    }

    public function getEntity(int \$id): ?PageDraft
    {
        return \$this->pageDraftRepository->find(\$id);
    }

    public function getPermissionBase(): string
    {
        return \x27page:pages\x27;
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
        return "@bundles/PageBundle/Model/PageDraftModel.php";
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
        return new Source("", "@bundles/PageBundle/Model/PageDraftModel.php", "/var/www/html/mautic/app/bundles/PageBundle/Model/PageDraftModel.php");
    }
}
