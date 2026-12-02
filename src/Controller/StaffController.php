<?php
declare(strict_types=1);

namespace App\Controller;

use App\Entity\{User,Work,Copy,Loan,Reservation,Penalty,Transfer};
use App\Service\Circulation\LoanService;
use App\Service\Transfer\TransferService;
use Doctrine\ORM\EntityManagerInterface;
use DomainException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request,Response};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

#[IsGranted('ROLE_LIBRARIAN')]
final class StaffController extends AbstractController
{
    #[Route('/staff',name:'app_staff',methods:['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        return $this->render('staff/index.html.twig',[
            'stats'=>[
                'works'=>$em->getRepository(Work::class)->count([]),
                'copies'=>$em->getRepository(Copy::class)->count([]),
                'activeLoans'=>$em->getRepository(Loan::class)->count(['status'=>'active']),
                'queuedReservations'=>$em->getRepository(Reservation::class)->count(['status'=>'waiting']),
            ],
            'copies'=>$em->getRepository(Copy::class)->findBy(['status'=>'available'],['id'=>'ASC'],50),
            'members'=>$em->getRepository(User::class)->findBy(['active'=>true],['fullName'=>'ASC'],100),
            'loans'=>$em->getRepository(Loan::class)->findBy(['status'=>'active'],['dueAt'=>'ASC'],60),
            'transfers'=>$em->getRepository(Transfer::class)->findBy(['status'=>'pending'],['requestedAt'=>'ASC'],30),
        ]);
    }

    #[Route('/staff/checkout',name:'app_staff_checkout',methods:['POST'])]
    public function checkout(Request $request,EntityManagerInterface $em,LoanService $service): Response
    {
        $this->verifyToken($request,'staff_checkout');
        $copyId=(int)$request->request->get('copy_id',0);
        $member=$em->find(User::class,(int)$request->request->get('member_id',0));
        try {
            if (!$member || !in_array('ROLE_MEMBER',$member->getRoles(),true)) {
                throw new DomainException('Adhérent invalide.');
            }
            $service->borrow($copyId,$member);
            $this->addFlash('success','Prêt enregistré.');
        } catch (DomainException $e) { $this->addFlash('error',$e->getMessage()); }
        return $this->redirectToRoute('app_staff');
    }

    #[Route('/staff/loans/{id}/return',name:'app_staff_return',requirements:['id'=>'\d+'],methods:['POST'])]
    public function giveBack(int $id,Request $request,LoanService $service): Response
    {
        $this->verifyToken($request,'staff_return_'.$id);
        try { $fine=$service->giveBack($id); $this->addFlash('success',$fine?'Retour enregistré avec pénalité.':'Retour enregistré.'); }
        catch (DomainException $e) { $this->addFlash('error',$e->getMessage()); }
        return $this->redirectToRoute('app_staff');
    }

    #[Route('/staff/transfers/{id}/complete',name:'app_staff_transfer_complete',requirements:['id'=>'\d+'],methods:['POST'])]
    public function completeTransfer(int $id,Request $request,TransferService $service): Response
    {
        $this->verifyToken($request,'staff_transfer_'.$id);
        try { $service->complete($id); $this->addFlash('success','Transfert terminé.'); }
        catch (DomainException $e) { $this->addFlash('error',$e->getMessage()); }
        return $this->redirectToRoute('app_staff');
    }

    #[Route('/staff/loans/{id}/incident',name:'app_staff_loan_incident',requirements:['id'=>'\\d+'],methods:['POST'])]
    public function incident(int $id,Request $request,LoanService $service): Response
    {
        $this->verifyToken($request,'staff_incident_'.$id);
        $reason=(string)$request->request->get('reason','');
        try {
            if ($reason==='lost') {
                $service->reportLost($id);
            } elseif ($reason==='damaged') {
                $service->reportDamaged($id);
            } else {
                throw new DomainException('Type d’incident invalide.');
            }
            $this->addFlash('success','Incident enregistré avec pénalité.');
        } catch (DomainException $e) {
            $this->addFlash('error',$e->getMessage());
        }
        return $this->redirectToRoute('app_staff');
    }

    private function verifyToken(Request $request,string $id): void
    {
        if (!$this->isCsrfTokenValid($id,(string)$request->request->get('_token'))) {
            throw new AccessDeniedHttpException('Jeton CSRF invalide.');
        }
    }
}
