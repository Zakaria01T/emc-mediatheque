<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\OpenLibrary\OpenLibraryImporter;
use DomainException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request,Response};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

#[IsGranted('ROLE_LIBRARIAN')]
final class OpenLibraryController extends AbstractController
{
    #[Route('/staff/import',name:'app_openlibrary_import',methods:['GET','POST'])]
    public function import(Request $request,OpenLibraryImporter $importer): Response
    {
        $results=null;
        if($request->isMethod('POST')) {
            if(!$this->isCsrfTokenValid('import_isbns',(string)$request->request->get('_token'))) {
                throw new AccessDeniedHttpException('CSRF invalide.');
            }
            $raw=trim((string)$request->request->get('isbns',''));
            $isbns=preg_split('/[\s,;]+/',$raw)?:[];
            try {
                $results=$importer->importBatch(array_values(array_filter($isbns)));
            } catch (DomainException $e) { $this->addFlash('error',$e->getMessage()); }
        }
        return $this->render('staff/import.html.twig',['results'=>$results]);
    }
}
