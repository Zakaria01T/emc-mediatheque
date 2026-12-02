<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\Statistics\LibraryStatisticsService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_LIBRARIAN')]
final class StatisticsController extends AbstractController
{
    #[Route('/staff/stats',name:'app_staff_stats',methods:['GET'])]
    public function index(LibraryStatisticsService $stats): Response
    {
        return $this->render('staff/stats.html.twig',['stats'=>$stats->overview()]);
    }
}
