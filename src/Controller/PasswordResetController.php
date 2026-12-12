<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final class PasswordResetController extends AbstractController
{
    #[Route('/resetting/request', name: 'password_reset_request', methods: ['GET', 'POST'])]
    public function request(
        Request $request,
        EntityManagerInterface $entityManager,
        MailerInterface $mailer,
        string $mailerFrom,
    ): Response {
        if ($request->isMethod('POST') && $this->isCsrfTokenValid('password_reset_request', (string) $request->request->get('_token'))) {
            $identifier = mb_strtolower(trim((string) $request->request->get('identifier')));
            $repository = $entityManager->getRepository(User::class);
            $user = $repository->findOneBy(['usernameCanonical' => $identifier])
                ?? $repository->findOneBy(['emailCanonical' => $identifier]);

            if ($user instanceof User && $user->isEnabled()) {
                $token = bin2hex(random_bytes(32));
                $user->setConfirmationToken($token)->setPasswordRequestedAt(new \DateTime());
                $entityManager->flush();

                $resetUrl = $this->generateUrl('password_reset', ['token' => $token], UrlGeneratorInterface::ABSOLUTE_URL);
                $mailer->send(
                    (new Email())
                        ->from($mailerFrom)
                        ->to($user->getEmail())
                        ->subject('Réinitialisation de votre mot de passe')
                        ->text(sprintf("Bonjour %s,\n\nPour réinitialiser votre mot de passe :\n%s\n\nEL BEZAZI LOCATION", $user->getUsername(), $resetUrl))
                );
            }

            return $this->render('security/password_reset_requested.html.twig');
        }

        return $this->render('security/password_reset_request.html.twig');
    }

    #[Route('/resetting/reset/{token}', name: 'password_reset', methods: ['GET', 'POST'])]
    public function reset(
        string $token,
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
    ): Response {
        $user = $entityManager->getRepository(User::class)->findOneBy(['confirmationToken' => $token]);
        $requestedAt = $user instanceof User ? $user->getPasswordRequestedAt() : null;
        $expiresAt = $requestedAt ? \DateTimeImmutable::createFromInterface($requestedAt)->modify('+24 hours') : null;

        if (!$user instanceof User || null === $expiresAt || $expiresAt < new \DateTimeImmutable()) {
            throw $this->createNotFoundException('Ce lien de réinitialisation est invalide ou expiré.');
        }

        $error = null;
        if ($request->isMethod('POST') && $this->isCsrfTokenValid('password_reset_'.$token, (string) $request->request->get('_token'))) {
            $password = (string) $request->request->get('password');
            $confirmation = (string) $request->request->get('password_confirmation');

            if (mb_strlen($password) < 8) {
                $error = 'Le mot de passe doit contenir au moins 8 caractères.';
            } elseif ($password !== $confirmation) {
                $error = 'Les deux mots de passe ne correspondent pas.';
            } else {
                $user->setPassword($passwordHasher->hashPassword($user, $password));
                $user->setConfirmationToken(null)->setPasswordRequestedAt(null);
                $entityManager->flush();
                $this->addFlash('success', 'Le mot de passe a été réinitialisé avec succès.');

                return $this->redirectToRoute('app_login');
            }
        }

        return $this->render('security/password_reset.html.twig', [
            'token' => $token,
            'error' => $error,
        ]);
    }
}
