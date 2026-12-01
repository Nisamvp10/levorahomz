<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactLocationModel extends Model
{
    protected $table         = 'contact_locations';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $allowedFields = [
        'brand_name',
        'title',
        'location',
        'contact_number',
        'address',
        'address_id',
        'status',
    ];

    /**
     * Fetch contact/location rows for the Admin Panel with optional search and status filter.
     */
    public function getAdminList(string $search = '', string $status = 'all'): array
    {
        $builder = $this->builder();

        if ($status !== '' && $status !== 'all' && in_array($status, ['0', '1'], true)) {
            $builder->where('status', (int) $status);
        }

        if ($search !== '') {
            $builder->groupStart()
                ->like('brand_name', $search)
                ->orLike('title', $search)
                ->orLike('location', $search)
                ->orLike('contact_number', $search)
                ->orLike('address', $search)
                ->orLike('address_id', $search)
                ->groupEnd();
        }

        return $builder->orderBy('id', 'DESC')->get()->getResultArray();
    }

    /**
     * Fetch only active contact/location entries for the frontend Contact Us page.
     */
    public function getActiveLocations(): array
    {
        return $this->where('status', 1)
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
