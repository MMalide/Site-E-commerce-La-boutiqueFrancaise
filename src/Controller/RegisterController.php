<?php
namespace App\Controller;
use App\Entity\User;
use App\Form\RegisterUserType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RegisterController extends AbstractController
{
    #[Route('/inscription', name: 'app_register')]
    public function index(Request $request,EntityManagerInterface $entityManager): Response
    //... génération ou récupération du formulaire
    {
        $user = new User();

        $form = $this->createForm(RegisterUserType::class, $user);      

            $form->handleRequest($request);// hydratation du form 

            if ($form->isSubmitted() && $form->isValid()) {// test si le formulaire a été soumis et s'il est valide
    
               $entityManager->persist($user);// on effectue les mise à jours internes
               $entityManager->flush();// on effectue la mise à jour vers la base de données

                // Slash message
               $this->addFlash('success','Votre Compte est correctement crée, veuillez vous connecter');

               return $this->redirectToRoute('app_login');

             }

        return $this->render('register/index.html.twig',[
            'registerForm'=> $form->createView(),
        ]);
    }
}
