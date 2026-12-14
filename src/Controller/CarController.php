<?php

namespace App\Controller;

use App\Entity\Car;
use App\Form\CarType;
use App\Repository\CarRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\ConstraintViolation;

final class CarController extends AbstractController
{
    #[Route('/vente', name: 'cars_index')]
    public function index(CarRepository $repo): Response
    {
        $cars = $repo->findAll();

        return $this->render('car/index.html.twig', [
            'cars' => $cars,
        ]);
    }

    
    #[Route('/vente/new', name: 'cars_create')]
    public function create(Request $request, EntityManagerInterface $manager): Response
    {
        $car = new Car();
        $form = $this->createForm(CarType::class, $car);
        $form->handleRequest($request);

       
        if ($form->isSubmitted() && !$form->isValid()) {
            foreach ($form->getErrors(true) as $error) {
                $cause = $error->getCause();
                if ($cause instanceof ConstraintViolation && $cause->getConstraint() instanceof UniqueEntity) {
                    $this->addFlash('danger', $error->getMessage());
                }
            }
        }

        if ($form->isSubmitted() && $form->isValid()) {
            foreach ($car->getImages() as $image) {
                $image->setCar($car);
                $manager->persist($image);
            }

            $manager->persist($car);
            $manager->flush();

            $this->addFlash(
                'success',
                "La voiture <strong>".$car->getBrand()." ".$car->getModel()."</strong> a bien été ajoutée au showroom"
            );

            return $this->redirectToRoute('cars_show', [
                'slug' => $car->getSlug(),
            ]);
        }

        return $this->render('car/new.html.twig', [
            'myForm' => $form->createView(),
        ]);

    }

    #[Route('/vente/{slug}', name: 'cars_show')]
    public function show(#[MapEntity(mapping: ['slug' => 'slug'])] Car $car): Response
    {
        return $this->render('car/show.html.twig', [
            'car' => $car,
        ]);
    }

    #[Route('/vente/{slug}/edit', name: 'cars_edit')]
    public function edit(#[MapEntity(mapping: ['slug' => 'slug'])] Car $car, Request $request, EntityManagerInterface $manager): Response
    {
        $form = $this->createForm(CarType::class, $car);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            foreach ($car->getImages() as $image) {
                $image->setCar($car);
                $manager->persist($image);
            }

            $manager->flush();

            $this->addFlash(
                'success',
                "Les modifications de <strong>".$car->getBrand()." ".$car->getModel()."</strong> ont bien été enregistrées"
            );

            return $this->redirectToRoute('cars_show', [
                'slug' => $car->getSlug(),
            ]);
        }

        return $this->render('car/edit.html.twig', [
            'myForm' => $form->createView(),
            'car' => $car,
        ]);
    }

    #[Route('/vente/{slug}/delete', name: 'cars_delete', methods: ['POST'])]
    public function delete(#[MapEntity(mapping: ['slug' => 'slug'])] Car $car, Request $request, EntityManagerInterface $manager): Response
    {
       
        if (!$this->isCsrfTokenValid('delete'.$car->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('danger', "Le jeton de sécurité est invalide, la voiture n'a pas été supprimée.");

            return $this->redirectToRoute('cars_show', ['slug' => $car->getSlug()]);
        }

        $name = $car->getBrand().' '.$car->getModel();

        $manager->remove($car);
        $manager->flush();

        $this->addFlash('success', "La voiture <strong>".$name."</strong> a bien été supprimée");

        return $this->redirectToRoute('cars_index');
    }
}