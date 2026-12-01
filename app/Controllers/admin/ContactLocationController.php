<?php

namespace App\Controllers\admin;

use App\Models\ContactLocationModel;
use CodeIgniter\Controller;
use Config\Services;

class ContactLocationController extends Controller
{
    protected ContactLocationModel $contactLocationModel;

    public function __construct()
    {
        $this->contactLocationModel = new ContactLocationModel();
    }

    public function index()
    {
        $hasAccess = hasPermission('', 'view_contact_locations');
        $page      = $hasAccess ? 'Contact Locations' : lang('Custom.permissionDenied');
        $route     = $hasAccess ? 'admin/contact_locations/index' : 'admin/pages-error-404';

        return view($route, compact('page'));
    }

    public function list()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => lang('Custom.invalidRequest'),
            ]);
        }

        if (!hasPermission('', 'view_contact_locations')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => lang('Custom.permissionDenied'),
            ]);
        }

        $search = trim((string) $this->request->getPost('search'));
        $status = trim((string) $this->request->getPost('status'));
        $rows   = $this->contactLocationModel->getAdminList($search, $status);

        foreach ($rows as &$row) {
            $row['encrypted_id'] = encryptor($row['id']);
        }

        return $this->response->setJSON([
            'success' => true,
            'result'  => $rows,
        ]);
    }

    public function save()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => lang('Custom.invalidRequest'),
            ]);
        }

        if (!hasPermission('', 'create_contact_locations')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => lang('Custom.permissionDenied'),
            ]);
        }

        $input = [
            'brand_name'     => trim((string) $this->request->getPost('brand_name')),
            'title'          => trim((string) $this->request->getPost('title')),
            'location'       => trim((string) $this->request->getPost('location')),
            'contact_number' => trim((string) $this->request->getPost('contact_number')),
            'address'        => trim((string) $this->request->getPost('address')),
            'address_id'     => trim((string) $this->request->getPost('address_id')),
            'status'         => (string) ($this->request->getPost('status') ?? '1'),
        ];

        $rules = [
            'brand_name'     => 'required|min_length[2]|max_length[150]',
            'title'          => 'required|min_length[2]|max_length[150]',
            'location'       => 'required|min_length[2]|max_length[150]',
            'contact_number' => 'required|min_length[5]|max_length[30]|regex_match[/^[0-9+\-\s()]{5,30}$/]',
            'address'        => 'required|min_length[5]',
            'address_id'     => 'permit_empty|max_length[255]|regex_match[/^[A-Za-z0-9_-]{10,255}$/]',
            'status'         => 'required|in_list[0,1]',
        ];

        $messages = [
            'contact_number' => [
                'regex_match' => 'Please enter a valid contact number (digits, +, -, spaces, or parentheses).',
            ],
            'address_id' => [
                'regex_match' => 'Address ID must be a valid Google Maps Place ID (at least 10 alphanumeric, -, or _ characters).',
            ],
        ];

        $validation = Services::validation();
        $validation->setRules($rules, $messages);

        if (!$validation->run($input)) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => $validation->getErrors(),
            ]);
        }

        $data = [
            'brand_name'     => $input['brand_name'],
            'title'          => $input['title'],
            'location'       => $input['location'],
            'contact_number' => $input['contact_number'],
            'address'        => $input['address'],
            'address_id'     => $input['address_id'] !== '' ? $input['address_id'] : null,
            'status'         => (int) $input['status'],
        ];

        $rawId = (string) $this->request->getPost('itmId');
        $id    = $rawId !== '' ? (int) decryptor($rawId) : 0;

        if ($id > 0) {
            $existing = $this->contactLocationModel->find($id);
            if (!$existing) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Contact location entry not found.',
                ]);
            }

            if ($this->contactLocationModel->update($id, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Contact location updated successfully.',
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update contact location. Please try again.',
            ]);
        }

        if ($this->contactLocationModel->insert($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Contact location added successfully.',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to add contact location. Please try again.',
        ]);
    }

    public function getInfo($encryptedId = false)
    {
        if (!hasPermission('', 'view_contact_locations')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => lang('Custom.permissionDenied'),
            ]);
        }

        $id   = $encryptedId ? (int) decryptor($encryptedId) : 0;
        $data = $id > 0 ? $this->contactLocationModel->find($id) : null;

        if ($data) {
            $data['encrypted_id'] = encryptor($data['id']);
            return $this->response->setJSON([
                'success' => true,
                'data'    => $data,
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Contact location entry not found.',
        ]);
    }

    public function toggleStatus($encryptedId = false)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => lang('Custom.invalidRequest'),
            ]);
        }

        if (!hasPermission('', 'create_contact_locations')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => lang('Custom.permissionDenied'),
            ]);
        }

        $id   = $encryptedId ? (int) decryptor($encryptedId) : 0;
        $item = $id > 0 ? $this->contactLocationModel->find($id) : null;

        if (!$item) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Contact location entry not found.',
            ]);
        }

        $newStatus = ((int) $item['status'] === 1) ? 0 : 1;

        if ($this->contactLocationModel->update($id, ['status' => $newStatus])) {
            return $this->response->setJSON([
                'success' => true,
                'status'  => $newStatus,
                'message' => $newStatus === 1 ? 'Entry activated successfully.' : 'Entry deactivated successfully.',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update status. Please try again.',
        ]);
    }

    public function delete($encryptedId = false)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => lang('Custom.invalidRequest'),
            ]);
        }

        if (!hasPermission('', 'delete_contact_locations')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => lang('Custom.permissionDenied'),
            ]);
        }

        $id   = $encryptedId ? (int) decryptor($encryptedId) : 0;
        $item = $id > 0 ? $this->contactLocationModel->find($id) : null;

        if (!$item) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Contact location entry not found.',
            ]);
        }

        if ($this->contactLocationModel->delete($id)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Contact location deleted successfully.',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to delete contact location. Please try again.',
        ]);
    }
}
