<?php

namespace App\Controller;

use App\Service\MessageIDGenerator;
use App\Service\NotificationManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class IDController extends AbstractController
{
    private NotificationManager $manager;
    private MessageIDGenerator $idGen1;
    private MessageIDGenerator $idGen2;

    public function __construct(
        NotificationManager $manager,
        MessageIDGenerator $idGen1,
        MessageIDGenerator $idGen2
    ) {
        $this->manager = $manager;
        $this->idGen1 = $idGen1;
        $this->idGen2 = $idGen2;
    }

    #[Route('/', name: 'demo')]
    public function index(): Response
    {
        $output = [];
        $output[] = "<h1>DI Demo Project</h1>";

        $output[] = "<h2>Testing NotificationManager (Tags, Params, Setter)...</h2>";
        ob_start();
        $this->manager->sendNotification('sms', '+999', 'Hello from the manager!');
        $this->manager->sendNotification('email', 'test@example.com', 'This is an email.');
        $output[] = ob_get_clean();

        $output[] = "<h2>Testing Non-Shared Service (shared: false)...</h2>";
        $output[] = "ID from Generator 1: " . $this->idGen1->getNextId() . "<br>";
        $output[] = "ID from Generator 1 again: " . $this->idGen1->getNextId() . "<br>";
        $output[] = "ID from Generator 2: " . $this->idGen2->getNextId() . "<br>";

        return new Response(implode('', $output));
    }
}
