<?php

namespace App\Security;

use App\Repository\FlagRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Http\Authorization\AccessDeniedHandlerInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;

class AccessDeniedHandler implements AccessDeniedHandlerInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private Security $security,
        private FlagRepository $flagRepository,
        private UrlGeneratorInterface $urlGenerator,
    ) {}

    public function handle(Request $request, AccessDeniedException $accessDeniedException): ?Response
    {
        $user = $this->security->getUser();

        if ($user) {
            $flags = $this->flagRepository->findActiveUserTypeFlag($user, 'ban');

            if (count($flags) > 0) {
                throw new AccessDeniedException(
                    'Your account is banned. Reason: ' . $flags[0]->getReason()
                );
            }

            if (
                str_starts_with($request->getPathInfo(), '/admin') ||
                $request->get('_route') === 'admin_statistics'
            ) {
                return new RedirectResponse($this->urlGenerator->generate('app_shop'));
            }
        }

        $content = '<h1>Access Denied</h1>
        <p>You do not have permission to access this page.</p>';
        return new Response($content, 403);
    }
}
