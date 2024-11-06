<?php

namespace App\Service;

use App\Document\Email;
use Doctrine\ODM\MongoDB\DocumentManager;

class EmailHistoryService
{
    private DocumentManager $dm;

    public function __construct(DocumentManager $dm)
    {
        $this->dm = $dm;
    }

    public function saveEmail($userEmail, $content): void
    {
        $emailDocument = new Email();
        $emailDocument->setUserEmail($userEmail);
        $emailDocument->setContent($content);
        $emailDocument->setSentAt(new \DateTime());

        $this->dm->persist($emailDocument);
        $this->dm->flush();
    }

    public function getEmailsByUser($userEmail): array
    {
        return $this->dm->getRepository(Email::class)->findBy(['userEmail' => $userEmail]);
    }

    public function getAllEmails(): array
    {
        return $this->dm->getRepository(Email::class)->findAll();
    }
}
