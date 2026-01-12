<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class WocController extends AbstractController
{
    #[Route('/woc', name: 'app_woc')]
    public function index(): Response
	{
	    return $this->render('woc/index.html.twig', [
	        'message' => 'Привет из шаблона Twig!'
	    ]);
	}
}