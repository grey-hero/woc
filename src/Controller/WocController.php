<?php
namespace App\Controller;

use App\Entity\News;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class WocController extends AbstractController
{
    #[Route('/woc', name: 'app_woc')]
    public function index(EntityManagerInterface $em): Response
    {
        $news = $em->getRepository(News::class)->findBy([], ['createdAt' => 'DESC']);
        
        return $this->render('woc/index.html.twig', [
            'news' => $news,
	        'message' => 'Привет из шаблона Twig!'
        ]);
    }



    #[Route('/woc/news/{id}', name: 'news_show')]  // ← НОВЫЙ МЕТОД
    public function show(int $id, EntityManagerInterface $em): Response
    {
        $news = $em->getRepository(News::class)->find($id);
        
        if (!$news) {
            throw $this->createNotFoundException('Новость не найдена');
        }
        
        return $this->render('woc/show.html.twig', ['news' => $news]);
    }
}