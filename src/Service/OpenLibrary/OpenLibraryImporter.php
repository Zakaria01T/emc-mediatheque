<?php
declare(strict_types=1);

namespace App\Service\OpenLibrary;

use App\Entity\{Work,Edition,Contributor,Contribution};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use DomainException;

final class OpenLibraryImporter
{
    public function __construct(private readonly HttpClientInterface $http,private readonly EntityManagerInterface $em) {}

    /** @return array{edition:Edition,created:bool} */
    public function importIsbn(string $rawIsbn): array
    {
        $isbn=strtoupper(preg_replace('/[^0-9X]/i','',$rawIsbn) ?? '');
        if (!preg_match('/^(?:[0-9]{10}|[0-9]{9}X|[0-9]{13})$/',$isbn) || !self::hasValidChecksum($isbn)) {
            throw new DomainException('ISBN invalide : format ou clé de contrôle incorrecte.');
        }
        $existing=$this->em->getRepository(Edition::class)->findOneBy(['isbn'=>$isbn]);
        if ($existing) { return ['edition'=>$existing,'created'=>false]; }
        try {
            $response=$this->http->request('GET','https://openlibrary.org/isbn/'.$isbn.'.json',[
                'timeout'=>8,'max_redirects'=>3,'headers'=>['Accept'=>'application/json'],
            ]);
            if ($response->getStatusCode()===404) { throw new DomainException('ISBN non trouvé dans Open Library.'); }
            if ($response->getStatusCode()!==200) { throw new DomainException('Service Open Library temporairement indisponible.'); }
            $data=$response->toArray(false);
        } catch (DomainException $e) { throw $e; }
        catch (\Throwable $e) { throw new DomainException('Impossible de contacter Open Library.',0,$e); }
        $title=trim((string)($data['title']??''));
        if ($title==='') { throw new DomainException('Open Library ne fournit pas de titre pour cet ISBN.'); }
        $publisher=null;
        if (isset($data['publishers'][0])) {
            $publisher=is_array($data['publishers'][0])
                ? ($data['publishers'][0]['name']??null) : (string)$data['publishers'][0];
        }
        $year=null;
        if (isset($data['publish_date']) && preg_match('/\b(1[5-9]\d{2}|20\d{2})\b/',(string)$data['publish_date'],$m)) {
            $year=(int)$m[1];
        }
        $coverId=$data['covers'][0]??null;
        $cover=(is_numeric($coverId)&&$coverId>0)
            ? 'https://covers.openlibrary.org/b/id/'.(int)$coverId.'-M.jpg' : null;
        $work=$this->em->getRepository(Work::class)->findOneBy(['title'=>$title]);
        if (!$work) {
            $work=(new Work())->setTitle(mb_substr($title,0,255))->setCategory('book')->setLanguage(null);
            $this->em->persist($work);
        }
        $edition=(new Edition())->setWork($work)->setIsbn($isbn)
            ->setPublisher($publisher?mb_substr((string)$publisher,0,160):null)
            ->setPublicationYear($year)->setCoverUrl($cover);
        $this->em->persist($edition);

        // Auteur(s) : enrichissement best-effort. Un échec ne détruit pas la fiche.
        foreach (array_slice((array)($data['authors']??[]),0,10) as $entry) {
            $key=$entry['key']??null;
            if (!is_string($key)||!preg_match('#^/authors/OL[0-9]+A$#',$key)) { continue; }
            try {
                $authorResponse=$this->http->request('GET','https://openlibrary.org'.$key.'.json',['timeout'=>5]);
                if ($authorResponse->getStatusCode()!==200) { continue; }
                $authorData=$authorResponse->toArray(false);
                $authorName=trim((string)($authorData['name']??''));
                if ($authorName==='') { continue; }
                $contributor=$this->em->getRepository(Contributor::class)->findOneBy(['name'=>$authorName]);
                if (!$contributor) {
                    $contributor=(new Contributor())->setName(mb_substr($authorName,0,160));
                    $this->em->persist($contributor);
                }
                $this->em->persist((new Contribution())->setWork($work)->setContributor($contributor)->setRole('author'));
            } catch (\Throwable) { /* External metadata is optional. */ }
        }
        $this->em->flush();
        return ['edition'=>$edition,'created'=>true];
    }

    private static function hasValidChecksum(string $isbn): bool
    {
        if (strlen($isbn) === 10) {
            $sum = 0;
            for ($i = 0; $i < 10; $i++) {
                $digit = $isbn[$i] === 'X' ? 10 : (int) $isbn[$i];
                $sum += (10 - $i) * $digit;
            }
            return $sum % 11 === 0;
        }

        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $sum += (int) $isbn[$i] * ($i % 2 === 0 ? 1 : 3);
        }
        return (10 - ($sum % 10)) % 10 === (int) $isbn[12];
    }

    /** @return array{created:int,existing:int,errors:array<string,string>} */
    public function importBatch(array $isbns): array
    {
        if(count($isbns)>50) { throw new DomainException('Maximum de 50 ISBN par lot.'); }
        $summary=['created'=>0,'existing'=>0,'errors'=>[]];
        foreach($isbns as $raw) {
            if(!is_scalar($raw)) { continue; }
            $raw=trim((string)$raw);
            if($raw==='') { continue; }
            try {
                $result=$this->importIsbn($raw);
                $summary[$result['created']?'created':'existing']++;
            } catch (DomainException $e) { $summary['errors'][$raw]=$e->getMessage(); }
        }
        return $summary;
    }
}
