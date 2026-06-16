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

/* @bundles/AssetBundle/Controller/PublicController.php */
class __TwigTemplate_de5433a680b83e806a956dc2b29ee4ef extends Template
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

namespace Mautic\\AssetBundle\\Controller;

use Doctrine\\ORM\\EntityNotFoundException;
use Doctrine\\ORM\\NonUniqueResultException;
use Doctrine\\ORM\\ORMException;
use Mautic\\AssetBundle\\Entity\\Asset;
use Mautic\\AssetBundle\\Model\\AssetModel;
use Mautic\\CoreBundle\\Controller\\AbstractFormController;
use Symfony\\Component\\HttpFoundation\\File\\Exception\\FileNotFoundException;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class PublicController extends AbstractFormController
{
    /**
     * Handles public download of assets by slug.
     *
     * This method performs the initial validation of the slug, retrieves the
     *  corresponding Asset entity, and then delegates further response logic
     * (such as streaming or access denial) to `createAssetResponse()`.
     *
     * @throws ORMException
     */
    public function downloadAction(
        Request \$request,
        AssetModel \$model,
        string \$slug,
    ): Response {
        try {
            \$entity = \$model->getRepository()->findOneByUuid(\$slug);
        } catch (NonUniqueResultException|EntityNotFoundException) {
            /**
             * Legacy slug lookup fallback.
             * - `{id}:{alias}` and
             * - `{id}:`.
             */
            \$entity = \$model->getEntityBySlugs(\$slug);
        }

        if (!\$entity instanceof Asset) {
            return \$this->notFound();
        }

        return \$this->createAssetResponse(\$request, \$model, \$entity);
    }

    /**
     * Determines and returns the appropriate response for a resolved Asset entity.
     *
     * Flow:
     * - If access is not allowed → track download attempt and return 401
     * - If the asset is remote → track and redirect
     * - If the asset is local → track and return a file response
     *
     * @throws ORMException
     */
    private function createAssetResponse(
        Request \$request,
        AssetModel \$model,
        Asset \$entity,
    ): Response {
        if (!\$this->isAccessAllowed(\$entity)) {
            \$model->trackDownload(\$entity, \$request, 401);

            return \$this->accessDenied();
        }

        if (\$entity->isRemote()) {
            return \$this->remoteRedirectResponse(\$model, \$entity, \$request);
        }

        return \$this->localDownloadResponse(\$model, \$entity, \$request);
    }

    /**
     * Checks if the current user is allowed to access the given asset.
     *
     * - If an asset is published → allowed
     * - Else → must have view-own/view-other access based on ownership
     */
    private function isAccessAllowed(Asset \$entity): bool
    {
        return \$entity->isPublished()
            || \$this->security->hasEntityAccess(\x27asset:assets:viewown\x27, \x27asset:assets:viewother\x27, \$entity->getCreatedBy());
    }

    /**
     * Tracks the download and returns a redirect to the asset\x27s remote location.
     *
     * @throws ORMException
     */
    private function remoteRedirectResponse(AssetModel \$model, Asset \$entity, Request \$request): Response
    {
        \$model->trackDownload(\$entity, \$request);

        return new RedirectResponse(\$entity->getRemotePath());
    }

    /**
     * Tracks the download and builds a response for a locally hosted asset.
     *
     * Includes:
     * - Resolve the local file path
     * - Track successful or failed download attempts
     * - Set appropriate content-type headers
     * - Optionally force download via Content-Disposition
     * - Apply robot meta headers when required
     * - Return 404 if the file cannot be read
     */
    private function localDownloadResponse(
        AssetModel \$model,
        Asset \$entity,
        Request \$request,
    ): Response {
        try {
            \$entity->setUploadDir(\$this->coreParametersHelper->get(\x27upload_dir\x27));
            \$contents = \$entity->getFileContents();
            \$model->trackDownload(\$entity, \$request);
        } catch (FileNotFoundException) {
            \$model->trackDownload(\$entity, \$request, 404);

            return \$this->notFound();
        }

        \$response = new Response(\$contents);
        \$response->headers->set(\x27Content-Type\x27, \$entity->getFileMimeType());

        if (\$entity->getDisallow()) {
            \$response->headers->set(\x27X-Robots-Tag\x27, \x27noindex, nofollow, noarchive\x27);
        }

        \$stream = \$request->get(\x27stream\x27, in_array(
            \$entity->getExtension(),
            \$this->coreParametersHelper->get(\x27streamed_extensions\x27)
        ));

        if (!\$stream) {
            \$response->headers->set(
                \x27Content-Disposition\x27,
                \x27attachment;filename=\"\x27.\$entity->getOriginalFileName().\x27\"\x27
            );
        }

        return \$response;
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
        return "@bundles/AssetBundle/Controller/PublicController.php";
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
        return new Source("", "@bundles/AssetBundle/Controller/PublicController.php", "/var/www/html/mautic/app/bundles/AssetBundle/Controller/PublicController.php");
    }
}
