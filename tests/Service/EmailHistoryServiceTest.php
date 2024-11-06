<?php

namespace App\Tests\Service;

use App\Document\Email;
use App\Service\EmailHistoryService;
use Doctrine\ODM\MongoDB\DocumentManager;
use PHPUnit\Framework\TestCase;

class EmailHistoryServiceTest extends TestCase
{
    private $dm;
    private $emailHistoryService;

    protected function setUp(): void
    {
        $this->dm = $this->createMock(DocumentManager::class);
        $this->emailHistoryService = new EmailHistoryService($this->dm);
    }

    public function testSaveEmail()
    {
        $emailDocument = new Email();
        $emailDocument->setUserEmail('user@example.com');
        $emailDocument->setContent('Test email content');
        $emailDocument->setSentAt(new \DateTime());

        $this->dm->expects($this->once())
                 ->method('persist')
                 ->with($this->equalTo($emailDocument));

        $this->dm->expects($this->once())
                 ->method('flush');

        $this->emailHistoryService->saveEmail('user@example.com', 'Test email content');
    }

    public function testGetEmailsByUser()
    {
        $emailDocument = new Email();
        $emailDocument->setUserEmail('user@example.com');
        $emailDocument->setContent('Test email content');
        $emailDocument->setSentAt(new \DateTime());

        $repository = $this->createMock(\Doctrine\Persistence\ObjectRepository::class);
        $repository->expects($this->once())
                   ->method('findBy')
                   ->with($this->equalTo(['userEmail' => 'user@example.com']))
                   ->willReturn([$emailDocument]);

        $this->dm->expects($this->once())
                 ->method('getRepository')
                 ->with($this->equalTo(Email::class))
                 ->willReturn($repository);

        $emails = $this->emailHistoryService->getEmailsByUser('user@example.com');

        $this->assertCount(1, $emails);
        $this->assertSame($emailDocument, $emails[0]);
    }

    public function testGetAllEmails()
    {
        $emailDocument1 = new Email();
        $emailDocument1->setUserEmail('user1@example.com');
        $emailDocument1->setContent('Test email content 1');
        $emailDocument1->setSentAt(new \DateTime());

        $emailDocument2 = new Email();
        $emailDocument2->setUserEmail('user2@example.com');
        $emailDocument2->setContent('Test email content 2');
        $emailDocument2->setSentAt(new \DateTime());

        $repository = $this->createMock(\Doctrine\Persistence\ObjectRepository::class);
        $repository->expects($this->once())
                   ->method('findAll')
                   ->willReturn([$emailDocument1, $emailDocument2]);

        $this->dm->expects($this->once())
                 ->method('getRepository')
                 ->with($this->equalTo(Email::class))
                 ->willReturn($repository);

        $emails = $this->emailHistoryService->getAllEmails();

        $this->assertCount(2, $emails);
        $this->assertSame($emailDocument1, $emails[0]);
        $this->assertSame($emailDocument2, $emails[1]);
    }
}
