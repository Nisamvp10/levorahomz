<?php

namespace App\Controllers;

use App\Models\ContactLocationModel;

class ContactController extends BaseController
{
    public function index()
    {
        $page             = 'Contact Us';
        $contactLocations = [];

        $locationModel = new ContactLocationModel();
        if ($locationModel->db->tableExists('contact_locations')) {
            $contactLocations = $locationModel->getActiveLocations();
        }

        return view('frontend/contact-us', compact('page', 'contactLocations'));
    }
}
