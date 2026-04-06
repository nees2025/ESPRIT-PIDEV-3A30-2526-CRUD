<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class StudentController extends AbstractController
{
   


    #[Route('/hi')]
   public function hello(){


    $prenom= "Emanuel and mehdy";

    $nom = "test";
    $Belgique="bruxelle";

    return $this->render('student/bonjour.html.twig',["prenom" =>$prenom ,"nom"=>$nom,"Belgique"=>$Belgique]);

   }



    #[Route('/test/{name}')]
   public function test($name){

    return $this->render("test.html.twig" ,["name"=>$name]);
   }
}
