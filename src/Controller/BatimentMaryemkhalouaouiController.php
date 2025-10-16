<?php

namespace App\Controller;

use App\Entity\BatimentMaryemkhalouaoui;
use App\Form\AddEditBatimentMaryemkhalouaouiType;
use App\Repository\BatimentMaryemkhalouaouiRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/batiment')]
class BatimentMaryemkhalouaouiController extends AbstractController
{
    #[Route('/list', name: 'app_batiment_list')]
    public function list(BatimentMaryemkhalouaouiRepository $repo): Response
    {
        $batiments = $repo->findAll();
        return $this->render('batiment/list.html.twig', [
            'batiments' => $batiments
        ]);
    }

    #[Route('/details/{id}', name: 'app_batiment_details')]
    public function details($id, BatimentMaryemkhalouaouiRepository $repo): Response
    {
        $batiment = $repo->find($id);
        return $this->render('batiment/details.html.twig', [
            'batiment' => $batiment
        ]);
    }

    #[Route('/create', name: 'app_batiment_create')]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $batiment = new BatimentMaryemkhalouaoui();
        $form = $this->createForm(AddEditBatimentMaryemkhalouaouiType::class, $batiment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($batiment);
            $em->flush();
            return $this->redirectToRoute('app_batiment_list');
        }

        return $this->render('batiment/form.html.twig', [
            'form' => $form,
            'title' => 'Créer Bâtiment'
        ]);
    }

    #[Route('/update/{id}', name: 'app_batiment_update')]
    public function update($id, Request $request, BatimentMaryemkhalouaouiRepository $repo, EntityManagerInterface $em): Response
    {
        $batiment = $repo->find($id);
        $form = $this->createForm(AddEditBatimentMaryemkhalouaouiType::class, $batiment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('app_batiment_list');
        }

        return $this->render('batiment/form.html.twig', [
            'form' => $form,
            'title' => 'Modifier Bâtiment'
        ]);
    }

    #[Route('/delete/{id}', name: 'app_batiment_delete')]
    public function delete($id, BatimentMaryemkhalouaouiRepository $repo, EntityManagerInterface $em): Response
    {
        $batiment = $repo->find($id);
        if ($batiment) {
            $em->remove($batiment);
            $em->flush();
        }
        return $this->redirectToRoute('app_batiment_list');
    }
}
