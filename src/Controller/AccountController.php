<?php
declare(strict_types=1);

namespace App\Controller;

use App\Entity\{User,Work,Loan,Reservation};
use App\Service\Circulation\LoanService;
use App\Service\Reservation\ReservationService;
use Doctrine\ORM\EntityManagerInterface;
use DomainException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request,Response};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

#[IsGranted('ROLE_MEMBER')]
final class AccountController extends AbstractController
{
    #[Route('/account',name:'app_account',methods:['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        /** @var User $user */
        $user=$this->getUser();
        return $this->render('account/index.html.twig',[
            'loans'=>$em->getRepository(Loan::class)->findBy(['member'=>$user],['borrowedAt'=>'DESC']),
            'reservations'=>$em->getRepository(Reservation::class)->findBy(['member'=>$user],['createdAt'=>'DESC']),
        ]);
    }

    #[Route('/account/reserve/{id}',name:'app_reserve',requirements:['id'=>'\d+'],methods:['POST'])]
    public function reserve(Work $work,Request $request,ReservationService $reservations): Response
    {
        if (!$this->isCsrfTokenValid('reserve_'.$work->getId(),(string)$request->request->get('_token'))) {
            throw new AccessDeniedHttpException('Jeton CSRF invalide.');
        }
        /** @var User $user */
        $user=$this->getUser();
        try {
            $site=$user->getHomeLibrary();
            if (!$site) { throw new DomainException('Aucune médiathèque de retrait attribuée.'); }
            $reservations->reserve($work,$user,$site);
            $this->addFlash('success','Réservation enregistrée.');
        } catch (DomainException $e) { $this->addFlash('error',$e->getMessage()); }
        return $this->redirectToRoute('app_account');
    }

    #[Route('/account/reservations/{id}/cancel',name:'app_reservation_cancel',requirements:['id'=>'\d+'],methods:['POST'])]
    public function cancel(int $id,Request $request,ReservationService $service): Response
    {
        if (!$this->isCsrfTokenValid('cancel_'.$id,(string)$request->request->get('_token'))) {
            throw new AccessDeniedHttpException('Jeton CSRF invalide.');
        }
        /** @var User $user */
        $user=$this->getUser();
        try { $service->cancel($id,$user); $this->addFlash('success','Réservation annulée.'); }
        catch (DomainException $e) { $this->addFlash('error',$e->getMessage()); }
        return $this->redirectToRoute('app_account');
    }

    #[Route('/account/loans/{id}/renew',name:'app_loan_renew',requirements:['id'=>'\d+'],methods:['POST'])]
    public function renew(int $id,Request $request,EntityManagerInterface $em,LoanService $service): Response
    {
        if (!$this->isCsrfTokenValid('renew_'.$id,(string)$request->request->get('_token'))) {
            throw new AccessDeniedHttpException('Jeton CSRF invalide.');
        }
        /** @var User $user */
        $user=$this->getUser();
        $loan=$em->find(Loan::class,$id);
        if (!$loan || $loan->getMember()?->getId() !== $user->getId()) {
            throw $this->createAccessDeniedException();
        }
        try { $service->renew($id); $this->addFlash('success','Prêt prolongé.'); }
        catch (DomainException $e) { $this->addFlash('error',$e->getMessage()); }
        return $this->redirectToRoute('app_account');
    }
}
