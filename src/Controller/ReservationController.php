<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Form\ReservationType;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Event;
use Symfony\Component\HttpFoundation\RedirectResponse;

#[Route('/reservation')]
final class ReservationController extends AbstractController
{
    #[Route(name: 'app_reservation_index', methods: ['GET'])]
    public function index(ReservationRepository $reservationRepository): Response
    {
        return $this->render('reservation/index.html.twig', [
            'reservations' => $reservationRepository->findAll(),
        ]);
    }

    
#[Route('/my-reservations', name: 'app_reservation_my', methods: ['GET'])]
//#[IsGranted('ROLE_USER')] // ensure only logged-in users can access
public function myReservations(): Response
{
    /** @var \App\Entity\User $user */
    $user = $this->getUser(); // current logged-in user

    if (!$user) {
        throw $this->createAccessDeniedException('You must be logged in to see your reservations.');
    }

    // get reservations for this user
    $reservations = $user->getReservations();

    return $this->render('reservation/my_reservations.html.twig', [
        'reservations' => $reservations,
    ]);
}

#[Route('/reserve/{id}', name: 'app_event_reserve', methods: ['POST'])]
public function reserve(Event $event, EntityManagerInterface $entityManager): RedirectResponse
{
    /** @var \App\Entity\User $user */
    $user = $this->getUser();

    if (!$user) {
        throw $this->createAccessDeniedException('You must be logged in to reserve an event.');
    }

    $reservation = new Reservation();
    $reservation->setUser($user);
    $reservation->setEvent($event);
    $reservation->setCreatedAt(new \DateTimeImmutable());

    $entityManager->persist($reservation);
    $entityManager->flush();

    $this->addFlash('success', 'You have successfully reserved this event.');

    return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
}

    #[Route('/new', name: 'app_reservation_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $reservation = new Reservation();
        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($reservation);
            $entityManager->flush();

            return $this->redirectToRoute('app_reservation_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('reservation/new.html.twig', [
            'reservation' => $reservation,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_reservation_show', methods: ['GET'])]
    public function show(Reservation $reservation): Response
    {
        return $this->render('reservation/show.html.twig', [
            'reservation' => $reservation,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_reservation_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Reservation $reservation, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_reservation_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('reservation/edit.html.twig', [
            'reservation' => $reservation,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_reservation_delete', methods: ['POST'])]
    public function delete(Request $request, Reservation $reservation, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$reservation->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($reservation);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_reservation_index', [], Response::HTTP_SEE_OTHER);
    }
}
