<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/home", name="app_home_")
 */
class DefaultController extends AbstractController
{
  /**
   * @Route("/", name="presentacion")
   */
  public function index(): Response
  {
    return $this->render('default/home.html.twig', [
      'controller_name' => 'DefaultController',
    ]);
  }
}
