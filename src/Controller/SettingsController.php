<?php

namespace Hengebytes\IbexaSettingBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class SettingsController extends AbstractController
{
    #[Route('/admin/settings', name: 'hb_ibexa_settings')]
    public function index(Request $request): Response
    {
        return $this->render('@HengebytesIbexaSetting/settings/index.html.twig', [
            'message' => 'Settings bundle works',
        ]);
    }
}
