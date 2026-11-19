<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ContactForm;
use Okarabudka\PhpMvcCore\Application;
use Okarabudka\PhpMvcCore\Controller;
use Okarabudka\PhpMvcCore\Request;
use Okarabudka\PhpMvcCore\Response;

class SiteController extends Controller
{
    public function home(): string
    {
        return $this->render('home', [
            'name' => Application::$app->user?->getDisplayName() ?? 'guest',
        ]);
    }

    public function contacts(Request $request, Response $response): string
    {
        $contactForm = new ContactForm();

        if ($request->isPost()) {
            $contactForm->loadData($request->getBody());

            if ($contactForm->validate() && $contactForm->send()) {
                Application::$app->session->setFlash('success', 'Thank you for contacting us.');
                $response->redirect('/contacts');

                return '';
            }
        }

        return $this->render('contacts', [
            'model' => $contactForm,
        ]);
    }
}
